<?php

namespace App\Services\Cms\Scaffold;

use App\Support\PageTemplates;
use Illuminate\Validation\ValidationException;

final class PageAssetScaffolder
{
    public function __construct(
        private readonly ViewAssetScaffolder $writer,
    ) {}

    public function templateKeyForSlug(string $slug): string
    {
        $slug = trim($slug);

        if ($slug === '/' || $slug === 'home') {
            return 'home';
        }

        if (! preg_match(ViewAssetScaffolder::KEY_PATTERN, $slug)) {
            throw ValidationException::withMessages([
                'slug' => 'The slug may contain only lowercase letters, numbers, and hyphens.',
                'data.slug' => 'The slug may contain only lowercase letters, numbers, and hyphens.',
            ]);
        }

        return $slug;
    }

    public function scaffold(string $key): ScaffoldResult
    {
        $bladePath = $this->bladePath($key);
        $cssPath = $this->cssPath($key);

        if (PageTemplates::isRegistryKey($key)) {
            return new ScaffoldResult(
                bladePath: $bladePath,
                cssPath: $cssPath,
                bladeCreated: false,
                cssCreated: false,
                skipped: true,
            );
        }

        return $this->writer->scaffold(new ScaffoldTarget(
            key: $key,
            viewsDirectory: $this->viewsDirectory(),
            cssDirectory: $this->cssDirectory(),
            bladeContents: $this->bladeStub(),
            cssContents: $this->cssStub($key),
        ));
    }

    public function cssExists(string $key): bool
    {
        if (! preg_match(ViewAssetScaffolder::KEY_PATTERN, $key)) {
            return false;
        }

        return is_file($this->cssPath($key));
    }

    /**
     * Vite input for a page CSS file that lives in the project's pages directory.
     * Files written to a test directory are ignored so they are not added to @vite.
     */
    public function viteInputForKey(string $key): ?string
    {
        if (! $this->cssExists($key)) {
            return null;
        }

        $relative = 'resources/css/pages/'.$key.'.css';
        $configured = realpath($this->cssPath($key));
        $default = realpath(base_path($relative));

        if ($configured === false || $default === false || $configured !== $default) {
            return null;
        }

        return $relative;
    }

    public function builtCssRequired(): bool
    {
        $configured = config('cms.scaffold.require_built_assets');

        if ($configured !== null) {
            return (bool) $configured;
        }

        return app()->environment('production', 'staging') && ! is_file(public_path('hot'));
    }

    public function cssIsBuilt(string $key): bool
    {
        $manifestPath = (string) config('cms.scaffold.manifest');

        if ($manifestPath === '' || ! is_file($manifestPath)) {
            return false;
        }

        $manifest = json_decode((string) file_get_contents($manifestPath), true);
        $entry = 'resources/css/pages/'.$key.'.css';

        return is_array($manifest) && array_key_exists($entry, $manifest);
    }

    public function bladePath(string $key): string
    {
        $this->writer->assertKey($key);

        return $this->viewsDirectory().DIRECTORY_SEPARATOR.$key.'.blade.php';
    }

    public function cssPath(string $key): string
    {
        $this->writer->assertKey($key);

        return $this->cssDirectory().DIRECTORY_SEPARATOR.$key.'.css';
    }

    private function viewsDirectory(): string
    {
        return rtrim((string) config('cms.scaffold.pages.views'), '/\\');
    }

    private function cssDirectory(): string
    {
        return rtrim((string) config('cms.scaffold.pages.css'), '/\\');
    }

    private function bladeStub(): string
    {
        return implode("\n", [
            "@extends('layouts.app')",
            '',
            "@section('content')",
            '    <section class="bg-white py-16 lg:py-24">',
            '        <x-ui.container size="xl">',
            '            <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-dark">',
            '                {{ $page->title }}',
            '            </h1>',
            '        </x-ui.container>',
            '    </section>',
            '@endsection',
            '',
        ]);
    }

    private function cssStub(string $key): string
    {
        return "/* Page-specific styles for {$key}. Global styles load from resources/css/app.css. */\n";
    }
}
