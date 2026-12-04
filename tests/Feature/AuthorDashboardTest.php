<?php

namespace Tests\Feature;

use App\Filament\Pages\Dashboard;
use App\Models\User;
use App\Modules\Blog\Models\Article;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Livewire\Livewire;
use Tests\TestCase;

class AuthorDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_author_dashboard_shows_cms_sections_and_quick_actions(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-04 09:00:00'));

        $author = User::factory()->author()->create(['name' => 'IBN Author']);

        Livewire::actingAs($author)
            ->test(Dashboard::class)
            ->assertSuccessful()
            ->assertSee('Good morning, IBN!', false)
            ->assertSee('Publishing performance')
            ->assertSee('Recent activity')
            ->assertSee('Quick actions')
            ->assertSee('New blog post')
            ->assertDontSee('Contact Leads');
    }

    public function test_admin_dashboard_shows_publishing_and_quick_actions(): void
    {
        $admin = User::factory()->admin()->create(['name' => 'Ledger Admin']);

        Livewire::actingAs($admin)
            ->test(Dashboard::class)
            ->assertSuccessful()
            ->assertSee('Publishing performance')
            ->assertSee('Recent activity')
            ->assertSee('Contact Leads')
            ->assertSee('Quick actions')
            ->assertSee('New blog post')
            ->assertSee('New page');
    }

    public function test_recent_activity_lists_latest_article(): void
    {
        $author = User::factory()->author()->create();

        Article::factory()->published()->create([
            'title' => 'What Are SOC Services?',
        ]);

        Livewire::actingAs($author)
            ->test(Dashboard::class)
            ->assertSee('What Are SOC Services?')
            ->assertSee('Recent activity');
    }
}