<?php

namespace App\Services;

use App\Gateways\DGIIGateway;
use App\Services\Api\DgiiService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;

class XmlContentService
{
    /**
     * Create a new class instance.
     */
    public function __construct(protected DgiiService $dgiiApi)
    {
        //
    }

    public function getSecurityCodeFromSignedXML(string $xmlPath): ?string
    {
        if (! Storage::exists($xmlPath)) {
            return null;
        }

        $xml = simplexml_load_string(Storage::get($xmlPath));

        if (! empty($xml?->Encabezado?->CodigoSeguridadeCF)) {
            return (string) $xml?->Encabezado?->CodigoSeguridadeCF;
        }

        if (! empty($xml?->Signature?->SignatureValue)) {
            return substr((string) $xml?->Signature?->SignatureValue, 0, 6);
        }

        return null;
    }

    public function getSignatureDateFromSignedXML(string $xmlPath): Carbon|string|null
    {
        if (! Storage::exists($xmlPath)) {
            return null;
        }

        $xml = simplexml_load_string(Storage::get($xmlPath));

        $xml = simplexml_load_string($xml);

        if (! empty($xml?->FechaHoraFirma)) {
            return (string) $xml?->FechaHoraFirma;
        }

        return Carbon::now();
    }

    public function getQrLinkFromSignedXML(string $env, string $xmlPath): ?string
    {
        if (! Storage::exists($xmlPath)) {
            return null;
        }

        $xml = simplexml_load_string(Storage::get($xmlPath));

        return ! empty($xml?->Encabezado?->CodigoSeguridadeCF) ?
            $this->dgiiApi->getRFCEQRLink(
                $env,
                (string) $xml?->Encabezado?->Emisor?->RNCEmisor,
                (string) $xml?->Encabezado?->IdDoc?->eNCF,
                (string) $xml?->Encabezado?->Totales?->MontoTotal,
                $this->getSecurityCodeFromSignedXML($xmlPath)
            ) :
            $this->dgiiApi->getQRLink(
                $env,
                (string) $xml?->Encabezado?->Emisor?->RNCEmisor,
                (string) $xml?->Encabezado?->IdDoc?->eNCF,
                (string) $xml?->Encabezado?->Totales?->MontoTotal,
                $this->getSecurityCodeFromSignedXML($xmlPath),
                (string) $xml?->Encabezado?->Emisor?->FechaEmision,
                $this->getSignatureDateFromSignedXML($xmlPath),
                (string) ($xml?->Encabezado?->Comprador?->RNCComprador ?? $xml?->Encabezado?->Comprador?->IdentificadorExtranjero)
            );
    }
}
