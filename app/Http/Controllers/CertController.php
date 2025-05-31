<?php

namespace App\Http\Controllers;

use App\Http\Requests\Cert\CheckCertRequest;
use App\Http\Requests\Cert\StoreCertRequest;
use App\Http\Resources\Cert\CertResource;
use App\Http\Resources\Cert\CheckCertResource;
use App\Http\Resources\Cert\UpdateCertResource;
use App\Models\Cert;
use App\Models\Company;
use Http\Discovery\Exception\NotFoundException;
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
    public function store(StoreCertRequest $request, string $tenant)
    {
        $data = $request->validated();

        $filename = date('YmdHmi').'-'.$request->file('cert')->getClientOriginalName();
        $data['cert_path'] = $request->file('cert')->storeAs('certs', $filename);
        $data['company_id'] = $tenant;

        $record = Cert::create($data);

        return new CertResource($record);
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
        $company = Company::findOrFail($tenant);

        $currentCert = $company->cert;
        $previousCert = $company->certs()->skip(1)->take(1)->first();

        if (
            $request->cert_password !== $currentCert?->password ||
            ($previousCert && $request->cert_password !== $previousCert->password)
        ) {
            throw new NotFoundException(__('Not Found'));
        }

        return new UpdateCertResource($currentCert);
    }

    public function checkCertStatus(string $tenant)
    {
        $company = Company::findOrFail($tenant);

        return new CheckCertResource($company->cert);
    }
}
