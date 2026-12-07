<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    /** The three CIRMS roles. Safe to run again: findOrCreate never duplicates. */
    public function run(): void
    {
        foreach (['reporter', 'staff', 'admin'] as $name) {
            Role::findOrCreate($name, 'web');
        }
    }
}
