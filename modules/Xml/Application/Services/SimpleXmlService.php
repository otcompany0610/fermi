<?php

namespace Modules\Xml\Application\Services;

use Modules\Xml\Application\Contracts\SimpleXmlInterface;
use Modules\Xml\Infrastructure\Adapters\SimpleXmlAdapter;
use SimpleXMLElement;

class SimpleXmlService implements SimpleXmlInterface
{
    public function __construct(protected SimpleXmlAdapter $adapter)
    {
        //
    }

    public function loadData(string $signedXml): void
    {
        $this->adapter->loadData($signedXml);
    }

    public function getSecurityCode(): ?string
    {
        return $this->adapter->getSecurityCode();
    }

    public function getSignatureDate(): ?string
    {
        return $this->adapter->getSignatureDate();
    }

    public function getSequenceNumber(): ?string
    {
        return $this->adapter->getSequenceNumber();
    }

    public function getTotalAmount(): ?string
    {
        return $this->adapter->getTotalAmount();
    }

    public function getSenderIdentification(): ?string
    {
        return $this->adapter->getSenderIdentification();
    }

    public function getSenderCorporateName(): ?string
    {
        return $this->adapter->getSenderCorporateName();
    }

    public function getSenderName(): ?string
    {
        return $this->adapter->getSenderName();
    }

    public function getSenderAddress(): ?string
    {
        return $this->adapter->getSenderAddress();
    }

    public function getBuyerIdentification(): ?string
    {
        return $this->adapter->getBuyerIdentification();
    }

    public function getBuyerCorporateName(): ?string
    {
        return $this->adapter->getBuyerCorporateName();
    }

    public function getBuyerAddress(): ?string
    {
        return $this->adapter->getBuyerAddress();
    }

    public function getBuyerIsForeigner(): bool
    {
        return $this->adapter->getBuyerIsForeigner();
    }

    public function getReleaseDate(): ?string
    {
        return $this->adapter->getReleaseDate();
    }

    public function getDueDate(): ?string
    {
        return $this->adapter->getDueDate();
    }

    public function getPaymentType(): ?string
    {
        return $this->adapter->getPaymentType();
    }

    public function getTotalAmountTaxed(): ?string
    {
        return $this->adapter->getTotalAmountTaxed();
    }

    public function getTotalAmountTaxed1(): ?string
    {
        return $this->adapter->getTotalAmountTaxed1();
    }

    public function getTotalAmountTaxed2(): ?string
    {
        return $this->adapter->getTotalAmountTaxed2();
    }

    public function getTotalAmountTaxed3(): ?string
    {
        return $this->adapter->getTotalAmountTaxed3();
    }

    public function getTotalTaxes(): ?string
    {
        return $this->adapter->getTotalTaxes();
    }

    public function getTotalTaxes1(): ?string
    {
        return $this->adapter->getTotalTaxes1();
    }

    public function getTotalTaxes2(): ?string
    {
        return $this->adapter->getTotalTaxes2();
    }

    public function getTotalTaxes3(): ?string
    {
        return $this->adapter->getTotalTaxes3();
    }

    public function getTotalExempt(): ?string
    {
        return $this->adapter->getTotalExempt();
    }

    public function getPaymentDeadline(): ?string
    {
        return $this->adapter->getPaymentDeadline();
    }

    public function isBuyerForeigner(): bool
    {
        return $this->adapter->isBuyerForeigner();
    }

    public function getRotalItbisRetained(): ?string
    {
        return $this->adapter->getRotalItbisRetained();
    }

    public function getTotalIsrRetained(): ?string
    {
        return $this->adapter->getTotalIsrRetained();
    }

    public function getModifiedSequenceNumber(): ?string
    {
        return $this->adapter->getModifiedSequenceNumber();
    }

    public function getModifiedDateRelease(): ?string
    {
        return $this->adapter->getModifiedDateRelease();
    }

    public function getModificationCode(): ?string
    {
        return $this->adapter->getModificationCode();
    }

    public function getLines(): ?array
    {
        return $this->adapter->getLines();
    }

    public function getLineName(SimpleXMLElement $line): ?string
    {
        return $this->adapter->getLineName($line);
    }

    public function getLineType(SimpleXMLElement $line): ?string
    {
        return $this->adapter->getLineType($line);
    }

    public function getLineTaxType(SimpleXMLElement $line): ?string
    {
        return $this->adapter->getLineTaxType($line);
    }

    public function getLineUnitPrice(SimpleXMLElement $line): ?string
    {
        return $this->adapter->getLineUnitPrice($line);
    }

    public function getLineAmount(SimpleXMLElement $line): ?string
    {
        return $this->adapter->getLineAmount($line);
    }

    public function getLineQuantity(SimpleXMLElement $line): ?string
    {
        return $this->adapter->getLineQuantity($line);
    }

    public function getLineRetentionType(SimpleXMLElement $line): ?string
    {
        return $this->adapter->getLineRetentionType($line);
    }

    public function getLineItbisAmountRetained(SimpleXMLElement $line): ?string
    {
        return $this->adapter->getLineItbisAmountRetained($line);
    }

    public function getLineIsrAmountRetained(SimpleXMLElement $line): ?string
    {
        return $this->adapter->getLineIsrAmountRetained($line);
    }

    public function getLineTotalDiscount(SimpleXMLElement $line): ?string
    {
        return $this->adapter->getLineTotalDiscount($line);
    }

    public function getLineTotalSurcharge(SimpleXMLElement $line): ?string
    {
        return $this->adapter->getLineTotalSurcharge($line);
    }

    public function getLineDiscountCollection(SimpleXMLElement $line): ?SimpleXMLElement
    {
        return $this->adapter->getLineDiscountCollection($line);
    }

    public function getLineSurchargeCollection(SimpleXMLElement $line): ?SimpleXMLElement
    {
        return $this->adapter->getLineSurchargeCollection($line);
    }
}
