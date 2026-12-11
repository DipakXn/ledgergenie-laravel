<?php

namespace App\Support\Content;

use App\Modules\Blog\Models\Article;
use App\Support\HtmlSanitizer;
use App\Support\RichText;
use Filament\Forms\Components\RichEditor\RichContentRenderer;
use Illuminate\Support\Facades\Storage;
use Throwable;

final class ContentBlocks
{
    public const DIRECTORY = 'content-blocks';

    /**
     * Relative paths the content builder may store. Public Blade still reads them through fileUrl().
     *
     * @var list<string>
     */
    public const REFERENCE_PREFIXES = [
        'content-blocks/',
        'media-library/',
        'pages/',
        'blogs/',
        'case-studies/',
        'logos/',
        'seo/',
    ];

    public const HTML_CODE = 'html_code';

    /**
     * Blocks for the editor and the public page. Legacy HTML becomes one paragraph.
     *
     * @return list<array{type: string, data: array<string, mixed>}>
     */
    public static function interpret(mixed $value): array
    {
        if ($value === null || $value === '') {
            return [];
        }

        if (is_string($value)) {
            $trimmed = trim($value);

            if ($trimmed === '') {
                return [];
            }

            $decoded = json_decode($trimmed, true);

            if (is_array($decoded)) {
                return self::listOfBlocks($decoded);
            }

            $clean = HtmlSanitizer::clean($trimmed);

            return $clean === '' ? [] : [[
                'type' => 'paragraph',
                'data' => ['content' => $clean],
            ]];
        }

        if (! is_array($value)) {
            return [];
        }

        if (($value['type'] ?? null) === 'doc') {
            $html = self::sanitizeRich($value);

            return $html === '' ? [] : [[
                'type' => 'paragraph',
                'data' => ['content' => $html],
            ]];
        }

        return self::listOfBlocks($value);
    }

    /**
     * JSON stored on the article. The HTML Code block is removed here.
     *
     * @return list<array{type: string, data: array<string, mixed>}>
     */
    public static function prepareForStorage(mixed $value): array
    {
        $blocks = [];

        foreach (self::interpret($value) as $block) {
            if ($block['type'] === self::HTML_CODE) {
                continue;
            }

            $blocks[] = [
                'type' => $block['type'],
                'data' => self::sanitizeData($block['type'], $block['data']),
            ];
        }

        return $blocks;
    }

    public static function containsHtmlCode(mixed $value): bool
    {
        foreach (self::interpret($value) as $block) {
            if ($block['type'] === self::HTML_CODE) {
                return true;
            }
        }

        return false;
    }

    public static function isBlank(mixed $value): bool
    {
        return self::plainText($value) === '' && self::filePaths($value) === [];
    }

    public static function plainText(mixed $value): string
    {
        $text = '';

        foreach (self::interpret($value) as $block) {
            $data = $block['data'];

            $text .= ' '.match ($block['type']) {
                'paragraph', 'callout' => RichText::plainText($data['content'] ?? ''),
                'heading' => (string) ($data['text'] ?? ''),
                'quote' => trim(implode(' ', array_filter([
                    (string) ($data['quote'] ?? ''),
                    (string) ($data['author'] ?? ''),
                    (string) ($data['role'] ?? ''),
                ]))),
                'faq' => self::faqText($data),
                self::HTML_CODE => RichText::plainText($data['html'] ?? ''),
                'code' => (string) ($data['source'] ?? ''),
                'buttons' => self::buttonText($data),
                'cta' => trim(implode(' ', array_filter([
                    (string) ($data['heading'] ?? ''),
                    (string) ($data['description'] ?? ''),
                    (string) ($data['button_label'] ?? ''),
                ]))),
                'embed' => trim(implode(' ', array_filter([
                    (string) ($data['title'] ?? ''),
                    (string) ($data['caption'] ?? ''),
                    (string) ($data['url'] ?? ''),
                ]))),
                'table' => self::tableText($data),
                'gallery' => trim(implode(' ', array_filter([
                    (string) ($data['title'] ?? ''),
                    (string) ($data['caption'] ?? ''),
                ]))),
                'image' => trim(implode(' ', array_filter([
                    (string) ($data['alt'] ?? ''),
                    (string) ($data['caption'] ?? ''),
                ]))),
                default => '',
            };
        }

        return trim(preg_replace('/\s+/u', ' ', $text) ?? '');
    }

    /**
     * @return list<string>
     */
    public static function filePaths(mixed $value): array
    {
        $paths = [];
        self::collectPaths($value, $paths);

        return array_values(array_unique($paths));
    }

    public static function deleteAbandonedFiles(mixed $before, mixed $after, ?int $exceptId = null, ?string $contentModel = null): void
    {
        $removed = array_diff(self::filePaths($before), self::filePaths($after));

        if ($removed === []) {
            return;
        }

        $disk = Storage::disk(self::diskName());

        foreach ($removed as $path) {
            if (! self::isManagedPath($path) || ! str_starts_with($path, self::DIRECTORY.'/')) {
                continue;
            }

            if ($exceptId !== null && self::anotherContentRecordUses($path, $exceptId, $contentModel)) {
                continue;
            }

            $disk->delete($path);
        }
    }

    public static function isManagedPath(string $path): bool
    {
        $path = ltrim(str_replace('\\', '/', $path), '/');

        if ($path === '' || str_contains($path, '..') || str_contains($path, '//')) {
            return false;
        }

        if (preg_match('#^[A-Za-z0-9][A-Za-z0-9._/-]*$#', $path) !== 1) {
            return false;
        }

        foreach (self::REFERENCE_PREFIXES as $prefix) {
            if (str_starts_with($path, $prefix)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Image paths stored in content blocks, with the field they came from.
     *
     * @return list<array{path: string, context: string}>
     */
    public static function referencedFiles(mixed $value): array
    {
        $references = [];

        foreach (self::interpret($value) as $block) {
            if ($block['type'] === 'image') {
                $path = self::fileValue($block['data']['image'] ?? null);

                if ($path !== null) {
                    $references[] = ['path' => $path, 'context' => 'content.image'];
                }
            }

            if ($block['type'] === 'gallery') {
                foreach ($block['data']['images'] ?? [] as $image) {
                    $path = self::fileValue(is_array($image) ? ($image['image'] ?? null) : null);

                    if ($path !== null) {
                        $references[] = ['path' => $path, 'context' => 'content.gallery'];
                    }
                }
            }
        }

        return $references;
    }

    public static function fileUrl(?string $path): ?string
    {
        if (! is_string($path) || ! self::isManagedPath($path)) {
            return null;
        }

        return Storage::disk(self::diskName())->url($path);
    }

    public static function diskName(): string
    {
        return (string) config('media-library.disk_name', 'media');
    }

    public static function pageStyle(?string $css): string
    {
        $css = preg_replace('#<script\b[^>]*>.*?</script>#is', '', (string) $css) ?? '';
        $css = preg_replace('#<style\b[^>]*>.*?</style>#is', '', $css) ?? '';
        $css = strip_tags($css);
        $css = preg_replace('#</\s*style#i', '', $css) ?? '';

        return trim($css);
    }

    public static function pageScript(?string $js): string
    {
        $js = preg_replace('#</\s*script#i', '', (string) $js) ?? '';

        return trim($js);
    }

    /**
     * @param  array<mixed>  $items
     * @return list<array{type: string, data: array<string, mixed>}>
     */
    private static function listOfBlocks(array $items): array
    {
        $blocks = [];

        foreach ($items as $item) {
            if (! is_array($item) || ! is_string($item['type'] ?? null) || $item['type'] === '') {
                continue;
            }

            $data = $item['data'] ?? [];

            $blocks[] = [
                'type' => $item['type'],
                'data' => is_array($data) ? $data : [],
            ];
        }

        return $blocks;
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private static function sanitizeData(string $type, array $data): array
    {
        return match ($type) {
            'paragraph' => [
                'content' => self::sanitizeRich($data['content'] ?? ''),
            ],
            'heading' => [
                'text' => self::plainLine($data['text'] ?? ''),
                'level' => self::oneOf($data['level'] ?? null, ['h2', 'h3', 'h4'], 'h2'),
                'align' => self::oneOf($data['align'] ?? null, ['left', 'center'], 'left'),
            ],
            'image' => [
                'image' => self::fileValue($data['image'] ?? null),
                'alt' => self::plainLine($data['alt'] ?? ''),
                'caption' => self::plainLine($data['caption'] ?? ''),
            ],
            'gallery' => [
                'title' => self::plainLine($data['title'] ?? ''),
                'caption' => self::plainLine($data['caption'] ?? ''),
                'images' => self::galleryImages($data['images'] ?? []),
            ],
            'quote' => [
                'quote' => self::plainLine($data['quote'] ?? ''),
                'author' => self::plainLine($data['author'] ?? ''),
                'role' => self::plainLine($data['role'] ?? ''),
            ],
            'buttons' => [
                'title' => self::plainLine($data['title'] ?? ''),
                'buttons' => self::buttons($data['buttons'] ?? []),
            ],
            'cta' => [
                'heading' => self::plainLine($data['heading'] ?? ''),
                'description' => self::plainLine($data['description'] ?? ''),
                'button_label' => self::plainLine($data['button_label'] ?? ''),
                'button_url' => HtmlSanitizer::safeUrl(is_string($data['button_url'] ?? null) ? $data['button_url'] : null) ?? '',
                'button_target' => self::oneOf($data['button_target'] ?? null, ['same', 'blank'], 'same'),
                'icon' => self::oneOf($data['icon'] ?? null, ['arrow', 'check', 'sparkles', 'megaphone'], ''),
                'theme' => self::oneOf($data['theme'] ?? null, ['navy', 'green', 'light'], 'navy'),
            ],
            'embed' => [
                'url' => HtmlSanitizer::safeUrl(is_string($data['url'] ?? null) ? $data['url'] : null) ?? '',
                'title' => self::plainLine($data['title'] ?? ''),
                'caption' => self::plainLine($data['caption'] ?? ''),
            ],
            'code' => [
                'language' => self::plainLine($data['language'] ?? '') ?: 'plaintext',
                'filename' => self::plainLine($data['filename'] ?? ''),
                'source' => str_replace("\0", '', (string) ($data['source'] ?? '')),
            ],
            'table' => [
                'caption' => self::plainLine($data['caption'] ?? ''),
                'headers' => self::tableHeaders($data['headers'] ?? []),
                'rows' => self::tableRows($data['rows'] ?? []),
            ],
            'faq' => [
                'title' => self::plainLine($data['title'] ?? ''),
                'items' => self::faqItems($data['items'] ?? []),
            ],
            'callout' => [
                'tone' => self::oneOf($data['tone'] ?? null, ['info', 'success', 'warning', 'danger'], 'info'),
                'title' => self::plainLine($data['title'] ?? ''),
                'content' => self::sanitizeRich($data['content'] ?? ''),
            ],
            default => [],
        };
    }

    /**
     * @return list<array{image: ?string, alt: string}>
     */
    private static function galleryImages(mixed $images): array
    {
        $normalized = [];

        foreach (self::asList($images) as $image) {
            if (! is_array($image)) {
                continue;
            }

            $normalized[] = [
                'image' => self::fileValue($image['image'] ?? null),
                'alt' => self::plainLine($image['alt'] ?? ''),
            ];
        }

        return $normalized;
    }

    /**
     * @return list<array{label: string, url: string, style: string, target: string}>
     */
    private static function buttons(mixed $buttons): array
    {
        $normalized = [];

        foreach (array_slice(self::asList($buttons), 0, 3) as $button) {
            if (! is_array($button)) {
                continue;
            }

            $normalized[] = [
                'label' => self::plainLine($button['label'] ?? ''),
                'url' => HtmlSanitizer::safeUrl(is_string($button['url'] ?? null) ? $button['url'] : null) ?? '',
                'style' => self::oneOf($button['style'] ?? null, ['primary', 'secondary', 'dark'], 'primary'),
                'target' => self::oneOf($button['target'] ?? null, ['same', 'blank'], 'same'),
            ];
        }

        return $normalized;
    }

    /**
     * @return list<array{text: string}>
     */
    private static function tableHeaders(mixed $headers): array
    {
        $normalized = [];

        foreach (self::asList($headers) as $header) {
            $text = is_array($header) ? ($header['text'] ?? '') : $header;
            $normalized[] = ['text' => self::plainLine($text)];
        }

        return $normalized;
    }

    /**
     * @return list<array{cells: list<array{text: string}>}>
     */
    private static function tableRows(mixed $rows): array
    {
        $normalized = [];

        foreach (self::asList($rows) as $row) {
            if (! is_array($row)) {
                continue;
            }

            $cells = [];

            foreach (self::asList($row['cells'] ?? []) as $cell) {
                $text = is_array($cell) ? ($cell['text'] ?? '') : $cell;
                $cells[] = ['text' => self::plainLine($text)];
            }

            $normalized[] = ['cells' => $cells];
        }

        return $normalized;
    }

    /**
     * @return list<array{question: string, answer: string}>
     */
    private static function faqItems(mixed $items): array
    {
        $normalized = [];

        foreach (self::asList($items) as $item) {
            if (! is_array($item)) {
                continue;
            }

            $normalized[] = [
                'question' => self::plainLine($item['question'] ?? ''),
                'answer' => self::sanitizeRich($item['answer'] ?? ''),
            ];
        }

        return $normalized;
    }

    private static function sanitizeRich(mixed $value): string
    {
        if (is_array($value)) {
            try {
                $value = RichContentRenderer::make($value)->toHtml();
            } catch (Throwable) {
                $text = RichText::plainText($value);
                $value = $text === '' ? '' : '<p>'.e($text).'</p>';
            }
        }

        return HtmlSanitizer::clean(is_string($value) ? $value : '');
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private static function faqText(array $data): string
    {
        $parts = [(string) ($data['title'] ?? '')];

        foreach (self::asList($data['items'] ?? []) as $item) {
            if (! is_array($item)) {
                continue;
            }

            $parts[] = (string) ($item['question'] ?? '');
            $parts[] = RichText::plainText($item['answer'] ?? '');
        }

        return trim(implode(' ', array_filter($parts)));
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private static function buttonText(array $data): string
    {
        $parts = [(string) ($data['title'] ?? '')];

        foreach (self::asList($data['buttons'] ?? []) as $button) {
            if (is_array($button)) {
                $parts[] = (string) ($button['label'] ?? '');
            }
        }

        return trim(implode(' ', array_filter($parts)));
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private static function tableText(array $data): string
    {
        $parts = [(string) ($data['caption'] ?? '')];

        foreach (self::asList($data['headers'] ?? []) as $header) {
            $parts[] = is_array($header) ? (string) ($header['text'] ?? '') : (string) $header;
        }

        foreach (self::asList($data['rows'] ?? []) as $row) {
            if (! is_array($row)) {
                continue;
            }

            foreach (self::asList($row['cells'] ?? []) as $cell) {
                $parts[] = is_array($cell) ? (string) ($cell['text'] ?? '') : (string) $cell;
            }
        }

        return trim(implode(' ', array_filter($parts)));
    }

    /**
     * @return list<mixed>
     */
    private static function asList(mixed $value): array
    {
        if (! is_array($value)) {
            return [];
        }

        return array_is_list($value) ? $value : array_values($value);
    }

    private static function plainLine(mixed $value): string
    {
        $text = trim(preg_replace('/\s+/u', ' ', strip_tags((string) $value)) ?? '');

        return str_replace("\0", '', $text);
    }

    /**
     * @param  list<string>  $allowed
     */
    private static function oneOf(mixed $value, array $allowed, string $default): string
    {
        return is_string($value) && in_array($value, $allowed, true) ? $value : $default;
    }

    private static function fileValue(mixed $value): ?string
    {
        if (is_string($value)) {
            $path = ltrim(str_replace('\\', '/', $value), '/');

            return self::isManagedPath($path) ? $path : null;
        }

        if (! is_array($value)) {
            return null;
        }

        foreach ($value as $item) {
            $path = self::fileValue($item);

            if ($path !== null) {
                return $path;
            }
        }

        return null;
    }

    /**
     * @param  list<string>  $paths
     */
    private static function collectPaths(mixed $value, array &$paths): void
    {
        if (is_string($value)) {
            $path = self::fileValue($value);

            if ($path !== null) {
                $paths[] = $path;

                return;
            }

            if (preg_match_all('#'.preg_quote(self::DIRECTORY, '#').'/[A-Za-z0-9][A-Za-z0-9._/-]*#', $value, $matches) === 1 || $matches[0] !== []) {
                foreach ($matches[0] as $found) {
                    if (self::isManagedPath($found)) {
                        $paths[] = $found;
                    }
                }
            }

            return;
        }

        if (! is_array($value)) {
            return;
        }

        foreach ($value as $item) {
            self::collectPaths($item, $paths);
        }
    }

    private static function anotherContentRecordUses(string $path, int $exceptId, ?string $contentModel): bool
    {
        $like = '%'.addcslashes($path, '%_\\').'%';

        $models = array_values(array_unique(array_filter([
            $contentModel,
            Article::class,
            \App\Modules\CaseStudies\Models\CaseStudy::class,
        ])));

        foreach ($models as $model) {
            if (! is_string($model) || ! is_subclass_of($model, \Illuminate\Database\Eloquent\Model::class)) {
                continue;
            }

            if ($model::query()
                ->where('id', '!=', $exceptId)
                ->where('content', 'like', $like)
                ->exists()) {
                return true;
            }
        }

        return false;
    }
}
