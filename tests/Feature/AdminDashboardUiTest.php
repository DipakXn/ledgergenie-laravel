<?php

namespace Tests\Feature;

use App\Filament\Pages\Dashboard;
use App\Filament\Pages\ManageWebsiteSettings;
use App\Filament\Resources\SignInRequestResource\Pages\ListSignInRequests;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AdminDashboardUiTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_renders_greeting_and_widgets(): void
    {
        $user = User::factory()->create([
            'name' => 'Ledger Admin',
            'role' => 'admin',
        ]);

        $this->actingAs($user)
            ->get('/lg-admin')
            ->assertOk()
            ->assertSee('Welcome back, Ledger Admin', false);

        Livewire::actingAs($user)
            ->test(Dashboard::class)
            ->assertSuccessful()
            ->assertSee('Welcome back, Ledger Admin')
            ->assertSee('Contact Leads')
            ->assertSee('Recent Sign In Requests');
    }

    public function test_sign_in_requests_list_renders_header_stats(): void
    {
        $user = User::factory()->create(['role' => 'admin']);

        Livewire::actingAs($user)
            ->test(ListSignInRequests::class)
            ->assertSuccessful()
            ->assertSee('Unread')
            ->assertSee('This month');
    }

    public function test_website_settings_exposes_header_save_action(): void
    {
        $user = User::factory()->create(['role' => 'super_admin']);

        Livewire::actingAs($user)
            ->test(ManageWebsiteSettings::class)
            ->assertSuccessful()
            ->assertSee('Save Changes')
            ->assertSee('General & Branding');
    }
}
