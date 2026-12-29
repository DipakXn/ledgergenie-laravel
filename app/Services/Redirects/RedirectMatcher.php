<?php

namespace App\Services\Redirects;

use App\Enums\RedirectMatchType;
use App\Enums\RedirectStatus;
use App\Models\UrlRedirect;
use App\Models\UrlRedirectSource;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class RedirectMatcher
{
    public const CACHE_KEY = 'url_redirects.catalog.v1';

    public function __construct(private readonly RedirectNormalizer $normalizer) {}

    public static function forget(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    public function responseFor(Request $request): ?Response
    {
        if ($this->shouldSkip($request)) {
            return null;
        }

        try {
            $rule = $this->match($request);
        } catch (QueryException $exception) {
            if ($this->isMissingRedirectTable($exception)) {
                return null;
            }

            throw $exception;
        }

        if ($rule === null) {
            return null;
        }

        $status = RedirectStatus::tryParse($rule['status_code'] ?? null);

        if ($status === null) {
            return null;
        }

        if ($status->requiresDestination() && blank($rule['destination'] ?? null)) {
            return null;
        }

        if ($request->isMethod('GET') && isset($rule['id'])) {
            UrlRedirect::query()->whereKey($rule['id'])->increment('hit_count', 1, [
                'last_accessed_at' => now(),
            ]);
        }

        return $this->toResponse($request, $status, $rule['destination'] ?? null);
    }

    /**
     * @param  list<array<string, mixed>>  $rules
     * @return array<string, mixed>|null
     */
    public function firstMatchIn(array $rules, string $path): ?array
    {
        $rank = [
            RedirectMatchType::Exact->value => 0,
            RedirectMatchType::StartsWith->value => 1,
            RedirectMatchType::EndsWith->value => 2,
            RedirectMatchType::Contains->value => 3,
            RedirectMatchType::Regex->value => 4,
        ];

        usort($rules, function (array $left, array $right) use ($rank): int {
            $leftRank = $rank[$left['match_type'] ?? ''] ?? 9;
            $rightRank = $rank[$right['match_type'] ?? ''] ?? 9;

            if ($leftRank !== $rightRank) {
                return $leftRank <=> $rightRank;
            }

            if (($left['match_type'] ?? '') === RedirectMatchType::Regex->value) {
                return ((int) ($left['id'] ?? 0)) <=> ((int) ($right['id'] ?? 0));
            }

            return mb_strlen((string) ($right['pattern'] ?? '')) <=> mb_strlen((string) ($left['pattern'] ?? ''));
        });

        foreach ($rules as $rule) {
            if ($this->normalizer->matches($rule, $path)) {
                return $rule;
            }
        }

        return null;
    }

    private function match(Request $request): ?array
    {
        $catalog = $this->catalog();
        $path = $this->normalizer->normalizePath($request->getPathInfo());
        $exact = $catalog['exact'][$path] ?? null;

        if (is_array($exact)) {
            return $exact;
        }

        $lower = mb_strtolower($path);
        $folded = $catalog['exact'][$lower] ?? null;

        if (is_array($folded) && ($folded['ignore_case'] ?? false)) {
            return $folded;
        }

        return $this->firstMatchIn($catalog['patterns'], $path);
    }

    /**
     * @return array{exact: array<string, array<string, mixed>>, patterns: list<array<string, mixed>>}
     */
    private function catalog(): array
    {
        $cached = Cache::get(self::CACHE_KEY);

        if (is_array($cached) && isset($cached['exact'], $cached['patterns'])) {
            return $cached;
        }

        $catalog = $this->buildCatalog();
        Cache::forever(self::CACHE_KEY, $catalog);

        return $catalog;
    }

    /**
     * @return array{exact: array<string, array<string, mixed>>, patterns: list<array<string, mixed>>}
     */
    private function buildCatalog(): array
    {
        $exact = [];
        $patterns = [];

        $redirects = UrlRedirect::query()
            ->where('is_active', true)
            ->with('sources')
            ->orderBy('id')
            ->get();

        foreach ($redirects as $redirect) {
            $status = $redirect->statusCode();

            if ($status === null) {
                continue;
            }

            foreach ($redirect->sources as $source) {
                $rule = $this->ruleFromSource($redirect, $source, $status);

                if ($rule['match_type'] === RedirectMatchType::Exact->value) {
                    $exact[$rule['pattern']] ??= $rule;

                    continue;
                }

                $patterns[] = $rule;
            }
        }

        return [
            'exact' => $exact,
            'patterns' => $patterns,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function ruleFromSource(UrlRedirect $redirect, UrlRedirectSource $source, RedirectStatus $status): array
    {
        $matchType = $source->matchType()?->value ?? (string) $source->match_type;
        $pattern = $matchType === RedirectMatchType::Regex->value
            ? trim((string) $source->source_url)
            : (string) $source->comparison_key;

        return [
            'id' => $redirect->id,
            'status_code' => $status->value,
            'destination' => $redirect->destination_url,
            'match_type' => $matchType,
            'pattern' => $pattern,
            'ignore_case' => (bool) $source->ignore_case,
        ];
    }

    private function toResponse(Request $request, RedirectStatus $status, ?string $destination): Response
    {
        if (! $status->requiresDestination()) {
            $view = $status === RedirectStatus::Legal ? 'errors.451' : 'errors.410';

            return response()
                ->view($view, [], $status->value)
                ->header('X-Robots-Tag', 'noindex, follow')
                ->header('Cache-Control', 'public, max-age=300, must-revalidate');
        }

        $response = redirect()->to($this->location((string) $destination, $request), $status->value);

        if (in_array($status, [RedirectStatus::Found, RedirectStatus::Temporary], true)) {
            $response->headers->set('Cache-Control', 'private, no-store');
            $response->headers->set('Pragma', 'no-cache');

            return $response;
        }

        $response->headers->set('Cache-Control', 'public, max-age=300, must-revalidate');

        return $response;
    }

    private function location(string $destination, Request $request): string
    {
        $query = $request->getQueryString();

        if ($query === null || $query === '' || str_contains($destination, '?')) {
            return $destination;
        }

        return $destination.'?'.$query;
    }

    private function shouldSkip(Request $request): bool
    {
        if (! $request->isMethod('GET') && ! $request->isMethod('HEAD')) {
            return true;
        }

        if ($request->expectsJson() || $request->query->has('signature')) {
            return true;
        }

        $trimmed = mb_strtolower(trim(str_replace('\\', '/', $request->getPathInfo()), '/'));

        if (in_array($trimmed, ['robots.txt', 'sitemap.xml', 'llms.txt', 'favicon.ico', 'up'], true)) {
            return true;
        }

        if (preg_match('/^(?:page|post|custom)-sitemap\.xml$/', $trimmed) === 1) {
            return true;
        }

        foreach (['lg-admin', 'livewire', 'storage', 'media', 'build', 'assets', 'admin'] as $prefix) {
            if ($trimmed === $prefix || str_starts_with($trimmed, $prefix.'/')) {
                return true;
            }
        }

        return false;
    }

    private function isMissingRedirectTable(QueryException $exception): bool
    {
        $message = $exception->getMessage();

        return str_contains($message, 'url_redirects')
            || str_contains($message, 'url_redirect_sources');
    }
}
