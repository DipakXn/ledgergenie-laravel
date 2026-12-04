<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Filament\Resources\UserResource\Pages\CreateUser;
use App\Filament\Resources\UserResource\Pages\EditUser;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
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
                'password' => 'Str0ngPass!',
                'password_confirmation' => 'Str0ngPass!',
                'is_active' => true,
            ], 'form')
            ->call('create')
            ->assertHasNoFormErrors();

        $user = User::query()->where('email', 'author@example.com')->first();

        $this->assertNotNull($user);
        $this->assertTrue(Hash::check('Str0ngPass!', $user->password));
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
}