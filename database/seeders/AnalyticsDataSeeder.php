<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PageVisit;
use App\Models\ContactLead;
use App\Models\Page;
use Carbon\Carbon;

class AnalyticsDataSeeder extends Seeder
{
    public function run(): void
    {
        // Get all published pages slugs
        $pages = Page::pluck('slug')->toArray();
        if (empty($pages)) {
            $pages = ['/', 'contact-us', 'pricing', 'why-us', 'privacy-policy'];
        }

        $userAgents = [
            'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/126.0.0.0 Safari/537.36',
            'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.4 Safari/605.1.15',
            'Mozilla/5.0 (iPhone; CPU iPhone OS 17_5_1 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.0 Mobile/15E148 Safari/604.1',
        ];

        $countries = ['US', 'IN', 'GB', 'CA', 'DE', 'AU'];

        // Seed 30 days of realistic visitor traffic
        for ($i = 29; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $dailyVisits = rand(15, 45);

            for ($j = 0; $j < $dailyVisits; $j++) {
                $visitedPage = $pages[array_rand($pages)];
                $visitTime = (clone $date)->setHour(rand(0, 23))->setMinute(rand(0, 59));

                PageVisit::create([
                    'visited_page' => $visitedPage === '/' ? '/' : trim($visitedPage, '/'),
                    'ip_address'   => '192.168.1.' . rand(1, 254),
                    'country'      => $countries[array_rand($countries)],
                    'user_agent'   => $userAgents[array_rand($userAgents)],
                    'referrer'     => rand(0, 1) ? 'https://google.com' : 'https://linkedin.com',
                    'created_at'   => $visitTime,
                    'updated_at'   => $visitTime,
                ]);
            }
        }

        // Seed contact leads over the past 30 days
        $sources = ['contact', 'home', 'pricing'];
        $names = ['Alex Mercer', 'Sarah Connor', 'Michael Scott', 'Elena Rostova', 'David Chen', 'Jessica Taylor'];

        for ($i = 25; $i >= 0; $i -= rand(1, 3)) {
            $date = Carbon::now()->subDays($i)->setHour(rand(9, 17));
            $name = $names[array_rand($names)];

            ContactLead::create([
                'name'        => $name,
                'email'       => strtolower(str_replace(' ', '.', $name)) . rand(10, 99) . '@example.com',
                'company'     => 'Acme Corp ' . rand(1, 50),
                'phone'       => '+155501' . rand(100, 999),
                'message'     => 'Inquiring about LedgerGenie pricing and API integration options.',
                'source_page' => $sources[array_rand($sources)],
                'ip_address'  => '192.168.1.' . rand(1, 254),
                'is_read'     => rand(0, 1) === 1,
                'created_at'  => $date,
                'updated_at'  => $date,
            ]);
        }
    }
}
