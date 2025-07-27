<?php

namespace App\DTOs;

use AllowDynamicProperties;

#[AllowDynamicProperties]
class CommercialApproval
{
    public string $issuerIdentification;

    public string $receiverIdentification;

    public string $sequenceNumber;

    public string $totalAmount;

    public string $approvalTimestamp;

    public string $issueDate;

    public string $status;

    public ?string $rejectionReasonDetail = null;

    public function __construct()
    {
        $this->approvalTimestamp = date('d-m-Y H:i:s');
    }
}
