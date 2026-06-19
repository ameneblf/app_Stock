<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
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

        $user = User::create([
            'name' => 'Administrator',
            'email' => 'admin@stock.com',
            'password' => bcrypt('12345678'),
        ]);

        $user->assignRole('Admin');
    }
}