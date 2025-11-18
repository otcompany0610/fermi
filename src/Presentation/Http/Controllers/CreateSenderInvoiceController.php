<?php

namespace Presentation\Http\Controllers;

use App\Http\Controllers\Controller;
use Application\Assemblers\BuyerAssembler;
use Application\Assemblers\InvoiceAssembler;
use Application\Assemblers\SenderAssembler;
use Application\DTOs\SignedXmlDTO;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CreateSenderInvoiceController extends Controller
{
    public function __construct(
        protected SenderAssembler $senderAssembler,
        protected BuyerAssembler $buyerAssembler,
        protected InvoiceAssembler $invoiceAssembler,
    ) {
        //
    }

    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request, string $tenant)
    {
        $file = $request->file('xml');

        $filename = $file->getClientOriginalName();
        $xmlContent = $file->getContent();
        //        $xmlPath = 'xmls/' . Str::uuid() . '/' . $filename . '.xml';
        //        \Storage::put($xmlPath, $xmlContent);

        $sender = $this->senderAssembler->fromSignedXml($xmlContent);
        $buyer = $this->buyerAssembler->fromSignedXml($xmlContent);
        $invoice = $this->invoiceAssembler->fromSignedXml($xmlContent);
        $signedXml = new SignedXmlDTO($xmlContent);

        dd($sender, $buyer, $invoice);
    }
}
