<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // Admin (Platform Owner)
        Role::create(['name' => 'super_admin', 'guard_name' => 'admin']);

        // School Admin (Principal)
        Role::create(['name' => 'school_admin', 'guard_name' => 'school_admin']);

        // Teacher
        Role::create(['name' => 'teacher', 'guard_name' => 'teacher']);

        // Student
        Role::create(['name' => 'student', 'guard_name' => 'student']);

        // Parent
        Role::create(['name' => 'parent', 'guard_name' => 'parent']);
    }
}
