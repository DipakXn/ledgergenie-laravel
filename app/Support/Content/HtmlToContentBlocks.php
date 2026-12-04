<?php

namespace App\Support\Content;

use App\Support\HtmlSanitizer;
use DOMDocument;
use DOMElement;
use DOMNode;

final class HtmlToContentBlocks
{
    /**
     * Turn sanitized pasted HTML into native builder blocks.
     * The HTML Code block itself is never returned.
     *
     * @return list<array{type: string, data: array<string, mixed>}>
     */
    public static function convert(?string $html): array
    {
        $clean = HtmlSanitizer::clean($html);

        if ($clean === '') {
            return [];
        }

        $document = new DOMDocument;
        $previous = libxml_use_internal_errors(true);
        $document->loadHTML(
            '<?xml encoding="UTF-8"><div id="html-to-blocks-root">'.$clean.'</div>',
            LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
        );
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $root = null;

        foreach ($document->getElementsByTagName('div') as $element) {
            if ($element->getAttribute('id') === 'html-to-blocks-root') {
                $root = $element;
                break;
            }
        }

        if (! $root instanceof DOMElement) {
            return [];
        }

        $blocks = [];
        self::consumeChildren($root, $blocks);

        return ContentBlocks::prepareForStorage($blocks);
    }

    /**
     * @param  list<array{type: string, data: array<string, mixed>}>  $blocks
     */
    private static function consumeChildren(DOMNode $parent, array &$blocks): void
    {
        foreach ($parent->childNodes as $child) {
            self::consume($child, $blocks);
        }
    }

    /**
     * @param  list<array{type: string, data: array<string, mixed>}>  $blocks
     */
    private static function consume(DOMNode $node, array &$blocks): void
    {
        if (! $node instanceof DOMElement) {
            $text = trim((string) $node->textContent);

            if ($text !== '') {
                $blocks[] = self::paragraph('<p>'.e($text).'</p>');
            }

            return;
        }

        $tag = strtolower($node->nodeName);

        if (in_array($tag, ['div', 'section', 'article', 'main', 'header', 'footer'], true)) {
            self::consumeChildren($node, $blocks);

            return;
        }

        if (preg_match('/^h([1-6])$/', $tag, $match) === 1) {
            $text = self::text($node);

            if ($text === '') {
                return;
            }

            $level = (int) $match[1];
            $stored = match (true) {
                $level <= 2 => 'h2',
                $level === 3 => 'h3',
                default => 'h4',
            };

            $blocks[] = [
                'type' => 'heading',
                'data' => [
                    'text' => $text,
                    'level' => $stored,
                    'align' => 'left',
                ],
            ];

            return;
        }

        if ($tag === 'blockquote') {
            $text = self::text($node);

            if ($text === '') {
                return;
            }

            $blocks[] = [
                'type' => 'quote',
                'data' => [
                    'quote' => $text,
                    'author' => '',
                    'role' => '',
                ],
            ];

            return;
        }

        if ($tag === 'pre') {
            $source = trim((string) $node->textContent);

            if ($source === '') {
                return;
            }

            $blocks[] = [
                'type' => 'code',
                'data' => [
                    'language' => 'plaintext',
                    'filename' => '',
                    'source' => $source,
                ],
            ];

            return;
        }

        if ($tag === 'table') {
            $table = self::table($node);

            if ($table !== null) {
                $blocks[] = $table;
            }

            return;
        }

        if ($tag === 'img') {
            self::consumeImage($node, null, $blocks);

            return;
        }

        if ($tag === 'figure') {
            $image = self::firstImage($node);
            $caption = '';

            foreach ($node->getElementsByTagName('figcaption') as $figcaption) {
                $caption = self::text($figcaption);
                break;
            }

            if ($image instanceof DOMElement) {
                self::consumeImage($image, $caption, $blocks, $node);

                return;
            }

            self::paragraphNode($node, $blocks);

            return;
        }

        if ($tag === 'p' && self::onlyImage($node) instanceof DOMElement) {
            self::consumeImage(self::onlyImage($node), null, $blocks, $node);

            return;
        }

        if (in_array($tag, ['p', 'ul', 'ol'], true)) {
            self::paragraphNode($node, $blocks);

            return;
        }

        if (self::hasElementChild($node)) {
            self::consumeChildren($node, $blocks);

            return;
        }

        self::paragraphNode($node, $blocks);
    }

    /**
     * @param  list<array{type: string, data: array<string, mixed>}>  $blocks
     */
    private static function consumeImage(DOMElement $image, ?string $caption, array &$blocks, ?DOMElement $fallback = null): void
    {
        $path = self::managedPath($image->getAttribute('src'));

        if ($path !== null) {
            $blocks[] = [
                'type' => 'image',
                'data' => [
                    'image' => $path,
                    'alt' => self::text($image->getAttribute('alt')),
                    'caption' => $caption ?? '',
                ],
            ];

            return;
        }

        self::paragraphNode($fallback ?? $image, $blocks);
    }

    /**
     * @return array{type: string, data: array<string, mixed>}|null
     */
    private static function table(DOMElement $table): ?array
    {
        $caption = '';

        foreach ($table->getElementsByTagName('caption') as $captionNode) {
            $caption = self::text($captionNode);
            break;
        }

        $parsedRows = [];

        foreach ($table->getElementsByTagName('tr') as $row) {
            if (! $row instanceof DOMElement || ! self::isDirectTableRow($table, $row)) {
                continue;
            }

            $cells = [];
            $header = true;

            foreach ($row->childNodes as $cell) {
                if (! $cell instanceof DOMElement || ! in_array(strtolower($cell->nodeName), ['td', 'th'], true)) {
                    continue;
                }

                if (strtolower($cell->nodeName) !== 'th') {
                    $header = false;
                }

                $cells[] = self::text($cell);
            }

            if ($cells !== []) {
                $parsedRows[] = ['header' => $header, 'cells' => $cells];
            }
        }

        if ($parsedRows === []) {
            return null;
        }

        $headers = [];
        $body = $parsedRows;

        if ($parsedRows[0]['header'] || count($parsedRows) > 1) {
            $headers = array_map(
                fn (string $cell): array => ['text' => $cell],
                array_shift($body)['cells']
            );
        }

        return [
            'type' => 'table',
            'data' => [
                'caption' => $caption,
                'headers' => $headers,
                'rows' => array_map(
                    fn (array $row): array => [
                        'cells' => array_map(
                            fn (string $cell): array => ['text' => $cell],
                            $row['cells']
                        ),
                    ],
                    $body
                ),
            ],
        ];
    }

    private static function isDirectTableRow(DOMElement $table, DOMElement $row): bool
    {
        $parent = $row->parentNode;

        if (! $parent instanceof DOMElement) {
            return false;
        }

        if ($parent === $table) {
            return true;
        }

        return $parent->parentNode === $table
            && in_array(strtolower($parent->nodeName), ['thead', 'tbody', 'tfoot'], true);
    }

    /**
     * @param  list<array{type: string, data: array<string, mixed>}>  $blocks
     */
    private static function paragraphNode(DOMElement $node, array &$blocks): void
    {
        $html = trim((string) $node->ownerDocument?->saveHTML($node));
        $clean = HtmlSanitizer::clean($html);

        if ($clean === '' || trim(strip_tags($clean)) === '' && ! str_contains($clean, '<img')) {
            return;
        }

        $blocks[] = self::paragraph($clean);
    }

    /**
     * @return array{type: string, data: array<string, mixed>}
     */
    private static function paragraph(string $html): array
    {
        return [
            'type' => 'paragraph',
            'data' => ['content' => $html],
        ];
    }

    private static function onlyImage(DOMElement $node): ?DOMElement
    {
        $image = null;

        foreach ($node->childNodes as $child) {
            if (! $child instanceof DOMElement) {
                if (trim((string) $child->textContent) !== '') {
                    return null;
                }

                continue;
            }

            if (strtolower($child->nodeName) !== 'img' || $image instanceof DOMElement) {
                return null;
            }

            $image = $child;
        }

        return $image;
    }

    private static function firstImage(DOMElement $node): ?DOMElement
    {
        foreach ($node->getElementsByTagName('img') as $image) {
            return $image instanceof DOMElement ? $image : null;
        }

        return null;
    }

    private static function hasElementChild(DOMNode $node): bool
    {
        foreach ($node->childNodes as $child) {
            if ($child instanceof DOMElement) {
                return true;
            }
        }

        return false;
    }

    private static function managedPath(string $src): ?string
    {
        if (preg_match('#content-blocks/[A-Za-z0-9][A-Za-z0-9._/-]*#', $src, $match) !== 1) {
            return null;
        }

        return ContentBlocks::isManagedPath($match[0]) ? $match[0] : null;
    }

    private static function text(DOMNode|string $value): string
    {
        $text = trim(preg_replace('/\s+/u', ' ', strip_tags(is_string($value) ? $value : (string) $value->textContent)) ?? '');

        return str_replace("\0", '', $text);
    }
}
