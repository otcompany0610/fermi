<?php

namespace Application\UseCases;

use Application\DTOs\CreateReceivedXmlDTO;
use Domain\Entities\ReceivedXmlEntity;
use Domain\Repositories\ReceivedXmlRepositoryInterface;
use Illuminate\Support\Str;
use Modules\Customers\Application\Contracts\CustomerInterface;
use Modules\Customers\Application\DTOs\CreateCustomerUseCaseDTO;
use Modules\Customers\Application\UseCases\CreateCustomerUseCase;
use Modules\Customers\Domain\Entities\CustomerEntity;
use Modules\Customers\Domain\Enums\CustomerTypeEnum;
use Modules\Xml\Application\Contracts\SimpleXmlInterface;

class CreateReceivedXmlFromXmlUseCase
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        protected SimpleXmlInterface       $simpleXmlInterface,
        protected CustomerInterface        $customerInterface,
        protected CreateReceivedXmlUseCase $createReceivedXmlUseCase
    )
    {
        //
    }

    public function handle(string $xmlContent, string $tenant, string $filename): ReceivedXmlEntity
    {
        $this->simpleXmlInterface->loadData($xmlContent);

        $sender = $this->customerInterface->createSenderFromXml($xmlContent);
        $buyer = $this->customerInterface->createBuyerFromXml($xmlContent);

        return $this->createReceivedXmlUseCase->handle(
            new CreateReceivedXmlDTO(
                $tenant,
                $sender->id,
                $buyer->id,
                $filename,
                $xmlContent,
                $this->simpleXmlInterface->getSequenceNumber(),
                $this->simpleXmlInterface->getSecurityCode(),
                $this->simpleXmlInterface->getSignatureDate(),
            )
        );
    }
}
