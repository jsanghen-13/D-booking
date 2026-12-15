<?php

namespace Database\Seeders;

use App\Models\Location;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Demo accounts, the SPAMAST buildings and a sample floor and room, for reviewers.
 * NOT part of "php artisan db:seed". Run it on purpose:
 *     php artisan db:seed --class=DemoSeeder
 * It refuses to run in production.
 */
class DemoSeeder extends Seeder
{
    /** [email, name, role, password]. The same passwords are listed in the README. */
    private const ACCOUNTS = [
        ['admin@gmail.com',    'CIRMS Administrator',     'admin',    'admin12345'],
        ['staff@gmail.com',    'CIRMS Maintenance Staff', 'staff',    'staff12345'],
        ['reporter@gmail.com', 'CIRMS Reporter',          'reporter', 'reporter12345'],
    ];

    public function run(): void
    {
        if (app()->environment('production')) {
            $this->command->error('DemoSeeder is disabled in production.');

            return;
        }

        // The demo needs the roles, categories, SLA values and campus buildings to exist.
        $this->call([
            RoleSeeder::class,
            CategorySeeder::class,
            SlaConfigurationSeeder::class,
            SettingSeeder::class,
            SpamastBuildingsSeeder::class,
        ]);

        foreach (self::ACCOUNTS as [$email, $name, $role, $password]) {
            $this->account($email, $name, $role, $password);
        }

        // A sample floor and room, so the report form's building > floor > room dropdowns can be shown.
        $building = Location::whereNull('parent_id')->where('name', 'Academic Building A and B')->firstOrFail();

        $floor = Location::firstOrCreate(
            ['parent_id' => $building->id, 'name' => '1st Floor'],
            ['type' => 'floor', 'qr_token' => (string) Str::uuid(), 'is_active' => true]
        );

        Location::firstOrCreate(
            ['parent_id' => $floor->id, 'name' => 'Room 101'],
            ['type' => 'room', 'qr_token' => (string) Str::uuid(), 'is_active' => true]
        );

        $this->command->info('Demo accounts ready: admin@gmail.com, staff@gmail.com, reporter@gmail.com (passwords are in the README).');
    }

    private function account(string $email, string $name, string $role, string $password): void
    {
        $user = User::where('email', $email)->first() ?? new User;

        // forceFill: approval fields are deliberately not mass-assignable on the model.
        $user->forceFill([
            'name'                => $name,
            'email'               => $email,
            'password'            => $password,   // hashed by the model's cast
            'email_verified_at'   => now(),
            'registration_status' => 'approved',
            'is_active'           => true,
        ])->save();

        $user->syncRoles([$role]);
    }
}
