<?php

namespace App\Services;

use App\DTOs\MinorExpense;
use App\Mappers\MinorExpenseXmlMapper;
use App\Models\Company;
use Throwable;

class SaveMinorExpenseXmlService
{
    public function __construct(protected BaseSaveXmlService $baseService, protected MinorExpenseXmlMapper $mapper) {}

    /**
     * @throws Throwable
     */
    public function execute(Company|string $company, MinorExpense $document): string
    {
        $xmlData = $this->mapper->map($document);
        $xmlString = view('dgii.ecf.ecf_43', $xmlData)->render();

        return $this->baseService->execute($company, $xmlString);
    }
}
