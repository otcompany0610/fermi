<?php

namespace Modules\ReceivedXml\Application\Services;

use Modules\ReceivedXml\Application\Contracts\ReceivedXmlInterface;
use Modules\ReceivedXml\Application\DTOs\CreateReceivedXmlDTO;
use Modules\ReceivedXml\Application\UseCases\CreateReceivedXmlFromXmlUseCase;
use Modules\ReceivedXml\Application\UseCases\CreateReceivedXmlUseCase;
use Modules\ReceivedXml\Domain\Entities\ReceivedXmlEntity;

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
