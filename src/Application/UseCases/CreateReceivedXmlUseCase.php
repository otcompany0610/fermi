<?php

namespace Application\UseCases;

use Application\DTOs\CreateReceivedXmlDTO;
use Domain\Entities\ReceivedXmlEntity;
use Domain\Repositories\ReceivedXmlRepositoryInterface;
use Illuminate\Support\Str;
use Modules\Customers\Domain\Enums\CustomerTypeEnum;

class CreateReceivedXmlUseCase
{
    /**
     * Create a new class instance.
     */
    public function __construct(protected ReceivedXmlRepositoryInterface $customerRepository)
    {
        //
    }

    public function handle(CreateReceivedXmlDTO $dto): ReceivedXmlEntity
    {
        $xmlPath = 'companies/' . $dto->companyId . '/xmls/' . Str::uuid() . '/' . $dto->filename . '.xml';
        \Storage::put($xmlPath, $dto->xmlContent);

        return $this->customerRepository->create(
            new ReceivedXmlEntity(
                null,
                $dto->companyId,
                $dto->senderId,
                $dto->buyerId,
                $xmlPath,
                $dto->sequenceNumber,
                $dto->securityCode,
                $dto->signatureDate,
            )
        );
    }
}
