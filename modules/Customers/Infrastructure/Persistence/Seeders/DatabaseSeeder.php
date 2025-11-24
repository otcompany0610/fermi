<?php

namespace Modules\Customers\Infrastructure\Persistence\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->call([
            CustomerTypeSeeder::class,
        ]);
    }
}
