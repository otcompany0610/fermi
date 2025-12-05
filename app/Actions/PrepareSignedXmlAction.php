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

    /**
     * @throws \Throwable
     */
    public function handle(Company $company, array $xmlData, int $type): string
    {
        $xmlContent = match ($type) {
            XmlType::ecf->value => DGIIXMLManager::generateECFXML($xmlData),
            XmlType::arecf->value => DGIIXMLManager::generateARECFXML($xmlData),
            XmlType::acecf->value => DGIIXMLManager::generateACECFXML($xmlData),
            XmlType::rfce->value => DGIIXMLManager::generateRFCEXML($xmlData),
        };

        $cert = $company->activeCert;

        return DGIISigner::sing($cert->content, $cert->password, $xmlContent);
    }
}
