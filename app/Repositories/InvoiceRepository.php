<?php

namespace App\Repositories;

use App\DTOs\InvoiceArrayMapper;
use App\Enums\XmlType;
use App\Models\Invoice;
use App\Models\Xml;
use App\Services\DGIIAPIService;
use Illuminate\Database\Eloquent\Model;
use Throwable;

class InvoiceRepository extends BaseRepository
{
    public function __construct(Invoice $model)
    {
        parent::__construct($model);
    }

    public function updateXmlFromInvoice(Invoice|Model $model): void
    {
        $xml = $model->xml;

        if ($xml->type === XmlType::rfce) {
            $xml->type = XmlType::ecf;
        }

        $convertedData = (new InvoiceArrayMapper)->map($model);
        app(XmlRepository::class)->signECFXML($xml, $convertedData);
    }

    /**
     * @throws Throwable
     */
    public function createXmlFromInvoice(Invoice|Model $model): void
    {
        $model->xml = new Xml([
            'company_id' => $model->company_id,
            'invoice_id' => $model->id,
            'type' => XmlType::ecf,
        ]);

        $this->updateXmlFromInvoice($model);
    }

    public function getDGIIQRLink(Invoice $model): ?string
    {
        return $model?->signed_xml_source ?
            app(DGIIAPIService::class)->getRFCEQRLink(
                $model?->company->dgii_env,
                $model?->company->identification,
                $model?->sequence_number,
                $model?->total_amount,
                $model?->security_code,
            ) :
            app(DGIIAPIService::class)->getQRLink(
                $model?->company->dgii_env,
                $model?->company->identification,
                $model?->sequence_number,
                $model?->total_amount,
                $model?->security_code,
                $model?->date_release,
                $model?->signature_date,
                $model?->buyer_identification,
            );
    }
}
