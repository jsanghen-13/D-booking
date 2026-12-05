<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Default issue categories. The administrator can add, rename or hide them later.
     * firstOrCreate: safe to run again, never duplicates, never overwrites admin edits.
     */
    public function run(): void
    {
        $categories = [
            'Facilities'            => 'Classrooms, furniture, doors, windows and general campus facilities.',
            'Equipment Malfunction' => 'Broken or faulty equipment such as projectors, computers or air conditioners.',
            'Electrical'            => 'Power outages, faulty wiring, lighting and electrical hazards.',
            'Plumbing'              => 'Leaks, clogged drains, broken faucets and water supply problems.',
            'Sanitation'            => 'Restroom cleanliness, waste disposal and hygiene concerns.',
            'Infrastructure Damage' => 'Damaged walls, roofs, floors, stairs, pathways and structures.',
            'Security'              => 'Safety and security concerns, such as broken locks or poor lighting.',
            'Other'                 => 'Any campus issue that does not fit the other categories.',
        ];

        foreach ($categories as $name => $description) {
            Category::firstOrCreate(
                ['name' => $name],
                ['description' => $description, 'is_active' => true]
            );
        }
    }
}
