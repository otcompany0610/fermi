<?php

namespace App\Services;

use App\Models\Invoice;
use App\Repositories\XmlRepository;

class InvoiceService
{
    public function __construct(protected DGIIAPIService $DGIIAPIService)
    {
    }

    public function getDGIIQRLink(Invoice $record): ?string
    {
        return $record?->signed_xml_source ?
            $this->DGIIAPIService->getRFCEQRLink(
                $record?->company->dgii_env,
                $record?->company->identification,
                $record?->sequence_number,
                $record?->total_amount,
                $record?->security_code,
            ) :
            $this->DGIIAPIService->getQRLink(
                $record?->company->dgii_env,
                $record?->company->identification,
                $record?->sequence_number,
                $record?->total_amount,
                $record?->security_code,
                $record?->date_release,
                $record?->signature_date,
                $record?->buyer_identification,
            );
    }
}
