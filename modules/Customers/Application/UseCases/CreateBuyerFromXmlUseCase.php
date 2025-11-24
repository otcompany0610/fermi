<?php

namespace Modules\Customers\Application\UseCases;

use Modules\Customers\Application\DTOs\CreateCustomerUseCaseDTO;
use Modules\Customers\Domain\Entities\CustomerEntity;
use Modules\Xml\Application\Contracts\SimpleXmlInterface;
use Modules\Xml\Infrastructure\Adapters\SimpleXmlAdapter;

class CreateBuyerFromXmlUseCase
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        protected SimpleXmlInterface $simpleXmlInterface,
        protected CreateCustomerUseCase  $createCustomerUseCase
    )
    {
        //
    }

    public function handle(string $signedXml): CustomerEntity
    {
        $this->simpleXmlInterface->loadData($signedXml);

        return $this->createCustomerUseCase->handle(
            new CreateCustomerUseCaseDTO(
                $this->simpleXmlInterface->getBuyerIdentification(),
                $this->simpleXmlInterface->getBuyerCorporateName(),
                2,
                $this->simpleXmlInterface->getBuyerAddress(),
                $this->simpleXmlInterface->getBuyerIsForeigner(),
            )
        );
    }
}
