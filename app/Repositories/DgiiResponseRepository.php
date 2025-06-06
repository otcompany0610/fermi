<?php

namespace App\Repositories;

use App\Enums\XmlType;
use App\Models\Cert;
use App\Models\DgiiResponse;
use App\Models\Xml;
use App\Services\DGIIAPIService;
use DGII\API\Env;
use DGII\API\Status;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Throwable;

class DgiiResponseRepository extends BaseRepository
{
    public function __construct(DgiiResponse $model, protected DGIIAPIService $DGIIAPIService)
    {
        parent::__construct($model);
    }

    public function createDgiiResponseFromXml(Xml|Model $xml): DgiiResponse
    {
        return $xml->dgiiResponse()->create([
            'status' => Status::state1,
            'env' => $xml->company->dgii_env ?? Env::testecf,
        ]);
    }

    /**
     * @throws RequestException
     * @throws Throwable
     * @throws ConnectionException
     */
    public function validateResponseInDGII(DgiiResponse|Model $record): ?DgiiResponse
    {
        if ($record->track_id === null && !in_array($record->status, Status::pendingStatus())) {
            return null;
        }

        $response = $this->DGIIAPIService->searchByTrackid($record->env, $record->xml->company_id, $record->track_id);

        return $this->updateDgiiResponse($record, $response);
    }

    private function updateDgiiResponse(DgiiResponse $record, array $response): DgiiResponse
    {
        $record->fill([
            'response' => $response,
            'track_id' => $response['trackId'] ?? null,
            'status' => Status::from($response['estado'] ?? Status::state1->value),
            'sequence_consumed' => $response['secuenciaUtilizada'] ?? false,
            'date_received' => $response['fechaRecepcion'] ?? null,
        ]);

        $record->save();

        return $record;
    }

    /**
     * @throws RequestException
     * @throws Throwable
     * @throws ConnectionException
     */
    public function sendToDGII(DgiiResponse|Model $record): ?DgiiResponse
    {
        if ($record->track_id !== null) {
            return null;
        }

        try {
            $response = match ($record->xml->type) {
                XmlType::ecf => $this->DGIIAPIService->sendECF($record->env, $record->xml->company_id, $record->xml?->signed_xml_path),
                XmlType::acecf => $this->DGIIAPIService->sendACECF($record->env, $record->xml->company_id, $record->xml?->signed_xml_path),
                XmlType::rfce => $this->DGIIAPIService->sendRFCE($record->env, $record->xml->company_id, $record->xml?->signed_xml_path),
            };

            return $this->updateDgiiResponse($record, $response);
        } catch (RequestException $exception) {
            $record->update([
                'response' => [
                    'error' => $exception->getMessage(),
                    'response_code' => $exception->getCode(),
                    'body' => $exception->response->body(),
                    'response' => $exception->response->json(),
                ],
                'status' => Status::state5,
            ]);

            return $record;
        }
    }
}
