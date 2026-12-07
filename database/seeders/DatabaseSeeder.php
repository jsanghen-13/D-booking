<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database with the CIRMS starting data.
     * Every seeder here is safe to run again (no duplicates, no overwritten edits).
     * No test users are created: accounts start as "pending" and the first
     * administrator is made with: php artisan cirms:create-admin
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            CategorySeeder::class,
            SlaConfigurationSeeder::class,
            SettingSeeder::class,
        ]);
    }
}
