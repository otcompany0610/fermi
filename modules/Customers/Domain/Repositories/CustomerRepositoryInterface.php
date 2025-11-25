<?php

namespace Modules\Customers\Domain\Repositories;

use Modules\Customers\Domain\Entities\CustomerEntity;

interface CustomerRepositoryInterface
{
    public function create(CustomerEntity $entity): CustomerEntity;
}
