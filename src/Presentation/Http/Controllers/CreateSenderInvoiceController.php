<?php

namespace Presentation\Http\Controllers;

use App\Http\Controllers\Controller;
use Application\Assemblers\BuyerAssembler;
use Application\Assemblers\InvoiceAssembler;
use Application\Assemblers\SenderAssembler;
use Application\Assemblers\SignedXmlAssembler;
use Illuminate\Http\Request;

class CreateSenderInvoiceController extends Controller
{
    public function __construct(
        protected SenderAssembler $senderAssembler,
        protected BuyerAssembler $buyerAssembler,
        protected InvoiceAssembler $invoiceAssembler,
        protected SignedXmlAssembler $signedXmlAssembler,
    ) {
        //
    }

    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request, string $tenant)
    {
        $request->validate([
            'xml' => 'required', 'file', 'mimes:xml',
        ]);

        $file = $request->file('xml');

        $filename = $file->getClientOriginalName();
        $xmlContent = $file->getContent();

        $sender = $this->senderAssembler->fromSignedXml($xmlContent);
        $buyer = $this->buyerAssembler->fromSignedXml($xmlContent);
        $invoice = $this->invoiceAssembler->fromSignedXml($xmlContent);
        $signedXml = $this->signedXmlAssembler->fromSignedXml($xmlContent, $tenant, $filename);

        dd($sender, $buyer, $invoice, $signedXml);
    }
}
