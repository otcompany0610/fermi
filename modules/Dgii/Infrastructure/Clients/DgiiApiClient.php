<?php

namespace Modules\Dgii\Infrastructure\Clients;

use DGII\API\Env;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class DgiiApiClient
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * @throws RequestException
     * @throws ConnectionException
     */
    public function fetchAuthSeed(string $env): string
    {
        $url = config('dgii.domains.ecf') . '/' . $env . '/autenticacion/api/autenticacion/semilla';

        return Http::get($url)
            ->throw()
            ->body();
    }

    /**
     * @throws RequestException
     * @throws ConnectionException
     */
    public function sendAuthSeed(string $env, string $xmlPath): array
    {
        $url = config('dgii.domains.ecf') . '/' . $env . '/autenticacion/api/autenticacion/validarsemilla';

        $contents = fopen(Storage::path($xmlPath), 'rb');

        return Http::attach('xml', $contents)
            ->post($url)
            ->throw()
            ->json();
    }

    /**
     * @throws RequestException
     * @throws ConnectionException
     */
    public function sendECF(string $env, string $token, string $xmlPath): array
    {
        $url = config('dgii.domains.ecf') . '/' . $env . '/recepcion/api/facturaselectronicas';

        $contents = fopen(Storage::path($xmlPath), 'rb');

        return Http::withToken($token)
            ->attach('xml', $contents)
            ->post($url)
            ->throw()
            ->json();
    }

    /**
     * @throws RequestException
     * @throws ConnectionException
     */
    public function searchByTrackid(string $env, string $token, string $trackId): array
    {
        $url = config('dgii.domains.ecf') . '/' . $env . '/consultaresultado/api/consultas/estado';

        return Http::withToken($token)
            ->get($url, ['trackid' => $trackId])
            ->throw()
            ->json();
    }

    /**
     * @throws RequestException
     * @throws ConnectionException
     */
    public function searchTrackIdList(string $env, string $token, string $senderIdentification, string $sequenceNumber): array
    {
        $url = config('dgii.domains.ecf') . '/' . $env . '/consultatrackids/api/trackids/consulta';

        return Http::withToken($token)
            ->get($url, [
                'RncEmisor' => $senderIdentification,
                'Encf' => $sequenceNumber,
            ])
            ->throw()
            ->json();
    }

    public function fetchQRLink(string $env, string $senderIdentification, string $sequenceNumber, string $total, string $securityCode, string $date, string $signatureDate, ?string $buyerIdentification = null): string
    {
        $parameters = [
            'RncEmisor' => $senderIdentification,
            'ENCF' => $sequenceNumber,
            'MontoTotal' => $total,
            'CodigoSeguridad' => $securityCode,
            'FechaEmision' => date('d-m-Y', strtotime($date)),
            'FechaFirma' => date('d-m-Y H:i:s', strtotime($signatureDate)),
        ];

        $base_url = sprintf('%s/%s', config('dgii.domains.ecf'), $env);

        if ($buyerIdentification) {
            $parameters['RncComprador'] = $buyerIdentification;
        }

        return sprintf(
            '%s/%s?%s',
            $base_url,
            'ConsultaTimbre',
            http_build_query($parameters)
        );
    }

    /**
     * @throws RequestException
     * @throws ConnectionException
     */
    public function sendRFCE(string $env, string $token, string $xmlPath): array
    {
        $url = config('dgii.domains.fc') . '/' . $env . '/recepcionfc/api/recepcion/ecf';

        $contents = fopen(Storage::path($xmlPath), 'rb');

        return Http::withToken($token)
            ->attach('xml', $contents)
            ->post($url)
            // ->throw()
            ->json();
    }

    public function fetchRFCEQRLink(string $env, string $senderIdentification, string $sequenceNumber, string $total, string $securityCode): string
    {
        $parameters = [
            'RncEmisor' => $senderIdentification,
            'ENCF' => $sequenceNumber,
            'MontoTotal' => $total,
            'CodigoSeguridad' => $securityCode,
        ];

        $base_url = sprintf('%s/%s', config('dgii.domains.fc'), $env);

        return sprintf(
            '%s/%s?%s',
            $base_url,
            'ConsultaTimbreFC',
            http_build_query($parameters)
        );
    }

    /**
     * @throws RequestException
     * @throws ConnectionException
     */
    public function sendACECF(string $env, string $token, string $xmlPath): array
    {
        $url = config('dgii.domains.ecf') . '/' . $env . '/aprobacioncomercial/api/aprobacioncomercial';

        $contents = fopen(Storage::path($xmlPath), 'rb');

        return Http::withToken($token)
            ->attach('xml', $contents)
            ->post($url)
            ->throw()
            ->json();
    }
}
