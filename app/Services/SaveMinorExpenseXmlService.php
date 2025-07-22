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
    public function execute(Company|string $company, array $rawData): string
    {
        if (is_string($company)) {
            $company = Company::findOrFail($company);
        }

        $xmlData = $this->mapper->map($company, $rawData);
        $xmlString = view('xml.ecf.ecf_43', $xmlData)->render();

        return $this->baseService->execute($company, $xmlString);
    }
}
