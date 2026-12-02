<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMNode;

class HtmlSanitizer
{
    /**
     * Tags kept, with the attributes each tag may retain.
     *
     * @var array<string, list<string>>
     */
    private const ALLOWED = [
        'p' => [],
        'br' => [],
        'h1' => [],
        'h2' => [],
        'h3' => [],
        'h4' => [],
        'h5' => [],
        'h6' => [],
        'ul' => [],
        'ol' => [],
        'li' => [],
        'a' => ['href', 'title', 'target'],
        'blockquote' => [],
        'strong' => [],
        'b' => [],
        'em' => [],
        'i' => [],
        'u' => [],
        'code' => [],
        'pre' => [],
        'table' => [],
        'caption' => [],
        'thead' => [],
        'tbody' => [],
        'tfoot' => [],
        'tr' => [],
        'th' => ['colspan', 'rowspan'],
        'td' => ['colspan', 'rowspan'],
        'figure' => [],
        'figcaption' => [],
        'img' => ['src', 'alt', 'title', 'width', 'height'],
    ];

    /**
     * @var list<string>
     */
    private const DROP_WITH_CHILDREN = [
        'script',
        'style',
        'iframe',
        'object',
        'embed',
        'form',
        'link',
        'meta',
        'svg',
        'math',
    ];

    public static function safeUrl(?string $url): ?string
    {
        $url = trim((string) $url);

        return self::isSafeUrl($url) ? $url : null;
    }

    public static function clean(?string $html): string
    {
        $html = trim((string) $html);

        if ($html === '') {
            return '';
        }

        $document = new DOMDocument;
        $previous = libxml_use_internal_errors(true);
        $document->loadHTML(
            '<?xml encoding="UTF-8"><div id="html-sanitizer-root">'.$html.'</div>',
            LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
        );
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $root = null;

        foreach ($document->getElementsByTagName('div') as $element) {
            if ($element->getAttribute('id') === 'html-sanitizer-root') {
                $root = $element;
                break;
            }
        }

        if (! $root instanceof DOMElement) {
            return '';
        }

        self::sanitizeChildren($root);

        $result = '';

        foreach ($root->childNodes as $child) {
            $result .= $document->saveHTML($child);
        }

        return trim($result);
    }

    private static function sanitizeChildren(DOMNode $parent): void
    {
        $children = [];

        foreach ($parent->childNodes as $child) {
            $children[] = $child;
        }

        foreach ($children as $child) {
            if (! $child instanceof DOMElement) {
                if ($child->nodeType !== XML_TEXT_NODE) {
                    $parent->removeChild($child);
                }

                continue;
            }

            $tag = strtolower($child->nodeName);

            if (in_array($tag, self::DROP_WITH_CHILDREN, true)) {
                $parent->removeChild($child);

                continue;
            }

            if (! isset(self::ALLOWED[$tag])) {
                self::sanitizeChildren($child);

                while ($child->firstChild) {
                    $parent->insertBefore($child->firstChild, $child);
                }

                $parent->removeChild($child);

                continue;
            }

            self::filterAttributes($child, self::ALLOWED[$tag]);

            if (($tag === 'img' && ! $child->hasAttribute('src')) || ($tag === 'a' && self::dropEmptyLink($child))) {
                self::unwrap($parent, $child);

                continue;
            }

            self::sanitizeChildren($child);
        }
    }

    /**
     * @param  list<string>  $allowed
     */
    private static function filterAttributes(DOMElement $element, array $allowed): void
    {
        $remove = [];

        foreach ($element->attributes ?? [] as $attribute) {
            $name = strtolower($attribute->name);

            if (str_starts_with($name, 'on') || ! in_array($name, $allowed, true)) {
                $remove[] = $attribute->name;
            }
        }

        foreach ($remove as $name) {
            $element->removeAttribute($name);
        }

        if ($element->hasAttribute('href') && ! self::isSafeUrl($element->getAttribute('href'))) {
            $element->removeAttribute('href');
        }

        if ($element->hasAttribute('src') && ! self::isSafeUrl($element->getAttribute('src'))) {
            $element->removeAttribute('src');
        }

        foreach (['width', 'height', 'colspan', 'rowspan'] as $numeric) {
            if (! $element->hasAttribute($numeric)) {
                continue;
            }

            $value = $element->getAttribute($numeric);

            if (! preg_match('/^[0-9]{1,4}$/', $value)) {
                $element->removeAttribute($numeric);
            }
        }

        if ($element->hasAttribute('target')) {
            $target = strtolower($element->getAttribute('target'));

            if ($target === '_blank') {
                $element->setAttribute('target', '_blank');
                $element->setAttribute('rel', 'noopener noreferrer');
            } else {
                $element->removeAttribute('target');
            }
        }
    }

    private static function dropEmptyLink(DOMElement $element): bool
    {
        return strtolower($element->nodeName) === 'a' && ! $element->hasAttribute('href');
    }

    private static function unwrap(DOMNode $parent, DOMElement $element): void
    {
        self::sanitizeChildren($element);

        while ($element->firstChild) {
            $parent->insertBefore($element->firstChild, $element);
        }

        $parent->removeChild($element);
    }

    private static function isSafeUrl(string $url): bool
    {
        $url = trim(html_entity_decode(rawurldecode($url), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
        $url = preg_replace('/[\x00-\x20]+/u', '', $url) ?? $url;

        if ($url === '' || str_starts_with($url, '//') || str_starts_with($url, '\\')) {
            return false;
        }

        if (preg_match('#^[a-z][a-z0-9+.-]*:#i', $url) === 1) {
            $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));

            return in_array($scheme, ['http', 'https'], true);
        }

        return ! str_contains($url, '\\');
    }
}
