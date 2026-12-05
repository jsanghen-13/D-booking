<?php

namespace Database\Seeders;

use App\Models\SlaConfiguration;
use Illuminate\Database\Seeder;

class SlaConfigurationSeeder extends Seeder
{
    /**
     * PLACEHOLDER target resolution times, in hours. These are NOT institutional policy.
     * The administrator replaces them in the settings screen.
     * firstOrCreate: re-running this never overwrites hours the administrator has changed.
     */
    public function run(): void
    {
        $targets = [
            'critical' => 4,
            'high'     => 24,
            'medium'   => 72,
            'low'      => 168, // 7 days
        ];

        foreach ($targets as $priority => $hours) {
            SlaConfiguration::firstOrCreate(
                ['priority' => $priority],
                ['target_hours' => $hours]
            );
        }
    }
}
