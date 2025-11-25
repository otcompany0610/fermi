<?php

namespace Modules\Customers\Application\UseCases;

use Modules\Customers\Application\DTOs\CreateCustomerUseCaseDTO;
use Modules\Customers\Domain\Entities\CustomerEntity;
use Modules\Customers\Domain\Enums\CustomerTypeEnum;
use Modules\Customers\Domain\Repositories\CustomerRepositoryInterface;

class CreateCustomerUseCase
{
    /**
     * Create a new class instance.
     */
    public function __construct(protected CustomerRepositoryInterface $customerRepository)
    {
        //
    }

    public function handle(CreateCustomerUseCaseDTO $dto): CustomerEntity
    {
        return $this->customerRepository->create(
            new CustomerEntity(
                null,
                $dto->identification,
                $dto->name,
                $dto->address,
                CustomerTypeEnum::from($dto->type),
                $dto->isForeigner,
            )
        );
    }
}
