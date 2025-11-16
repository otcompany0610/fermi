<?php

namespace App\Presentation\Dgii\Http\Controllers\Api;

use App\Application\Dgii\Assemblers\InvoiceAssembler;
use App\Application\Dgii\Assemblers\XmlAssembler;
use App\Domain\Dgii\Enums\DgiiInvoiceTypeEnum;
use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Presentation\Dgii\Http\Requests\Invoice\StoreInvoiceRequest;
use Illuminate\Http\Request;
use Modules\Dgii\Presentation\Http\Controllers\Api\TaxType;

class DgiiInvoiceController extends Controller
{
    public function __construct(
        protected InvoiceAssembler $invoiceAssembler,
        protected XmlAssembler $xmlAssembler,
    )
    {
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
    public function store(StoreInvoiceRequest $request, string $tenant)
    {
        $company = Company::find($tenant);

        $invoice = $this->invoiceAssembler->fromRequest($request);
        $data = $this->xmlAssembler->fromInvoiceDTO($invoice, $company);



        dd($data);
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
