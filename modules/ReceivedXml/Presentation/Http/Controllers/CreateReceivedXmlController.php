<?php

namespace Modules\ReceivedXml\Presentation\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Company;
use DGII\API\DGIIClient;
use Illuminate\Http\Request;
use Modules\Dgii\Application\Contracts\DgiiInterface;
use Modules\ReceivedXml\Application\Contracts\ReceivedXmlInterface;

class CreateReceivedXmlController extends Controller
{
    public function __construct(
        protected ReceivedXmlInterface $receivedXmlInterface,
        protected DgiiInterface $dgiiInterface,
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

        $company = Company::findOrFail($tenant);

        $token = $request->bearerToken();
        $response = $this->dgiiInterface->sendEcf($company->dgii_env, $token, $receivedXml->xmlPath);

        dd($response);
    }
}
