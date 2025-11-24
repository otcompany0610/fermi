<?php

namespace Presentation\Http\Controllers;

use App\Http\Controllers\Controller;
use Application\Services\ReceivedXmlService;
use Illuminate\Http\Request;

class CreateSenderInvoiceController extends Controller
{
    public function __construct(
        protected ReceivedXmlService $receivedXmlService,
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

        $xmlContent = $file->getContent();
        $filename = $file->getClientOriginalName();

        $receivedXml = $this->receivedXmlService->createReceivedXmlFromXml($xmlContent, $tenant, $filename);

        dd($receivedXml);
    }
}
