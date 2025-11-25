<?php

namespace Modules\ReceivedXml\Application\Contracts;

use Modules\ReceivedXml\Application\DTOs\CreateReceivedXmlDTO;
use Modules\ReceivedXml\Domain\Entities\ReceivedXmlEntity;

interface ReceivedXmlInterface
{
    public function createReceivedXml(CreateReceivedXmlDTO $dto): ReceivedXmlEntity;

    public function createReceivedXmlFromXml(string $xmlContent, string $tenant, string $filename): ReceivedXmlEntity;
}
