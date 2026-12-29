<?php

namespace Tests\Unit;

use App\Services\Cms\Scaffold\ScaffoldTarget;
use App\Services\Cms\Scaffold\ViewAssetScaffolder;
use InvalidArgumentException;
use RuntimeException;
use Tests\TestCase;

class ViewAssetScaffolderTest extends TestCase
{
    private string $root;

    protected function setUp(): void
    {
        parent::setUp();

        $this->root = sys_get_temp_dir().DIRECTORY_SEPARATOR.'lg-scaffold-'.uniqid();
        mkdir($this->root.DIRECTORY_SEPARATOR.'views', 0777, true);
        mkdir($this->root.DIRECTORY_SEPARATOR.'css', 0777, true);

        config([
            'cms.scaffold.pages.views' => $this->root.DIRECTORY_SEPARATOR.'views',
            'cms.scaffold.pages.css' => $this->root.DIRECTORY_SEPARATOR.'css',
        ]);
    }

    protected function tearDown(): void
    {
        $this->deleteTree($this->root);

        parent::tearDown();
    }

    public function test_it_writes_missing_files_and_leaves_existing_files_unchanged(): void
    {
        $blade = $this->root.DIRECTORY_SEPARATOR.'views'.DIRECTORY_SEPARATOR.'about-us.blade.php';
        file_put_contents($blade, 'ORIGINAL');

        $result = app(ViewAssetScaffolder::class)->scaffold($this->target('about-us'));

        $this->assertFalse($result->bladeCreated);
        $this->assertTrue($result->cssCreated);
        $this->assertSame('ORIGINAL', file_get_contents($blade));
        $this->assertStringContainsString('about-us', file_get_contents($result->cssPath));
    }

    public function test_it_rejects_path_traversal_keys(): void
    {
        $this->expectException(InvalidArgumentException::class);

        app(ViewAssetScaffolder::class)->scaffold($this->target('../secret'));
    }

    public function test_a_failed_write_removes_only_the_file_created_in_that_attempt(): void
    {
        file_put_contents($this->root.DIRECTORY_SEPARATOR.'blocker', 'x');
        $blade = $this->root.DIRECTORY_SEPARATOR.'views'.DIRECTORY_SEPARATOR.'about-us.blade.php';

        try {
            app(ViewAssetScaffolder::class)->scaffold(new ScaffoldTarget(
                key: 'about-us',
                viewsDirectory: $this->root.DIRECTORY_SEPARATOR.'views',
                cssDirectory: $this->root.DIRECTORY_SEPARATOR.'blocker'.DIRECTORY_SEPARATOR.'css',
                bladeContents: 'NEW',
                cssContents: 'NEW',
            ));
            $this->fail('The CSS directory should not be writable.');
        } catch (RuntimeException) {
            $this->assertFileDoesNotExist($blade);
        }
    }

    private function target(string $key): ScaffoldTarget
    {
        return new ScaffoldTarget(
            key: $key,
            viewsDirectory: $this->root.DIRECTORY_SEPARATOR.'views',
            cssDirectory: $this->root.DIRECTORY_SEPARATOR.'css',
            bladeContents: '<h1>{{ $page->title }}</h1>',
            cssContents: '/* about-us */',
        );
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
