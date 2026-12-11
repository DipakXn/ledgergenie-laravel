<?php

namespace Tests\Feature;

use App\Filament\Pages\ManageWebsiteSettings;
use App\Filament\Resources\ArticleResource\Pages\EditArticle;
use App\Filament\Resources\PageResource\Pages\CreatePage;
use App\Livewire\MediaLibraryBrowser;
use App\Models\Page;
use App\Models\User;
use App\Models\WebsiteSetting;
use App\Modules\Blog\Models\Article;
use App\Modules\CaseStudies\Models\CaseStudy;
use App\Modules\Media\Models\MediaAsset;
use App\Modules\Media\Services\MediaCatalog;
use App\Modules\Media\Support\MediaUploadValidator;
use App\Support\Content\ContentBlocks;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\TestCase;

class MediaLibraryTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake(ContentBlocks::diskName());
        $this->admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($this->admin);
    }

    public function test_upload_stores_image_metadata_and_preview(): void
    {
        $asset = app(MediaCatalog::class)->store($this->image('hero.png'), null, $this->admin->id);

        $this->assertSame($this->admin->id, $asset->uploaded_by);
        $this->assertSame('image/png', $asset->mime_type);
        $this->assertGreaterThan(0, $asset->size);
        $this->assertNotNull($asset->width);
        $this->assertNotNull($asset->height);
        $this->assertNotNull($asset->previewUrl());
        $this->assertSame('hero.png', $asset->file_name);
        $this->assertStringEndsWith('media-library/library/hero.png', str_replace('\\', '/', $asset->path));
        $this->assertDoesNotMatchRegularExpression('#media-library/library/\d+/#', str_replace('\\', '/', $asset->path));
        Storage::disk($asset->disk)->assertExists($asset->path);
        $this->assertStringContainsString('hero.png', $asset->publicUrl());
    }

    public function test_duplicate_filenames_in_the_same_folder_get_a_numeric_suffix(): void
    {
        $catalog = app(MediaCatalog::class);

        $first = $catalog->store($this->image('hero.png'), null, $this->admin->id);
        $second = $catalog->store($this->image('hero.png'), null, $this->admin->id);

        $this->assertSame('hero.png', $first->file_name);
        $this->assertSame('hero-2.png', $second->file_name);
        $this->assertStringEndsWith('hero-2.png', str_replace('\\', '/', $second->path));
    }

    public function test_upload_accepts_pdf_and_rejects_invalid_files(): void
    {
        $pdf = app(MediaCatalog::class)->store(
            UploadedFile::fake()->create('guide.pdf', 20, 'application/pdf'),
            null,
            $this->admin->id,
        );

        $this->assertSame('application/pdf', $pdf->mime_type);
        $this->assertNull($pdf->previewUrl());
        $this->assertNull($pdf->width);

        $this->expectException(ValidationException::class);
        app(MediaCatalog::class)->store(
            UploadedFile::fake()->create('notes.txt', 1, 'text/plain'),
            null,
            $this->admin->id,
        );
    }

    public function test_oversized_image_is_rejected(): void
    {
        $this->expectException(ValidationException::class);

        MediaUploadValidator::validate(UploadedFile::fake()->image('big.png')->size(4097));
    }

    public function test_guest_cannot_upload_or_open_the_library(): void
    {
        auth()->logout();

        $this->get('/lg-admin/media-library/')->assertRedirect();

        $this->expectException(HttpException::class);
        app(MediaCatalog::class)->store($this->image('hero.png'), null, null);
    }

    public function test_content_builder_path_without_catalog_row_can_be_replaced_at_path(): void
    {
        $disk = ContentBlocks::diskName();
        $path = ContentBlocks::DIRECTORY.'/inline-replace.png';
        Storage::disk($disk)->put($path, 'original');

        $asset = app(MediaCatalog::class)->replaceAtPath($disk, $path, $this->image('inline-replace.png'));

        $this->assertSame($path, $asset->path);
        Storage::disk($disk)->assertExists($path);
        $this->assertDatabaseHas('media_assets', ['id' => $asset->id, 'path' => $path]);
    }

    public function test_usage_links_list_every_case_study_sharing_a_library_featured_image(): void
    {
        $catalog = app(MediaCatalog::class);
        $asset = $catalog->store($this->image('shared-case-study.png'), null, $this->admin->id);
        $first = CaseStudy::factory()->create(['title' => 'Case Study Two']);
        $second = CaseStudy::factory()->create(['title' => 'Case Study Four']);

        $catalog->copyOnto($first, 'featured_image', $asset->id);
        $catalog->copyOnto($second, 'featured_image', $asset->id);

        $links = $catalog->usageLinks($asset->fresh());
        $labels = array_column($links, 'label');

        $this->assertContains('Case study: Case Study Two', $labels);
        $this->assertContains('Case study: Case Study Four', $labels);
        $this->assertCount(2, $links);
    }

    public function test_choose_from_library_keeps_the_original_and_featured_url(): void
    {
        $catalog = app(MediaCatalog::class);
        $original = $catalog->store($this->image('hero.png'), null, $this->admin->id);
        $article = Article::factory()->create();

        $catalog->copyOnto($article, 'featured_image', $original->id);

        Storage::disk($original->disk)->assertExists($original->path);
        $article->refresh();
        $featured = $article->getFeaturedImageUrl();
        $this->assertNotNull($featured);
        $this->assertStringContainsString('blogs/', $featured);
        $this->assertStringContainsString('media-library/', $original->fresh()->publicUrl());
        $this->assertNotSame($original->fresh()->path, $article->getFirstMedia('featured_image')->getPathRelativeToRoot());
        $this->assertSame(1, MediaAsset::query()->count());
        $this->assertTrue($original->fresh()->usages()->where('context', 'featured_image')->exists());
        $this->assertNull(MediaAsset::query()->where('spatie_media_id', $article->getFirstMedia('featured_image')->id)->first());
    }

    public function test_content_block_can_reuse_a_library_path(): void
    {
        $asset = app(MediaCatalog::class)->store($this->image('inline.png'), null, $this->admin->id);
        $article = Article::factory()->create([
            'content' => [
                ['type' => 'image', 'data' => ['image' => $asset->path, 'alt' => 'Inline', 'caption' => '']],
            ],
        ]);

        $this->assertNotNull(ContentBlocks::fileUrl($asset->path));
        $this->assertContains($asset->path, ContentBlocks::filePaths($article->fresh()->content));
        Storage::disk($asset->disk)->assertExists($asset->path);
        $this->assertTrue($asset->fresh()->usages()->where('context', 'content.image')->exists());
    }

    public function test_replace_keeps_the_public_url_for_a_published_article(): void
    {
        $catalog = app(MediaCatalog::class);
        $original = $catalog->store($this->image('hero.png'), null, $this->admin->id);
        $article = Article::factory()->published()->create();
        $catalog->copyOnto($article, 'featured_image', $original->id);
        $article->refresh();

        $media = $article->getFirstMedia('featured_image');
        $url = $article->getFeaturedImageUrl();
        $path = ltrim(str_replace('\\', '/', $media->getPathRelativeToRoot()), '/');

        $catalog->replaceAttachedMedia($media, $this->image('hero.png'));

        $this->assertSame($path, ltrim(str_replace('\\', '/', $media->fresh()->getPathRelativeToRoot()), '/'));
        $this->assertSame($url, $article->fresh()->getFeaturedImageUrl());
        Storage::disk($media->disk)->assertExists($path);
    }

    public function test_replace_with_a_different_extension_is_rejected(): void
    {
        $asset = app(MediaCatalog::class)->store($this->image('hero.png'), null, $this->admin->id);

        $this->expectException(ValidationException::class);
        app(MediaCatalog::class)->replace($asset, UploadedFile::fake()->image('hero.jpg'));
    }

    public function test_published_article_and_page_files_cannot_be_deleted(): void
    {
        $catalog = app(MediaCatalog::class);
        $article = Article::factory()->published()->create();
        $asset = $catalog->store($this->image('hero.png'), null, $this->admin->id);
        $article->update([
            'content' => [
                ['type' => 'image', 'data' => ['image' => $asset->path, 'alt' => 'Hero', 'caption' => '']],
            ],
        ]);

        try {
            $catalog->delete($asset->fresh());
            $this->fail('Published content should block deletion.');
        } catch (ValidationException $exception) {
            $this->assertNotEmpty($exception->errors());
        }

        Storage::disk($asset->disk)->assertExists($asset->path);
        $this->assertContains($asset->path, ContentBlocks::filePaths($article->fresh()->content));

        $page = Page::query()->create([
            'title' => 'Library Page',
            'slug' => 'library-page',
            'status' => 'published',
            'published_at' => now()->subDay(),
        ]);
        $catalog->copyOnto($page, 'featured_image', $asset->id);
        $pageMedia = $page->fresh()->getFirstMedia('featured_image');

        try {
            $catalog->delete($asset->fresh());
            $this->fail('A published page should block deletion.');
        } catch (ValidationException) {
            $this->assertTrue(true);
        }

        Storage::disk($asset->disk)->assertExists($pageMedia->getPathRelativeToRoot());
    }

    public function test_unused_file_can_be_deleted(): void
    {
        $catalog = app(MediaCatalog::class);
        $asset = $catalog->store($this->image('spare.png'), null, $this->admin->id);
        $path = $asset->path;

        $catalog->delete($asset);

        Storage::disk(ContentBlocks::diskName())->assertMissing($path);
        $this->assertDatabaseMissing('media_assets', ['id' => $asset->id]);
    }

    public function test_orphan_detection_finds_a_missing_model_and_an_unreferenced_content_block(): void
    {
        $catalog = app(MediaCatalog::class);
        $article = Article::factory()->create();
        $media = $article->addMedia($this->image('hero.png'))
            ->usingFileName('hero.png')
            ->toMediaCollection('featured_image');
        $media->update(['model_id' => 999999]);

        $orphanAsset = MediaAsset::query()->where('spatie_media_id', $media->id)->firstOrFail();
        $this->assertTrue($catalog->isOrphan($orphanAsset));

        Storage::disk(ContentBlocks::diskName())->put('content-blocks/lonely.png', 'png');
        $this->assertContains('content-blocks/lonely.png', $catalog->orphanDiskPaths());

        Article::factory()->create([
            'content' => [
                ['type' => 'image', 'data' => ['image' => 'content-blocks/lonely.png', 'alt' => 'Lonely', 'caption' => '']],
            ],
        ]);

        $this->assertNotContains('content-blocks/lonely.png', $catalog->orphanDiskPaths());
    }

    public function test_index_command_is_idempotent_and_direct_uploads_keep_their_url(): void
    {
        $article = Article::factory()->create();
        $media = $article->addMedia($this->image('direct.png'))
            ->usingFileName('direct.png')
            ->toMediaCollection('featured_image');

        $url = $article->fresh()->getFeaturedImageUrl();
        $this->assertNotNull($url);
        $this->assertStringContainsString('direct.png', $url);
        $this->assertDatabaseHas('media_assets', ['spatie_media_id' => $media->id]);

        MediaAsset::query()->delete();
        $this->artisan('media:index-library')->assertSuccessful();
        $this->assertDatabaseHas('media_assets', [
            'spatie_media_id' => $media->id,
            'path' => $media->fresh()->getPathRelativeToRoot(),
        ]);
        $this->assertSame($url, $article->fresh()->getFeaturedImageUrl());
    }

    public function test_new_uploads_can_be_organized_in_a_folder(): void
    {
        $catalog = app(MediaCatalog::class);
        $folder = $catalog->createFolder('Campaigns');
        $asset = $catalog->store($this->image('banner.png'), $folder->id, $this->admin->id);

        $this->assertStringContainsString('media-library/campaigns/', $asset->path);
        $this->assertStringContainsString('banner.png', $asset->path);
        $this->assertSame($folder->id, $asset->folder_id);
        $this->assertSame('banner.png', $asset->file_name);
    }

    public function test_browser_replace_updates_the_selected_file(): void
    {
        $catalog = app(MediaCatalog::class);
        $asset = $catalog->store($this->image('hero.png'), null, $this->admin->id);
        $path = $asset->path;
        $url = $asset->publicUrl();
        $originalSize = $asset->size;

        Livewire::actingAs($this->admin)
            ->test(MediaLibraryBrowser::class)
            ->call('select', $asset->id)
            ->set('replacement', $this->image('hero.png')->size(200))
            ->call('replaceSelected')
            ->assertHasNoErrors();

        $asset->refresh();
        $this->assertSame($path, $asset->path);
        $this->assertSame($url, $asset->publicUrl());
        $this->assertNotSame($originalSize, $asset->size);
        Storage::disk($asset->disk)->assertExists($path);
    }

    public function test_library_page_lists_files_and_edit_screen_can_reuse_one(): void
    {
        $asset = app(MediaCatalog::class)->store($this->image('hero.png'), null, $this->admin->id);
        $article = Article::factory()->create();

        $this->actingAs($this->admin)
            ->get('/lg-admin/media-library/')
            ->assertOk()
            ->assertSee('Media Library');

        Livewire::actingAs($this->admin)
            ->test(MediaLibraryBrowser::class)
            ->assertSee($asset->original_name)
            ->call('select', $asset->id)
            ->assertSet('selectedId', $asset->id);

        $component = Livewire::actingAs($this->admin)
            ->test(EditArticle::class, ['record' => $article->getKey()])
            ->call('chooseLibraryFile', $asset->id, 'featured_image')
            ->assertSet('data.featured_image', fn (mixed $state): bool => is_array($state) && count($state) === 1);

        $mediaUuid = (string) array_key_first($component->get('data.featured_image'));

        $this->assertTrue($article->fresh()->hasMedia('featured_image'));
        $this->assertSame($mediaUuid, $article->fresh()->getFirstMedia('featured_image')?->uuid);
        Storage::disk($asset->disk)->assertExists($asset->path);

        $field = $component->instance()->form->getComponentByStatePath('featured_image', withHidden: true);
        $preview = $field?->getUploadedFiles();

        $this->assertNotSame('', $preview[$mediaUuid]['url'] ?? '');
        $this->assertSame('image/png', $preview[$mediaUuid]['type'] ?? null);
    }

    public function test_new_page_previews_a_library_image_and_saves_a_real_filename(): void
    {
        $root = sys_get_temp_dir().DIRECTORY_SEPARATOR.'lg-library-page-'.uniqid();
        File::makeDirectory($root.'/resources/views/pages', 0777, true);
        File::makeDirectory($root.'/resources/css/pages', 0777, true);

        config([
            'cms.scaffold.pages.views' => $root.'/resources/views/pages',
            'cms.scaffold.pages.css' => $root.'/resources/css/pages',
            'cms.scaffold.require_built_assets' => false,
        ]);

        try {
            $asset = app(MediaCatalog::class)->store($this->image('hero.png'), null, $this->admin->id);
            $token = 'library:'.$asset->id;

            $component = Livewire::actingAs($this->admin)
                ->test(CreatePage::class)
                ->fillForm([
                    'title' => 'Library Preview',
                    'slug' => 'library-preview',
                    'status' => 'draft',
                ], 'form')
                ->call('chooseLibraryFile', $asset->id, 'featured_image')
                ->assertSet('data.featured_image', [$token => $token]);

            $field = $component->instance()->form->getComponentByStatePath('featured_image', withHidden: true);
            $preview = $field?->getUploadedFiles();

            $this->assertNotSame('', $preview[$token]['url'] ?? '');
            $this->assertSame('image/png', $preview[$token]['type'] ?? null);
            $this->assertSame($asset->original_name, $preview[$token]['name'] ?? null);

            $component->call('create')->assertHasNoFormErrors();

            $page = Page::query()->where('slug', 'library-preview')->first();
            $this->assertNotNull($page);

            $media = $page->getFirstMedia('featured_image');
            $this->assertNotNull($media);
            $this->assertSame('hero', $media->name);
            $this->assertTrue(mb_check_encoding((string) $media->name, 'UTF-8'));
            $this->assertSame($asset->file_name, $media->file_name);
            Storage::disk($asset->disk)->assertExists($asset->path);
        } finally {
            File::deleteDirectory($root);
        }
    }

    public function test_removing_content_block_library_image_keeps_the_library_asset(): void
    {
        $catalog = app(MediaCatalog::class);
        $asset = $catalog->store($this->image('inline-keep.png'), null, $this->admin->id);
        $article = Article::factory()->create([
            'content' => [
                ['type' => 'image', 'data' => ['image' => $asset->path, 'alt' => 'Inline', 'caption' => '']],
            ],
        ]);

        $article->update(['content' => []]);
        app(MediaCatalog::class)->syncArticleContent($article->fresh());

        $this->assertDatabaseHas('media_assets', ['id' => $asset->id]);
        Storage::disk($asset->disk)->assertExists($asset->path);
        $this->assertFalse($asset->fresh()->usages()->exists());
    }

    public function test_removing_featured_image_from_a_page_keeps_the_library_asset(): void
    {
        $catalog = app(MediaCatalog::class);
        $original = $catalog->store($this->image('keep-me.png'), null, $this->admin->id);
        $originalId = $original->id;

        $page = Page::query()->create([
            'title' => 'Detach Test',
            'slug' => 'detach-test',
            'status' => 'draft',
        ]);

        $catalog->copyOnto($page, 'featured_image', $originalId);
        $page->refresh();
        $pageMedia = $page->getFirstMedia('featured_image');
        $this->assertNotNull($pageMedia);

        $page->clearMediaCollection('featured_image');
        $page->refresh();

        $this->assertFalse($page->hasMedia('featured_image'));
        $this->assertDatabaseHas('media_assets', ['id' => $originalId]);
        Storage::disk($original->disk)->assertExists($original->fresh()->path);
        $this->assertSame($original->path, $original->fresh()->path);
    }

    public function test_removing_case_study_featured_image_keeps_a_previewable_library_copy(): void
    {
        $caseStudy = CaseStudy::factory()->create();
        $media = $caseStudy->addMedia($this->image('case-study-3.png'))
            ->usingFileName('case-study-3.png')
            ->toMediaCollection('featured_image');

        $asset = MediaAsset::query()->where('spatie_media_id', $media->id)->firstOrFail();
        $assetId = $asset->id;

        $caseStudy->clearMediaCollection('featured_image');

        $asset->refresh();
        $this->assertDatabaseHas('media_assets', ['id' => $assetId]);
        $this->assertStringStartsWith('media-library/', str_replace('\\', '/', $asset->path));
        Storage::disk($asset->disk)->assertExists($asset->path);
        $this->assertNotNull($asset->previewUrl());
        $this->assertStringContainsString('case-study-3', $asset->publicUrl());
    }

    public function test_clearing_a_library_selection_does_not_attach_it_on_create(): void
    {
        $root = sys_get_temp_dir().DIRECTORY_SEPARATOR.'lg-library-page-'.uniqid();
        File::makeDirectory($root.'/resources/views/pages', 0777, true);
        File::makeDirectory($root.'/resources/css/pages', 0777, true);

        config([
            'cms.scaffold.pages.views' => $root.'/resources/views/pages',
            'cms.scaffold.pages.css' => $root.'/resources/css/pages',
            'cms.scaffold.require_built_assets' => false,
        ]);

        try {
            $asset = app(MediaCatalog::class)->store($this->image('hero.png'), null, $this->admin->id);

            Livewire::actingAs($this->admin)
                ->test(CreatePage::class)
                ->fillForm([
                    'title' => 'Library Cleared',
                    'slug' => 'library-cleared',
                    'status' => 'draft',
                ], 'form')
                ->call('chooseLibraryFile', $asset->id, 'featured_image')
                ->set('data.featured_image', [])
                ->call('create')
                ->assertHasNoFormErrors();

            $page = Page::query()->where('slug', 'library-cleared')->first();
            $this->assertNotNull($page);
            $this->assertFalse($page->hasMedia('featured_image'));
            Storage::disk($asset->disk)->assertExists($asset->path);
        } finally {
            File::deleteDirectory($root);
        }
    }

    public function test_website_settings_can_reuse_a_library_file_without_removing_it(): void
    {
        Storage::fake('public');
        Storage::fake('local');

        $asset = app(MediaCatalog::class)->store($this->image('logo.png'), null, $this->admin->id);

        Livewire::actingAs($this->admin)
            ->test(ManageWebsiteSettings::class)
            ->set('data.contact_phone', '+12025550123')
            ->set('data.logo', [$asset->path])
            ->call('save')
            ->assertHasNoErrors();

        $logo = WebsiteSetting::query()->where('key', 'logo')->first();
        $this->assertNotNull($logo);
        $this->assertTrue($logo->hasMedia('logo'));
        Storage::disk($asset->disk)->assertExists($asset->path);
        $this->assertNotNull(setting('logo_url'));
    }

    private function image(string $name): UploadedFile
    {
        return UploadedFile::fake()->image($name, 40, 30);
    }
}
