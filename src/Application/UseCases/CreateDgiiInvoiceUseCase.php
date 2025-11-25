<?php

namespace Application\UseCases;

use Application\DTOs\DgiiInvoiceDTO;
use Application\DTOs\SignedXmlDTO;
use Domain\Repositories\DgiiInvoiceRepositoryInterface;
use Infrastructure\Adapters\DgiiRuleAdapter;
use Infrastructure\Persistence\Models\DgiiInvoice;
use Modules\Xml\Infrastructure\Adapters\SimpleXmlAdapter;

class CreateDgiiInvoiceUseCase
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        protected DgiiInvoiceRepositoryInterface $repository,
        protected SimpleXmlAdapter $simpleXmlAdapter,
        protected DgiiRuleAdapter $dgiiRuleAdapter,
    ) {
        //
    }

    /**
     * @throws \Throwable
     */
    public function handle(DgiiInvoiceDTO $invoice, SignedXmlDTO $signedXml)
    {
        return new DgiiInvoice([
            'dgii_invoice_type_id' => $this->dgiiRuleAdapter->getType(
                $this->simpleXmlAdapter->getSequenceNumber($signedXml->signedXml)
            ),
            'company_id' => $invoice->companyId,
            'cert_id' => $invoice->certId,
            'dgii_qr_url',
            'external_sign' => isset($signedXml->integralSignedXml),
            'signed_xml_path',
            'integral_signed_xml_path',
            'security_code' => $this->simpleXmlAdapter->getSecurityCode($signedXml->signedXml),
            'signature_date' => $this->simpleXmlAdapter->getSignatureDate($signedXml->signedXml),
            'sequence_number' => $this->simpleXmlAdapter->getSequenceNumber($signedXml->signedXml),
            'request' => $invoice->request,
        ]);
    }
}
