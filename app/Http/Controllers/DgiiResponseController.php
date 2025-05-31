<?php

namespace App\Http\Controllers;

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

    /**
     * @throws RequestException
     * @throws Throwable
     * @throws ConnectionException
     */
    public function sendDgii(string $tenant, string $id)
    {
        $record = DgiiResponse::findOrFail($id);

        $dgiiResponse = $this->repository->sendToDGII($record);

        return new DgiiResponseResource($dgiiResponse);
    }

    /**
     * @throws RequestException
     * @throws Throwable
     * @throws ConnectionException
     */
    public function validateDgii(string $tenant, string $id)
    {
        $record = DgiiResponse::findOrFail($id);

        $dgiiResponse = $this->repository->validateResponseInDGII($record);

        return new DgiiResponseResource($dgiiResponse);
    }
}
