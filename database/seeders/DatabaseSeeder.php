<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
//         for ($i = 1; $i <= 400; $i++) {
//     \App\Models\User::create([
//         'name' => 'Test User ' . $i,
//         'email' => 'user' . $i . '@example.com',
//         'password' => \Illuminate\Support\Facades\Hash::make('123456789'),
//     ]);
// }
        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
        //         \App\Models\User::create([
        //     'name' => 'Test User',
        //     'email' => 'User@example.com',
        //     'password' => Hash::make('123456789'),
        // ]);

          \App\Models\Admin::create([
             'name' => 'Test Admin',
             'email' => 'Admin@example.com',
             'password' => Hash::make('123456789'),
         ]);

        // \App\Models\Freelancer::create([
        //      'name' => 'Test Freelancer',
        //      'email' => 'Freelancer@example.com',
        //      'password' => Hash::make('123456789'),
        //  ]);
    }
}
