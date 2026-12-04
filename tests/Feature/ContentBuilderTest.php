<?php

namespace Tests\Feature;

use App\Filament\Resources\ArticleResource\Pages\EditArticle;
use App\Models\User;
use App\Modules\Blog\Models\Article;
use App\Support\Content\ContentBlocks;
use App\Support\Content\ContentDocument;
use App\Support\Content\HtmlToContentBlocks;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class ContentBuilderTest extends TestCase
{
    use RefreshDatabase;

    public function test_blocks_render_in_saved_order_with_heading_anchors(): void
    {
        Article::factory()->published()->create([
            'title' => 'Ordered blocks',
            'slug' => 'ordered-blocks',
            'content' => [
                ['type' => 'heading', 'data' => ['level' => 'h2', 'align' => 'left', 'text' => 'Tax season']],
                ['type' => 'paragraph', 'data' => ['content' => '<p>Intro copy</p><h3>Filing details</h3><script>alert(1)</script>']],
                ['type' => 'heading', 'data' => ['level' => 'h2', 'align' => 'center', 'text' => 'Tax season']],
            ],
        ]);

        $response = $this->get('/blog/ordered-blocks/');
        $html = $response->getContent();

        $response->assertOk();
        $response->assertSee('id="tax-season"', false);
        $response->assertSee('id="filing-details"', false);
        $response->assertSee('id="tax-season-2"', false);
        $response->assertSee('href="#tax-season"', false);
        $response->assertSee('Table of Contents', false);
        $response->assertDontSee('On this page', false);
        $response->assertDontSee('alert(1)', false);
        $this->assertLessThan(strpos($html, 'Intro copy'), strpos($html, 'id="tax-season"'));
        $this->assertLessThan(strpos($html, 'id="filing-details"'), strpos($html, 'Intro copy'));
    }

    public function test_html_conversion_replaces_markup_with_native_blocks_and_is_not_stored(): void
    {
        $blocks = HtmlToContentBlocks::convert(
            '<h1>Title</h1><p>Body copy</p><blockquote>A quoted line</blockquote><pre><code>echo 1;</code></pre><script>alert(1)</script><img src="https://example.com/remote.jpg" alt="Remote">'
        );

        $this->assertSame(['heading', 'paragraph', 'quote', 'code', 'paragraph'], array_column($blocks, 'type'));
        $this->assertSame('h2', $blocks[0]['data']['level']);
        $this->assertSame('Title', $blocks[0]['data']['text']);
        $this->assertSame('A quoted line', $blocks[2]['data']['quote']);
        $this->assertSame('echo 1;', $blocks[3]['data']['source']);
        $this->assertStringNotContainsString('alert(1)', json_encode($blocks));
        $this->assertStringNotContainsString('html_code', json_encode($blocks));

        $article = Article::factory()->create([
            'content' => [
                ['type' => 'html_code', 'data' => ['html' => '<h2>Do not store</h2>']],
                ['type' => 'paragraph', 'data' => ['content' => '<p>Keep this</p>']],
            ],
        ]);

        $this->assertSame(['paragraph'], array_column($article->fresh()->content, 'type'));
        $this->assertStringContainsString('Keep this', (string) json_encode($article->content));
        $this->assertStringNotContainsString('Do not store', (string) json_encode($article->content));
    }

    public function test_editor_rejects_an_unconverted_html_code_block(): void
    {
        $user = User::factory()->create(['role' => 'admin']);
        $article = Article::factory()->create([
            'content' => '<p>Visible body copy.</p>',
        ]);

        Livewire::actingAs($user)
            ->test(EditArticle::class, ['record' => $article->getKey()])
            ->set('data.content', [
                'paste-1' => [
                    'type' => 'html_code',
                    'data' => ['html' => '<h2>Hello</h2>'],
                ],
            ])
            ->call('save')
            ->assertHasFormErrors(['content']);

        $this->assertStringContainsString('Visible body copy.', (string) json_encode($article->fresh()->content));
        $this->assertStringNotContainsString('html_code', (string) json_encode($article->fresh()->content));
    }

    public function test_youtube_and_vimeo_render_as_video_and_other_urls_render_as_links(): void
    {
        Article::factory()->published()->create([
            'slug' => 'embedded-post',
            'content' => [
                ['type' => 'embed', 'data' => ['url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ', 'title' => 'Walkthrough', 'caption' => 'YouTube caption']],
                ['type' => 'embed', 'data' => ['url' => 'https://vimeo.com/123456789', 'title' => '', 'caption' => '']],
                ['type' => 'embed', 'data' => ['url' => 'https://ledgergenie.ai/pricing', 'title' => 'Pricing', 'caption' => 'Plain link caption']],
            ],
        ]);

        $response = $this->get('/blog/embedded-post/');
        $html = $response->getContent();

        $response->assertOk();
        $response->assertSee('https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ', false);
        $response->assertSee('https://player.vimeo.com/video/123456789', false);
        $response->assertSee('href="https://ledgergenie.ai/pricing"', false);
        $response->assertSee('Plain link caption');
        $this->assertSame(2, substr_count($html, '<iframe'));
    }

    public function test_page_assets_render_only_on_the_detail_page(): void
    {
        Article::factory()->published()->create([
            'title' => 'Styled post',
            'slug' => 'styled-post',
            'excerpt' => 'Listing card only.',
            'content' => '<p>Detail body.</p>',
            'additional_css' => 'body { color: red; } </style><script>alert(1)</script>',
            'additional_js' => 'console.log("page-only");</script><script>alert(2)',
        ]);

        $detail = $this->get('/blog/styled-post/');
        $detail->assertOk();
        $detail->assertSee('body { color: red; }', false);
        $detail->assertSee('console.log("page-only");', false);
        $detail->assertDontSee('alert(1)', false);
        $this->assertDoesNotMatchRegularExpression('/<\/script>\s*<script>alert\(2\)/i', $detail->getContent());

        $listing = $this->get('/blogs/');
        $listing->assertOk();
        $listing->assertSee('Styled post');
        $listing->assertDontSee('body { color: red; }', false);
        $listing->assertDontSee('page-only', false);
        $listing->assertDontSee('Detail body.', false);
    }

    public function test_removing_an_image_or_gallery_block_deletes_its_file(): void
    {
        Storage::fake(ContentBlocks::diskName());
        Storage::disk(ContentBlocks::diskName())->put('content-blocks/keep.jpg', 'keep');
        Storage::disk(ContentBlocks::diskName())->put('content-blocks/gone.jpg', 'gone');

        $article = Article::factory()->published()->create([
            'content' => [
                ['type' => 'image', 'data' => ['image' => 'content-blocks/keep.jpg', 'alt' => 'Keep', 'caption' => '']],
                ['type' => 'gallery', 'data' => [
                    'title' => '',
                    'caption' => '',
                    'images' => [
                        ['image' => 'content-blocks/gone.jpg', 'alt' => 'Gone'],
                    ],
                ]],
            ],
        ]);

        Storage::disk(ContentBlocks::diskName())->assertExists('content-blocks/gone.jpg');

        $article->update([
            'content' => [
                ['type' => 'image', 'data' => ['image' => 'content-blocks/keep.jpg', 'alt' => 'Keep', 'caption' => '']],
            ],
        ]);

        Storage::disk(ContentBlocks::diskName())->assertMissing('content-blocks/gone.jpg');
        Storage::disk(ContentBlocks::diskName())->assertExists('content-blocks/keep.jpg');

        $article->delete();

        Storage::disk(ContentBlocks::diskName())->assertMissing('content-blocks/keep.jpg');
    }

    public function test_local_content_block_images_convert_to_image_blocks(): void
    {
        $blocks = HtmlToContentBlocks::convert('<p><img src="/uploads/content-blocks/photo.jpg" alt="Photo"></p>');

        $this->assertSame('image', $blocks[0]['type']);
        $this->assertSame('content-blocks/photo.jpg', $blocks[0]['data']['image']);
        $this->assertSame('Photo', $blocks[0]['data']['alt']);

        $table = HtmlToContentBlocks::convert('<table><caption>Rates</caption><tr><th>Name</th></tr><tr><td>A</td></tr></table>');
        $this->assertSame('table', $table[0]['type']);
        $this->assertSame('Rates', $table[0]['data']['caption']);
        $this->assertSame('Name', $table[0]['data']['headers'][0]['text']);
        $this->assertSame('A', $table[0]['data']['rows'][0]['cells'][0]['text']);

        $video = ContentDocument::video('https://youtu.be/dQw4w9WgXcQ');
        $this->assertSame('youtube', $video['kind']);
        $this->assertSame('link', ContentDocument::video('https://example.com/watch')['kind']);
    }

    public function test_html_preview_renders_lists_and_convert_replaces_the_block(): void
    {
        $html = <<<'HTML'
<h2>This is a H2 heading</h2>
<p>This is a paragraph</p>
<h3>This is a H3 heading</h3>
<ul>
<li> list item 1</li>
<li> list item 2</li>
</ul>
<ol>
<li> list item 1</li>
<li> list item 2</li>
</ol>
HTML;

        $blocks = HtmlToContentBlocks::convert($html);

        $this->assertSame(
            ['heading', 'paragraph', 'heading', 'paragraph', 'paragraph'],
            array_column($blocks, 'type'),
        );
        $this->assertSame('This is a H3 heading', $blocks[2]['data']['text']);
        $this->assertSame('h3', $blocks[2]['data']['level']);
        $this->assertStringContainsString('<ul>', $blocks[3]['data']['content']);
        $this->assertStringContainsString('<ol>', $blocks[4]['data']['content']);
        $this->assertStringContainsString('list item 2', $blocks[3]['data']['content']);

        $user = User::factory()->create(['role' => 'admin']);
        $article = Article::factory()->create([
            'content' => '<p>Existing body copy.</p>',
        ]);

        $component = Livewire::actingAs($user)
            ->test(EditArticle::class, ['record' => $article->getKey()])
            ->set('data.content', [
                'paste-1' => [
                    'type' => 'html_code',
                    'data' => ['html' => $html],
                ],
            ]);

        $page = html_entity_decode($component->html());

        $this->assertMatchesRegularExpression(
            '/fi-html-preview[\s\S]*<h3>This is a H3 heading<\/h3>[\s\S]*<ul>[\s\S]*<ol>/',
            $page,
        );
        $this->assertDoesNotMatchRegularExpression(
            '/fi-html-preview[\s\S]{0,40}fi-in-text-item/',
            $page,
        );

        $position = strpos($page, "mountAction('convertToBlocks'");
        $this->assertNotFalse($position, 'Convert action was not rendered.');
        $snippet = substr($page, (int) $position, 700);
        $this->assertSame(
            1,
            preg_match('/schemaComponent\\\\u0022:\\\\u0022([^\\\\]+)/', $snippet, $matches),
            $snippet,
        );

        $component->call('mountAction', 'convertToBlocks', [], [
            'schemaComponent' => $matches[1],
        ]);

        $state = $component->get('data.content');
        $encoded = (string) json_encode($state);

        $this->assertNotContains('html_code', array_column($state, 'type'));
        $this->assertContains('heading', array_column($state, 'type'));
        $this->assertStringContainsString('This is a H3 heading', $encoded);
        $this->assertStringContainsString('list item 1', $encoded);
        $this->assertStringContainsString('list item 2', $encoded);
    }
}
