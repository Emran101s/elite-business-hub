<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Event;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OperationsApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create());
    }

    private function task(Event $event, array $overrides = []): array
    {
        return [...['event_id' => $event->id, 'title' => 'Task', 'status' => 'To do', 'priority' => 'Medium'], ...$overrides];
    }

    public function test_an_event_cannot_end_before_it_starts(): void
    {
        $event = ['name' => 'Gala', 'status' => 'Planned', 'starts_on' => '2027-03-10', 'ends_on' => '2027-03-09'];

        $this->postJson('/api/events', $event)->assertUnprocessable()
            ->assertJsonValidationErrors(['ends_on' => 'The end date field must be a date after or equal to start date.']);
        $this->postJson('/api/events', [...$event, 'ends_on' => '2027-03-10'])->assertCreated();
        $this->postJson('/api/events', [...$event, 'ends_on' => null, 'client_id' => 999])
            ->assertJsonValidationErrors(['client_id' => 'The selected client is invalid.']);
    }

    public function test_a_date_before_the_year_1000_is_rejected(): void
    {
        $this->postJson('/api/events', ['name' => 'Leap', 'status' => 'Planned', 'starts_on' => '0000-02-29'])
            ->assertUnprocessable()->assertJsonValidationErrors('starts_on');
    }

    public function test_a_created_event_returns_its_id_and_only_administrators_can_delete_it(): void
    {
        $id = $this->postJson('/api/events', ['name' => 'Gala', 'status' => 'Planned'])->assertCreated()
            ->assertJsonPath('data.name', 'Gala')->json('data.id');
        $this->postJson('/api/tasks', $this->task(Event::findOrFail($id)))->assertCreated();

        $this->deleteJson('/api/events', ['ids' => [$id]])->assertForbidden();

        $this->actingAs(User::factory()->admin()->create());
        $this->deleteJson('/api/events', ['ids' => [$id]])->assertOk();
        $this->assertSoftDeleted('events', ['id' => $id]);
        $this->getJson('/api/tasks')->assertOk()->assertJsonCount(0, 'data');
    }

    public function test_a_task_moves_between_columns_with_a_partial_update(): void
    {
        $event = Event::create(['name' => 'Event']);
        $id = $this->postJson('/api/tasks', $this->task($event, ['due_on' => '2027-01-10']))->assertCreated()->json('data.id');

        $this->patchJson("/api/tasks/{$id}", ['status' => 'Review'])->assertOk()
            ->assertJsonPath('data.status', 'Review')->assertJsonPath('data.due_on', '2027-01-10');
        $this->patchJson("/api/tasks/{$id}", ['status' => 'Someday'])->assertJsonValidationErrors('status');
        $this->patchJson("/api/tasks/{$id}", ['start_on' => '2027-02-01'])->assertJsonValidationErrors('due_on');
    }

    public function test_dependencies_cannot_cross_events_or_form_a_circle(): void
    {
        [$event, $other] = [Event::create(['name' => 'One']), Event::create(['name' => 'Two'])];
        $first = $this->postJson('/api/tasks', $this->task($event))->json('data.id');
        $second = $this->postJson('/api/tasks', $this->task($event, ['depends_on_id' => $first]))->assertCreated()->json('data.id');

        $this->patchJson("/api/tasks/{$first}", ['depends_on_id' => $second])->assertJsonValidationErrors('depends_on_id');
        $this->patchJson("/api/tasks/{$first}", ['depends_on_id' => $first])->assertJsonValidationErrors('depends_on_id');
        $this->postJson('/api/tasks', $this->task($other, ['depends_on_id' => $first]))->assertJsonValidationErrors('depends_on_id');
    }

    public function test_bulk_assignment_is_allowed_and_deleted_events_hide_their_records(): void
    {
        $event = Event::create(['name' => 'Event']);
        $owner = User::factory()->create();
        $id = $this->postJson('/api/tasks', $this->task($event))->json('data.id');

        $this->patchJson('/api/tasks', ['ids' => [$id], 'changes' => ['owner_id' => $owner->id, 'status' => 'Done']])->assertOk();
        $this->assertSame([$owner->id, 'Done'], [Task::find($id)->owner_id, Task::find($id)->status]);

        $event->delete();
        $this->getJson('/api/tasks')->assertOk()->assertJsonCount(0, 'data');
    }

    public function test_calendar_entries_validate_times(): void
    {
        $event = Event::create(['name' => 'Event']);
        $entry = ['event_id' => $event->id, 'title' => 'Load in', 'category' => 'Logistics', 'date' => '2027-03-01', 'starts_at' => '10:00'];

        $this->postJson('/api/calendar', [...$entry, 'ends_at' => '09:00'])->assertJsonValidationErrors('ends_at');
        $this->postJson('/api/calendar', [...$entry, 'ends_at' => '12:30'])->assertCreated();
    }

    public function test_opportunity_amounts_are_exact_in_fils(): void
    {
        $client = Client::create(['name' => 'Client']);
        $values = ['client_id' => $client->id, 'title' => 'Congress', 'stage' => 'Proposal', 'amount' => '1250.005', 'confidence' => 40];

        $id = $this->postJson('/api/opportunities', $values)->assertCreated()
            ->assertJsonPath('data.amount_fils', 1250005)->assertJsonPath('data.amount', '1250.005')->json('data.id');
        $this->patchJson("/api/opportunities/{$id}", ['stage' => 'Won'])->assertOk()->assertJsonPath('data.amount_fils', 1250005);
        $this->postJson('/api/opportunities', [...$values, 'amount' => '-5'])->assertJsonValidationErrors('amount');
        $this->postJson('/api/opportunities', [...$values, 'confidence' => 140])->assertJsonValidationErrors('confidence');
    }
}
