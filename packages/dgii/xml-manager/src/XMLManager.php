<?php

namespace DGII\XML;

use Carbon\Carbon;
use Illuminate\Support\Str;

class XMLManager
{
    public function generateECFXML(array $data): string
    {
        $tipoECF = (int) ($data['IdDoc']['TipoeCF'] ?? 0);

        $views = [
            31 => 'ecf_31',
            32 => 'ecf_32',
            33 => 'ecf_33',
            34 => 'ecf_34',
            41 => 'ecf_41',
            43 => 'ecf_43',
            44 => 'ecf_44',
            45 => 'ecf_45',
            46 => 'ecf_46',
            47 => 'ecf_47',
        ];

        if (! isset($views[$tipoECF])) {
            throw new \Exception(__('Not Found'));
        }

        return view('dgii::ecf.'.$views[$tipoECF], $data)->render();
    }

    public function generateACECFXML(array $data): string
    {
        return view('dgii::acecf', $data)->render();
    }

    public function generateARECFXML(array $data): string
    {
        return view('dgii::arecf', $data)->render();
    }

    public function generateRFCEXML(array $data): string
    {
        return view('dgii::rfce_32', $data)->render();
    }

    public function generateNameFromXML(string $xml): string
    {
        $xml = simplexml_load_string($xml);

        if (! empty(optional($xml->DetalleAprobacionComercial)->RNCComprador)) {
            $buyerIdentification = (string) $xml->DetalleAprobacionComercial->RNCComprador;
            $sequenceNumber = (string) $xml->DetalleAprobacionComercial->eNCF;

            return Str::replace('-', '', $buyerIdentification.$sequenceNumber);
        }

        $senderIdentification = (string) optional($xml->Encabezado->Emisor)->RNCEmisor;
        $sequenceNumber = (string) optional($xml->Encabezado->IdDoc)->eNCF;

        return Str::replace('-', '', $senderIdentification.$sequenceNumber);
    }

    public function getSecurityCodeFromSignedXML(string $xml): ?string
    {
        $xml = simplexml_load_string($xml);

        if (! empty($xml?->Encabezado?->CodigoSeguridadeCF)) {
            return (string) $xml?->Encabezado?->CodigoSeguridadeCF;
        }

        if (! empty($xml?->Signature?->SignatureValue)) {
            return substr((string) $xml?->Signature?->SignatureValue, 0, 6);
        }

        return null;
    }

    public function getSequenceNumberFromXML(string $xml): ?string
    {
        $xml = simplexml_load_string($xml);

        if (! empty($xml?->Encabezado?->IdDoc)) {
            return (string) $xml?->Encabezado?->IdDoc?->eNCF;
        }

        if (! empty($xml?->DetalleAprobacionComercial)) {
            return (string) $xml?->DetalleAprobacionComercial?->eNCF;
        }

        return null;
    }

    public function getTotalFromXML(string $xml): ?string
    {
        $xml = simplexml_load_string($xml);

        if (! empty($xml?->Encabezado?->Totales)) {
            return (string) $xml?->Encabezado?->Totales?->MontoTotal;
        }

        return null;
    }

    public function validateXMLRFCE(string $xml): bool
    {
        return str_starts_with($this->getSequenceNumberFromXML($xml), 'E32') && $this->getTotalFromXML($xml) <= config('dgii.rules.fc_limit');
    }

    public function getSignatureDateFromSignedXML(string $xml): Carbon|string
    {
        $xml = simplexml_load_string($xml);

        if (! empty($xml?->FechaHoraFirma)) {
            return (string) $xml?->FechaHoraFirma;
        }

        return Carbon::now();
    }
}
