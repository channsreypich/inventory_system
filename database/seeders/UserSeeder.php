<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {

        //Real users
        User::factory()->create([
            'name' => 'Chansreypich',
            'email' => 'chansreypich@gmail.com',
            'password' => Hash::make('12345678'),
        ]);

        User::factory()->create([
            'name' => 'Hean Lisa',
            'email' => 'heanlisa@gmail.com',
            'password' => Hash::make('12345678'),
        ]);

        User::factory()->create([
            'name' => 'Administrator',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('12345678'),
        ]);

        // Fake users (optional)
        User::factory(7)->create(); // total = 10 users
    }
}
