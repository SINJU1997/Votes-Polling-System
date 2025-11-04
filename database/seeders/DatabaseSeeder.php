<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // \App\Models\User::factory(10)->create();


        User::create([
            'name' => 'Admin',
            'username' => 'admin123',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('admin@2025'), // Always hash passwords
            'role' => 'admin', // default role
        ]);
        User::create([
            'name' => 'Sinju',
            'username' => 'sinju1997',
            'email' => 'sinju@gmail.com',
            'password' => Hash::make('sinju@123'), // Always hash passwords
            'role' => 'voter', // default role
        ]);
    }
}
