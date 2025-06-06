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

    public function store(array $data): Model
    {
        $model = new Xml($data);

        $this->signXML($model, $data['xml_data']);

        return $model;
    }

    public function update(int|string $id, array $data): Model
    {
        $model = $this->getById($id);

        $model->fill($data);

        $this->signXML($model, $data['xml_data']);

        return $model;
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

    public function signXML(Xml|Model $model, ?array $xmlData = [], ?string $xmlContent = null, ?string $xmlName = null): string
    {
        if (! $xmlContent) {
            $xmlContent = match ($model->type) {
                XmlType::ecf => DGIIXMLManager::generateECFXML($xmlData),
                XmlType::arecf => DGIIXMLManager::generateARECFXML($xmlData),
                XmlType::acecf => DGIIXMLManager::generateACECFXML($xmlData),
                XmlType::rfce => DGIIXMLManager::generateRFCEXML($xmlData),
            };
        }

        if (! $xmlName) {
            $xmlName = DGIIXMLManager::generateNameFromXML($xmlContent);
        }

        $cert = app(CertRepository::class)->getCert($model->company_id);

        $model->cert_id = $cert->id;

        $signedXml = DGIISigner::sing($cert->content, $cert->password, $xmlContent);

        $model->sequence_number = DGIIXMLManager::getSequenceNumberFromXML($xmlContent);
        $model->security_code = DGIIXMLManager::getSecurityCodeFromSignedXML($signedXml);
        $model->signature_date = DGIIXMLManager::getSignatureDateFromSignedXML($signedXml);

        $this->storageXML($model, $signedXml, $xmlName);

        $model->save();

        if (! DGIIXMLManager::validateXMLRFCE($xmlContent)) {
            app(DgiiResponseRepository::class)->createDgiiResponseFromXml($model);
        }

        return $signedXml;
    }

    public function signECFXML(Xml|Model $model, array $xmlData): void
    {
        $signedXml = $this->signXML($model, $xmlData);

        if (DGIIXMLManager::validateXMLRFCE($signedXml)) {
            $secondXml = $model->replicate(['type']);
            $secondXml->type = XmlType::rfce;

            $xmlData['CodigoSeguridadeCF'] = $model->security_code;
            $this->signXML($secondXml, $xmlData);
            app(DgiiResponseRepository::class)->createDgiiResponseFromXml($secondXml);
        }
    }

    public function storageXML(Xml|Model $model, string $xml, string $xmlName): void
    {
        if (! Str::endsWith(Str::lower($xmlName), '.xml')) {
            $xmlName .= '.xml';
        }

        $model->signed_xml_path = 'xmls/'.Str::uuid().'/'.$xmlName;

        \Storage::put($model->signed_xml_path, $xml);
    }
}
