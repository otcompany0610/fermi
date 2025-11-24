<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            AdminUserSeeder::class,


            /**
             * Modules Seeders
             */
            \Modules\Customers\Infrastructure\Persistence\Seeders\DatabaseSeeder::class,
        ]);
    }
}
