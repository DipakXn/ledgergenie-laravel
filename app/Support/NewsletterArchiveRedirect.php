<?php

namespace App\Support;

use App\Enums\NewsletterList;

class NewsletterArchiveRedirect
{
    public static function url(?string $previous = null): string
    {
        $previous ??= url()->previous();

        if (! str_starts_with($previous, url('/'))) {
            $previous = route('blogs.index');
        }

        $base = explode('#', $previous, 2)[0];
        $fragment = self::listFromPrevious($previous) === NewsletterList::CaseStudy
            ? 'case-study-newsletter'
            : 'blog-newsletter';

        return $base.'#'.$fragment;
    }

    public static function listFromPrevious(?string $previous = null): NewsletterList
    {
        return NewsletterList::fromPreviousUrl($previous);
    }
}