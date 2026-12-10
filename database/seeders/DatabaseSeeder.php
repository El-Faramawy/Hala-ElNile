<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            AdminSeeder::class,
            SettingSeeder::class,
            CitySeeder::class,
            ItalyDestinationsSeeder::class,
            JobCategorySeeder::class,
            JobSeeder::class,
            TravelerSeeder::class,
            ContractTrackerSeeder::class,
            FaqSeeder::class,
            JobApplicationSeeder::class,
            ContactMessageSeeder::class,
            ItalyContactSettingSeeder::class,
        ]);
    }
}
