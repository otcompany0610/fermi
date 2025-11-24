<?php

namespace Modules\ReceivedXml\Application\UseCases;

use Illuminate\Support\Str;
use Modules\ReceivedXml\Application\DTOs\CreateReceivedXmlDTO;
use Modules\ReceivedXml\Domain\Entities\ReceivedXmlEntity;
use Modules\ReceivedXml\Domain\Repositories\ReceivedXmlRepositoryInterface;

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
        $xmlPath = 'companies/'.$dto->companyId.'/xmls/received/'.Str::uuid().'/'.$dto->filename.'.xml';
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
