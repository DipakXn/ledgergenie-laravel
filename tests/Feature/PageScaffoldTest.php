<?php

namespace Tests\Feature;

use App\Filament\Resources\PageResource\Pages\CreatePage;
use App\Filament\Resources\PageResource\Pages\EditPage;
use App\Filament\Resources\PageResource\Pages\ListPages;
use App\Models\Page;
use App\Models\User;
use App\Services\Cms\Scaffold\PageAssetScaffolder;
use Filament\Notifications\Notification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\View;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;
use Tests\TestCase;

class PageScaffoldTest extends TestCase
{
    use RefreshDatabase;

    private string $root;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->root = sys_get_temp_dir().DIRECTORY_SEPARATOR.'lg-page-scaffold-'.uniqid();
        mkdir($this->root.'/resources/views/pages', 0777, true);
        mkdir($this->root.'/resources/css/pages', 0777, true);

        config([
            'cms.scaffold.pages.views' => $this->root.'/resources/views/pages',
            'cms.scaffold.pages.css' => $this->root.'/resources/css/pages',
            'cms.scaffold.require_built_assets' => false,
        ]);

        View::addLocation($this->root.'/resources/views');

        $this->admin = User::factory()->admin()->create();
    }

    protected function tearDown(): void
    {
        $this->deleteTree($this->root);

        parent::tearDown();
    }

    public function test_creating_a_page_writes_blade_and_css_from_the_final_slug(): void
    {
        Livewire::actingAs($this->admin)
            ->test(CreatePage::class)
            ->fillForm([
                'title' => 'About Us',
                'slug' => 'about-us',
                'status' => 'draft',
            ], 'form')
            ->call('create')
            ->assertHasNoFormErrors();

        $page = Page::query()->where('slug', 'about-us')->first();

        $this->assertNotNull($page);
        $this->assertSame('about-us', $page->template);
        $this->assertFileExists($this->bladeFile('about-us'));
        $this->assertFileExists($this->cssFile('about-us'));
        $this->assertStringContainsString('$page->title', file_get_contents($this->bladeFile('about-us')));
        $this->assertStringNotContainsString('featured_image', file_get_contents($this->bladeFile('about-us')));
        Notification::assertNotified('Page created');
    }

    public function test_existing_files_are_not_overwritten(): void
    {
        file_put_contents($this->bladeFile('about-us'), 'ORIGINAL BLADE');
        file_put_contents($this->cssFile('about-us'), 'ORIGINAL CSS');

        Livewire::actingAs($this->admin)
            ->test(CreatePage::class)
            ->fillForm([
                'title' => 'About Us',
                'slug' => 'about-us',
                'status' => 'draft',
            ], 'form')
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertSame('ORIGINAL BLADE', file_get_contents($this->bladeFile('about-us')));
        $this->assertSame('ORIGINAL CSS', file_get_contents($this->cssFile('about-us')));
    }

    public function test_updates_slug_changes_and_deletion_do_not_touch_files(): void
    {
        $page = $this->makeScaffoldedPage();
        $blade = file_get_contents($this->bladeFile('about-us'));
        $css = file_get_contents($this->cssFile('about-us'));

        $page->meta_title = 'Updated title';
        $page->save();

        $page->slug = 'renamed-page';
        $page->slug_is_locked = true;
        $page->save();

        $page->refresh();
        $this->assertSame('renamed-page', $page->slug);
        $this->assertSame('about-us', $page->template);
        $this->assertSame($blade, file_get_contents($this->bladeFile('about-us')));
        $this->assertSame($css, file_get_contents($this->cssFile('about-us')));
        $this->assertFileDoesNotExist($this->bladeFile('renamed-page'));
        $this->assertFileDoesNotExist($this->cssFile('renamed-page'));

        $page->delete();

        $this->assertFileExists($this->bladeFile('about-us'));
        $this->assertFileExists($this->cssFile('about-us'));
        $this->assertFalse(in_array('Illuminate\Database\Eloquent\SoftDeletes', class_uses_recursive(Page::class), true));
    }

    public function test_invalid_and_reserved_slugs_are_rejected(): void
    {
        $this->expectException(ValidationException::class);
        Page::query()->create([
            'title' => 'Unsafe',
            'slug' => '../secret',
            'slug_is_locked' => true,
            'status' => 'draft',
        ]);
    }

    public function test_reserved_template_slug_is_rejected_for_a_new_page(): void
    {
        $this->expectException(ValidationException::class);

        Page::query()->create([
            'title' => 'Contact Copy',
            'slug' => 'contact',
            'slug_is_locked' => true,
            'status' => 'draft',
        ]);
    }

    public function test_existing_marketing_page_can_be_saved_and_published_without_page_css(): void
    {
        $page = Page::query()->create([
            'title' => 'Home',
            'slug' => '/',
            'slug_is_locked' => true,
            'template' => 'home',
            'status' => 'published',
        ]);

        $page->meta_title = 'Still the homepage';
        $page->save();

        $this->assertSame('home', $page->fresh()->template);
        $this->assertFileDoesNotExist($this->cssFile('home'));
        $this->assertFileDoesNotExist(resource_path('css/pages/home.css'));
    }

    public function test_scaffolded_page_cannot_be_published_without_blade_or_css_or_a_build(): void
    {
        $page = Page::query()->create([
            'title' => 'About Us',
            'slug' => 'about-us',
            'slug_is_locked' => true,
            'template' => 'about-us',
            'status' => 'draft',
        ]);

        $this->expectPublishFailure($page, 'Blade file');

        file_put_contents($this->bladeFile('about-us'), '@extends("layouts.app")');
        $page->refresh();
        $this->expectPublishFailure($page, 'CSS file');

        file_put_contents($this->cssFile('about-us'), '/* about-us */');
        config([
            'cms.scaffold.require_built_assets' => true,
            'cms.scaffold.manifest' => $this->root.'/manifest.json',
        ]);
        file_put_contents($this->root.'/manifest.json', '{}');
        $page->refresh();
        $this->expectPublishFailure($page, 'npm run build');

        file_put_contents($this->root.'/manifest.json', json_encode([
            'resources/css/pages/about-us.css' => ['file' => 'assets/about-us.css', 'src' => 'resources/css/pages/about-us.css'],
        ]));
        $page->refresh();
        $page->status = 'published';
        $page->save();

        $this->assertTrue($page->fresh()->isPublished());
    }

    public function test_a_file_generation_failure_leaves_no_page_and_no_partial_file(): void
    {
        file_put_contents($this->root.'/blocker', 'x');
        config(['cms.scaffold.pages.css' => $this->root.'/blocker/css']);

        Livewire::actingAs($this->admin)
            ->test(CreatePage::class)
            ->fillForm([
                'title' => 'About Us',
                'slug' => 'about-us',
                'status' => 'draft',
            ], 'form')
            ->call('create')
            ->assertHasFormErrors(['title']);

        $this->assertNull(Page::query()->where('slug', 'about-us')->first());
        $this->assertFileDoesNotExist($this->bladeFile('about-us'));
    }

    public function test_admin_shows_file_availability_and_disables_view_when_blade_is_missing(): void
    {
        $home = Page::query()->create([
            'title' => 'Home',
            'slug' => '/',
            'slug_is_locked' => true,
            'template' => 'home',
            'status' => 'published',
        ]);

        Livewire::actingAs($this->admin)
            ->test(ListPages::class)
            ->assertSee('Available')
            ->assertSee('Missing');

        Livewire::actingAs($this->admin)
            ->test(EditPage::class, ['record' => $home->getRouteKey()])
            ->assertSee('Available')
            ->assertSee('Missing')
            ->assertSee('global stylesheet')
            ->assertSee('SEO, social sharing, and listings')
            ->assertActionEnabled('viewOnSite');

        $page = $this->makeScaffoldedPage('site-check');
        $page->status = 'published';
        $page->save();
        $blade = app(PageAssetScaffolder::class)->bladePath('site-check');
        $this->assertTrue(unlink($blade));
        view()->getFinder()->flush();
        $this->assertFileDoesNotExist($blade);
        $this->assertNull(\App\Support\PageTemplates::resolveView($page->fresh()));

        Livewire::actingAs($this->admin)
            ->test(EditPage::class, ['record' => $page->getRouteKey()])
            ->assertSee('The Blade file is missing')
            ->assertActionDisabled('viewOnSite');
    }

    public function test_create_form_explains_the_template_key(): void
    {
        Livewire::actingAs($this->admin)
            ->test(CreatePage::class)
            ->assertSee('Set from the slug when you save')
            ->assertSee('SEO, social sharing, and listings')
            ->assertDontSee('config/page-templates.php');
    }

    private function makeScaffoldedPage(string $key = 'about-us'): Page
    {
        $page = Page::query()->create([
            'title' => 'About Us',
            'slug' => $key,
            'slug_is_locked' => true,
            'status' => 'draft',
        ]);

        app(PageAssetScaffolder::class)->scaffold($key);
        $page->template = $key;
        $page->save();

        return $page->fresh();
    }

    private function expectPublishFailure(Page $page, string $message): void
    {
        try {
            $page->status = 'published';
            $page->save();
            $this->fail('Publishing should have been rejected.');
        } catch (ValidationException $exception) {
            $messages = collect($exception->errors())->flatten()->implode(' ');
            $this->assertStringContainsString($message, $messages);
            $page->status = 'draft';
            $page->published_at = null;
            $page->syncOriginal();
        }
    }

    private function bladeFile(string $key): string
    {
        return $this->root.'/resources/views/pages/'.$key.'.blade.php';
    }

    private function cssFile(string $key): string
    {
        return $this->root.'/resources/css/pages/'.$key.'.css';
    }

    private function deleteTree(string $path): void
    {
        if (! is_dir($path)) {
            return;
        }

        $items = scandir($path);
        if ($items === false) {
            return;
        }

        foreach ($items as $item) {
            if ($item === '.' || $item === '..') {
                continue;
            }

            $child = $path.DIRECTORY_SEPARATOR.$item;
            is_dir($child) ? $this->deleteTree($child) : @unlink($child);
        }

        @rmdir($path);
    }
}
