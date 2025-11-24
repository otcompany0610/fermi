<?php

namespace Application\UseCases;

use Application\Assemblers\RfceXmlAssembler;
use Application\DTOs\CertP12DTO;
use Application\DTOs\InvoiceDTO;
use Application\DTOs\SenderDTO;
use Modules\Xml\Infrastructure\Adapters\XmlDsigAdapter;

class SignRfceXmlUseCase
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        protected XmlDsigAdapter $xmlDsigAdapter,
        protected RfceXmlAssembler $rfceXmlAssembler,
    ) {
        //
    }

    /**
     * @throws \Throwable
     */
    public function handle(InvoiceDTO $invoice, SenderDTO $sender, CertP12DTO $certP12DTO, string $securityCode): string
    {
        $xml = $this->rfceXmlAssembler->fromInvoiceDTO($invoice, $sender, $securityCode);

        return $this->xmlDsigAdapter->signXml($certP12DTO->certContent, $certP12DTO->certPassword, $xml);
    }
}
