<?php

namespace Presentation\Http\Controllers;

use App\Http\Controllers\Controller;
use Application\Assemblers\BuyerAssembler;
use Application\Assemblers\InvoiceAssembler;
use Application\Assemblers\SignedXmlAssembler;
use Application\DTOs\CreateReceivedXmlDTO;
use Application\Services\ReceivedXmlService;
use Illuminate\Http\Request;
use Modules\Customers\Application\Contracts\CustomerInterface;
use Modules\Customers\Application\DTOs\CreateCustomerUseCaseDTO;
use Modules\Customers\Application\Services\CustomerService;
use Modules\Customers\Application\UseCases\CreateSenderFromXmlUseCase;

class CreateSenderInvoiceController extends Controller
{
    public function __construct(
        protected ReceivedXmlService         $receivedXmlService,

        protected InvoiceAssembler           $invoiceAssembler,
        protected SignedXmlAssembler         $signedXmlAssembler,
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

        $xmlContent = $file->getContent();
        $filename = $file->getClientOriginalName();

        $receivedXml = $this->receivedXmlService->createReceivedXmlFromXml( $xmlContent, $tenant, $filename);

        dd($receivedXml);
    }
}
