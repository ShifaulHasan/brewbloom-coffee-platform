<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Recruiter-দের Demo Login এই দুই account দিয়ে হবে
        User::factory()->create([
            'name' => 'Admin Demo',
            'email' => 'admin@brewbloom.test',
            'role' => UserRole::Admin,
        ]);

        User::factory()->create([
            'name' => 'Customer Demo',
            'email' => 'customer@brewbloom.test',
        ]);

        User::factory(8)->create();
    }
}