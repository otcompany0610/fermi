<?php

namespace App\Observers;

use App\Enums\XmlType;
use App\Jobs\SendToDGII;
use App\Models\Xml;
use App\Services\DGIIAPIService;
use App\Services\XmlContentService;
use DGII\API\Env;
use DGII\API\Status;
use DGII\XML\DGIIXMLManager;
use Illuminate\Support\Facades\Storage;

class XmlObserver
{
    // public function __construct(protected XmlContentService $xmlContentService) {}

    // public function creating(Xml $xml): void
    // {
    //     if ($xml->type === XmlType::ecf->value) {
    //         $xml->security_code = $this->xmlContentService->getSecurityCodeFromSignedXML($xml->signed_xml_path);
    //         $xml->signature_date = $this->xmlContentService->getSignatureDateFromSignedXML($xml->signed_xml_path);
    //         $xml->dgii_qr_url = $this->xmlContentService->getQrLinkFromSignedXML($xml->company->dgii_env->name, $xml->signed_xml_path);
    //     }
    // }

    /**
     * Handle the Xml "created" event.
     */
    public function created(Xml $xml): void
    {
        // $dgiiResponse = $xml->dgiiResponse()->create([
        //     'status' => Status::state1,
        //     'env' => $model->company->dgii_env ?? Env::testecf,
        // ]);

        // if ($xml->company->auto_send_dgii) {
        //     SendToDGII::dispatch($dgiiResponse);
        // }

        $DGIIAPIService = app(DGIIAPIService::class);

        $a = Storage::get($xml->signed_xml_path);
        $xmlContent = simplexml_load_string($a);

        if ((string) $xmlContent?->Encabezado?->Emisor?->FechaEmision == null) {
            return;
        }

        $date = (string) $xmlContent?->Encabezado?->Emisor->FechaEmision;
        $total = (string) $xmlContent?->Encabezado->Totales->MontoTotal;
        $buyer = (string) $xmlContent?->Encabezado?->Comprador?->RNCComprador;
        $security_code = DGIIXMLManager::getSecurityCodeFromSignedXML($a);
        $signature_date = DGIIXMLManager::getSignatureDateFromSignedXML($a);

        $url = $xml->type === XmlType::rfce ?
            $DGIIAPIService->getRFCEQRLink(
                $xml->company->dgii_env->name,
                $xml->company->identification,
                $xml?->sequence_number,
                $total,
                $security_code,
            ) :
            $DGIIAPIService->getQRLink(
                $xml->company->dgii_env->name,
                $xml->company->identification,
                $xml?->sequence_number,
                $total,
                $security_code,
                $date,
                $signature_date,
                $buyer,
            );

        $xml->update([
            'dgii_qr_url' => $url,
        ]);
    }

    /**
     * Handle the Xml "updated" event.
     */
    public function updated(Xml $xml): void
    {
        //
    }

    /**
     * Handle the Xml "deleted" event.
     */
    public function deleted(Xml $xml): void
    {
        //
    }

    /**
     * Handle the Xml "restored" event.
     */
    public function restored(Xml $xml): void
    {
        //
    }

    /**
     * Handle the Xml "force deleted" event.
     */
    public function forceDeleted(Xml $xml): void
    {
        //
    }
}
