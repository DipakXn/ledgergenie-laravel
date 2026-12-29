<?php

namespace App\Support\Frontend;

final class ResourcesMenu
{
    /**
     * @return list<array{title: string, description: string, route: string, active: list<string>, icon: string, tone: string}>
     */
    public static function items(): array
    {
        $items = config('resources-menu.items');

        if (is_array($items) && $items !== []) {
            return $items;
        }

        return [
            [
                'title' => 'Blog',
                'description' => 'Insights, updates, and guides for accounting teams.',
                'route' => 'blogs.index',
                'active' => ['blogs.index', 'blog.show'],
                'icon' => 'document',
                'tone' => 'blue',
            ],
            [
                'title' => 'Case Studies',
                'description' => 'Real results from firms automating bookkeeping with LedgerGenie.',
                'route' => 'case-studies.index',
                'active' => ['case-studies.index', 'case-study.show'],
                'icon' => 'shield',
                'tone' => 'green',
            ],
        ];
    }
}