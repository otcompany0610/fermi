<?php

namespace Modules\Customers\Application\Services;

use Modules\Customers\Application\Contracts\CustomerInterface;
use Modules\Customers\Application\DTOs\CreateCustomerUseCaseDTO;
use Modules\Customers\Application\UseCases\CreateBuyerFromXmlUseCase;
use Modules\Customers\Application\UseCases\CreateCustomerUseCase;
use Modules\Customers\Application\UseCases\CreateSenderFromXmlUseCase;
use Modules\Customers\Domain\Entities\CustomerEntity;

class CustomerService implements CustomerInterface
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        protected CreateCustomerUseCase      $createCustomerUseCase,
        protected CreateSenderFromXmlUseCase $createSenderFromXmlUseCase,
        protected CreateBuyerFromXmlUseCase $createBuyerFromXmlUseCase,
    )
    {
        //
    }

    public function createCustomer(CreateCustomerUseCaseDTO $dto): CustomerEntity
    {
        return $this->createCustomerUseCase->handle($dto);
    }

    public function createSenderFromXml(string $signedXml): CustomerEntity
    {
        return $this->createSenderFromXmlUseCase->handle($signedXml);
    }

    public function createBuyerFromXml(string $signedXml): CustomerEntity
    {
        return $this->createBuyerFromXmlUseCase->handle($signedXml);
    }
}
