<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Super_admin;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        SuperAdmin::create([
            'name' => 'Super Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password123'), // hamesha hashed password use karo
        ]);
    }
}
