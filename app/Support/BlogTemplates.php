<?php

namespace App\Support;

use App\Modules\Blog\Models\Article;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;

final class BlogTemplates
{
    public const DEFAULT_POST = 'post';

    public const LISTING = 'listing';

    /**
     * Filament select options for article templates.
     *
     * @return array<string, string>
     */
    public static function postOptions(): array
    {
        return self::optionsForKind('post');
    }

    public static function viewFor(?string $key): ?string
    {
        if (! filled($key)) {
            return null;
        }

        $view = config("blog-templates.{$key}.view");

        return is_string($view) && $view !== '' ? $view : null;
    }

    public static function descriptionFor(?string $key): ?string
    {
        if (! filled($key)) {
            return null;
        }

        $description = config("blog-templates.{$key}.description");

        return is_string($description) && $description !== '' ? $description : null;
    }

    public static function postKey(?string $key): string
    {
        if (is_string($key) && array_key_exists($key, self::postOptions())) {
            return $key;
        }

        return self::DEFAULT_POST;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function renderListing(array $data): View
    {
        return view(self::existingView(self::viewFor(self::LISTING)) ?? 'blogs.index', $data);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function render(Article $article, array $data = []): View
    {
        $view = self::existingView(self::viewFor(self::postKey($article->template))) ?? 'blogs.show';

        return view($view, array_merge($data, ['article' => $article]));
    }

    /**
     * @return array<string, string>
     */
    private static function optionsForKind(string $kind): array
    {
        $options = [];

        foreach (config('blog-templates', []) as $key => $template) {
            if (! is_string($key) || ! is_array($template)) {
                continue;
            }

            if (($template['kind'] ?? null) !== $kind) {
                continue;
            }

            $options[$key] = $template['label'] ?? Str::headline(str_replace('-', ' ', $key));
        }

        return $options;
    }

    private static function existingView(?string $view): ?string
    {
        if (! is_string($view) || $view === '' || ! view()->exists($view)) {
            return null;
        }

        return $view;
    }
}
