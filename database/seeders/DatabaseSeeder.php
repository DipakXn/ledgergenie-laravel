<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\WebsiteSetting;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed default Admin User
        User::updateOrCreate(
            ['email' => 'admin@ledgergenie.ai'],
            [
                'name' => 'LedgerGenie Admin',
                'password' => bcrypt('password'),
                'role' => 'super_admin',
            ]
        );

        // Seed default website settings
        $settings = [
            'site_name'                 => ['value' => 'LedgerGenie', 'group' => 'general'],
            'logo_url'                  => ['value' => '', 'group' => 'general'],
            'favicon_url'               => ['value' => '', 'group' => 'general'],
            'apple_touch_icon_url'      => ['value' => '', 'group' => 'general'],
            'contact_email'             => ['value' => 'contact@ledgergenie.ai', 'group' => 'contact'],
            'contact_phone'             => ['value' => '+1 (800) 555-GENIE', 'group' => 'contact'],
            'contact_address'           => ['value' => '123 AI Boulevard, Suite 100, San Francisco, CA 94107', 'group' => 'contact'],
            'social_linkedin'           => ['value' => 'https://linkedin.com/company/ledgergenie', 'group' => 'social'],
            'social_facebook'           => ['value' => 'https://facebook.com/ledgergenie', 'group' => 'social'],
            'social_instagram'          => ['value' => 'https://instagram.com/ledgergenie', 'group' => 'social'],
            'social_twitter'            => ['value' => 'https://x.com/ledgergenie', 'group' => 'social'],
            'social_youtube'            => ['value' => 'https://youtube.com/@ledgergenie', 'group' => 'social'],

            // Global SEO Defaults
            'seo_default_title'         => ['value' => 'Ledger Genie | AI Bookkeeping Automation for CPA Firms and SMBs', 'group' => 'seo'],
            'seo_default_description'   => ['value' => 'Built for CPA firms and growing SMBs - Ledger Genie automates 90% of bookkeeping with AI-driven categorization, intelligent reconciliation, and real-time QuickBooks sync. Manage multiple clients effortlessly.', 'group' => 'seo'],
            'seo_default_author'        => ['value' => 'LedgerGenie Team', 'group' => 'seo'],
            'seo_default_publisher'     => ['value' => 'LedgerGenie', 'group' => 'seo'],
            'seo_default_language'      => ['value' => 'en-US', 'group' => 'seo'],
            'seo_default_charset'       => ['value' => 'UTF-8', 'group' => 'seo'],
            'seo_default_viewport'      => ['value' => 'width=device-width, initial-scale=1', 'group' => 'seo'],
            'seo_theme_color'           => ['value' => '#2e2e80', 'group' => 'seo'],
            'seo_xfn_profile'           => ['value' => 'https://gmpg.org/xfn/11', 'group' => 'seo'],
            'seo_apple_mobile_web_app_title' => ['value' => 'Ledger Genie', 'group' => 'seo'],

            // Open Graph Defaults
            'og_site_name'              => ['value' => 'LedgerGenie.Ai', 'group' => 'seo'],
            'og_locale'                 => ['value' => 'en_US', 'group' => 'seo'],
            'og_type'                   => ['value' => 'website', 'group' => 'seo'],
            'og_default_image_alt'      => ['value' => 'LedgerGenie - Intelligent Bookkeeping Automation', 'group' => 'seo'],
            'og_image_width'            => ['value' => '1200', 'group' => 'seo'],
            'og_image_height'           => ['value' => '630', 'group' => 'seo'],

            // Twitter Defaults
            'twitter_card_type'         => ['value' => 'summary_large_image', 'group' => 'seo'],
            'twitter_site'              => ['value' => '@ledgergenie', 'group' => 'seo'],
            'twitter_creator'           => ['value' => '@ledgergenie', 'group' => 'seo'],
            'twitter_label1'            => ['value' => 'Written by', 'group' => 'seo'],
            'twitter_data1'             => ['value' => 'ledgergenie_admin', 'group' => 'seo'],
            'twitter_label2'            => ['value' => 'Time to read', 'group' => 'seo'],
            'twitter_data2'             => ['value' => '9 minutes', 'group' => 'seo'],

            // Robots Directives Defaults
            'robots_default_index'      => ['value' => 'index', 'group' => 'seo'],
            'robots_default_follow'     => ['value' => 'follow', 'group' => 'seo'],
            'robots_max_snippet'        => ['value' => '-1', 'group' => 'seo'],
            'robots_max_video_preview'  => ['value' => '-1', 'group' => 'seo'],
            'robots_max_image_preview'  => ['value' => 'large', 'group' => 'seo'],

            // Analytics & Scripts (empty until configured in Website Settings)
            'google_analytics_id'       => ['value' => '', 'group' => 'analytics'],
            'google_tag_manager_id'     => ['value' => '', 'group' => 'analytics'],
            'google_site_verification'  => ['value' => '', 'group' => 'analytics'],
            'bing_site_verification'    => ['value' => '', 'group' => 'analytics'],
            'custom_head_code'          => ['value' => '', 'group' => 'analytics'],
            'custom_body_end_code'      => ['value' => '', 'group' => 'analytics'],
        ];

        foreach ($settings as $key => $data) {
            WebsiteSetting::updateOrCreate(
                ['key' => $key],
                ['value' => $data['value'], 'group' => $data['group']]
            );
        }

        // Seed default marketing pages
        $pages = [
            [
                'title' => 'Home',
                'slug' => '/',
                'template' => 'home',
                'status' => 'published',
                'meta_title' => 'Ledger Genie | AI Bookkeeping Automation for CPA Firms and SMBs',
                'meta_description' => 'Built for CPA firms and growing SMBs - Ledger Genie automates 90% of bookkeeping with AI-driven categorization, intelligent reconciliation, and real-time QuickBooks sync. Manage multiple clients effortlessly.',
                'canonical_url' => config('app.url') . '/',
                'schema_markup' => '<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "SoftwareApplication",
    "name": "LedgerGenie",
    "applicationCategory": "BusinessApplication",
    "operatingSystem": "Web",
    "description": "Rule-engine driven bookkeeping automation platform built for QuickBooks users.",
    "offers": {
        "@type": "Offer",
        "price": "0",
        "priceCurrency": "USD",
        "availability": "https://schema.org/InStock"
    }
}
</script>',
            ],
            [
                'title' => 'Pricing',
                'slug' => 'pricing',
                'template' => 'pricing',
                'status' => 'published',
                'meta_title' => 'Plans that scale with your business | Pricing | LedgerGenie',
                'meta_description' => 'Flexible pricing for CPA firms and end clients. Start automating your bookkeeping today with LedgerGenie.',
                'canonical_url' => config('app.url') . '/pricing/',
                'schema_markup' => '<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "PriceSpecification",
    "name": "LedgerGenie Bookkeeping Automation Pricing",
    "description": "Flexible pricing for CPA firms and SMBs. Automated bookkeeping with QuickBooks integration.",
    "url": "' . config('app.url') . '/pricing/"
}
</script>',
            ],
            [
                'title' => 'Why Us',
                'slug' => 'why-us',
                'template' => 'why-us',
                'status' => 'published',
                'meta_title' => 'Why Choose LedgerGenie for Bookkeeping Automation',
                'meta_description' => 'Discover why CPA firms and SMBs choose LedgerGenie for intelligent bookkeeping automation, multi-client management, and real-time QuickBooks sync.',
            ],
            [
                'title' => 'Contact Us',
                'slug' => 'contact-us',
                'template' => 'contact',
                'status' => 'published',
                'meta_title' => 'Get in Touch with Our Team',
                'meta_description' => 'Get in touch with the LedgerGenie team. Book a free demo, ask a question, or start your bookkeeping automation journey today.',
            ],
            [
                'title'            => 'Privacy Policy',
                'slug'             => 'privacy-policy',
                'template'         => 'privacy',
                'status'           => 'published',
                'meta_title'       => 'Privacy Policy | LedgerGenie',
                'meta_description' => 'Read the LedgerGenie Privacy Policy to understand how we collect, use, process, and protect your personal information.',
                'canonical_url'    => config('app.url') . '/privacy-policy/',
                'schema_markup'    => '<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "WebPage",
    "name": "Privacy Policy",
    "description": "Read the LedgerGenie Privacy Policy to understand how we collect, use, process, and protect your personal information.",
    "url": "' . config('app.url') . '/privacy-policy/"
}
</script>',
            ],
            [
                'title'            => 'Terms & Conditions',
                'slug'             => 'terms-and-conditions',
                'template'         => 'terms',
                'status'           => 'published',
                'meta_title'       => 'Terms & Conditions | LedgerGenie',
                'meta_description' => 'Read the LedgerGenie Terms & Conditions to understand the rules and guidelines governing the use of our platform and services.',
                'canonical_url'    => config('app.url') . '/terms-and-conditions/',
                'schema_markup'    => '<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "WebPage",
    "name": "Terms & Conditions of Use",
    "description": "Read the LedgerGenie Terms & Conditions to understand the rules and guidelines governing the use of our platform and services.",
    "url": "' . config('app.url') . '/terms-and-conditions/"
}
</script>',
            ],
        ];

        foreach ($pages as $pageData) {
            \App\Models\Page::updateOrCreate(
                ['slug' => $pageData['slug']],
                [
                    'title' => $pageData['title'],
                    'slug_is_locked' => true,
                    'template' => $pageData['template'] ?? null,
                    'status' => $pageData['status'],
                    'meta_title' => $pageData['meta_title'],
                    'meta_description' => $pageData['meta_description'],
                    'canonical_url' => $pageData['canonical_url'] ?? null,
                    'schema_markup' => $pageData['schema_markup'] ?? null,
                    'published_at' => now(),
                ]
            );
        }
    }
}
