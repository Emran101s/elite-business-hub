<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\Client;
use App\Models\ClientActivity;
use App\Models\Contact;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DirectoryApiTest extends TestCase
{
    use RefreshDatabase;

    private function newUser(array $overrides = []): array
    {
        return [...['name' => 'New Person', 'email' => 'new@orbit.test', 'role' => 'staff', 'status' => 'Invited', 'password' => 'long-enough-secret'], ...$overrides];
    }

    public function test_the_api_requires_sign_in(): void
    {
        $this->getJson('/api/users')->assertUnauthorized();
        $this->postJson('/api/clients', ['name' => 'X', 'status' => 'Active'])->assertUnauthorized();
    }

    public function test_staff_can_view_users_but_not_change_them(): void
    {
        $other = User::factory()->create();
        $this->actingAs(User::factory()->create());

        $this->getJson('/api/users')->assertOk()->assertJsonMissingPath('data.0.password');
        $this->postJson('/api/users', $this->newUser())->assertForbidden();
        $this->patchJson("/api/users/{$other->id}", ['role' => 'admin'])->assertForbidden();
        $this->patchJson('/api/users', ['ids' => [$other->id], 'changes' => ['status' => 'Inactive']])->assertForbidden();
        $this->deleteJson('/api/users', ['ids' => [$other->id]])->assertForbidden();
        $this->assertSame('staff', $other->refresh()->role);
    }

    public function test_an_administrator_adds_and_edits_users_with_an_audit_trail(): void
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin);

        $this->postJson('/api/users', $this->newUser(['password' => 'short']))->assertJsonValidationErrors('password');
        $id = $this->postJson('/api/users', $this->newUser())->assertCreated()->json('data.id');

        $this->patchJson("/api/users/{$id}", ['team' => 'Operations'])->assertOk()->assertJsonPath('data.team', 'Operations');

        $log = AuditLog::where('auditable_type', User::class)->where('auditable_id', $id)->where('action', 'updated')->sole();
        $this->assertSame($admin->id, $log->user_id);
        $this->assertStringNotContainsString('password', AuditLog::all()->toJson());
    }

    public function test_the_last_administrator_cannot_be_removed_or_demoted(): void
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin);

        $this->patchJson("/api/users/{$admin->id}", ['role' => 'staff'])->assertJsonValidationErrors('role');
        $this->patchJson('/api/users', ['ids' => [$admin->id], 'changes' => ['status' => 'Inactive']])->assertJsonValidationErrors('role');
        $this->deleteJson('/api/users', ['ids' => [$admin->id]])->assertJsonValidationErrors('ids');

        $this->assertDatabaseHas('users', ['id' => $admin->id, 'role' => 'admin', 'status' => 'Active', 'deleted_at' => null]);
    }

    public function test_bulk_actions_touch_only_the_ids_sent_and_only_allowed_fields(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        [$first, $second] = [Client::create(['name' => 'One', 'status' => 'Prospect']), Client::create(['name' => 'Two', 'status' => 'Prospect'])];

        $this->patchJson('/api/clients', ['ids' => [$first->id], 'changes' => ['status' => 'Active']])->assertOk();
        $this->assertSame(['Active', 'Prospect'], [$first->refresh()->status, $second->refresh()->status]);

        $this->patchJson('/api/clients', ['ids' => [$first->id], 'changes' => ['name' => 'Renamed']])->assertUnprocessable();
        $this->patchJson('/api/clients', ['ids' => [$second->id, 999], 'changes' => ['status' => 'Active']])->assertUnprocessable();
        $this->assertSame('Prospect', $second->refresh()->status);

        $this->assertSame(1, ClientActivity::where('client_id', $first->id)->where('type', 'Status change')->count());
    }

    public function test_staff_manage_clients_but_cannot_delete_and_deletion_is_soft(): void
    {
        $this->actingAs(User::factory()->create());
        $id = $this->postJson('/api/clients', ['name' => 'Client', 'status' => 'Active'])->assertCreated()->json('data.id');
        $this->postJson('/api/activities', ['client_id' => $id, 'type' => 'Call', 'body' => 'Spoke.', 'author_id' => 999])->assertCreated();
        $this->deleteJson('/api/clients', ['ids' => [$id]])->assertForbidden();

        $this->actingAs(User::factory()->admin()->create());
        $this->deleteJson('/api/clients', ['ids' => [$id]])->assertOk();
        $this->assertSoftDeleted('clients', ['id' => $id]);
    }

    public function test_only_one_contact_is_primary(): void
    {
        $this->actingAs(User::factory()->create());
        $client = Client::create(['name' => 'Client', 'status' => 'Active']);

        $this->postJson('/api/contacts', ['client_id' => $client->id, 'name' => 'First', 'is_primary' => true])->assertCreated();
        $this->postJson('/api/contacts', ['client_id' => $client->id, 'name' => 'Second', 'is_primary' => true])->assertCreated();

        $this->assertSame(['Second'], Contact::where('is_primary', true)->pluck('name')->all());
        $this->getJson('/api/clients')->assertJsonPath('data.0.contact', 'Second');
    }

    public function test_inactive_accounts_cannot_sign_in_or_keep_a_session(): void
    {
        $user = User::factory()->create(['status' => 'Inactive']);

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->actingAs($user)->getJson('/api/clients')->assertUnauthorized();
        $this->assertGuest();
    }

    public function test_an_invited_account_becomes_active_on_first_sign_in(): void
    {
        $user = User::factory()->create(['status' => 'Invited']);

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertRedirect(route('dashboard'));

        $this->assertSame('Active', $user->refresh()->status);
    }

    public function test_a_layout_is_saved_for_the_signed_in_account_only(): void
    {
        [$user, $other] = User::factory()->count(2)->create();

        $this->actingAs($user)->putJson('/api/layout', ['layout' => '{"ratio":50}'])->assertOk();

        $this->assertSame(['ratio' => 50], $user->refresh()->layout);
        $this->assertNull($other->refresh()->layout);
        $this->putJson('/api/layout', ['layout' => 'not json'])->assertUnprocessable();
        $this->putJson('/api/layout', ['layout' => str_repeat('[', 101).str_repeat(']', 101)])->assertUnprocessable();
    }
}
