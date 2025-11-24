<?php

namespace Modules\Customers\Application\Contracts;

use Modules\Customers\Application\DTOs\CreateCustomerUseCaseDTO;
use Modules\Customers\Application\UseCases\CreateBuyerFromXmlUseCase;
use Modules\Customers\Application\UseCases\CreateCustomerUseCase;
use Modules\Customers\Application\UseCases\CreateSenderFromXmlUseCase;
use Modules\Customers\Domain\Entities\CustomerEntity;

interface CustomerInterface
{
    public function createCustomer(CreateCustomerUseCaseDTO $dto): CustomerEntity;

    public function createSenderFromXml(string $signedXml): CustomerEntity;

    public function createBuyerFromXml(string $signedXml): CustomerEntity;
}
