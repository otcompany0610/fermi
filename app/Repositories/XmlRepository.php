<?php

namespace App\Repositories;

use App\Enums\XmlType;
use App\Jobs\SendToDGII;
use App\Models\DgiiResponse;
use App\Models\Xml;
use DGII\API\Env;
use DGII\API\Status;
use DGII\Signer\DGIISigner;
use DGII\XML\DGIIXMLManager;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Throwable;

class XmlRepository extends BaseRepository
{
    public function __construct(Xml $model, protected CertRepository $certRepository)
    {
        parent::__construct($model);
    }

    /**
     * @throws Throwable
     */
    public function store(array $data): Model
    {
        $model = new Xml($data);

        return $this->saveOrFail($model, $data['xml_data']);
    }

    /**
     * @throws Throwable
     */
    public function update(int|string $id, array $data): Model
    {
        $model = $this->getById($id);

        $model->fill($data);

        return $this->saveOrFail($model, $data['xml_data']);
    }

    /**
     * @throws Throwable
     */
    public function saveOrFail(Xml|Model $model, array $xmlData): Model
    {
        $this->signXML($model, $xmlData);

        $model->saveOrFail();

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

    /**
     * @throws Throwable
     */
    public function signXML(Xml|Model $model, ?array $xmlData = [], ?string $xmlContent = null, ?string $xmlName = null): string
    {
        if (!$xmlContent) {
            $xmlContent = match ($model->type) {
                XmlType::ecf => DGIIXMLManager::generateECFXML($xmlData),
                XmlType::arecf => DGIIXMLManager::generateARECFXML($xmlData),
                XmlType::acecf => DGIIXMLManager::generateACECFXML($xmlData),
                XmlType::rfce => DGIIXMLManager::generateRFCEXML($xmlData),
            };
        }

        if (!$xmlName) {
            $xmlName = DGIIXMLManager::generateNameFromXML($xmlContent);
        }

        $cert = $this->certRepository->getCert($model->company_id);

        $model->cert_id = $cert->id;

        $signedXml = DGIISigner::sing($cert->content, $cert->password, $xmlContent);

        $model->sequence_number = DGIIXMLManager::getSequenceNumberFromXML($xmlContent);
        $model->security_code = DGIIXMLManager::getSecurityCodeFromSignedXML($signedXml);
        $model->signature_date = DGIIXMLManager::getSignatureDateFromSignedXML($signedXml);

        $this->storageXML($model, $signedXml, $xmlName);

        return $signedXml;
    }

    public function storageXML(Xml|Model $model, string $xml, string $xmlName): void
    {
        if (!Str::endsWith(Str::lower($xmlName), '.xml')) {
            $xmlName .= '.xml';
        }

        $model->signed_xml_path = 'xmls/' . Str::uuid() . '/' . $xmlName;

        \Storage::put($model->signed_xml_path, $xml);
    }

    public function createDgiiResponse(Xml|Model $model): void
    {
        $dgiiResponse = $model->dgiiResponse()->create([
            'status' => Status::state1,
            'env' => $model->company->dgii_env ?? Env::testecf,
        ]);

        if ($model->company->auto_send_dgii) {
            SendToDGII::dispatch($dgiiResponse);
        }
    }

    public function storeFromBase64(array $data, string $signedXml): Model
    {
        $model = new Xml($data);

        $xmlName = DGIIXMLManager::generateNameFromXML($signedXml);

        $model->sequence_number = DGIIXMLManager::getSequenceNumberFromXML($signedXml);
        $model->security_code = DGIIXMLManager::getSecurityCodeFromSignedXML($signedXml);
        $model->signature_date = DGIIXMLManager::getSignatureDateFromSignedXML($signedXml);

        $this->storageXML($model, $signedXml, $xmlName);

        return $model;
    }
}
