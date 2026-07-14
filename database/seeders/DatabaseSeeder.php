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
    }
}
