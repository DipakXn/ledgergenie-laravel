<?php

namespace App\Support;

use App\Models\Page;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;

final class PageTemplates
{
    /**
     * Filament select options: template key => label.
     *
     * @return array<string, string>
     */
    public static function options(): array
    {
        $options = [];

        foreach (config('page-templates', []) as $key => $template) {
            if (! is_string($key) || ! is_array($template)) {
                continue;
            }

            $options[$key] = $template['label'] ?? Str::headline(str_replace('-', ' ', $key));
        }

        return $options;
    }

    public static function viewFor(?string $key): ?string
    {
        if (! filled($key)) {
            return null;
        }

        $view = config("page-templates.{$key}.view");

        return is_string($view) && $view !== '' ? $view : null;
    }

    public static function isRegistryKey(?string $key): bool
    {
        return self::viewFor($key) !== null;
    }

    /**
     * Slugs that a new page must not take. An existing page may keep its slug.
     *
     * @return list<string>
     */
    public static function reservedNewSlugs(): array
    {
        $reserved = config('slugs.system', []);
        $reserved = is_array($reserved) ? $reserved : [];
        $publicSlugs = [];

        foreach (config('page-templates', []) as $template) {
            if (! is_array($template)) {
                continue;
            }

            foreach ($template['slugs'] ?? [] as $slug) {
                if (! is_string($slug) || $slug === '' || $slug === '/') {
                    continue;
                }

                $publicSlugs[] = trim($slug, '/');
            }
        }

        foreach (config('page-templates', []) as $key => $template) {
            if (is_string($key) && $key !== '' && ! in_array($key, $publicSlugs, true)) {
                $reserved[] = $key;
            }

            if (! is_array($template)) {
                continue;
            }

            $view = $template['view'] ?? null;

            if (! is_string($view) || ! str_starts_with($view, 'pages.')) {
                continue;
            }

            $stem = substr($view, strlen('pages.'));

            if ($stem !== '' && ! in_array($stem, $publicSlugs, true)) {
                $reserved[] = $stem;
            }
        }

        $reserved = array_values(array_filter(
            $reserved,
            fn (mixed $slug): bool => is_string($slug) && $slug !== '' && $slug !== '/',
        ));

        return array_values(array_unique($reserved));
    }

    public static function descriptionFor(?string $key): ?string
    {
        if (! filled($key)) {
            return null;
        }

        $description = config("page-templates.{$key}.description");

        return is_string($description) && $description !== '' ? $description : null;
    }

    /**
     * Resolve the Blade view for a CMS page.
     *
     * Prefer the selected template. If none is stored yet, fall back to the
     * previous slug-to-view mapping so existing URLs keep working.
     */
    public static function resolveView(Page $page): ?string
    {
        if (filled($page->template)) {
            $configured = self::viewFor($page->template);

            if ($configured !== null) {
                return self::existingView($configured);
            }

            return self::existingView(self::scaffoldViewName($page->template));
        }

        return self::existingView(self::legacyViewForSlug($page->slug));
    }

    public static function scaffoldViewName(?string $key): ?string
    {
        if (! is_string($key) || ! preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $key)) {
            return null;
        }

        return 'pages.'.$key;
    }

    public static function render(Page $page): View
    {
        $view = self::resolveView($page);

        if ($view === null) {
            abort(404);
        }

        return view($view, compact('page'));
    }

    public static function keyForSlug(?string $slug): ?string
    {
        $slug = self::normalizeSlug($slug);

        foreach (config('page-templates', []) as $key => $template) {
            if (! is_string($key) || ! is_array($template)) {
                continue;
            }

            $slugs = $template['slugs'] ?? [];

            if (in_array($slug, $slugs, true) || $slug === $key) {
                return $key;
            }
        }

        return null;
    }

    public static function legacyViewForSlug(?string $slug): ?string
    {
        $key = self::keyForSlug($slug);

        if ($key !== null) {
            return self::viewFor($key);
        }

        $normalized = self::normalizeSlug($slug);

        if ($normalized === '/') {
            return 'pages.home';
        }

        return 'pages.'.str_replace('/', '.', $normalized);
    }

    private static function existingView(?string $view): ?string
    {
        if (! is_string($view) || $view === '' || ! view()->exists($view)) {
            return null;
        }

        return $view;
    }

    private static function normalizeSlug(?string $slug): string
    {
        if ($slug === null || $slug === '') {
            return '/';
        }

        $trimmed = trim($slug, '/');

        return $trimmed === '' ? '/' : $trimmed;
    }
}
