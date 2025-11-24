<?php

namespace Presentation\Http\Controllers;

use App\Http\Controllers\Controller;
use Application\Assemblers\BuyerAssembler;
use Application\Assemblers\InvoiceAssembler;
use Application\Assemblers\SenderAssembler;
use Application\Assemblers\SignedXmlAssembler;
use Illuminate\Http\Request;
use Modules\Customers\Application\DTOs\CreateCustomerUseCaseDTO;
use Modules\Customers\Application\Services\CustomerService;

class CreateSenderInvoiceController extends Controller
{
    public function __construct(
        protected CustomerService    $customerService,
        protected SenderAssembler    $senderAssembler,
        protected BuyerAssembler     $buyerAssembler,
        protected InvoiceAssembler   $invoiceAssembler,
        protected SignedXmlAssembler $signedXmlAssembler,
    )
    {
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
        $this->customerService->createCustomer(
            new CreateCustomerUseCaseDTO(
                $sender->identification,
                $sender->corporateName,
                1,
                $sender->address,
            )
        );

        $buyer = $this->buyerAssembler->fromSignedXml($xmlContent);
        $this->customerService->createCustomer(
            new CreateCustomerUseCaseDTO(
                $buyer->identification,
                $buyer->corporateName,
                2,
                $buyer->address,
                $buyer->isForeigner,
            )
        );

        $invoice = $this->invoiceAssembler->fromSignedXml($xmlContent);
        $signedXml = $this->signedXmlAssembler->fromSignedXml($xmlContent, $tenant, $filename);

        dd($sender, $buyer, $invoice, $signedXml);
    }
}
