<?php

namespace App\Repositories;

use App\DTOs\InvoiceArrayMapper;
use App\Enums\XmlType;
use App\Models\Invoice;
use App\Models\Xml;
use App\Services\DGIIAPIService;
use App\Services\XmlService;
use Illuminate\Database\Eloquent\Model;
use Throwable;

class InvoiceRepository extends BaseRepository
{
    public function __construct(Invoice $model)
    {
        parent::__construct($model);
    }

    public function updateXmlFromInvoice(Invoice|Model $record): void
    {
        $xml = $record->xml;

        if ($xml->type === XmlType::rfce) {
            $xml->type = XmlType::ecf;
        }

        $convertedData = (new InvoiceArrayMapper)->map($record);
        app(XmlRepository::class)->signECFXML($xml, $convertedData);
    }

    /**
     * @throws Throwable
     */
    public function createXmlFromInvoice(Invoice|Model $record): void
    {
        $record->xml = new Xml([
            'company_id' => $record->company_id,
            'invoice_id' => $record->id,
            'type' => XmlType::ecf,
        ]);

        $this->updateXmlFromInvoice($record);
    }

    public function getDGIIQRLink(Invoice $record): ?string
    {
        return $record?->signed_xml_source ?
            app(DGIIAPIService::class)->getRFCEQRLink(
                $record?->company->dgii_env,
                $record?->company->identification,
                $record?->sequence_number,
                $record?->total_amount,
                $record?->security_code,
            ) :
            app(DGIIAPIService::class)->getQRLink(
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
