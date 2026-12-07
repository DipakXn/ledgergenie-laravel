<?php

namespace Tests\Feature;

use App\Filament\Resources\UrlRedirectResource\Pages\CreateUrlRedirect;
use App\Filament\Resources\UrlRedirectResource\Pages\ListUrlRedirects;
use App\Models\Page;
use App\Models\UrlRedirect;
use App\Models\User;
use App\Modules\Blog\Models\Article;
use App\Services\Redirects\UrlRedirectValidator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;
use Tests\TestCase;

class UrlRedirectAdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_author_cannot_open_the_redirect_manager(): void
    {
        $author = User::factory()->author()->create();

        $this->actingAs($author)->get('/lg-admin/url-redirects')->assertForbidden();

        Livewire::actingAs($author)
            ->test(ListUrlRedirects::class)
            ->assertForbidden();
    }

    public function test_admin_can_create_a_redirect_from_the_dashboard(): void
    {
        $admin = User::factory()->admin()->create();

        Livewire::actingAs($admin)
            ->test(ListUrlRedirects::class)
            ->assertSuccessful();

        $component = Livewire::actingAs($admin)->test(CreateUrlRedirect::class);
        $sourceKey = array_key_first($component->get('data.sources'));

        $component
            ->fillForm([
                'status_code' => 301,
                'is_active' => true,
                'destination_url' => '/thank-you/',
                "sources.{$sourceKey}.source_url" => '/thanks-you-for-cloud',
                "sources.{$sourceKey}.match_type" => 'exact',
                "sources.{$sourceKey}.ignore_case" => false,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $redirect = UrlRedirect::query()->with('sources')->first();

        $this->assertNotNull($redirect);
        $this->assertSame(301, $redirect->statusCode()?->value);
        $this->assertSame('/thank-you/', $redirect->destination_url);
        $this->assertSame('/thanks-you-for-cloud/', $redirect->sources->first()?->comparison_key);

        $this->get('/thanks-you-for-cloud/')
            ->assertStatus(301);
    }

    public function test_duplicate_sources_live_urls_and_unsafe_destinations_are_rejected(): void
    {
        $this->makeRedirect('/old-page/', '/first/');

        $this->assertInvalid([
            'status_code' => 301,
            'is_active' => true,
            'destination_url' => '/second/',
            'sources' => [[
                'source_url' => '/old-page',
                'match_type' => 'exact',
                'ignore_case' => false,
            ]],
        ], 'already exists');

        $this->assertInvalid([
            'status_code' => 301,
            'is_active' => true,
            'destination_url' => '/same/',
            'sources' => [[
                'source_url' => '/same/',
                'match_type' => 'exact',
                'ignore_case' => false,
            ]],
        ], 'matches a source');

        $this->makeRedirect('/a-page/', '/b-page/');
        $this->assertInvalid([
            'status_code' => 301,
            'is_active' => true,
            'destination_url' => '/a-page/',
            'sources' => [[
                'source_url' => '/b-page/',
                'match_type' => 'exact',
                'ignore_case' => false,
            ]],
        ], 'loop');

        $this->assertInvalid([
            'status_code' => 301,
            'is_active' => true,
            'destination_url' => 'javascript:alert(1)',
            'sources' => [[
                'source_url' => '/script-page/',
                'match_type' => 'exact',
                'ignore_case' => false,
            ]],
        ], 'http(s)');

        $this->assertInvalid([
            'status_code' => 301,
            'is_active' => true,
            'destination_url' => '/pricing/',
            'sources' => [[
                'source_url' => '/lg-admin/tools/',
                'match_type' => 'exact',
                'ignore_case' => false,
            ]],
        ], 'reserved');

        $this->assertInvalid([
            'status_code' => 301,
            'is_active' => true,
            'destination_url' => '/elsewhere/',
            'sources' => [[
                'source_url' => '/blogs/',
                'match_type' => 'exact',
                'ignore_case' => false,
            ]],
        ], 'already served');

        Page::create([
            'title' => 'Still Live',
            'slug' => 'still-live',
            'template' => 'home',
            'status' => 'published',
        ]);
        $this->assertInvalid([
            'status_code' => 301,
            'is_active' => true,
            'destination_url' => '/elsewhere/',
            'sources' => [[
                'source_url' => '/still-live/',
                'match_type' => 'exact',
                'ignore_case' => false,
            ]],
        ], 'published page');

        Article::factory()->published()->create([
            'title' => 'Live note',
            'slug' => 'live-note',
        ]);
        $this->assertInvalid([
            'status_code' => 301,
            'is_active' => true,
            'destination_url' => '/elsewhere/',
            'sources' => [[
                'source_url' => '/blog/live-note/',
                'match_type' => 'exact',
                'ignore_case' => false,
            ]],
        ], 'published article');
    }

    public function test_admin_form_rejects_a_duplicate_source(): void
    {
        $admin = User::factory()->admin()->create();
        $this->makeRedirect('/old-page/', '/first/');

        $component = Livewire::actingAs($admin)->test(CreateUrlRedirect::class);
        $sourceKey = array_key_first($component->get('data.sources'));

        $component
            ->fillForm([
                'status_code' => 301,
                'is_active' => true,
                'destination_url' => '/second/',
                "sources.{$sourceKey}.source_url" => '/old-page/',
                "sources.{$sourceKey}.match_type" => 'exact',
                "sources.{$sourceKey}.ignore_case" => false,
            ])
            ->call('create')
            ->assertHasFormErrors(["sources.{$sourceKey}.source_url"]);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function assertInvalid(array $data, string $message): void
    {
        try {
            app(UrlRedirectValidator::class)->validate($data);
            $this->fail('Expected the redirect to be rejected.');
        } catch (ValidationException $exception) {
            $this->assertStringContainsString($message, implode(' ', $exception->validator->errors()->all()));
        }
    }

    private function makeRedirect(string $source, string $destination): UrlRedirect
    {
        $redirect = UrlRedirect::query()->create([
            'destination_url' => $destination,
            'status_code' => 301,
            'is_active' => true,
        ]);

        $redirect->sources()->create([
            'source_url' => $source,
            'match_type' => 'exact',
            'ignore_case' => false,
        ]);

        return $redirect;
    }
}
