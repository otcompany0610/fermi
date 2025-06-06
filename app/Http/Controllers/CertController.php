<?php

namespace App\Http\Controllers;

use App\Http\Requests\Cert\CheckCertRequest;
use App\Http\Requests\Cert\StoreCertRequest;
use App\Http\Requests\Cert\UpdateCertRequest;
use App\Http\Resources\Cert\CertResource;
use App\Http\Resources\Cert\CheckCertResource;
use App\Http\Resources\Cert\UpdateCertResource;
use App\Models\Cert;
use App\Models\Company;
use App\Repositories\CertRepository;
use App\Repositories\CompanyRepository;
use Http\Discovery\Exception\NotFoundException;
use Illuminate\Http\Request;

class CertController extends Controller
{
    public function __construct(protected CertRepository $repository,protected CompanyRepository $companyRepository) {}

    /**
     * Display a listing of the resource.
     */
    public function index(string $tenant)
    {
        $list = $this->repository->all();

        return CertResource::collection($list);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCertRequest $request,string $tenant)
    {
        $model = $this->repository->store($request->validated());

        return new CertResource($model);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $tenant,string $id)
    {
        $model = $this->repository->getById($id);

        return new CertResource($model);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCertRequest $request, string $tenant,string $id)
    {
        $model = $this->repository->update($id, $request->validated());

        return new CertResource($model);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $tenant,string $id)
    {
        $this->repository->destroy($id);

        return response()->noContent();
    }

    public function restore(string $tenant,string $id)
    {
        $model = $this->repository->restore($id);

        return new CertResource($model);
    }

    public function updateCert(CheckCertRequest $request, string $tenant)
    {
        $currentCert = $this->repository->getCert($tenant);

        $company = $this->companyRepository->getById($tenant);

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
        $model = $this->repository->getCert($tenant);

        return new CheckCertResource($model);
    }
}
