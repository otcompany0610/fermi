<?php

namespace Modules\Customers\Application\Contracts;

use Modules\Customers\Application\DTOs\CreateCustomerUseCaseDTO;
use Modules\Customers\Domain\Entities\CustomerEntity;

interface CustomerInterface
{
    public function createCustomer(CreateCustomerUseCaseDTO $dto): CustomerEntity;

    public function createSenderFromXml(string $signedXml): CustomerEntity;

    public function createBuyerFromXml(string $signedXml): CustomerEntity;
}
