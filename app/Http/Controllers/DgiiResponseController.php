<?php

namespace App\Http\Controllers;

use App\Http\Requests\DgiiResponse\StoreDgiiResponseRequest;
use App\Http\Requests\DgiiResponse\UpdateDgiiResponseRequest;
use App\Http\Resources\DgiiResponseResource;
use App\Models\DgiiResponse;
use App\Repositories\DgiiResponseRepository;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\Request;
use Throwable;

class DgiiResponseController extends Controller
{
    public function __construct(protected DgiiResponseRepository $repository) {}

    /**
     * Display a listing of the resource.
     */
    public function index(string $tenant)
    {
        $list = $this->repository->all();

        return DgiiResponseResource::collection($list);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreDgiiResponseRequest $request,string $tenant)
    {
        $model = $this->repository->store($request->validated());

        return new DgiiResponseResource($model);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $tenant,string $id)
    {
        $model = $this->repository->getById($id);

        return new DgiiResponseResource($model);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateDgiiResponseRequest $request, string $tenant,string $id)
    {
        $model = $this->repository->update($id, $request->validated());

        return new DgiiResponseResource($model);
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

        return new DgiiResponseResource($model);
    }

    /**
     * @throws RequestException
     * @throws Throwable
     * @throws ConnectionException
     */
    public function sendDgii(string $tenant, string $id)
    {
        $model = $this->repository->getById($id);

        $dgiiResponse = $this->repository->sendToDGII($model);

        return new DgiiResponseResource($dgiiResponse);
    }

    /**
     * @throws RequestException
     * @throws Throwable
     * @throws ConnectionException
     */
    public function validateDgii(string $tenant, string $id)
    {
        $model = $this->repository->getById($id);

        $dgiiResponse = $this->repository->validateResponseInDGII($model);

        return new DgiiResponseResource($dgiiResponse);
    }
}
