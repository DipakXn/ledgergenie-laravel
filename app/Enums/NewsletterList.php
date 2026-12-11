<?php

namespace App\Enums;

enum NewsletterList: string
{
    case Blog = 'blog';
    case CaseStudy = 'case_study';

    public function label(): string
    {
        return match ($this) {
            self::Blog => 'Blog',
            self::CaseStudy => 'Case Studies',
        };
    }

    public function adminSourceLabel(): string
    {
        return match ($this) {
            self::Blog => 'Blog newsletter',
            self::CaseStudy => 'Case study newsletter',
        };
    }

    public function welcomeSubject(): string
    {
        return match ($this) {
            self::Blog => "You're subscribed to the LedgerGenie Blog",
            self::CaseStudy => "You're subscribed to LedgerGenie Case Studies",
        };
    }

    public function adminNotificationSubject(string $email): string
    {
        return match ($this) {
            self::Blog => 'New blog newsletter subscription - '.$email,
            self::CaseStudy => 'New case study newsletter subscription - '.$email,
        };
    }

    public static function fromPreviousUrl(?string $previous = null): self
    {
        $previous ??= url()->previous();

        if (! str_starts_with($previous, url('/'))) {
            return self::Blog;
        }

        $base = explode('#', $previous, 2)[0];
        $path = parse_url($base, PHP_URL_PATH) ?? '';

        return str_contains($path, '/case-studies') ? self::CaseStudy : self::Blog;
    }
}