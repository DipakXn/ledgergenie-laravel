<?php

namespace App\Services\Redirects;

use App\Enums\RedirectMatchType;
use App\Enums\RedirectStatus;
use App\Models\Page;
use App\Models\UrlRedirect;
use App\Models\UrlRedirectSource;
use App\Modules\Blog\Models\Article;
use App\Modules\CaseStudies\Models\CaseStudy;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\ValidationException;

class UrlRedirectValidator
{
    public function __construct(
        private readonly RedirectNormalizer $normalizer,
        private readonly RedirectMatcher $matcher,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    public function validate(array $data, ?int $ignoreId = null): array
    {
        $status = RedirectStatus::tryParse($data['status_code'] ?? null);
        $errors = [];

        if ($status === null) {
            $this->addError($errors, 'status_code', 'Choose a redirect type.');
            throw ValidationException::withMessages($errors);
        }

        $isActive = $this->isActive($data['is_active'] ?? true);
        $destination = $this->destination($data['destination_url'] ?? null, $status, $errors);
        $sources = $this->sources($data['sources'] ?? null, $errors);

        if ($errors !== []) {
            throw ValidationException::withMessages($errors);
        }

        $prepared = [];
        $seen = [];

        foreach ($sources as $key => $source) {
            $prepared[$key] = $this->prepareSource($source, $key, $ignoreId, $errors);
            $token = $prepared[$key]['type']."\0".$prepared[$key]['key'];

            if (isset($seen[$token])) {
                $this->addError($errors, "sources.{$key}.source_url", 'A redirect for this source URL already exists.');
                $this->addError($errors, 'sources', 'A redirect for this source URL already exists.');
            }

            $seen[$token] = true;
        }

        if ($destination['error'] !== null) {
            $this->addError($errors, 'destination_url', $destination['error']);
        }

        if ($errors !== []) {
            throw ValidationException::withMessages($errors);
        }

        $internal = $destination['internal'];

        if ($internal !== null) {
            foreach ($prepared as $key => $source) {
                if ($this->normalizer->matches($source['rule'], $internal)) {
                    $this->addError($errors, 'destination_url', 'The destination matches a source URL on this redirect.');
                    $this->addError($errors, "sources.{$key}.source_url", 'The destination matches a source URL on this redirect.');
                }
            }
        }

        if ($isActive && $internal !== null && $errors === []) {
            $loop = $this->loopMessage($prepared, $internal, $ignoreId, $isActive);

            if ($loop !== null) {
                $this->addError($errors, 'destination_url', $loop);
            }
        }

        if ($errors !== []) {
            throw ValidationException::withMessages($errors);
        }

        $data['status_code'] = $status->value;
        $data['is_active'] = $isActive;
        $data['destination_url'] = $status->requiresDestination() ? $destination['stored'] : null;

        return $data;
    }

    public function assertRestorable(UrlRedirect $redirect): void
    {
        $redirect->loadMissing('sources');

        $this->validate([
            'status_code' => $redirect->statusCode()?->value,
            'is_active' => $redirect->is_active,
            'destination_url' => $redirect->destination_url,
            'sources' => $redirect->sources->map(fn (UrlRedirectSource $source): array => [
                'source_url' => $source->source_url,
                'match_type' => $source->matchType()?->value ?? $source->match_type,
                'ignore_case' => $source->ignore_case,
            ])->all(),
        ], $redirect->id);
    }

    /**
     * @param  array<string, string>  $errors
     */
    private function addError(array &$errors, string $field, string $message): void
    {
        $errors[$field] ??= $message;
        $errors['data.'.$field] ??= $message;
    }

    private function isActive(mixed $value): bool
    {
        if (is_bool($value)) {
            return $value;
        }

        if (is_int($value)) {
            return $value === 1;
        }

        if (is_string($value)) {
            return in_array(strtolower($value), ['1', 'true', 'on', 'yes'], true);
        }

        return false;
    }

    /**
     * @param  array<string, string>  $errors
     * @return array{error: ?string, internal: ?string, stored: ?string}
     */
    private function destination(mixed $value, RedirectStatus $status, array &$errors): array
    {
        $destination = trim((string) ($value ?? ''));

        if (! $status->requiresDestination()) {
            return ['error' => null, 'internal' => null, 'stored' => null];
        }

        if ($destination === '') {
            $this->addError($errors, 'destination_url', 'Enter a destination URL.');

            return ['error' => 'Enter a destination URL.', 'internal' => null, 'stored' => null];
        }

        $parsed = $this->parseDestination($destination);

        if ($parsed['error'] !== null) {
            $this->addError($errors, 'destination_url', $parsed['error']);
        }

        return $parsed;
    }

    /**
     * @return array{error: ?string, internal: ?string, stored: ?string}
     */
    private function parseDestination(string $destination): array
    {
        $lower = mb_strtolower($destination);

        if (
            str_starts_with($lower, 'javascript:')
            || str_starts_with($lower, 'data:')
            || str_starts_with($destination, '//')
        ) {
            return $this->invalidDestination();
        }

        if (str_starts_with($destination, '/')) {
            $parts = parse_url($destination);

            if (! is_array($parts)) {
                return $this->invalidDestination();
            }

            $path = (string) ($parts['path'] ?? '');

            if ($path === '' || str_starts_with($path, '//') || $this->normalizer->isReservedPath($path)) {
                return $this->invalidDestination();
            }

            $normalized = $this->normalizer->normalizePath($path);
            $query = isset($parts['query']) && $parts['query'] !== '' ? '?'.$parts['query'] : '';

            return [
                'error' => null,
                'internal' => $normalized,
                'stored' => $normalized.$query,
            ];
        }

        if (! preg_match('#^https?://#i', $destination)) {
            return $this->invalidDestination();
        }

        if (filter_var($destination, FILTER_VALIDATE_URL) === false) {
            return $this->invalidDestination();
        }

        $parts = parse_url($destination);
        $host = mb_strtolower((string) ($parts['host'] ?? ''));
        $appHost = mb_strtolower((string) parse_url((string) config('app.url'), PHP_URL_HOST));

        if ($host !== '' && $appHost !== '' && $host === $appHost) {
            $path = (string) ($parts['path'] ?? '/');

            if ($this->normalizer->isReservedPath($path)) {
                return $this->invalidDestination();
            }

            $normalized = $this->normalizer->normalizePath($path);
            $query = isset($parts['query']) && $parts['query'] !== '' ? '?'.$parts['query'] : '';

            return [
                'error' => null,
                'internal' => $normalized,
                'stored' => $normalized.$query,
            ];
        }

        return [
            'error' => null,
            'internal' => null,
            'stored' => $destination,
        ];
    }

    /**
     * @return array{error: string, internal: null, stored: null}
     */
    private function invalidDestination(): array
    {
        return [
            'error' => 'Enter a path starting with / or an http(s) URL.',
            'internal' => null,
            'stored' => null,
        ];
    }

    /**
     * @param  array<string, string>  $errors
     * @return array<int|string, array<string, mixed>>
     */
    private function sources(mixed $sources, array &$errors): array
    {
        if (! is_array($sources) || $sources === []) {
            $this->addError($errors, 'sources', 'Add at least one source URL.');

            return [];
        }

        $items = [];

        foreach ($sources as $key => $source) {
            if (! is_array($source)) {
                $this->addError($errors, "sources.{$key}.source_url", 'Enter a source URL.');

                continue;
            }

            $items[$key] = $source;
        }

        if ($items === []) {
            $this->addError($errors, 'sources', 'Add at least one source URL.');
        }

        return $items;
    }

    /**
     * @param  array<string, mixed>  $source
     * @param  array<string, string>  $errors
     * @return array{rule: array<string, mixed>, type: string, key: string}
     */
    private function prepareSource(array $source, int|string $key, ?int $ignoreId, array &$errors): array
    {
        $field = "sources.{$key}.source_url";
        $raw = trim((string) ($source['source_url'] ?? ''));
        $type = RedirectMatchType::tryParse($source['match_type'] ?? null);
        $ignoreCase = $this->isActive($source['ignore_case'] ?? false);

        if ($type === null) {
            $this->addError($errors, "sources.{$key}.match_type", 'Choose how this source URL should match.');
            $type = RedirectMatchType::Exact;
        }

        $formatError = $this->sourceFormatError($raw, $type);

        if ($formatError !== null) {
            $this->addError($errors, $field, $formatError);
        }

        $comparisonKey = $this->normalizer->comparisonKey($raw, $type->value, $ignoreCase);

        if ($formatError === null && $type === RedirectMatchType::Exact) {
            $live = $this->liveUrlError($comparisonKey);

            if ($live !== null) {
                $this->addError($errors, $field, $live);
            }
        }

        if ($formatError === null && $this->isDuplicate($type->value, $comparisonKey, $ignoreId)) {
            $this->addError($errors, $field, 'A redirect for this source URL already exists.');
            $this->addError($errors, 'sources', 'A redirect for this source URL already exists.');
        }

        return [
            'type' => $type->value,
            'key' => $comparisonKey,
            'rule' => [
                'id' => 0,
                'match_type' => $type->value,
                'pattern' => $type === RedirectMatchType::Regex ? $raw : $comparisonKey,
                'ignore_case' => $ignoreCase,
                'internal_path' => null,
            ],
        ];
    }

    private function sourceFormatError(string $source, RedirectMatchType $type): ?string
    {
        if ($source === '') {
            return 'Enter a source URL.';
        }

        if (str_contains($source, '\\') || str_contains($source, '?') || str_contains($source, ' ') || str_contains($source, '#')) {
            return 'Source URLs must be a path without a query string or fragment.';
        }

        if (preg_match('#^[a-z][a-z0-9+.-]*:#i', $source) === 1 || str_starts_with($source, '//')) {
            return 'Source URLs must be a site path starting with /.';
        }

        if (! str_starts_with($source, '/')) {
            return 'Source URLs must start with /.';
        }

        if ($type === RedirectMatchType::Regex) {
            $regexError = $this->regexError($source);

            if ($regexError !== null) {
                return $regexError;
            }

            if ($this->normalizer->isReservedSource($source, $type->value)) {
                return 'That path is reserved and cannot be redirected.';
            }

            return null;
        }

        $normalized = $type === RedirectMatchType::Exact
            ? $this->normalizer->normalizePath($source)
            : $this->normalizer->normalizePattern($source);

        if (mb_strlen($normalized) < 2) {
            return 'Enter a more specific source URL.';
        }

        if (mb_strlen($normalized) > 255) {
            return 'Source URLs must be 255 characters or fewer.';
        }

        if ($this->normalizer->isReservedSource($source, $type->value)) {
            return 'That path is reserved and cannot be redirected.';
        }

        return null;
    }

    private function regexError(string $pattern): ?string
    {
        if (mb_strlen($pattern) < 2) {
            return 'Enter a more specific source URL.';
        }

        if (mb_strlen($pattern) > 200) {
            return 'Regular expressions must be 200 characters or fewer.';
        }

        if (str_contains($pattern, '#')) {
            return 'Regular expressions cannot contain #.';
        }

        if (preg_match('/\([^)]*(?:[+*]|\{[^}]*\})[^)]*\)(?:[+*]|\{)/', $pattern) === 1) {
            return 'That regular expression is too broad to run safely.';
        }

        $empty = @preg_match('#'.$pattern.'#u', '');

        if ($empty === false) {
            return 'That regular expression is not valid.';
        }

        if ($empty === 1) {
            return 'That regular expression matches an empty path.';
        }

        return null;
    }

    private function liveUrlError(string $comparisonKey): ?string
    {
        $normalized = $this->normalizer->normalizePath($comparisonKey);
        $candidates = array_unique([$normalized, mb_strtolower($normalized)]);

        foreach ($candidates as $path) {
            if (isset($this->staticPaths()[$path])) {
                return 'That URL is already served by the site, so a redirect would not run.';
            }

            $slug = trim($path, '/');
            $slug = $slug === '' ? '/' : $slug;

            if (Page::published()->where('slug', $slug)->exists()) {
                return 'That URL is already served by a published page.';
            }

            if (preg_match('#^blog/([a-z0-9]+(?:-[a-z0-9]+)*)$#', $slug, $matches) === 1) {
                if (Article::published()->where('slug', $matches[1])->exists()) {
                    return 'That URL is already served by a published article.';
                }
            }

            if (preg_match('#^case-study/([a-z0-9]+(?:-[a-z0-9]+)*)$#', $slug, $matches) === 1) {
                if (CaseStudy::published()->where('slug', $matches[1])->exists()) {
                    return 'That URL is already served by a published case study.';
                }
            }
        }

        return null;
    }

    /**
     * @return array<string, true>
     */
    private function staticPaths(): array
    {
        $paths = [];

        foreach (Route::getRoutes() as $route) {
            if (! in_array('GET', $route->methods(), true)) {
                continue;
            }

            if ($route->getName() === 'page.show' || str_contains($route->uri(), '{')) {
                continue;
            }

            $normalized = $this->normalizer->normalizePath('/'.ltrim($route->uri(), '/'));
            $paths[$normalized] = true;
            $paths[mb_strtolower($normalized)] = true;
        }

        return $paths;
    }

    private function isDuplicate(string $matchType, string $comparisonKey, ?int $ignoreId): bool
    {
        return UrlRedirectSource::query()
            ->where('match_type', $matchType)
            ->where('comparison_key', $comparisonKey)
            ->whereHas('redirect', function ($query) use ($ignoreId): void {
                if ($ignoreId !== null) {
                    $query->whereKeyNot($ignoreId);
                }
            })
            ->exists();
    }

    /**
     * @param  array<int|string, array{rule: array<string, mixed>}>  $sources
     */
    private function loopMessage(array $sources, string $internal, ?int $ignoreId, bool $isActive): ?string
    {
        if (! $isActive) {
            return null;
        }

        $rules = $this->activeRules($ignoreId);

        foreach ($sources as $source) {
            $rule = $source['rule'];
            $rule['internal_path'] = $internal;
            $rules[] = $rule;
        }

        $seen = [];
        $cursor = $internal;

        for ($hop = 0; $hop < 20; $hop++) {
            if (isset($seen[$cursor])) {
                return 'This redirect creates a loop.';
            }

            $seen[$cursor] = true;
            $matched = $this->matcher->firstMatchIn($rules, $cursor);

            if ($matched === null || blank($matched['internal_path'] ?? null)) {
                return null;
            }

            $cursor = (string) $matched['internal_path'];
        }

        return 'This redirect creates a loop.';
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function activeRules(?int $ignoreId): array
    {
        $query = UrlRedirect::query()
            ->where('is_active', true)
            ->with('sources')
            ->orderBy('id');

        if ($ignoreId !== null) {
            $query->whereKeyNot($ignoreId);
        }

        $rules = [];

        foreach ($query->get() as $redirect) {
            $status = $redirect->statusCode();
            $internal = null;

            if ($status?->requiresDestination() && filled($redirect->destination_url)) {
                $parsed = $this->parseDestination((string) $redirect->destination_url);
                $internal = $parsed['internal'];
            }

            foreach ($redirect->sources as $source) {
                $matchType = $source->matchType()?->value ?? (string) $source->match_type;
                $rules[] = [
                    'id' => $redirect->id,
                    'match_type' => $matchType,
                    'pattern' => $matchType === RedirectMatchType::Regex->value
                        ? trim((string) $source->source_url)
                        : (string) $source->comparison_key,
                    'ignore_case' => (bool) $source->ignore_case,
                    'internal_path' => $internal,
                ];
            }
        }

        return $rules;
    }
}
