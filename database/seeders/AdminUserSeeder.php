<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::factory()->create([
            'username' => 'admin',
            'password' => 'EZ93xQV57YgygLqnvwU',
        ]);

        $user->assignRole(\App\Enums\Role::ADMIN);
    }
}
