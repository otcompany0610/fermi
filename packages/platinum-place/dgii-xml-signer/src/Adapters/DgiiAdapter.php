<?php

namespace PlatinumPlace\DgiiXmlSigner\Adapters;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class DgiiAdapter
{
    /**
     * @throws RequestException
     * @throws ConnectionException
     */
    public function fetchAuthSeed(string $env): string
    {
        $url = config('dgii.domains.ecf').'/'.$env.config('dgii.endpoints.seed');

        $request = Http::timeout(config('dgii.http.timeout'))
            ->connectTimeout(config('dgii.http.connect_timeout'))
            ->retry(config('dgii.http.retry.times'), config('dgii.http.retry.sleep'))
            ->withOptions(['verify' => config('dgii.http.verify')]);

        $response = $request->get($url);

        if (config('dgii.http.throw')) {
            $response->throw();
        }

        return $response->body();
    }

    /**
     * @throws RequestException
     * @throws ConnectionException
     */
    public function postAuthSeed(string $env, string $path): array
    {
        $url = config('dgii.domains.ecf').'/'.$env.config('dgii.endpoints.validate_seed');

        $contents = fopen(Storage::path($path), 'rb');

        $request = Http::timeout(config('dgii.http.timeout'))
            ->connectTimeout(config('dgii.http.connect_timeout'))
            ->retry(config('dgii.http.retry.times'), config('dgii.http.retry.sleep'))
            ->withOptions(['verify' => config('dgii.http.verify')])
            ->attach('xml', $contents);

        $response = $request->post($url);

        if (config('dgii.http.throw')) {
            $response->throw();
        }

        return $response->json();
    }

    /**
     * @throws RequestException
     * @throws ConnectionException
     */
    public function postEcf(string $env, string $token, string $path): array
    {
        $url = config('dgii.domains.ecf').'/'.$env.config('dgii.endpoints.electronic_invoices');

        $contents = fopen(Storage::path($path), 'rb');

        $request = Http::timeout(config('dgii.http.timeout'))
            ->connectTimeout(config('dgii.http.connect_timeout'))
            ->retry(config('dgii.http.retry.times'), config('dgii.http.retry.sleep'))
            ->withOptions(['verify' => config('dgii.http.verify')])
            ->withToken($token)
            ->attach('xml', $contents);

        $response = $request->post($url);

        if (config('dgii.http.throw')) {
            $response->throw();
        }

        return $response->json();
    }

    /**
     * @throws RequestException
     * @throws ConnectionException
     */
    public function fetchEcfResultByTrackId(string $env, string $token, string $trackId): array
    {
        $url = config('dgii.domains.ecf').'/'.$env.config('dgii.endpoints.status_query');

        $request = Http::timeout(config('dgii.http.timeout'))
            ->connectTimeout(config('dgii.http.connect_timeout'))
            ->retry(config('dgii.http.retry.times'), config('dgii.http.retry.sleep'))
            ->withOptions(['verify' => config('dgii.http.verify')])
            ->withToken($token);

        $response = $request->get($url, ['trackid' => $trackId]);

        if (config('dgii.http.throw')) {
            $response->throw();
        }

        return $response->json();
    }

    /**
     * @throws RequestException
     * @throws ConnectionException
     */
    public function fetchTrackIds(string $env, string $token, string $issuerIdentification, string $sequenceNumber): array
    {
        $url = config('dgii.domains.ecf').'/'.$env.config('dgii.endpoints.trackids_query');

        $request = Http::timeout(config('dgii.http.timeout'))
            ->connectTimeout(config('dgii.http.connect_timeout'))
            ->retry(config('dgii.http.retry.times'), config('dgii.http.retry.sleep'))
            ->withOptions(['verify' => config('dgii.http.verify')])
            ->withToken($token);

        $response = $request->get($url, [
            'RncEmisor' => $issuerIdentification,
            'Encf' => $sequenceNumber,
        ]);

        if (config('dgii.http.throw')) {
            $response->throw();
        }

        return $response->json();
    }

    public function fetchEcfQrLink(string $env, string $issuerIdentification, string $sequenceNumber, string $total, string $securityCode, string $date, string $signatureDate, ?string $buyerIdentification = null): string
    {
        $parameters = [
            'RncEmisor' => $issuerIdentification,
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
     * @throws ConnectionException
     */
    public function postRfce(string $env, string $token, string $path): array
    {
        $url = config('dgii.domains.fc').'/'.$env.config('dgii.endpoints.ecf_reception');

        $contents = fopen(Storage::path($path), 'rb');

        $request = Http::timeout(config('dgii.http.timeout'))
            ->connectTimeout(config('dgii.http.connect_timeout'))
            ->retry(config('dgii.http.retry.times'), config('dgii.http.retry.sleep'))
            ->withOptions(['verify' => config('dgii.http.verify')])
            ->withToken($token)
            ->attach('xml', $contents);

        $response = $request->post($url);

        if (config('dgii.http.throw')) {
            $response->throw();
        }

        return $response->json();
    }

    public function fetchRfceQrLink(string $env, string $issuerIdentification, string $sequenceNumber, string $total, string $securityCode): string
    {
        $parameters = [
            'RncEmisor' => $issuerIdentification,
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
    public function postAcecf(string $env, string $token, string $path): array
    {
        $url = config('dgii.domains.ecf').'/'.$env.config('dgii.endpoints.commercial_approval');

        $contents = fopen(Storage::path($path), 'rb');

        $request = Http::timeout(config('dgii.http.timeout'))
            ->connectTimeout(config('dgii.http.connect_timeout'))
            ->retry(config('dgii.http.retry.times'), config('dgii.http.retry.sleep'))
            ->withOptions(['verify' => config('dgii.http.verify')])
            ->withToken($token)
            ->attach('xml', $contents);

        $response = $request->post($url);

        if (config('dgii.http.throw')) {
            $response->throw();
        }

        return $response->json();
    }
}
