<?php

namespace App\Models;

use App\Enums\RedirectMatchType;
use App\Services\Redirects\RedirectMatcher;
use App\Services\Redirects\RedirectNormalizer;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UrlRedirectSource extends Model
{
    protected $fillable = [
        'url_redirect_id',
        'source_url',
        'match_type',
        'ignore_case',
        'comparison_key',
    ];

    protected $casts = [
        'ignore_case' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::saving(function (UrlRedirectSource $source): void {
            $matchType = $source->match_type instanceof RedirectMatchType
                ? $source->match_type->value
                : (string) $source->match_type;

            $source->comparison_key = app(RedirectNormalizer::class)->comparisonKey(
                (string) $source->source_url,
                $matchType,
                (bool) $source->ignore_case,
            );
        });

        $forget = static function (): void {
            RedirectMatcher::forget();
        };

        static::saved($forget);
        static::deleted($forget);
    }

    public function redirect(): BelongsTo
    {
        return $this->belongsTo(UrlRedirect::class, 'url_redirect_id');
    }

    public function matchType(): ?RedirectMatchType
    {
        return RedirectMatchType::tryParse($this->match_type);
    }
}
