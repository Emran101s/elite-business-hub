<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Document;
use App\Models\Event;
use App\Models\User;
use App\Support\DocumentTotals;
use App\Support\Money;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DocumentApiTest extends TestCase
{
    use RefreshDatabase;

    private Client $client;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->actingAs(User::factory()->create());
        $this->client = Client::create(['name' => 'Acme', 'status' => 'Active']);
    }

    private function payload(array $overrides = []): array
    {
        return [...[
            'type' => 'invoice',
            'client_id' => $this->client->id,
            'status' => 'Draft',
            'lines' => [['description' => 'Stage hire', 'quantity' => '2', 'rate' => '150.250', 'taxes' => [['name' => 'Sample tax', 'rate' => '10', 'compound' => false]]]],
        ], ...$overrides];
    }

    public function test_totals_match_the_fixtures_shared_with_the_editor(): void
    {
        $fixtures = json_decode(file_get_contents(base_path('tests/fixtures/document-totals.json')), true);

        foreach ($fixtures as ['name' => $name, 'line' => $line, 'expected' => $expected]) {
            $taxes = array_map(fn (array $tax): array => ['rate' => Money::toMinor($tax['rate']), 'compound' => $tax['compound']], $line['taxes']);

            $this->assertSame($expected, DocumentTotals::line(Money::toMinor($line['quantity']), Money::toMinor($line['rate']), $taxes), $name);
        }
    }

    public function test_each_type_has_its_own_number_sequence_and_server_computed_totals(): void
    {
        $year = now()->year;

        $this->postJson('/api/documents', $this->payload(['total_fils' => 1]))->assertCreated()
            ->assertJsonPath('data.number', "INV-{$year}-0001")
            ->assertJsonPath('data.subtotal_fils', 300500)
            ->assertJsonPath('data.tax_fils', 30050)
            ->assertJsonPath('data.total_fils', 330550)
            ->assertJsonPath('data.lines.0.rate', '150.250');
        $this->postJson('/api/documents', $this->payload(['type' => 'sales_order']))->assertJsonPath('data.number', "SO-{$year}-0001");
        $this->postJson('/api/documents', $this->payload())->assertJsonPath('data.number', "INV-{$year}-0002");
    }

    public function test_a_deleted_draft_never_releases_its_number(): void
    {
        $id = $this->postJson('/api/documents', $this->payload())->json('data.id');
        $this->actingAs(User::factory()->admin()->create());
        $this->deleteJson('/api/documents', ['ids' => [$id]])->assertOk();

        $this->postJson('/api/documents', $this->payload())->assertJsonPath('data.number', 'INV-'.now()->year.'-0002');
    }

    public function test_an_issued_document_is_frozen_and_only_moves_forward(): void
    {
        $id = $this->postJson('/api/documents', $this->payload())->json('data.id');

        $this->patchJson("/api/documents/{$id}", ['status' => 'Issued'])->assertOk()->assertJsonPath('data.issued_on', now()->toDateString());
        $this->patchJson("/api/documents/{$id}", ['terms' => 'New terms'])->assertJsonValidationErrors('status');
        $this->patchJson("/api/documents/{$id}", ['lines' => []])->assertJsonValidationErrors('status');
        $this->patchJson("/api/documents/{$id}", ['status' => 'Draft'])->assertJsonValidationErrors('status');

        $this->client->update(['name' => 'Renamed']);
        $this->client->delete();

        $this->patchJson("/api/documents/{$id}", ['status' => 'Paid'])->assertOk()
            ->assertJsonPath('data.client_name', 'Acme')->assertJsonPath('data.total_fils', 330550);

        $this->actingAs(User::factory()->admin()->create());
        $this->deleteJson('/api/documents', ['ids' => [$id]])->assertStatus(422);
        $this->assertNotSoftDeleted(Document::find($id));
    }

    public function test_invalid_content_is_rejected(): void
    {
        $event = Event::create(['name' => 'Other', 'client_id' => Client::create(['name' => 'Other', 'status' => 'Active'])->id]);
        $line = ['description' => 'X', 'quantity' => '-1', 'rate' => '1.0001', 'taxes' => [['name' => '', 'rate' => '101']]];

        $this->postJson('/api/documents', $this->payload(['lines' => [$line]]))
            ->assertJsonValidationErrors(['lines.0.quantity', 'lines.0.rate', 'lines.0.taxes.0.name', 'lines.0.taxes.0.rate']);
        $this->postJson('/api/documents', $this->payload(['lines' => [$line]]))->assertSee('The tax name field is required.');
        $this->postJson('/api/documents', $this->payload(['event_id' => $event->id]))->assertJsonValidationErrors('event_id');
        $this->postJson('/api/documents', $this->payload(['status' => 'Issued']))->assertJsonValidationErrors('status');
        $this->postJson('/api/documents', $this->payload(['issued_on' => '2027-02-01', 'due_on' => '2027-01-01']))->assertJsonValidationErrors('due_on');

        $empty = $this->postJson('/api/documents', $this->payload(['lines' => []]))->assertCreated()->json('data.id');
        $this->patchJson("/api/documents/{$empty}", ['status' => 'Issued'])->assertJsonValidationErrors('lines');
    }

    public function test_staff_cannot_delete_documents(): void
    {
        $id = $this->postJson('/api/documents', $this->payload())->json('data.id');

        $this->deleteJson('/api/documents', ['ids' => [$id]])->assertForbidden();
    }

    public function test_the_print_page_shows_the_document_and_marks_drafts(): void
    {
        $id = $this->postJson('/api/documents', $this->payload())->json('data.id');

        $this->get("/documents/{$id}/print")->assertOk()
            ->assertSee('Acme')->assertSee('330.550')->assertSee('Draft')->assertSee('Sample tax')->assertSee('company details are not set');

        auth()->logout();
        $this->get("/documents/{$id}/print")->assertRedirect(route('login'));
    }
}
