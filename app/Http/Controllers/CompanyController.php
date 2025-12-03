<?php

namespace App\Http\Controllers;

use App\Actions\CreateXmlAction;
use App\Enums\InvoiceType;
use App\Enums\XmlType;
use App\Http\Requests\Company\CheckCertRequest;
use App\Http\Requests\Company\StoreCertRequest;
use App\Http\Requests\Company\StoreInvoiceRequest;
use App\Http\Requests\Company\StoreWhitelistRequest;
use App\Http\Resources\Company\CertResource;
use App\Http\Resources\Company\InvoiceResource;
use App\Http\Resources\Company\UpdatedCertResource;
use App\Http\Resources\Company\WhitelistResource;
use App\Models\Company;
use App\Services\SignManagerService;
use Http\Discovery\Exception\NotFoundException;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    public function __construct()
    {
        //
    }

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
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Company $company)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Company $company)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Company $company)
    {
        //
    }

    public function storeCert(StoreCertRequest $request, Company $company, SignManagerService $signManager)
    {
        $file = $request->file('cert');
        $filename = date('YmdHmi') . '-' . $file->getClientOriginalName();
        $content = $file->getContent();
        $certPassword = $request->cert_password;

        if (!$signManager->verifyP12($content, $certPassword)) {
            throw new NotFoundException(__('validation.current_password'));
        }

        $path = $file->storeAs('companies/' . $company->id . '/certs', $filename);

        $cert = $company
            ->certs()
            ->create([
                'cert_path' => $path,
                'password' => $certPassword,
                'due_date' => $request->due_date,
            ]);

        return new CertResource($cert);
    }

    public function storeWhitelist(StoreWhitelistRequest $request, Company $company)
    {
        $whitelists = $company->whitelists()->create($request->validated());

        return new WhitelistResource($whitelists);
    }

    public function checkCertStatus(Request $request, Company $company)
    {
        $cert = $company->activeCert;

        return new CertResource($cert);
    }

    public function updateCert(CheckCertRequest $request, Company $company)
    {
        $certs = $company
            ->certs()
            ->latest('id')
            ->take(2)
            ->get();

        $currentCert = $certs->first();
        $previousCert = $certs->skip(1)->first();
        $inputPassword = $request->cert_password;

        if (!$currentCert || !$previousCert) {
            throw new NotFoundException(__('Not Found'));
        }

        if ($inputPassword !== $currentCert?->password || $inputPassword !== $previousCert->password) {
            throw new NotFoundException(__('validation.current_password'));
        }

        return new UpdatedCertResource($currentCert);
    }

    public function storeInvoice(StoreInvoiceRequest $request, Company $company, CreateXmlAction $createXmlAction)
    {
        $invoice = $company->invoices()->create($request->validated());
        $invoice->lines()->createMany($request->lines);

        $data = [
            'type' => XmlType::ecf,
        ];

        if (isset($request->signed_xml_base64)) {
            $data['external_sign'] = true;
            $xml = $createXmlAction->handle($company, $data, base64_decode($request->signed_xml_base64));
        } else {
            $xml = $this->xmlRepository->store($data);

            if ($model->type === InvoiceType::consumeInvoice && $model->total_amount <= config('dgii.rules.fc_limit')) {
                $data['type'] = XmlType::rfce;
                $data['xml_data']['CodigoSeguridadeCF'] = $xml->security_code;
                $xml = $this->xmlRepository->store($data);
            }
        }

        return new InvoiceResource($invoice);
    }
}
