<?php

namespace Application\Assemblers;

use Application\DTOs\InvoiceDTO;
use Modules\SentXml\Presentation\Http\Requests\StoreInvoiceRequest;
use Modules\Xml\Infrastructure\Adapters\SimpleXmlAdapter;

class InvoiceAssembler
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        protected InvoiceLineCollectionAssembler $invoiceLineCollectionAssembler,
        protected SimpleXmlAdapter $simpleXmlAdapter
    ) {
        //
    }

    public function fromRequest(StoreInvoiceRequest $request): InvoiceDTO
    {
        return new InvoiceDTO(
            $request->sequence_number,
            $request->date_release,
            $request->payment_type,

            $request->total_amount_taxed,
            $request->total_taxes,
            $request->total_amount,

            $this->invoiceLineCollectionAssembler->fromRequest($request),

            $request->sequence_due_date,

            $request->payment_deadline,

            $request->buyer_is_foreigner,

            $request->total_itbis_retained,
            $request->total_isr_retained,

            $request->total_discounts,
            $request->total_surcharges,

            $request->modified_sequence_number,
            $request->modified_date_release,
            $request->modification_code,
        );
    }

    public function fromSignedXml(string $signedXml): InvoiceDTO
    {
        $this->simpleXmlAdapter->loadData($signedXml);

        return new InvoiceDTO(
            $this->simpleXmlAdapter->getSequenceNumber(),
            $this->simpleXmlAdapter->getReleaseDate(),
            $this->simpleXmlAdapter->getPaymentType(),

            $this->simpleXmlAdapter->getTotalAmountTaxed(),

            $this->simpleXmlAdapter->getTotalAmountTaxed1(),
            $this->simpleXmlAdapter->getTotalAmountTaxed2(),
            $this->simpleXmlAdapter->getTotalAmountTaxed3(),

            $this->simpleXmlAdapter->getTotalTaxes(),

            $this->simpleXmlAdapter->getTotalTaxes1(),
            $this->simpleXmlAdapter->getTotalTaxes2(),
            $this->simpleXmlAdapter->getTotalTaxes3(),

            $this->simpleXmlAdapter->getTotalExempt(),

            $this->simpleXmlAdapter->getTotalAmount(),

            $this->invoiceLineCollectionAssembler->fromSignedXml($signedXml, $this->simpleXmlAdapter),

            $this->simpleXmlAdapter->getDueDate(),

            $this->simpleXmlAdapter->getPaymentDeadline(),

            $this->simpleXmlAdapter->isBuyerForeigner(),

            $this->simpleXmlAdapter->getRotalItbisRetained(),
            $this->simpleXmlAdapter->getTotalIsrRetained(),

            null,
            null,

            $this->simpleXmlAdapter->getModifiedSequenceNumber(),
            $this->simpleXmlAdapter->getModifiedDateRelease(),
            $this->simpleXmlAdapter->getModificationCode(),
        );
    }
}
