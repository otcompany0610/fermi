<?php

namespace Infrastructure\Adapters;

use SimpleXMLElement;

class SimpleXmlAdapter
{
    protected mixed $signedXml = null;

    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function loadData(string $signedXml): void
    {
        $this->signedXml = simplexml_load_string($signedXml);

        if ($this->signedXml === false) {
            throw new \RuntimeException('Invalid XML format.');
        }
    }

    public function getSecurityCode(): ?string
    {
        if (! empty($this->signedXml->Encabezado->CodigoSeguridadeCF)) {
            return (string) $this->signedXml->Encabezado->CodigoSeguridadeCF;
        }

        if (! empty($this->signedXml->Signature->SignatureValue)) {
            return substr((string) $this->signedXml->Signature->SignatureValue, 0, 6);
        }

        return null;
    }

    public function getSignatureDate(): ?string
    {
        if (! empty($this->signedXml->FechaHoraFirma)) {
            return (string) $this->signedXml->FechaHoraFirma;
        }

        return null;
    }

    public function getSequenceNumber(): ?string
    {
        if (! empty($this->signedXml->Encabezado->IdDoc->eNCF)) {
            return (string) $this->signedXml->Encabezado->IdDoc->eNCF;
        }

        if (! empty($this->signedXml->DetalleAprobacionComercial->eNCF)) {
            return (string) $this->signedXml->DetalleAprobacionComercial->eNCF;
        }

        return null;
    }

    public function getTotalAmount(): ?string
    {
        if (! empty($this->signedXml->Encabezado->Totales->MontoTotal)) {
            return (string) $this->signedXml->Encabezado->Totales->MontoTotal;
        }

        return null;
    }

    public function getSenderIdentification(): ?string
    {
        if (! empty($this->signedXml->Encabezado->Emisor->RNCEmisor)) {
            return (string) $this->signedXml->Encabezado->Emisor->RNCEmisor;
        }

        return null;
    }

    public function getSenderCorporateName(): ?string
    {
        if (! empty($this->signedXml->Encabezado->Emisor->RazonSocialEmisor)) {
            return (string) $this->signedXml->Encabezado->Emisor->RazonSocialEmisor;
        }

        return null;
    }

    public function getSenderName(): ?string
    {
        if (! empty($this->signedXml->Encabezado->Emisor->NombreComercial)) {
            return (string) $this->signedXml->Encabezado->Emisor->NombreComercial;
        }

        return null;
    }

    public function getSenderAddress(): ?string
    {
        if (! empty($this->signedXml->Encabezado->Emisor->DireccionEmisor)) {
            return (string) $this->signedXml->Encabezado->Emisor->DireccionEmisor;
        }

        return null;
    }

    public function getBuyerIdentification(): ?string
    {
        if (! empty($this->signedXml->Encabezado->Comprador->RNCComprador)) {
            return (string) $this->signedXml->Encabezado->Comprador->RNCComprador;
        }

        return null;
    }

    public function getBuyerCorporateName(): ?string
    {
        if (! empty($this->signedXml->Encabezado->Comprador->RazonSocialComprador)) {
            return (string) $this->signedXml->Encabezado->Comprador->RazonSocialComprador;
        }

        return null;
    }

    public function getBuyerAddress(): ?string
    {
        if (! empty($this->signedXml->Encabezado->Comprador->DireccionComprador)) {
            return (string) $this->signedXml->Encabezado->Comprador->DireccionComprador;
        }

        return null;
    }

    public function getBuyerIsForeigner():bool
    {
        return ! empty($this->signedXml->Encabezado->Comprador->IdentificadorExtranjero);
    }

    public function getReleaseDate(): ?string
    {
        if (! empty($this->signedXml->Encabezado->Emisor->FechaEmision)) {
            return (string) $this->signedXml->Encabezado->Emisor->FechaEmision;
        }

        return null;
    }

    public function getDueDate(): ?string
    {
        if (! empty($this->signedXml->Encabezado->IdDoc->FechaVencimientoSecuencia)) {
            return (string) $this->signedXml->Encabezado->IdDoc->FechaVencimientoSecuencia;
        }

        return null;
    }

    public function getPaymentType(): ?string
    {
        if (! empty($this->signedXml->Encabezado->IdDoc->TipoPago)) {
            return (string) $this->signedXml->Encabezado->IdDoc->TipoPago;
        }

        return null;
    }

    public function getTotalAmountTaxed(): ?string
    {
        if (! empty($this->signedXml->Encabezado->Totales->MontoGravadoTotal)) {
            return (string) $this->signedXml->Encabezado->Totales->MontoGravadoTotal;
        }

        return null;
    }

    public function getTotalAmountTaxed1(): ?string
    {
        if (! empty($this->signedXml->Encabezado->Totales->MontoGravadoI1)) {
            return (string) $this->signedXml->Encabezado->Totales->MontoGravadoI1;
        }

        return null;
    }

    public function getTotalAmountTaxed2(): ?string
    {
        if (! empty($this->signedXml->Encabezado->Totales->MontoGravadoI2)) {
            return (string) $this->signedXml->Encabezado->Totales->MontoGravadoI2;
        }

        return null;
    }

    public function getTotalAmountTaxed3(): ?string
    {
        if (! empty($this->signedXml->Encabezado->Totales->MontoGravadoI3)) {
            return (string) $this->signedXml->Encabezado->Totales->MontoGravadoI3;
        }

        return null;
    }

    public function getTotalTaxes(): ?string
    {
        if (! empty($this->signedXml->Encabezado->Totales->TotalITBIS)) {
            return (string) $this->signedXml->Encabezado->Totales->TotalITBIS;
        }

        return null;
    }

    public function getTotalTaxes1(): ?string
    {
        if (! empty($this->signedXml->Encabezado->Totales->TotalITBIS1)) {
            return (string) $this->signedXml->Encabezado->Totales->TotalITBIS1;
        }

        return null;
    }

    public function getTotalTaxes2(): ?string
    {
        if (! empty($this->signedXml->Encabezado->Totales->TotalITBIS2)) {
            return (string) $this->signedXml->Encabezado->Totales->TotalITBIS2;
        }

        return null;
    }

    public function getTotalTaxes3(): ?string
    {
        if (! empty($this->signedXml->Encabezado->Totales->TotalITBIS3)) {
            return (string) $this->signedXml->Encabezado->Totales->TotalITBIS3;
        }

        return null;
    }

    public function getTotalExempt(): ?string
    {
        if (! empty($this->signedXml->Encabezado->Totales->MontoExento)) {
            return (string) $this->signedXml->Encabezado->Totales->MontoExento;
        }

        return null;
    }

    public function getPaymentDeadline(): ?string
    {
        if (! empty($this->signedXml->Encabezado->IdDoc->FechaLimitePago)) {
            return (string) $this->signedXml->Encabezado->IdDoc->FechaLimitePago;
        }

        return null;
    }

    public function isBuyerForeigner(): bool
    {
        return ! empty($this->signedXml->Encabezado->Comprador->IdentificadorExtranjero);
    }

    public function getRotalItbisRetained(): ?string
    {
        if (! empty($this->signedXml->Encabezado->Totales->TotalITBISRetenido)) {
            return (string) $this->signedXml->Encabezado->Totales->TotalITBISRetenido;
        }

        return null;
    }

    public function getTotalIsrRetained(): ?string
    {
        if (! empty($this->signedXml->Encabezado->Totales->TotalISRRetencion)) {
            return (string) $this->signedXml->Encabezado->Totales->TotalISRRetencion;
        }

        return null;
    }

    public function getModifiedSequenceNumber(): ?string
    {
        if (! empty($this->signedXml->Encabezado->InformacionReferencia->NCFModificado)) {
            return (string) $this->signedXml->Encabezado->InformacionReferencia->NCFModificado;
        }

        return null;
    }

    public function getModifiedDateRelease(): ?string
    {
        if (! empty($this->signedXml->Encabezado->InformacionReferencia->FechaNCFModificado)) {
            return (string) $this->signedXml->Encabezado->InformacionReferencia->FechaNCFModificado;
        }

        return null;
    }

    public function getModificationCode(): ?string
    {
        if (! empty($this->signedXml->Encabezado->InformacionReferencia->CodigoModificacion)) {
            return (string) $this->signedXml->Encabezado->InformacionReferencia->CodigoModificacion;
        }

        return null;
    }

    public function getLines(): ?array
    {
        if (! empty($this->signedXml->DetallesItems)) {
            $rawItems = $this->signedXml->DetallesItems;

            if ($rawItems === null) {
                return [];
            }

            if (is_array($rawItems)) {
                return $rawItems;
            }

            if ($rawItems instanceof SimpleXMLElement) {
                return [$rawItems];
            }

            return [];
        }

        return null;
    }

    public function getLineName(SimpleXMLElement $line): ?string
    {
        if (! empty($line->Item->NombreItem)) {
            return (string) $line->Item->NombreItem;
        }

        return null;
    }

    public function getLineType(SimpleXMLElement $line): ?string
    {
        if (! empty($line->Item->IndicadorBienoServicio)) {
            return (string) $line->Item->IndicadorBienoServicio;
        }

        return null;
    }

    public function getLineTaxType(SimpleXMLElement $line): ?string
    {
        if (! empty($line->Item->IndicadorFacturacion)) {
            return (string) $line->Item->IndicadorFacturacion;
        }

        return null;
    }

    public function getLineUnitPrice(SimpleXMLElement $line): ?string
    {
        if (! empty($line->Item->PrecioUnitarioItem)) {
            return (string) $line->Item->PrecioUnitarioItem;
        }

        return null;
    }

    public function getLineAmount(SimpleXMLElement $line): ?string
    {
        if (! empty($line->Item->MontoItem)) {
            return (string) $line->Item->MontoItem;
        }

        return null;
    }

    public function getLineQuantity(SimpleXMLElement $line): ?string
    {
        if (! empty($line->Item->CantidadItem)) {
            return (string) $line->Item->CantidadItem;
        }

        return null;
    }

    public function getLineRetentionType(SimpleXMLElement $line): ?string
    {
        if (! empty($line->Item->Retencion->IndicadorAgenteRetencionoPercepcion)) {
            return (string) $line->Item->Retencion->IndicadorAgenteRetencionoPercepcion;
        }

        return null;
    }

    public function getLineItbisAmountRetained(SimpleXMLElement $line): ?string
    {
        if (! empty($line->Item->Retencion->MontoITBISRetenido)) {
            return (string) $line->Item->Retencion->MontoITBISRetenido;
        }

        return null;
    }

    public function getLineIsrAmountRetained(SimpleXMLElement $line): ?string
    {
        if (! empty($line->Item->Retencion->MontoISRRetenido)) {
            return (string) $line->Item->Retencion->MontoISRRetenido;
        }

        return null;
    }

    public function getLineTotalDiscount(SimpleXMLElement $line): ?string
    {
        if (! empty($line->Item->DescuentoMonto)) {
            return (string) $line->Item->DescuentoMonto;
        }

        return null;
    }

    public function getLineTotalSurcharge(SimpleXMLElement $line): ?string
    {
        if (! empty($line->Item->RecargoMonto)) {
            return (string) $line->Item->RecargoMonto;
        }

        return null;
    }

    public function getLineDiscountCollection(SimpleXMLElement $line): ?SimpleXMLElement
    {
        if (! empty($line->Item->TablaSubDescuento)) {
            return $line->Item->TablaSubDescuento;
        }

        return null;
    }

    public function getLineSurchargeCollection(SimpleXMLElement $line): ?SimpleXMLElement
    {
        if (! empty($line->Item->TablaSubRecargo)) {
            return $line->Item->TablaSubRecargo;
        }

        return null;
    }
}
