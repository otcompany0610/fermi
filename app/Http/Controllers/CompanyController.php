<?php

namespace App\Http\Controllers;

use App\Http\Requests\Company\CheckCertRequest;
use App\Http\Requests\Company\StoreCertRequest;
use App\Http\Requests\Company\StoreInvoiceRequest;
use App\Http\Requests\Company\StoreWhitelistRequest;
use App\Http\Resources\Company\CertResource;
use App\Http\Resources\Company\UpdatedCertResource;
use App\Http\Resources\Company\WhitelistResource;
use App\Models\Company;
use App\Services\SignManagerService;
use Http\Discovery\Exception\NotFoundException;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    public function __construct(
        protected SignManagerService $signManager
    )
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

    public function storeCert(StoreCertRequest $request, Company $company)
    {
        $file = $request->file('cert');
        $filename = date('YmdHmi') . '-' . $file->getClientOriginalName();
        $content = $file->getContent();
        $certPassword = $request->cert_password;

        if (!$this->signManager->verifyP12($content, $certPassword)) {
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
        $cert = $company
            ->certs()
            ->active()
            ->firstOrFail();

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

    public function storeInvoice(StoreInvoiceRequest $request,Company $company)
    {

    }
}
