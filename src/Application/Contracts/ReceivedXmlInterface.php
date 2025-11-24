<?php

namespace Application\Contracts;

use Application\DTOs\CreateReceivedXmlDTO;
use Domain\Entities\ReceivedXmlEntity;

interface ReceivedXmlInterface
{
    public function createReceivedXml(CreateReceivedXmlDTO $dto): ReceivedXmlEntity;

    public function createReceivedXmlFromXml(string $xmlContent, string $tenant, string $filename): ReceivedXmlEntity;
}
