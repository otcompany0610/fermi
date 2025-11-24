<?php

namespace Modules\Customers\Infrastructure\Persistence\Repositories;

use Modules\Customers\Domain\Entities\CustomerEntity;
use Modules\Customers\Domain\Enums\CustomerTypeEnum;
use Modules\Customers\Domain\Repositories\CustomerRepositoryInterface;
use Modules\Customers\Infrastructure\Persistence\Models\Customer;

class CustomerRepository implements CustomerRepositoryInterface
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function create(CustomerEntity $entity): CustomerEntity
    {
        $model = Customer::firstOrCreate(
            ['identification' => $entity->identification],
            [
                'name' => $entity->name,
                'address' => $entity->address,
                'is_foreign' => $entity->isForeigner,
                'customer_type_id' => $entity->type->value,
            ]
        );

        return new CustomerEntity(
            $model->id,
            $model->identification,
            $model->name,
            $model->address,
            CustomerTypeEnum::from($model->customer_type_id),
            $model->is_foreign,
        );
    }
}
