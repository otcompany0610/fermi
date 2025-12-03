<?php

namespace App\Actions;

use App\Enums\XmlType;
use App\Facades\DGIISigner;
use App\Facades\DGIIXMLManager;
use App\Models\Company;

class PrepareSignedXmlAction
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function handle(Company $company, array $xmlData): string
    {
        $xmlContent = match (DGIIXMLManager::getECFType($xmlData)) {
            XmlType::ecf => DGIIXMLManager::generateECFXML($xmlData),
            XmlType::arecf => DGIIXMLManager::generateARECFXML($xmlData),
            XmlType::acecf => DGIIXMLManager::generateACECFXML($xmlData),
            XmlType::rfce => DGIIXMLManager::generateRFCEXML($xmlData),
        };

        $cert = $company->activeCert;

        $model->cert_id = $cert->id;

        return DGIISigner::sing($cert->content, $cert->password, $xmlContent);
    }
}
