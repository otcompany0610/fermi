<?php

namespace App\Services;

use App\Mappers\MinorExpenseXmlMapper;
use App\Models\Company;
use Throwable;

class SaveMinorExpenseXmlService
{
    public function __construct(protected BaseSaveXmlService $baseService, protected MinorExpenseXmlMapper $mapper) {}

    /**
     * @throws Throwable
     */
    public function execute(Company $company, array $rawData): string
    {
        $xmlData = $this->mapper->map($company, $rawData);
        $xmlString = view('xml.ecf.ecf_43', $xmlData)->render();

        return $this->baseService->execute($company, $xmlString);
    }
}
