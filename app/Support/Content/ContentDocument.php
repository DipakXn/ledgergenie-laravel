<?php

namespace App\Support\Content;

use App\Support\HtmlSanitizer;
use DOMDocument;
use DOMElement;
use Illuminate\Support\Str;

final class ContentDocument
{
    /**
     * @param  list<array<string, mixed>>  $blocks
     * @param  list<array{id: string, text: string, level: string}>  $headings
     */
    public function __construct(
        public array $blocks,
        public array $headings,
    ) {}

    public static function from(mixed $content): self
    {
        $document = new self([], []);

        foreach (ContentBlocks::prepareForStorage($content) as $block) {
            $prepared = $document->prepare($block['type'], $block['data']);

            if ($prepared !== null) {
                $document->blocks[] = $prepared;
            }
        }

        return $document;
    }

    public function hasTableOfContents(): bool
    {
        return count($this->headings) >= 2;
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>|null
     */
    private function prepare(string $type, array $data): ?array
    {
        return match ($type) {
            'paragraph' => $this->rich('paragraph', (string) ($data['content'] ?? '')),
            'heading' => $this->heading(
                (string) ($data['text'] ?? ''),
                (string) ($data['level'] ?? 'h2'),
                (string) ($data['align'] ?? 'left'),
            ),
            'image' => $this->image($data),
            'gallery' => $this->gallery($data),
            'quote' => $this->quote($data),
            'buttons' => $this->buttons($data),
            'cta' => $this->cta($data),
            'embed' => $this->embed($data),
            'code' => $this->code($data),
            'table' => $this->table($data),
            'faq' => $this->faq($data),
            'callout' => $this->callout($data),
            default => null,
        };
    }

    /**
     * @return array<string, mixed>|null
     */
    private function heading(string $text, string $level, string $align): ?array
    {
        $text = trim($text);

        if ($text === '') {
            return null;
        }

        $level = in_array($level, ['h2', 'h3', 'h4'], true) ? $level : 'h2';
        $id = $this->rememberHeading($text, $level);

        return [
            'type' => 'heading',
            'id' => $id,
            'level' => $level,
            'align' => $align === 'center' ? 'center' : 'left',
            'text' => $text,
        ];
    }

    /**
     * @return array<string, mixed>|null
     */
    private function rich(string $type, string $html, array $extra = []): ?array
    {
        $html = $this->anchorRichText($html);

        if ($html === '') {
            return null;
        }

        return array_merge(['type' => $type, 'html' => $html], $extra);
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>|null
     */
    private function image(array $data): ?array
    {
        $url = ContentBlocks::fileUrl(is_string($data['image'] ?? null) ? $data['image'] : null);

        if ($url === null) {
            return null;
        }

        return [
            'type' => 'image',
            'url' => $url,
            'alt' => (string) ($data['alt'] ?? ''),
            'caption' => (string) ($data['caption'] ?? ''),
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>|null
     */
    private function gallery(array $data): ?array
    {
        $images = [];

        foreach (is_array($data['images'] ?? null) ? $data['images'] : [] as $image) {
            if (! is_array($image)) {
                continue;
            }

            $url = ContentBlocks::fileUrl(is_string($image['image'] ?? null) ? $image['image'] : null);

            if ($url === null) {
                continue;
            }

            $images[] = [
                'url' => $url,
                'alt' => (string) ($image['alt'] ?? ''),
            ];
        }

        $title = trim((string) ($data['title'] ?? ''));

        if ($images === [] && $title === '') {
            return null;
        }

        return [
            'type' => 'gallery',
            'title' => $title,
            'title_id' => $title === '' ? null : $this->rememberHeading($title, 'h3'),
            'caption' => (string) ($data['caption'] ?? ''),
            'images' => $images,
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>|null
     */
    private function quote(array $data): ?array
    {
        $quote = trim((string) ($data['quote'] ?? ''));

        if ($quote === '') {
            return null;
        }

        return [
            'type' => 'quote',
            'quote' => $quote,
            'author' => (string) ($data['author'] ?? ''),
            'role' => (string) ($data['role'] ?? ''),
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>|null
     */
    private function buttons(array $data): ?array
    {
        $buttons = [];

        foreach (is_array($data['buttons'] ?? null) ? $data['buttons'] : [] as $button) {
            if (! is_array($button)) {
                continue;
            }

            $label = trim((string) ($button['label'] ?? ''));
            $url = HtmlSanitizer::safeUrl(is_string($button['url'] ?? null) ? $button['url'] : null);

            if ($label === '' || $url === null) {
                continue;
            }

            $buttons[] = [
                'label' => $label,
                'url' => $url,
                'style' => in_array($button['style'] ?? null, ['primary', 'secondary', 'dark'], true) ? $button['style'] : 'primary',
                'new_tab' => ($button['target'] ?? 'same') === 'blank',
            ];
        }

        if ($buttons === []) {
            return null;
        }

        return [
            'type' => 'buttons',
            'title' => (string) ($data['title'] ?? ''),
            'buttons' => $buttons,
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>|null
     */
    private function cta(array $data): ?array
    {
        $heading = trim((string) ($data['heading'] ?? ''));
        $description = trim((string) ($data['description'] ?? ''));
        $label = trim((string) ($data['button_label'] ?? ''));
        $url = HtmlSanitizer::safeUrl(is_string($data['button_url'] ?? null) ? $data['button_url'] : null);

        if ($heading === '' && $description === '' && ($label === '' || $url === null)) {
            return null;
        }

        return [
            'type' => 'cta',
            'heading' => $heading,
            'heading_id' => $heading === '' ? null : $this->rememberHeading($heading, 'h2'),
            'description' => $description,
            'label' => $label,
            'url' => $url,
            'new_tab' => ($data['button_target'] ?? 'same') === 'blank',
            'icon' => in_array($data['icon'] ?? null, ['arrow', 'check', 'sparkles', 'megaphone'], true) ? $data['icon'] : null,
            'theme' => in_array($data['theme'] ?? null, ['navy', 'green', 'light'], true) ? $data['theme'] : 'navy',
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>|null
     */
    private function embed(array $data): ?array
    {
        $url = HtmlSanitizer::safeUrl(is_string($data['url'] ?? null) ? $data['url'] : null);

        if ($url === null) {
            return null;
        }

        $video = self::video($url);

        return [
            'type' => 'embed',
            'kind' => $video['kind'],
            'src' => $video['src'],
            'url' => $url,
            'title' => trim((string) ($data['title'] ?? '')),
            'caption' => trim((string) ($data['caption'] ?? '')),
        ];
    }

    /**
     * @return array{kind: string, src: ?string}
     */
    public static function video(string $url): array
    {
        $parts = parse_url($url);
        $host = strtolower((string) ($parts['host'] ?? ''));
        $host = preg_replace('/^www\./', '', $host) ?? $host;
        $path = (string) ($parts['path'] ?? '');

        if (in_array($host, ['youtube.com', 'm.youtube.com', 'youtube-nocookie.com'], true)) {
            $id = null;
            parse_str((string) ($parts['query'] ?? ''), $query);

            if (is_string($query['v'] ?? null) && preg_match('/^[A-Za-z0-9_-]{11}$/', $query['v']) === 1) {
                $id = $query['v'];
            } elseif (preg_match('#^/(?:embed|shorts|live)/([A-Za-z0-9_-]{11})(?:/|$)#', $path, $match) === 1) {
                $id = $match[1];
            }

            if ($id !== null) {
                return ['kind' => 'youtube', 'src' => 'https://www.youtube-nocookie.com/embed/'.$id];
            }
        }

        if ($host === 'youtu.be' && preg_match('#^/([A-Za-z0-9_-]{11})(?:/|$)#', $path, $match) === 1) {
            return ['kind' => 'youtube', 'src' => 'https://www.youtube-nocookie.com/embed/'.$match[1]];
        }

        if (in_array($host, ['vimeo.com', 'player.vimeo.com'], true) && preg_match('#/(?:video/)?([0-9]{6,12})(?:/|$)#', $path, $match) === 1) {
            return ['kind' => 'vimeo', 'src' => 'https://player.vimeo.com/video/'.$match[1]];
        }

        return ['kind' => 'link', 'src' => null];
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>|null
     */
    private function code(array $data): ?array
    {
        $source = (string) ($data['source'] ?? '');

        if (trim($source) === '') {
            return null;
        }

        $language = strtolower(trim((string) ($data['language'] ?? 'plaintext')));
        $language = preg_match('/^[a-z0-9_+-]{1,40}$/', $language) === 1 ? $language : 'plaintext';

        return [
            'type' => 'code',
            'language' => $language,
            'filename' => trim((string) ($data['filename'] ?? '')),
            'source' => $source,
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>|null
     */
    private function table(array $data): ?array
    {
        $headers = [];

        foreach (is_array($data['headers'] ?? null) ? $data['headers'] : [] as $header) {
            $headers[] = trim(is_array($header) ? (string) ($header['text'] ?? '') : (string) $header);
        }

        $rows = [];

        foreach (is_array($data['rows'] ?? null) ? $data['rows'] : [] as $row) {
            if (! is_array($row)) {
                continue;
            }

            $cells = [];

            foreach (is_array($row['cells'] ?? null) ? $row['cells'] : [] as $cell) {
                $cells[] = trim(is_array($cell) ? (string) ($cell['text'] ?? '') : (string) $cell);
            }

            if ($cells !== []) {
                $rows[] = $cells;
            }
        }

        $caption = trim((string) ($data['caption'] ?? ''));

        if ($headers === [] && $rows === [] && $caption === '') {
            return null;
        }

        return [
            'type' => 'table',
            'caption' => $caption,
            'headers' => $headers,
            'rows' => $rows,
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>|null
     */
    private function faq(array $data): ?array
    {
        $items = [];

        foreach (is_array($data['items'] ?? null) ? $data['items'] : [] as $item) {
            if (! is_array($item)) {
                continue;
            }

            $question = trim((string) ($item['question'] ?? ''));
            $answer = $this->anchorRichText((string) ($item['answer'] ?? ''));

            if ($question === '' && $answer === '') {
                continue;
            }

            $items[] = [
                'question' => $question,
                'answer_html' => $answer,
            ];
        }

        $title = trim((string) ($data['title'] ?? ''));

        if ($items === [] && $title === '') {
            return null;
        }

        return [
            'type' => 'faq',
            'title' => $title,
            'title_id' => $title === '' ? null : $this->rememberHeading($title, 'h3'),
            'items' => $items,
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>|null
     */
    private function callout(array $data): ?array
    {
        $prepared = $this->rich('callout', (string) ($data['content'] ?? ''), [
            'tone' => in_array($data['tone'] ?? null, ['info', 'success', 'warning', 'danger'], true) ? $data['tone'] : 'info',
            'title' => trim((string) ($data['title'] ?? '')),
        ]);

        if ($prepared === null && trim((string) ($data['title'] ?? '')) === '') {
            return null;
        }

        return $prepared ?? [
            'type' => 'callout',
            'html' => '',
            'tone' => in_array($data['tone'] ?? null, ['info', 'success', 'warning', 'danger'], true) ? $data['tone'] : 'info',
            'title' => trim((string) ($data['title'] ?? '')),
        ];
    }

    private function anchorRichText(string $html): string
    {
        $clean = HtmlSanitizer::clean($html);

        if ($clean === '') {
            return '';
        }

        if (! preg_match('/<h[23]\b/i', $clean)) {
            return $clean;
        }

        $document = new DOMDocument;
        $previous = libxml_use_internal_errors(true);
        $document->loadHTML(
            '<?xml encoding="UTF-8"><div id="content-anchor-root">'.$clean.'</div>',
            LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
        );
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $root = null;

        foreach ($document->getElementsByTagName('div') as $element) {
            if ($element->getAttribute('id') === 'content-anchor-root') {
                $root = $element;
                break;
            }
        }

        if (! $root instanceof DOMElement) {
            return $clean;
        }

        foreach (['h2', 'h3'] as $tag) {
            foreach ($root->getElementsByTagName($tag) as $heading) {
                if (! $heading instanceof DOMElement) {
                    continue;
                }

                $text = trim(preg_replace('/\s+/u', ' ', (string) $heading->textContent) ?? '');

                if ($text === '') {
                    continue;
                }

                $heading->setAttribute('id', $this->rememberHeading($text, $tag));
            }
        }

        $result = '';

        foreach ($root->childNodes as $child) {
            $result .= $document->saveHTML($child);
        }

        return trim($result);
    }

    private function rememberHeading(string $text, string $level): string
    {
        $base = Str::slug($text);
        $base = $base !== '' ? $base : 'section';
        $id = $base;
        $suffix = 2;
        $used = array_column($this->headings, 'id');

        while (in_array($id, $used, true)) {
            $id = $base.'-'.$suffix;
            $suffix++;
        }

        $this->headings[] = [
            'id' => $id,
            'text' => $text,
            'level' => in_array($level, ['h2', 'h3', 'h4'], true) ? $level : 'h2',
        ];

        return $id;
    }
}
