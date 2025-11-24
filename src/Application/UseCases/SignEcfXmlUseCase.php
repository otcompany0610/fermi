<?php

namespace Application\UseCases;

use Application\Assemblers\EcfXmlAssembler;
use Application\DTOs\CertP12DTO;
use Application\DTOs\InvoiceDTO;
use Application\DTOs\SenderDTO;
use Application\DTOs\SignedXmlDTO;
use Infrastructure\Adapters\DgiiRuleAdapter;
use Modules\Xml\Infrastructure\Adapters\SimpleXmlAdapter;
use Modules\Xml\Infrastructure\Adapters\XmlDsigAdapter;

class SignEcfXmlUseCase
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        protected XmlDsigAdapter $xmlDsigAdapter,
        protected SimpleXmlAdapter $simpleXmlAdapter,
        protected EcfXmlAssembler $ecfXmlAssembler,
        protected SignRfceXmlUseCase $signRfceXmlUseCase,
        protected DgiiRuleAdapter $dgiiRuleAdapter,
    ) {
        //
    }

    /**
     * @throws \Throwable
     */
    public function handle(InvoiceDTO $invoice, SenderDTO $sender, CertP12DTO $certP12DTO): SignedXmlDTO
    {
        $xml = $this->ecfXmlAssembler->fromInvoiceDTO($invoice, $sender);

        $signedXml = $this->xmlDsigAdapter->signXml($certP12DTO->certContent, $certP12DTO->certPassword, $xml);

        $integralSignedXml = null;
        if ($this->dgiiRuleAdapter->isRfce($invoice->sequenceNumber, $invoice->totalAmount)) {
            $integralSignedXml = $this->signRfceXmlUseCase->handle($invoice, $sender, $certP12DTO, $this->simpleXmlAdapter->getSecurityCode($signedXml));
        }

        return new SignedXmlDTO(
            $signedXml,
            $integralSignedXml,
        );
    }
}
