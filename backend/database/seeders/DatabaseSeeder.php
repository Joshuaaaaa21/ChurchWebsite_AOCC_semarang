<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed non-sensitive public church content.
     * Admin accounts must be provisioned separately via: php artisan aocc:provision-admins
     */
    public function run(): void
    {
        $this->call([
            SiteContentSeeder::class,
            PastorSeeder::class,
            SocialLinkSeeder::class,
            ContactPersonSeeder::class,
            WorshipSeeder::class,
            GrowthGroupSeeder::class,
            SermonSeeder::class,
            EventSeeder::class,
        ]);
    }
}
