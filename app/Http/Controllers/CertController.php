<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckCertRequest;
use App\Http\Resources\CheckCertResource;
use App\Http\Resources\UpdateCertResource;
use App\Models\Cert;
use App\Models\Company;
use Illuminate\Http\Request;

class CertController extends Controller
{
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

    public function updateCert(CheckCertRequest $request, string $tenant)
    {
        $currentCert = Cert::currentForCompany($tenant)->firstOrFail();
        $company = Company::findOrFail($tenant);
        $previousCert = $company->certs()->skip(1)->take(1)->first();

        if (
            $request->cert_password !== $currentCert?->password ||
            ($previousCert && $request->cert_password !== $previousCert->password)
        ) {
            throw new \RuntimeException(__('Not Found'));
        }

        return new UpdateCertResource($currentCert);
    }

    public function checkCertStatus(string $tenant)
    {
        $currentCert = Cert::currentForCompany($tenant)->firstOrFail();

        return new CheckCertResource($currentCert);
    }
}
