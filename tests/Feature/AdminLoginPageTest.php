<?php

namespace Tests\Feature;

use App\Filament\Auth\Pages\Login;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AdminLoginPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_renders_split_screen_and_form_fields(): void
    {
        $response = $this->get('/lg-admin/login');

        $response->assertOk();
        $response->assertSee('lg-login-page', false);
        $response->assertSee('Welcome to');
        $response->assertSee('Ledger');
        $response->assertSee('Genie.ai');
        $response->assertSee('Sign in to your account');
        $response->assertSee('Enter your credentials to access the dashboard');
        $response->assertSee('Remember me');
        $response->assertSee('Sign in');
        $response->assertSee('name="data.email"', false);
        $response->assertSee('name="data.password"', false);
        $response->assertSee('name="data.remember"', false);
    }

    public function test_invalid_credentials_are_rejected(): void
    {
        Livewire::test(Login::class)
            ->fillForm([
                'email' => 'nobody@example.com',
                'password' => 'wrong-password',
            ])
            ->call('authenticate')
            ->assertHasFormErrors(['email']);
    }

    public function test_valid_admin_can_authenticate(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@example.com',
            'password' => 'password',
            'role' => 'admin',
        ]);

        Livewire::test(Login::class)
            ->fillForm([
                'email' => $user->email,
                'password' => 'password',
            ])
            ->call('authenticate')
            ->assertHasNoFormErrors()
            ->assertRedirect();

        $this->assertAuthenticatedAs($user);
    }

    public function test_remember_me_field_is_accepted(): void
    {
        $user = User::factory()->create([
            'email' => 'remember@example.com',
            'password' => 'password',
            'role' => 'admin',
        ]);

        Livewire::test(Login::class)
            ->fillForm([
                'email' => $user->email,
                'password' => 'password',
                'remember' => true,
            ])
            ->call('authenticate')
            ->assertHasNoFormErrors()
            ->assertRedirect();

        $this->assertAuthenticatedAs($user);
    }
}
