<?php

namespace App\Repositories;

use App\Enums\XmlType;
use App\Models\DgiiResponse;
use App\Services\DGIIAPIService;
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

    public function validateResponseInDGII(DgiiResponse|Model $model): ?DgiiResponse
    {
        if ($model->track_id === null && ! in_array($model->status, Status::pendingStatus())) {
            return null;
        }

        return $this->catchDGIIResponseError(function () use ($model) {
            $response = $this->DGIIAPIService->searchByTrackid($model->env, $model->xml->company_id, $model->track_id);

            return $this->updateDgiiResponse($model, $response);
        }, $model);
    }

    private function updateDgiiResponse(DgiiResponse $model, array $response): DgiiResponse
    {
        $model->fill([
            'response' => $response,
            'track_id' => $response['trackId'] ?? null,
            'status' => Status::from($response['estado'] ?? Status::state1->value),
            'sequence_consumed' => $response['secuenciaUtilizada'] ?? false,
            'date_received' => $response['fechaRecepcion'] ?? null,
        ]);

        $model->save();

        return $model;
    }

    public function sendToDGII(DgiiResponse|Model $model): ?DgiiResponse
    {
        if ($model->track_id !== null) {
            return null;
        }

        return $this->catchDGIIResponseError(function () use ($model) {
            $response = match ($model->xml->type) {
                XmlType::ecf => $this->DGIIAPIService->sendECF($model->env, $model->xml->company_id, $model->xml?->signed_xml_path),
                XmlType::acecf => $this->DGIIAPIService->sendACECF($model->env, $model->xml->company_id, $model->xml?->signed_xml_path),
                XmlType::rfce => $this->DGIIAPIService->sendRFCE($model->env, $model->xml->company_id, $model->xml?->signed_xml_path),
            };

            return $this->updateDgiiResponse($model, $response);
        }, $model);
    }

    public function catchDGIIResponseError(\Closure $closure, DgiiResponse|Model $model): ?DgiiResponse
    {
        try {
            return $closure();
        } catch (RequestException $exception) {
            $model->update([
                'response' => [
                    'mensajes' => [
                        ['valor' => 'Ha ocurrido un error inesperado, favor de volver a enviar la factura.'],
                        ['valor' => 'Detalles: ' . $exception->getMessage()],
                    ],
                    'body' => [
                        'error' => $exception->getMessage(),
                        'response_code' => $exception->getCode(),
                        'body' => $exception->response->body(),
                        'response' => $exception->response->json(),
                    ],
                ],
                'status' => Status::state6,
            ]);

            return $model;
        } catch (ConnectionException $exception) {
            $model->update([
                'response' => [
                    'mensajes' => [
                        ['valor' => 'Ha ocurrido un error inesperado, favor de volver a enviar la factura.'],
                        ['valor' => 'Detalles: ' . $exception->getMessage()],
                    ],
                    'body' => [
                        'error' => $exception->getMessage(),
                        'timestamp' => now(),
                    ],
                ],
                'status' => Status::state6,
            ]);

            return $model;
        } catch (Throwable $exception) {
            $model->update([
                'response' => [
                    'mensajes' => [
                        ['valor' => 'Ha ocurrido un error inesperado, favor de volver a enviar la factura.'],
                        ['valor' => 'Detalles: ' . $exception->getMessage()],
                    ],
                    'body' => [
                        'error' => $exception->getMessage(),
                        'file' => $exception->getFile(),
                        'line' => $exception->getLine(),
                        'timestamp' => now(),
                    ],
                ],
                'status' => Status::state6,
            ]);

            return $model;
        }
    }
}
