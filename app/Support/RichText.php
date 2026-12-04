<?php

namespace App\Support;

final class RichText
{
    /**
     * True when the value has no readable text and no image.
     *
     * Filament's rich editor keeps a TipTap document in the form state and
     * stores HTML on the model. Both shapes count as the saved post body.
     */
    public static function isBlank(mixed $value): bool
    {
        return self::plainText($value) === '' && ! self::containsMedia($value);
    }

    public static function plainText(mixed $value): string
    {
        if (is_array($value)) {
            return self::normalizeText(self::textFromNode($value));
        }

        if (! is_string($value)) {
            return '';
        }

        $trimmed = trim($value);

        if ($trimmed === '') {
            return '';
        }

        $decoded = json_decode($trimmed, true);

        if (is_array($decoded) && (($decoded['type'] ?? null) === 'doc')) {
            return self::normalizeText(self::textFromNode($decoded));
        }

        return self::normalizeText(html_entity_decode(strip_tags($trimmed), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
    }

    public static function containsMedia(mixed $value): bool
    {
        if (is_array($value)) {
            return self::nodeHasType($value, ['image']);
        }

        if (! is_string($value) || trim($value) === '') {
            return false;
        }

        $decoded = json_decode(trim($value), true);

        if (is_array($decoded) && (($decoded['type'] ?? null) === 'doc')) {
            return self::nodeHasType($decoded, ['image']);
        }

        return preg_match('/<img\b/i', $value) === 1;
    }

    /**
     * @param  array<string, mixed>  $node
     */
    private static function textFromNode(array $node): string
    {
        $text = '';

        if (isset($node['text']) && is_string($node['text'])) {
            $text .= $node['text'];
        }

        $children = $node['content'] ?? null;

        if (! is_array($children)) {
            return $text;
        }

        foreach ($children as $child) {
            if (is_array($child)) {
                $text .= self::textFromNode($child);
            }
        }

        return $text;
    }

    /**
     * @param  array<string, mixed>  $node
     * @param  list<string>  $types
     */
    private static function nodeHasType(array $node, array $types): bool
    {
        if (isset($node['type']) && is_string($node['type']) && in_array($node['type'], $types, true)) {
            return true;
        }

        $children = $node['content'] ?? null;

        if (! is_array($children)) {
            return false;
        }

        foreach ($children as $child) {
            if (is_array($child) && self::nodeHasType($child, $types)) {
                return true;
            }
        }

        return false;
    }

    private static function normalizeText(string $text): string
    {
        $text = str_replace("\u{00A0}", ' ', $text);

        return trim($text);
    }
}
