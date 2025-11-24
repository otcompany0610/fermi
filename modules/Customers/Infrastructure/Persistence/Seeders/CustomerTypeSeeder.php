<?php

namespace Modules\Customers\Infrastructure\Persistence\Seeders;

use Illuminate\Database\Seeder;
use Modules\Customers\Domain\Enums\CustomerTypeEnum;
use Modules\Customers\Infrastructure\Persistence\Models\CustomerType;

class CustomerTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                'id' => CustomerTypeEnum::SENDER->value,
                'name' => 'EMISOR',
            ],
            [
                'id' => CustomerTypeEnum::BUYER->value,
                'name' => 'COMPRADOR',
            ],
        ];

        foreach ($data as $item) {
            CustomerType::create($item);
        }
    }
}
