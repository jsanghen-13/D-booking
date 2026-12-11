<?php

namespace Database\Seeders;

use App\Models\Location;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Demo accounts and a sample building, for reviewers. NOT part of "php artisan db:seed".
 * Run it on purpose: php artisan db:seed --class=DemoSeeder
 * It refuses to run in production.
 */
class DemoSeeder extends Seeder
{
    public const PASSWORD = 'Demo@12345';

    public function run(): void
    {
        if (app()->environment('production')) {
            $this->command->error('DemoSeeder is disabled in production.');

            return;
        }

        // The demo needs the roles, categories and SLA values to exist.
        $this->call([
            RoleSeeder::class,
            CategorySeeder::class,
            SlaConfigurationSeeder::class,
            SettingSeeder::class,
        ]);

        $this->account('admin@gmail.com', 'CIRMS Administrator', 'admin'); //password = admin12345
        $this->account('staff@gmail.com', 'CIRMS Maintenance Staff', 'staff'); //password = staff12345
        $this->account('reporter@gmail.com', 'CIRMS Reporter', 'reporter'); //password = reporter12345

        // A sample campus: Building > Floor > Room, with sample map coordinates (edit them under Locations).
        $building = Location::firstOrCreate(
            ['parent_id' => null, 'name' => 'Main Building'],
            ['type' => 'building', 'latitude' => 8.4542, 'longitude' => 124.6319, 'qr_token' => (string) Str::uuid(), 'is_active' => true]
        );
        $floor = Location::firstOrCreate(
            ['parent_id' => $building->id, 'name' => '1st Floor'],
            ['type' => 'floor', 'qr_token' => (string) Str::uuid(), 'is_active' => true]
        );
        Location::firstOrCreate(
            ['parent_id' => $floor->id, 'name' => 'Room 101'],
            ['type' => 'room', 'qr_token' => (string) Str::uuid(), 'is_active' => true]
        );

        $this->command->info('Demo accounts ready. Password for all three: '.self::PASSWORD);
    }

    private function account(string $email, string $name, string $role): void
    {
        $user = User::where('email', $email)->first() ?? new User;

        // forceFill: approval fields are deliberately not mass-assignable on the model.
        $user->forceFill([
            'name'                => $name,
            'email'               => $email,
            'password'            => self::PASSWORD,   // hashed by the model's cast
            'email_verified_at'   => now(),
            'registration_status' => 'approved',
            'is_active'           => true,
        ])->save();

        $user->syncRoles([$role]);
    }
}
