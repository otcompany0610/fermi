<?php

namespace App\Actions;

use App\Facades\DGIIXMLManager;
use App\Models\Company;
use App\Models\Xml;
use Illuminate\Support\Str;

class CreateXmlAction
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function handle(Company $company, array $data, string $signedXml): Xml
    {
        $xmlName = DGIIXMLManager::generateNameFromXML($signedXml);

        if (! Str::endsWith(Str::lower($xmlName), '.xml')) {
            $xmlName .= '.xml';
        }

        $path = 'xmls/'.Str::uuid().'/'.$xmlName;

        \Storage::put($path, $signedXml);

        return $company->xmls()->create([
            'signed_xml_path' => $path,
            'security_code' => DGIIXMLManager::getSecurityCodeFromSignedXML($signedXml),
            'signature_date' => DGIIXMLManager::getSignatureDateFromSignedXML($signedXml),
            'sequence_number' => DGIIXMLManager::getSequenceNumberFromXML($signedXml),
            'type' => $data['type'],
            'cert_id' => $data['cert_id'] ?? null,
            'invoice_id' => $data['invoice_id'],
            'external_sign' => $data['external_sign'] ?? false,
            'dgii_qr_url' => $data['dgii_qr_url'] ?? null,
        ]);
    }
}
