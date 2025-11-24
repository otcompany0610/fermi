<?php

namespace Modules\ReceivedXml\Presentation\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\ReceivedXml\Application\Contracts\ReceivedXmlInterface;

class CreateReceivedXmlController extends Controller
{
    public function __construct(
        protected ReceivedXmlInterface $receivedXmlInterface,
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

        $receivedXml = $this->receivedXmlInterface->createReceivedXmlFromXml($xmlContent, $tenant, $filename);

        dd($receivedXml);
    }
}
