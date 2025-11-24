<?php

namespace Infrastructure\Persistence\Seeders;

use Domain\Enums\CustomerTypeEnum;
use Illuminate\Database\Seeder;
use Infrastructure\Persistence\Models\CustomerType;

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
