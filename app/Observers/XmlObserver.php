<?php

namespace App\Observers;

use App\Enums\XmlType;
use App\Jobs\SendToDGII;
use App\Models\Xml;
use App\Services\XmlContentService;
use DGII\API\Env;
use DGII\API\Status;

class XmlObserver
{
    public function __construct(protected XmlContentService $xmlContentService) {}

    public function creating(Xml $xml): void
    {
        if ($xml->type === XmlType::ecf->value) {
            $xml->security_code = $this->xmlContentService->getSecurityCodeFromSignedXML($xml->signed_xml_path);
            $xml->signature_date = $this->xmlContentService->getSignatureDateFromSignedXML($xml->signed_xml_path);
            $xml->dgii_qr_url = $this->xmlContentService->getQrLinkFromSignedXML($xml->company->dgii_env->name, $xml->signed_xml_path);
        }
    }

    /**
     * Handle the Xml "created" event.
     */
    public function created(Xml $xml): void
    {
        $dgiiResponse = $xml->dgiiResponse()->create([
            'status' => Status::state1,
            'env' => $model->company->dgii_env ?? Env::testecf,
        ]);

        if ($xml->company->auto_send_dgii) {
            SendToDGII::dispatch($dgiiResponse);
        }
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
