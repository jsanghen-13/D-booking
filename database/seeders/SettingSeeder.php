<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Starting values for system settings. firstOrCreate never overwrites a saved choice.
     * More settings are added here as their features are built.
     */
    public function run(): void
    {
        $settings = [
            // Anonymous reporting is available only when the administrator turns it on.
            'anonymous_reporting_enabled' => '0',
        ];

        foreach ($settings as $key => $value) {
            Setting::firstOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}

