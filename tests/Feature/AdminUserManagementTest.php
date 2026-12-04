<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Filament\Resources\UserResource\Pages\CreateUser;
use App\Filament\Resources\UserResource\Pages\EditUser;
use App\Mail\UserTemporaryPasswordMail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;
use Tests\TestCase;

class AdminUserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_from_users_index(): void
    {
        $this->get('/lg-admin/users')
            ->assertRedirect('/lg-admin/login');
    }

    public function test_super_admin_can_create_author_user_with_valid_password(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();

        Livewire::actingAs($superAdmin)
            ->test(CreateUser::class)
            ->fillForm([
                'name' => 'Content Author',
                'email' => 'author@example.com',
                'role' => UserRole::Author->value,
                'password' => 'Str0ngPass!12',
                'password_confirmation' => 'Str0ngPass!12',
                'is_active' => true,
            ], 'form')
            ->call('create')
            ->assertHasNoFormErrors();

        $user = User::query()->where('email', 'author@example.com')->first();

        $this->assertNotNull($user);
        $this->assertTrue(Hash::check('Str0ngPass!12', $user->password));
        $this->assertSame(UserRole::Author, $user->role);
    }

    public function test_admin_cannot_access_users_index_or_create_page(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get('/lg-admin/users')
            ->assertForbidden();

        Livewire::actingAs($admin)
            ->test(CreateUser::class)
            ->assertForbidden();
    }

    public function test_cannot_delete_last_super_admin(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();

        $this->assertFalse($superAdmin->can('delete', $superAdmin));
    }

    public function test_user_cannot_delete_themselves(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();
        User::factory()->superAdmin()->create();

        $this->assertFalse($superAdmin->can('delete', $superAdmin));
    }

    public function test_author_cannot_access_users_index(): void
    {
        $author = User::factory()->author()->create();

        $this->actingAs($author)
            ->get('/lg-admin/users')
            ->assertForbidden();
    }

    public function test_admin_cannot_edit_any_user_record(): void
    {
        $target = User::factory()->admin()->create();
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get('/lg-admin/users/'.$target->getKey().'/edit')
            ->assertForbidden();
    }

    public function test_edit_user_page_renders_account_and_password_sections(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();
        $target = User::factory()->author()->create();

        Livewire::actingAs($superAdmin)
            ->test(EditUser::class, ['record' => $target->getRouteKey()])
            ->assertSuccessful()
            ->assertSee('Edit User')
            ->assertSee('Account')
            ->assertSee('Password')
            ->assertSee('Save changes')
            ->assertSee('Email password reset');
    }

    public function test_super_admin_cannot_change_their_own_role_on_save(): void
    {
        User::factory()->superAdmin()->create();
        $superAdmin = User::factory()->superAdmin()->create();

        Livewire::actingAs($superAdmin)
            ->test(EditUser::class, ['record' => $superAdmin->getRouteKey()])
            ->fillForm([
                'role' => UserRole::Admin->value,
            ], 'form')
            ->call('save')
            ->assertHasNoFormErrors();

        $superAdmin->refresh();

        $this->assertSame(UserRole::SuperAdmin, $superAdmin->role);
    }

    public function test_super_admin_cannot_deactivate_themselves(): void
    {
        User::factory()->superAdmin()->create();
        $superAdmin = User::factory()->superAdmin()->create();

        Livewire::actingAs($superAdmin)
            ->test(EditUser::class, ['record' => $superAdmin->getRouteKey()])
            ->fillForm([
                'is_active' => false,
            ], 'form')
            ->call('save')
            ->assertHasNoFormErrors();

        $superAdmin->refresh();

        $this->assertTrue($superAdmin->isActive());
    }

    public function test_sole_active_super_admin_cannot_be_demoted_via_save(): void
    {
        $soleActive = User::factory()->superAdmin()->create();

        Livewire::actingAs($soleActive)
            ->test(EditUser::class, ['record' => $soleActive->getRouteKey()])
            ->fillForm([
                'role' => UserRole::Admin->value,
            ], 'form')
            ->call('save')
            ->assertHasNoFormErrors();

        $soleActive->refresh();

        $this->assertSame(UserRole::SuperAdmin, $soleActive->role);
    }

    public function test_email_password_reset_sends_mail_and_updates_password(): void
    {
        Mail::fake();

        $actor = User::factory()->superAdmin()->create();
        $target = User::factory()->author()->create([
            'email' => 'author-reset@example.com',
            'password' => 'OldPassw0rd!12',
        ]);
        $previousHash = $target->password;

        Livewire::actingAs($actor)
            ->test(EditUser::class, ['record' => $target->getRouteKey()])
            ->callAction('emailPasswordReset')
            ->assertNotified();

        Mail::assertSent(UserTemporaryPasswordMail::class, function (UserTemporaryPasswordMail $mail) use ($target): bool {
            return $mail->hasTo($target->email);
        });

        $target->refresh();

        $this->assertNotSame($previousHash, $target->password);
    }
}