<?php

namespace App\Services;

use App\Enums\XmlType;
use Carbon\Carbon;
use Http\Discovery\Exception\NotFoundException;
use Illuminate\Support\Str;
use Throwable;

class XmlService
{
    /**
     * @throws \Throwable
     */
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
            throw new NotFoundException(__('Not Found'));
        }

        return view('xml.ecf.'.$views[$tipoECF], $data)->render();
    }

    public function getNameFromDGIIXML(string $dgiiXml): string
    {
        if (! $this->isValidXml($dgiiXml)) {
            throw new NotFoundException(__('Not Acceptable'));
        }

        $xml = simplexml_load_string($dgiiXml);

        if (! empty(optional($xml->DetalleAprobacionComercial)->RNCComprador)) {
            $buyerIdentification = (string) $xml->DetalleAprobacionComercial->RNCComprador;
            $sequenceNumber = (string) $xml->DetalleAprobacionComercial->eNCF;

            return Str::replace('-', '', $buyerIdentification.$sequenceNumber);
        }

        $senderIdentification = (string) optional($xml->Encabezado->Emisor)->RNCEmisor;
        $sequenceNumber = (string) optional($xml->Encabezado->IdDoc)->eNCF;

        return Str::replace('-', '', $senderIdentification.$sequenceNumber);
    }

    public function isValidXml(string $xml): bool
    {
        if (empty(trim($xml))) {
            return false;
        }

        if (! str_starts_with(trim($xml), '<?xml') && ! str_starts_with(trim($xml), '<')) {
            return false;
        }

        libxml_use_internal_errors(true);

        try {
            $parsedXml = simplexml_load_string($xml);

            libxml_clear_errors();

            return $parsedXml !== false;
        } catch (\Throwable $e) {
            libxml_clear_errors();

            return false;
        }
    }

    public function getSequenceNumberFromDGIIXML(string $dgiiXml): ?string
    {
        if (! $this->isValidXml($dgiiXml)) {
            throw new NotFoundException(__('Not Acceptable'));
        }

        $xml = simplexml_load_string($dgiiXml);

        if (! empty($xml?->Encabezado?->IdDoc)) {
            return (string) $xml?->Encabezado?->IdDoc?->eNCF;
        }

        if (! empty($xml?->DetalleAprobacionComercial)) {
            return (string) $xml?->DetalleAprobacionComercial?->eNCF;
        }

        return null;
    }

    public function getSecurityCodeFromSignedDGIIXML(string $dgiiXml): string
    {
        if (! $this->isValidXml($dgiiXml)) {
            throw new NotFoundException(__('Not Acceptable'));
        }

        $xml = simplexml_load_string($dgiiXml);

        if (! empty($xml?->Encabezado?->CodigoSeguridadeCF)) {
            return (string) $xml?->Encabezado?->CodigoSeguridadeCF;
        }

        if (! empty($xml?->Signature?->SignatureValue)) {
            return substr((string) $xml?->Signature?->SignatureValue, 0, 6);
        }

        throw new NotFoundException(__('Not Found'));
    }

    public function getSignatureDateFromSignedDGIIXML(string $dgiiXml): Carbon|string
    {
        if (! $this->isValidXml($dgiiXml)) {
            throw new NotFoundException(__('Not Acceptable'));
        }

        $xml = simplexml_load_string($dgiiXml);

        if (! empty($xml?->FechaHoraFirma)) {
            return (string) $xml?->FechaHoraFirma;
        }

        return Carbon::now();
    }

    public function getTotalFromDGIIXML(string $dgiiXml): string
    {
        if (! $this->isValidXml($dgiiXml)) {
            throw new NotFoundException(__('Not Acceptable'));
        }

        $xml = simplexml_load_string($dgiiXml);

        if (! empty($xml?->Encabezado?->Totales)) {
            return (string) $xml?->Encabezado?->Totales?->MontoTotal;
        }

        throw new NotFoundException(__('Not Found'));
    }

    public function validateDGIIXMLRFCE(string $dgiiXml): bool
    {
        return $this->isECFXML($dgiiXml) &&
            str_starts_with($this->getSequenceNumberFromDGIIXML($dgiiXml), 'E32') &&
            $this->getTotalFromDGIIXML($dgiiXml) <= config('dgii.rules.fc_limit');
    }

    /**
     * @throws \Throwable
     */
    public function createRFCEXMLFromDGIIData(array $data, string $securityCode): string
    {
        $data['CodigoSeguridadeCF'] = $securityCode;

        return view('xml.rfce_32', $data)->render();
    }

    public function isECFXML(string $xml): bool
    {
        if (! $this->isValidXml($xml)) {
            return false;
        }

        $parsedXml = simplexml_load_string($xml);
        $rootElementName = $parsedXml->getName();

        return $rootElementName === 'ECF';
    }

    /**
     * @throws Throwable
     */
    public function generateACECFXML(array $data): string
    {
        return view('xml.acecf', $data)->render();
    }

    public function generateARECFXML(array $data): string
    {
        return view('xml.arecf', $data)->render();
    }

    /**
     * @throws Throwable
     */
    public function generateDGIIXML(XmlType $type, array $data): string
    {
        return match ($type) {
            XmlType::ecf => $this->generateECFXML($data),
            XmlType::arecf => $this->generateARECFXML($data),
            XmlType::acecf => $this->generateACECFXML($data),
            XmlType::generic, XmlType::rfce => throw new \Exception('To be implemented'),
        };
    }
}
