<?php

namespace App\Http\Controllers;

use App\Http\Resources\FileConnectorResource;
use App\Http\Resources\InvoiceResource;
use App\Models\Invoice;
use Exception;
use Illuminate\Http\Request;

class InvoiceController extends Controller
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

    public function searchBySequenceNumber(string $tenant, string $sequenceNumber)
    {
        $invoice = Invoice::currentByCompany($tenant, $sequenceNumber)->firstOrFail();

        return new InvoiceResource($invoice);
    }

    public function searchVoxelBySequenceNumber(string $tenant, string $sequenceNumber)
    {
        $invoice = Invoice::currentByCompany($tenant, $sequenceNumber)->firstOrFail();

        return new FileConnectorResource($invoice);
    }
}
