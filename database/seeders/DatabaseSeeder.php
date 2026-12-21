<?php

namespace Database\Seeders;

use App\Models\Band;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $bands = [
            ['name' => 'D-MILLENNIALS', 'genre' => 'Live band · Acoustic', 'location' => 'Available for local events', 'starting_price' => 15000, 'description' => 'An 8-member full band, with a 4-piece acoustic option for bars, private events, and celebrations. Final rates depend on the event and location.'],
        ];

        $firstBand = Band::query()->oldest('id')->first() ?? new Band;
        $firstBand->fill($bands[0] + ['is_available' => true]);
        $firstBand->save();

        Band::query()->whereKeyNot($firstBand->getKey())->update(['is_available' => false]);

        foreach (array_slice($bands, 1) as $band) {
            Band::query()->updateOrCreate(['name' => $band['name']], $band + ['is_available' => true]);
        }
    }
}
