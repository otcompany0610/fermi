<?php

namespace Domain\Repositories;

use Domain\Entities\ReceivedXmlEntity;

interface ReceivedXmlRepositoryInterface
{
    public function create(ReceivedXmlEntity $entity): ReceivedXmlEntity;
}
