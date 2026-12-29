<?php

namespace Tests\Feature;

use App\Filament\Pages\LogViewer;
use App\Filament\Pages\ManageMaintenanceMode;
use App\Filament\Pages\ManageWebsiteSettings;
use App\Filament\Pages\WebsiteHealth;
use App\Filament\Pages\MediaLibrary;
use App\Filament\Resources\ArticleResource\Pages\ListArticles;
use App\Filament\Resources\CategoryResource\Pages\ListCategories;
use App\Filament\Resources\ContactLeadResource\Pages\ListContactLeads;
use App\Filament\Resources\PageResource\Pages\ListPages;
use App\Filament\Resources\TagResource\Pages\ListTags;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AdminRoleAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_author_can_access_allowed_cms_modules(): void
    {
        $author = User::factory()->author()->create();

        Livewire::actingAs($author)->test(ListArticles::class)->assertSuccessful();
        Livewire::actingAs($author)->test(ListCategories::class)->assertSuccessful();
        Livewire::actingAs($author)->test(ListTags::class)->assertSuccessful();
        Livewire::actingAs($author)->test(MediaLibrary::class)->assertSuccessful();
    }

    public function test_author_is_denied_crm_and_admin_modules(): void
    {
        $author = User::factory()->author()->create();

        $this->actingAs($author)->get('/lg-admin/contact-leads')->assertForbidden();
        $this->actingAs($author)->get('/lg-admin/pages')->assertForbidden();
        $this->actingAs($author)->get('/lg-admin/users')->assertForbidden();

        Livewire::actingAs($author)
            ->test(ListContactLeads::class)
            ->assertForbidden();

        Livewire::actingAs($author)
            ->test(ListPages::class)
            ->assertForbidden();

        Livewire::actingAs($author)
            ->test(ManageWebsiteSettings::class)
            ->assertForbidden();

        Livewire::actingAs($author)
            ->test(LogViewer::class)
            ->assertForbidden();

        Livewire::actingAs($author)
            ->test(ManageMaintenanceMode::class)
            ->assertForbidden();

        Livewire::actingAs($author)
            ->test(WebsiteHealth::class)
            ->assertForbidden();
    }

    public function test_admin_can_access_crm_and_cms_pages_but_not_system_logs(): void
    {
        $admin = User::factory()->admin()->create();

        Livewire::actingAs($admin)->test(ListContactLeads::class)->assertSuccessful();
        Livewire::actingAs($admin)->test(ListPages::class)->assertSuccessful();

        $this->actingAs($admin)->get('/lg-admin/users')->assertForbidden();

        $this->actingAs($admin)->get('/lg-admin/log-viewer')->assertForbidden();
        Livewire::actingAs($admin)->test(LogViewer::class)->assertForbidden();
    }

    public function test_inactive_user_cannot_access_panel_routes(): void
    {
        $user = User::factory()->admin()->inactive()->create();

        $this->actingAs($user)
            ->get('/lg-admin/contact-leads')
            ->assertForbidden();
    }
}