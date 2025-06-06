<?php

namespace App\Http\Controllers;

use App\Http\Requests\Company\StoreCompanyRequest;
use App\Http\Requests\Company\UpdateCompanyRequest;
use App\Http\Resources\CompanyResource;
use App\Models\Company;
use App\Repositories\CompanyRepository;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    public function __construct(protected CompanyRepository $repository) {}

    /**
     * Display a listing of the resource.
     */
    public function index(string $tenant)
    {
        $list = $this->repository->all();

        return CompanyResource::collection($list);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCompanyRequest $request,string $tenant)
    {
        $model = $this->repository->store($request->validated());

        return new CompanyResource($model);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $model = $this->repository->getById($id);

        return new CompanyResource($model);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCompanyRequest $request, string $id)
    {
        $model = $this->repository->update($id, $request->validated());

        return new CompanyResource($model);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $this->repository->destroy($id);

        return response()->noContent();
    }

    public function restore(string $id)
    {
        $model = $this->repository->restore($id);

        return new CompanyResource($model);
    }
}
