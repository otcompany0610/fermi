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
    public function __construct(Invoice $model)
    {
        parent::__construct($model);
    }

    /**
     * @throws Throwable
     */
    public function creteXmlFromInvoice(Invoice|Model $record)
    {
        $xml = new Xml([
            'company_id' => $record->company_id,
            'invoice_id' => $record->id,
            'type' => XmlType::ecf,
        ]);

        $convertedData = (new InvoiceArrayMapper)->map($record);
        app(XmlRepository::class)->signECFXML($xml, $convertedData);
    }
}
