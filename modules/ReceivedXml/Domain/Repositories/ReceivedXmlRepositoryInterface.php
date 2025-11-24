<?php

namespace Modules\ReceivedXml\Domain\Repositories;

use Modules\ReceivedXml\Domain\Entities\ReceivedXmlEntity;

interface ReceivedXmlRepositoryInterface
{
    public function create(ReceivedXmlEntity $entity): ReceivedXmlEntity;
}
