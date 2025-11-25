<?php

namespace Presentation\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Repositories\CertRepository;
use Application\Assemblers\InvoiceAssembler;
use Application\DTOs\CertP12DTO;
use Application\DTOs\DgiiInvoiceDTO;
use Application\DTOs\SenderDTO;
use Application\DTOs\SignedXmlDTO;
use Application\UseCases\CreateDgiiInvoiceUseCase;
use Application\UseCases\SignEcfXmlUseCase;
use Illuminate\Http\Request;
use Modules\SentXml\Presentation\Http\Requests\StoreInvoiceRequest;

class DgiiInvoiceController extends Controller
{
    public function __construct(
        protected InvoiceAssembler $invoiceAssembler,
        protected SignEcfXmlUseCase $signEcfXmlUseCase,
        protected CreateDgiiInvoiceUseCase $createDgiiInvoiceUseCase,
    ) {}

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreInvoiceRequest $request, string $tenant)
    {
        $certId = null;

        if (isset($request->signed_xml_base64)) {
            $signedXml = new SignedXmlDTO(base64_decode($request->signed_xml_base64));
        } else {
            $company = Company::find($tenant);
            $cert = app(CertRepository::class)->getCert($tenant);

            $certId = $cert->id;

            $invoice = $this->invoiceAssembler->fromRequest($request);

            $sender = new SenderDTO(
                $company->identification,
                $company->corporate_name,
                $company->address
            );

            $certP12DTO = new CertP12DTO(
                $cert->content,
                $cert->password
            );

            $signedXml = $this->signEcfXmlUseCase->handle($invoice, $sender, $certP12DTO);
        }

        $dgiiInvoice = $this->createDgiiInvoiceUseCase->handle(
            new DgiiInvoiceDTO(
                $request->validated(),
                $tenant,
                $certId,
            ),
            $signedXml,
        );

        dd($dgiiInvoice);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
