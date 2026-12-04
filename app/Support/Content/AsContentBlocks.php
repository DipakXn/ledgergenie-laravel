<?php

namespace App\Support\Content;

use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Database\Eloquent\Model;

/**
 * @implements CastsAttributes<list<array{type: string, data: array<string, mixed>}>, mixed>
 */
class AsContentBlocks implements CastsAttributes
{
    public function get(Model $model, string $key, mixed $value, array $attributes): array
    {
        return array_values(array_filter(
            ContentBlocks::interpret($value),
            fn (array $block): bool => $block['type'] !== ContentBlocks::HTML_CODE,
        ));
    }

    public function set(Model $model, string $key, mixed $value, array $attributes): ?string
    {
        $blocks = ContentBlocks::prepareForStorage($value);

        if ($blocks === []) {
            return null;
        }

        return json_encode(
            $blocks,
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR
        );
    }
}
