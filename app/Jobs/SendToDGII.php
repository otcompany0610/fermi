<?php

namespace App\Jobs;

use App\Enums\Status;
use App\Enums\XmlType;
use App\Models\DgiiResponse;
use App\Services\DGIIAPIService;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Throwable;

class SendToDGII implements ShouldBeUnique, ShouldQueue
{
    use Queueable;

    /**
     * The number of seconds after which the job's unique lock will be released.
     */
    public int $uniqueFor = 3600;

    /**
     * Get the unique ID for the job.
     */
    public function uniqueId(): string
    {
        return $this->record->id;
    }

    /**
     * Create a new job instance.
     */
    public function __construct(protected DgiiResponse $record)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(DGIIAPIService $DGIIAPIService): void
    {
        if ($this->record->track_id !== null) {
            return;
        }

        $this->catchDGIIResponseError(function () use ($DGIIAPIService) {
            $response = match ($this->record->xml->type) {
                XmlType::ecf => $DGIIAPIService->sendECF($this->record->env, $this->record->xml->company_id, $this->record->xml?->signed_xml_path),
                XmlType::acecf => $DGIIAPIService->sendACECF($this->record->env, $this->record->xml->company_id, $this->record->xml?->signed_xml_path),
                XmlType::rfce => $DGIIAPIService->sendRFCE($this->record->env, $this->record->xml->company_id, $this->record->xml?->signed_xml_path),
            };

            $this->record->fill([
                'response' => $response,
                'track_id' => $response['trackId'] ?? null,
                'status' => Status::from($response['estado'] ?? Status::state1->value),
                'sequence_consumed' => $response['secuenciaUtilizada'] ?? false,
                //            'date_received' => $response['fechaRecepcion'] ?? null,
            ]);

            $this->record->save();

            return $this->record;
        });

        if ($this->record->xml->type === XmlType::ecf) {
            ValidateInDGII::dispatch($this->record);
        }
    }

    public function catchDGIIResponseError(\Closure $closure): ?DgiiResponse
    {
        try {
            return $closure();
        } catch (RequestException $exception) {
            $this->record->update([
                'response' => [
                    'mensajes' => [
                        ['valor' => 'Ha ocurrido un error inesperado, favor contactar al administrador del sistema.'],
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

            return $this->record;
        } catch (ConnectionException $exception) {
            $this->record->update([
                'response' => [
                    'mensajes' => [
                        ['valor' => 'No es posible comunicarse con la DGII, favor de volver a intentar más tarde.'],
                    ],
                    'body' => [
                        'error' => $exception->getMessage(),
                        'timestamp' => now(),
                    ],
                ],
                'status' => Status::state6,
            ]);

            return $this->record;
        } catch (Throwable $exception) {
            $this->record->update([
                'response' => [
                    'mensajes' => [
                        ['valor' => 'Ha ocurrido un error inesperado, favor contactar al administrador del sistema.'],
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

            return $this->record;
        }
    }
}
