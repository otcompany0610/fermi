<?php

namespace App\Services;

use App\Helpers\SignManager;
use App\Models\Company;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BaseSaveXmlService
{
    public function __construct(protected SignManager $signer) {}

    public function execute(Company|string $company, string $xmlContent): string
    {
        if (is_string($company)) {
            $company = Company::findOrFail($company);
        }

        $cert = $company->cert;
        $signedXml = $this->signer->sing($cert->content, $cert->password, $xmlContent);

        $xmlName = $this->generateNameFromXML($xmlContent);
        $signedXmlPath = 'companies/'.$company->id.'/xmls/'.now()->timestamp.$xmlName."/$xmlName.xml";

        Storage::put($signedXmlPath, $signedXml);

        return $signedXmlPath;
    }

    public function generateNameFromXML(string $xml): string
    {
        $xml = simplexml_load_string($xml);

        if (! empty(optional($xml->DetalleAprobacionComercial)->RNCComprador)) {
            $buyerIdentification = (string) $xml->DetalleAprobacionComercial->RNCComprador;
            $sequenceNumber = (string) $xml->DetalleAprobacionComercial->eNCF;

            return Str::replace(' - ', '', $buyerIdentification.$sequenceNumber);
        }

        $senderIdentification = (string) optional($xml->Encabezado->Emisor)->RNCEmisor;
        $sequenceNumber = (string) optional($xml->Encabezado->IdDoc)->eNCF;

        return Str::replace(' - ', '', $senderIdentification.$sequenceNumber);
    }
}
