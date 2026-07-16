<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call(CategorySeeder::class);

        Role::firstOrCreate([
            'name' => 'Admin',
            'guard_name' => 'web'
        ]);

        Role::firstOrCreate([
            'name' => 'Stock Manager',
            'guard_name' => 'web'
        ]);

        Role::firstOrCreate([
            'name' => 'Employee',
            'guard_name' => 'web'
        ]);

        $user = User::firstOrCreate(
            ['email' => 'admin@stock.com'],
            [
                'name' => 'Administrator',
                'password' => bcrypt('12345678'),
            ]
        );

        $user->assignRole('Admin');
    }
}
