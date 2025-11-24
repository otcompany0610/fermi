<?php

namespace Modules\ReceivedXml\Infrastructure\Persistence\Repositories;

use Modules\ReceivedXml\Domain\Entities\ReceivedXmlEntity;
use Modules\ReceivedXml\Domain\Repositories\ReceivedXmlRepositoryInterface;
use Modules\ReceivedXml\Infrastructure\Persistence\Models\ReceivedXml;

class ReceivedXmlRepository implements ReceivedXmlRepositoryInterface
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function create(ReceivedXmlEntity $entity): ReceivedXmlEntity
    {
        $model = ReceivedXml::firstOrCreate(
            [
                'company_id' => $entity->companyId,
                'sender_id' => $entity->senderId,
                'buyer_id' => $entity->buyerId,
                'sequence_number' => $entity->sequenceNumber,
                'security_code' => $entity->securityCode,
            ],
            [
                'company_id' => $entity->companyId,
                'sender_id' => $entity->senderId,
                'buyer_id' => $entity->buyerId,
                'xml_path' => $entity->xmlPath,
                'sequence_number' => $entity->sequenceNumber,
                'security_code' => $entity->securityCode,
                'signature_date' => $entity->signatureDate,
            ]
        );

        return new ReceivedXmlEntity(
            $model->id,
            $model->company_id,
            $model->sender_id,
            $model->buyer_id,
            $model->xml_path,
            $model->sequence_number,
            $model->security_code,
            $model->signature_date,
        );
    }
}
