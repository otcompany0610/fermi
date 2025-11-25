<?php

namespace Modules\SentXml\Presentation\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Company;
use Illuminate\Http\Request;
use Modules\SentXml\Application\Assemblers\SentXmlAssembler;
use Modules\SentXml\Application\DTOs\CompanyDTO;
use Modules\SentXml\Presentation\Http\Requests\StoreInvoiceRequest;

class SendXMLController extends Controller
{
    public function __construct(
        protected SentXmlAssembler $sentXmlAssembler,
    ) {}

    /**
     * Handle the incoming request.
     */
    public function __invoke(StoreInvoiceRequest $request, string $tenant)
    {
        $company = Company::find($tenant);

        $data = $this->sentXmlAssembler->fromRequest(
            $request,
            new CompanyDTO(
                $company->identification,
                $company->corporate_name,
                $company->address,
            )
        );

        dd($data);
    }
}
