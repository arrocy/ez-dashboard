<?php

namespace Database\Seeders;

use Arrocy\Paygate\Database\Seeders\DatabaseSeeder as PaygateSeeder;
use Arrocy\Product\Database\Seeders\DatabaseSeeder as ProductSeeder;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $pluginSeeders = array_values(array_filter([
            PaygateSeeder::class,
            ProductSeeder::class,
        ], class_exists(...)));

        $this->call([
            CountrySeeder::class,
            SettingSeeder::class,
            AdminSeeder::class,
            ...$pluginSeeders,
        ]);
    }
}
