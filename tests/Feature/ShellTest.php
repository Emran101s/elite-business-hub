<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShellTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_guests_are_sent_to_sign_in(): void
    {
        $this->get('/')->assertRedirect(route('login'));
        $this->get('/login')->assertOk()->assertSee('Sign in to the control room');
    }

    public function test_there_is_no_public_registration(): void
    {
        $this->get('/register')->assertNotFound();
    }

    public function test_a_user_can_sign_in_and_out(): void
    {
        $user = User::factory()->create();

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);

        $this->post('/logout')->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_a_wrong_password_is_rejected(): void
    {
        $user = User::factory()->create();

        $this->from('/login')->post('/login', ['email' => $user->email, 'password' => 'wrong'])
            ->assertRedirect('/login')
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_repeated_failures_are_throttled_even_with_the_right_password(): void
    {
        $user = User::factory()->create();

        foreach (range(1, 5) as $attempt) {
            $this->post('/login', ['email' => $user->email, 'password' => 'wrong']);
        }

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_the_shell_renders_every_module_and_widget_with_empty_states(): void
    {
        $response = $this->actingAs(User::factory()->create())->get('/')->assertOk();

        foreach (config('orbit.modules') as $module) {
            $response->assertSee($module['label']);
        }

        foreach (config('orbit.widgets') as $name) {
            $response->assertSee($name);
        }

        $response->assertSee('LANDSCAPE CONTROL ROOM')
            ->assertDontSee('PREMIUM / V4')
            ->assertSee('No event selected')
            ->assertSee('No active event');
    }

    public function test_delete_controls_are_only_offered_to_administrators(): void
    {
        $controls = ['Delete event', 'Delete drafts', 'Delete selected tasks?'];

        $staff = $this->actingAs(User::factory()->create())->get('/')->assertOk();
        $staff->assertDontSee($controls[0])->assertDontSee('askDelete()', false);

        $admin = $this->actingAs(User::factory()->admin()->create())->get('/')->assertOk();
        foreach ($controls as $control) {
            $admin->assertSee($control);
        }
    }

    public function test_seeding_adds_no_data(): void
    {
        $this->seed();

        $this->assertDatabaseCount('users', 0);
    }
}
