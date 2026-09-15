<?php

namespace Tests\Feature;

use App\Filament\Clusters\SmtpSettings\Pages\ManageSmtpConfiguration;
use App\Filament\Clusters\SmtpSettings\Pages\TestSmtp;
use App\Filament\Resources\EmailLogResource\Pages\ListEmailLogs;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class SmtpAdminAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_access_smtp_pages(): void
    {
        $this->get('/lg-admin/smtp-settings/configuration')
            ->assertRedirect('/lg-admin/login');

        $this->get('/lg-admin/smtp-settings/test-smtp')
            ->assertRedirect('/lg-admin/login');

        $this->get('/lg-admin/smtp-settings/email-logs')
            ->assertRedirect('/lg-admin/login');
    }

    public function test_admin_can_access_smtp_configuration_and_save(): void
    {
        $user = User::factory()->create(['role' => 'admin']);

        $this->actingAs($user)
            ->get('/lg-admin/smtp-settings/configuration')
            ->assertOk();

        Livewire::actingAs($user)
            ->test(ManageSmtpConfiguration::class)
            ->fillForm([
                'enabled' => true,
                'host' => 'smtp.gmail.com',
                'port' => 587,
                'encryption' => 'tls',
                'authentication' => 'login',
                'username' => 'user@gmail.com',
                'password' => 'app-password',
                'from_email' => 'from@example.com',
                'from_name' => 'LedgerGenie',
                'recipient_default' => 'admin@example.com',
            ])
            ->call('save')
            ->assertHasNoFormErrors()
            ->assertNotified();

        $this->assertDatabaseHas('smtp_settings', [
            'enabled' => 1,
            'host' => 'smtp.gmail.com',
            'from_email' => 'from@example.com',
        ]);
        $this->assertDatabaseHas('notification_recipient_settings', [
            'notification_key' => 'default',
            'email' => 'admin@example.com',
        ]);

        $this->assertDatabaseMissing('smtp_settings', [
            'password' => 'app-password',
        ]);
    }

    public function test_saved_password_is_available_in_the_form_for_admins(): void
    {
        $user = User::factory()->create(['role' => 'admin']);

        Livewire::actingAs($user)
            ->test(ManageSmtpConfiguration::class)
            ->fillForm([
                'enabled' => true,
                'host' => 'mx4.ibnhost.net',
                'port' => 2525,
                'encryption' => 'none',
                'authentication' => 'cram-md5',
                'username' => 'ibntech@mx4.ibnhost.net',
                'password' => 'must-remain-encrypted',
                'from_email' => 'noreply@example.com',
                'from_name' => 'LedgerGenie',
            ])
            ->call('save')
            ->assertHasNoFormErrors()
            ->assertSet('data.password', 'must-remain-encrypted');

        $this->assertDatabaseMissing('smtp_settings', [
            'password' => 'must-remain-encrypted',
        ]);
    }

    public function test_admin_can_open_test_smtp_and_email_logs(): void
    {
        $user = User::factory()->create(['role' => 'admin']);

        $this->actingAs($user)->get('/lg-admin/smtp-settings/test-smtp')->assertOk();
        $this->actingAs($user)->get('/lg-admin/smtp-settings/email-logs')->assertOk();

        Livewire::actingAs($user)
            ->test(TestSmtp::class)
            ->assertOk();

        Livewire::actingAs($user)
            ->test(ListEmailLogs::class)
            ->assertOk();
    }

    public function test_super_admin_can_access_smtp_settings(): void
    {
        $user = User::factory()->create(['role' => 'super_admin']);

        $this->actingAs($user)
            ->get('/lg-admin/smtp-settings/configuration')
            ->assertOk();
    }
}
