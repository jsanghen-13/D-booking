<?php

namespace Database\Seeders;

use App\Models\Location;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * The 28 numbered buildings of the SPAMAST campus map, with their pin positions on the
 * default map (percent of the picture's width and height).
 * Safe to run again: it never duplicates a building and never moves a pin an admin placed.
 * Run on purpose: php artisan db:seed --class=SpamastBuildingsSeeder
 */
class SpamastBuildingsSeeder extends Seeder
{
    /** [number on the printed map, name from the map legend, x %, y %] */
    private const BUILDINGS = [
        [ 1, 'Academic Building A and B', 67.76, 70.39],
        [ 2, 'Physics and General Science Lab', 63.92, 69.74],
        [ 3, 'General Chem Lab', 65.64, 69.74],
        [ 4, 'CAMERMS Building', 61.60, 65.53],
        [ 5, 'School Canteen', 62.80, 72.37],
        [ 6, 'DOST Building', 59.04, 76.32],
        [ 7, 'School Library', 56.64, 77.24],
        [ 8, 'School Library - Extension', 54.96, 79.87],
        [ 9, 'RIDE and General Science Bldg.', 52.88, 80.13],
        [10, 'Supply Office', 51.60, 82.37],
        [11, 'Motorpool', 49.44, 83.03],
        [12, 'Parking Area', 50.32, 85.66],
        [13, 'Old Hatchery', 69.60, 61.71],              // two parts on the map, pin on the larger part
        [14, 'Sports Facilities Building', 67.20, 58.03],
        [15, 'Business Center', 64.48, 58.03],
        [16, 'Guest House', 61.68, 52.11],
        [17, 'Administration Building', 54.32, 55.66],   // two parts on the map, pin on the larger part
        [18, 'Office of the Student Services', 51.84, 48.16],
        [19, 'School Auditorium', 48.88, 37.43],
        [20, "Men's Dormitory", 46.72, 30.53],
        [21, 'Faculty and Staff Housing', 45.44, 27.76],
        [22, "Women's Dormitory", 43.52, 24.01],
        [23, 'Training Center', 40.40, 13.49],
        [24, 'Processing Laboratory', 48.72, 45.00],
        [25, 'General Education Building', 41.60, 51.32],
        [26, 'Academic Building D', 41.60, 59.21],
        [27, 'Marcos-type Classroom', 41.84, 65.79],
        [28, 'Academic Building C', 48.80, 65.00],
    ];

    public function run(): void
    {
        foreach (self::BUILDINGS as [$number, $name, $x, $y]) {
            $building = Location::firstOrCreate(
                ['parent_id' => null, 'name' => $name],
                ['type' => 'building', 'qr_token' => (string) Str::uuid(), 'is_active' => true]
            );

            // Never overwrite a pin the administrator already placed.
            if ($building->map_x === null && $building->map_y === null) {
                // forceFill: the map position is not mass-assignable on the model.
                $building->forceFill(['map_x' => $x, 'map_y' => $y])->save();
            }
        }

        $this->command->info(count(self::BUILDINGS).' SPAMAST buildings are ready.');
    }
}
