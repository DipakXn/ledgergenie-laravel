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
            'site_name' => ['value' => 'LedgerGenie', 'group' => 'general'],
            'logo_url' => ['value' => '', 'group' => 'general'],
            'favicon_url' => ['value' => '', 'group' => 'general'],
            'contact_email' => ['value' => 'contact@ledgergenie.ai', 'group' => 'contact'],
            'contact_phone' => ['value' => '+1 (800) 555-GENIE', 'group' => 'contact'],
            'contact_address' => ['value' => '123 AI Boulevard, Suite 100, San Francisco, CA 94107', 'group' => 'contact'],
            'social_linkedin' => ['value' => 'https://linkedin.com/company/ledgergenie', 'group' => 'social'],
            'social_twitter' => ['value' => 'https://x.com/ledgergenie', 'group' => 'social'],
            'social_youtube' => ['value' => 'https://youtube.com/@ledgergenie', 'group' => 'social'],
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
                'status' => 'published',
                'meta_title' => 'LedgerGenie | AI Bookkeeping Automation',
                'meta_description' => 'LedgerGenie automates 90% of bookkeeping with AI-driven categorization, intelligent reconciliation, and real-time QuickBooks sync. Built for CPA firms and SMBs.',
            ],
            [
                'title' => 'Pricing',
                'slug' => 'pricing',
                'status' => 'published',
                'meta_title' => 'Simple, Transparent Pricing Plans',
                'meta_description' => 'Simple, transparent pricing for CPA firms and SMBs. Start automating your bookkeeping with LedgerGenie.',
            ],
            [
                'title' => 'Why Us',
                'slug' => 'why-us',
                'status' => 'published',
                'meta_title' => 'Why Choose LedgerGenie for Bookkeeping Automation',
                'meta_description' => 'Discover why CPA firms and SMBs choose LedgerGenie for intelligent bookkeeping automation, multi-client management, and real-time QuickBooks sync.',
            ],
            [
                'title' => 'Contact Us',
                'slug' => 'contact-us',
                'status' => 'published',
                'meta_title' => 'Get in Touch with Our Team',
                'meta_description' => 'Get in touch with the LedgerGenie team. Book a free demo, ask a question, or start your bookkeeping automation journey today.',
            ],
            [
                'title'            => 'Privacy Policy',
                'slug'             => 'privacy-policy',
                'status'           => 'published',
                'meta_title'       => 'LedgerGenie Privacy Policy',
                'meta_description' => 'Read the LedgerGenie Privacy Policy to understand how we collect, use, and protect your personal information.',
            ],
            [
                'title'            => 'Terms & Conditions',
                'slug'             => 'terms-and-conditions',
                'status'           => 'published',
                'meta_title'       => 'Terms & Conditions | LedgerGenie',
                'meta_description' => 'Read the LedgerGenie Terms & Conditions to understand the rules and guidelines governing the use of our platform and services.',
            ],
        ];

        foreach ($pages as $pageData) {
            \App\Models\Page::updateOrCreate(
                ['slug' => $pageData['slug']],
                [
                    'title' => $pageData['title'],
                    'status' => $pageData['status'],
                    'meta_title' => $pageData['meta_title'],
                    'meta_description' => $pageData['meta_description'],
                    'published_at' => now(),
                ]
            );
        }
    }
}
