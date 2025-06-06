<?php

namespace App\Repositories;

use App\Enums\XmlType;
use App\Models\Xml;
use DGII\Signer\DGIISigner;
use DGII\XML\DGIIXMLManager;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class XmlRepository extends BaseRepository
{
    public function __construct(Xml $model)
    {
        parent::__construct($model);
    }

    public function validateSequenceNumber(string $sequenceNumber, string $companyId): bool
    {
        return Xml::where('sequence_number', $sequenceNumber)
            ->where('company_id', $companyId)
            ->whereHas('dgiiResponses', function (Builder $query) {
                $query->where('sequence_consumed', true);
            })
            ->exists();
    }

    public function signXML(Xml|Model $record, ?array $xmlData = [], ?string $xmlContent = null, ?string $xmlName = null): string
    {
        if (! $xmlContent) {
            $xmlContent = match ($record->type) {
                XmlType::ecf => DGIIXMLManager::generateECFXML($xmlData),
                XmlType::arecf => DGIIXMLManager::generateARECFXML($xmlData),
                XmlType::acecf => DGIIXMLManager::generateACECFXML($xmlData),
                XmlType::rfce => DGIIXMLManager::generateRFCEXML($xmlData),
            };
        }

        if (! $xmlName) {
            $xmlName = DGIIXMLManager::generateNameFromXML($xmlContent);
        }

        $cert = app(CertRepository::class)->getCert($record->company_id);

        $record->cert_id = $cert->id;

        $signedXml = DGIISigner::sing($cert->content, $cert->password, $xmlContent);

        $record->sequence_number = DGIIXMLManager::getSequenceNumberFromXML($xmlContent);
        $record->security_code = DGIIXMLManager::getSecurityCodeFromSignedXML($signedXml);
        $record->signature_date = DGIIXMLManager::getSignatureDateFromSignedXML($signedXml);

        $this->storageXML($record, $signedXml, $xmlName);

        $record->save();

        if (! DGIIXMLManager::validateXMLRFCE($xmlContent)) {
            app(DgiiResponseRepository::class)->createDgiiResponseFromXml($record);
        }

        return $signedXml;
    }

    public function signECFXML(Xml|Model $record, array $xmlData): void
    {
        $signedXml = $this->signXML($record, $xmlData);

        if (DGIIXMLManager::validateXMLRFCE($signedXml)) {
            $secondXml = $record->replicate(['type']);
            $secondXml->type = XmlType::rfce;

            $xmlData['CodigoSeguridadeCF'] = $record->security_code;
            $this->signXML($secondXml, $xmlData);
            app(DgiiResponseRepository::class)->createDgiiResponseFromXml($secondXml);
        }
    }

    public function storageXML(Xml|Model $record, string $xml, string $xmlName): void
    {
        if (! Str::endsWith(Str::lower($xmlName), '.xml')) {
            $xmlName .= '.xml';
        }

        $record->signed_xml_path = 'xmls/'.Str::uuid().'/'.$xmlName;

        \Storage::put($record->signed_xml_path, $xml);
    }
}
