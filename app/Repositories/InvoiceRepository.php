<?php

namespace App\Repositories;

use App\DTOs\InvoiceArrayMapper;
use App\Enums\XmlType;
use App\Models\Invoice;
use App\Models\Xml;
use App\Services\XmlService;
use Illuminate\Database\Eloquent\Model;
use Throwable;

class InvoiceRepository extends BaseRepository
{
    public function __construct(Invoice $model, protected XmlRepository $xmlRepository, protected XmlService $xmlService)
    {
        parent::__construct($model);
    }

    /**
     * @throws Throwable
     */
    public function creteXmlFromInvoice(Invoice|Model $record): Xml
    {
        $xml = new Xml([
            'company_id' => $record->company_id,
            'invoice_id' => $record->id,
            'type' => XmlType::ecf,
        ]);

        $convertedData = (new InvoiceArrayMapper)->map($record);
        $xmlContent = $this->xmlService->generateDGIIXML($xml->type, $convertedData);
        $this->xmlRepository->signXML($xml, $xmlContent, xmlData: $convertedData);

        $xml->save();

        return $xml;
    }
}
