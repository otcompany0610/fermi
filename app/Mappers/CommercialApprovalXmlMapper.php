<?php

namespace App\Mappers;

use App\DTOs\CommercialApproval;

class CommercialApprovalXmlMapper
{
    public function map(CommercialApproval $document): array
    {
        $xml = [
            'RNCEmisor' => $document->issuerIdentification,
            'RNCComprador' => $document->receiverIdentification,
            'eNCF' => $document->sequenceNumber,
            'MontoTotal' => $document->totalAmount,
            'FechaHoraAprobacionComercial' => $document->approvalTimestamp,
            'FechaEmision' => $document->issueDate,
            'Estado' => $document->status,
        ];

        if (! empty($document->rejectionReasonDetail)) {
            $xml['DetalleMotivoRechazo'] = $document->rejectionReasonDetail;
        }

        return $xml;
    }
}
