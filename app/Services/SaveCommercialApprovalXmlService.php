<?php

namespace App\Services;

use App\DTOs\CommercialApproval;
use App\Mappers\CommercialApprovalXmlMapper;
use App\Models\Company;
use Throwable;

class SaveCommercialApprovalXmlService
{
    public function __construct(protected BaseSaveXmlService $baseService, protected CommercialApprovalXmlMapper $mapper) {}

    /**
     * @throws Throwable
     */
    public function execute(Company|string $company, CommercialApproval $document): string
    {
        $xmlData = $this->mapper->map($document);
        $xmlString = view('dgii.acecf', $xmlData)->render();

        return $this->baseService->execute($company, $xmlString);
    }
}
