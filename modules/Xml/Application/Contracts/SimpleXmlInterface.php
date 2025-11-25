<?php

namespace Modules\Xml\Application\Contracts;

use SimpleXMLElement;

interface SimpleXmlInterface
{
    public function loadData(string $signedXml): void;

    public function getSecurityCode(): ?string;

    public function getSignatureDate(): ?string;

    public function getSequenceNumber(): ?string;

    public function getTotalAmount(): ?string;

    public function getSenderIdentification(): ?string;

    public function getSenderCorporateName(): ?string;

    public function getSenderName(): ?string;

    public function getSenderAddress(): ?string;

    public function getBuyerIdentification(): ?string;

    public function getBuyerCorporateName(): ?string;

    public function getBuyerAddress(): ?string;

    public function getBuyerIsForeigner(): bool;

    public function getReleaseDate(): ?string;

    public function getDueDate(): ?string;

    public function getPaymentType(): ?string;

    public function getTotalAmountTaxed(): ?string;

    public function getTotalAmountTaxed1(): ?string;

    public function getTotalAmountTaxed2(): ?string;

    public function getTotalAmountTaxed3(): ?string;

    public function getTotalTaxes(): ?string;

    public function getTotalTaxes1(): ?string;

    public function getTotalTaxes2(): ?string;

    public function getTotalTaxes3(): ?string;

    public function getTotalExempt(): ?string;

    public function getPaymentDeadline(): ?string;

    public function isBuyerForeigner(): bool;

    public function getRotalItbisRetained(): ?string;

    public function getTotalIsrRetained(): ?string;

    public function getModifiedSequenceNumber(): ?string;

    public function getModifiedDateRelease(): ?string;

    public function getModificationCode(): ?string;

    public function getLines(): ?array;

    public function getLineName(SimpleXMLElement $line): ?string;

    public function getLineType(SimpleXMLElement $line): ?string;

    public function getLineTaxType(SimpleXMLElement $line): ?string;

    public function getLineUnitPrice(SimpleXMLElement $line): ?string;

    public function getLineAmount(SimpleXMLElement $line): ?string;

    public function getLineQuantity(SimpleXMLElement $line): ?string;

    public function getLineRetentionType(SimpleXMLElement $line): ?string;

    public function getLineItbisAmountRetained(SimpleXMLElement $line): ?string;

    public function getLineIsrAmountRetained(SimpleXMLElement $line): ?string;

    public function getLineTotalDiscount(SimpleXMLElement $line): ?string;

    public function getLineTotalSurcharge(SimpleXMLElement $line): ?string;

    public function getLineDiscountCollection(SimpleXMLElement $line): ?SimpleXMLElement;

    public function getLineSurchargeCollection(SimpleXMLElement $line): ?SimpleXMLElement;
}
