<?php

namespace Application\Services;

use Application\Contracts\ReceivedXmlInterface;
use Application\DTOs\CreateReceivedXmlDTO;
use Application\UseCases\CreateReceivedXmlFromXmlUseCase;
use Application\UseCases\CreateReceivedXmlUseCase;
use Domain\Entities\ReceivedXmlEntity;

class ReceivedXmlService implements ReceivedXmlInterface
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        protected CreateReceivedXmlUseCase $createReceivedXmlUseCase,
        protected CreateReceivedXmlFromXmlUseCase $createReceivedXmlFromXmlUseCase,
    ) {
        //
    }

    public function createReceivedXml(CreateReceivedXmlDTO $dto): ReceivedXmlEntity
    {
        return $this->createReceivedXmlUseCase->handle($dto);
    }

    public function createReceivedXmlFromXml(string $xmlContent, string $tenant, string $filename): ReceivedXmlEntity
    {
        return $this->createReceivedXmlFromXmlUseCase->handle($xmlContent, $tenant, $filename);
    }
}
