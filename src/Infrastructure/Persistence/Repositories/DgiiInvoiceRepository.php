<?php

namespace Infrastructure\Persistence\Repositories;

use Domain\Repositories\DgiiInvoiceRepositoryInterface;
use Infrastructure\Persistence\Models\DgiiInvoice;

class DgiiInvoiceRepository implements DgiiInvoiceRepositoryInterface
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function store()
    {
        return new DgiiInvoice([
            'track_id',
            'dgii_invoice_type_id',
            'company_id',
            'cert_id',
            'dgii_qr_url',
            'external_sign',
            'signed_xml_path',
            'integral_signed_xml_path',
            'security_code',
            'signature_date',
            'sequence_number',
            'request',
        ]);
    }
}
