<?php

namespace Modules\DgiiXmlSigner\Infrastructure\Adapters;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Modules\DgiiXmlSigner\Application\Contracts\ElectronicBillingApiInterface;
use Modules\DgiiXmlSigner\Application\Responses\SendAuthSeedResponse;

class ElectronicBillingApiAdapter implements ElectronicBillingApiInterface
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
        $url = config('dgii-xml-signer.domains.ecf') . '/' . $env . '/autenticacion/api/autenticacion/semilla';

        return Http::get($url)
            ->throw()
            ->body();
    }

    /**
     * @throws RequestException
     * @throws ConnectionException
     */
    public function sendAuthSeed(string $env, string $xmlPath): SendAuthSeedResponse
    {
        $url = config('dgii-xml-signer.domains.ecf') . '/' . $env . '/autenticacion/api/autenticacion/validarsemilla';

        $contents = fopen(Storage::path($xmlPath), 'rb');

        $response = Http::attach('xml', $contents)
            ->post($url)
            ->throw()
            ->json();

        return new SendAuthSeedResponse($response['token'], $response['expira'], $response['expedido']);
    }

    /**
     * @throws RequestException
     * @throws ConnectionException
     */
    public function sendEcf(string $env, string $token, string $xmlPath): array
    {
        $url = config('dgii-xml-signer.domains.ecf') . '/' . $env . '/recepcion/api/facturaselectronicas';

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
        $url = config('dgii-xml-signer.domains.ecf') . '/' . $env . '/consultaresultado/api/consultas/estado';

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
        $url = config('dgii-xml-signer.domains.ecf') . '/' . $env . '/consultatrackids/api/trackids/consulta';

        return Http::withToken($token)
            ->get($url, [
                'RncEmisor' => $senderIdentification,
                'Encf' => $sequenceNumber,
            ])
            ->throw()
            ->json();
    }

    public function fetchQrLink(string $env, string $senderIdentification, string $sequenceNumber, string $total, string $securityCode, string $date, string $signatureDate, ?string $buyerIdentification = null): string
    {
        $parameters = [
            'RncEmisor' => $senderIdentification,
            'ENCF' => $sequenceNumber,
            'MontoTotal' => $total,
            'CodigoSeguridad' => $securityCode,
            'FechaEmision' => date('d-m-Y', strtotime($date)),
            'FechaFirma' => date('d-m-Y H:i:s', strtotime($signatureDate)),
        ];

        $base_url = sprintf('%s/%s', config('dgii-xml-signer.domains.ecf'), $env);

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
    public function sendRfce(string $env, string $token, string $xmlPath): array
    {
        $url = config('dgii-xml-signer.domains.fc') . '/' . $env . '/recepcionfc/api/recepcion/ecf';

        $contents = fopen(Storage::path($xmlPath), 'rb');

        return Http::withToken($token)
            ->attach('xml', $contents)
            ->post($url)
            // ->throw()
            ->json();
    }

    public function fetchRfceQrLink(string $env, string $senderIdentification, string $sequenceNumber, string $total, string $securityCode): string
    {
        $parameters = [
            'RncEmisor' => $senderIdentification,
            'ENCF' => $sequenceNumber,
            'MontoTotal' => $total,
            'CodigoSeguridad' => $securityCode,
        ];

        $base_url = sprintf('%s/%s', config('dgii-xml-signer.domains.fc'), $env);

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
    public function sendAcecf(string $env, string $token, string $xmlPath): array
    {
        $url = config('dgii-xml-signer.domains.ecf') . '/' . $env . '/aprobacioncomercial/api/aprobacioncomercial';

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
    public function sendAnecf(string $env, string $token, string $xmlPath): array
    {
        $url = config('dgii-xml-signer.domains.ecf') . '/' . $env . '/anulacionrangos/api/operaciones/anularrango';

        $contents = fopen(Storage::path($xmlPath), 'rb');

        return Http::withToken($token)
            ->attach('xml', $contents)
            ->post($url)
            ->throw()
            ->json();
    }
}
