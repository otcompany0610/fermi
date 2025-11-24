<?php

namespace Modules\Customers\Application\Services;

use Modules\Customers\Application\DTOs\CreateCustomerUseCaseDTO;
use Modules\Customers\Application\UseCases\CreateCustomerUseCase;
use Modules\Customers\Domain\Entities\CustomerEntity;
use Modules\Customers\Domain\Enums\CustomerTypeEnum;
use Modules\Customers\Domain\Repositories\CustomerRepositoryInterface;

class CustomerService
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        protected CreateCustomerUseCase $createCustomerUseCase
    )
    {
        //
    }

    public function createCustomer(CreateCustomerUseCaseDTO $dto)
    {
        return $this->createCustomerUseCase->handle($dto);
    }
}
