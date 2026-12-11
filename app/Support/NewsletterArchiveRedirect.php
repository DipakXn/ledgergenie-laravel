<?php

namespace App\Support;

class NewsletterArchiveRedirect
{
    public static function url(?string $previous = null): string
    {
        $previous ??= url()->previous();

        if (! str_starts_with($previous, url('/'))) {
            $previous = route('blogs.index');
        }

        $base = explode('#', $previous, 2)[0];
        $path = parse_url($base, PHP_URL_PATH) ?? '';
        $fragment = str_contains($path, '/case-studies') ? 'case-study-newsletter' : 'blog-newsletter';

        return $base.'#'.$fragment;
    }
}