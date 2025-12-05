<?php

namespace App\Http\Controllers\Cancellations;

use App\Actions\Cancellations\Anecf\PrepareAnecfRequestAction;
use App\Actions\Cancellations\Anecf\PrepareAnecfXmlAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Cancellations\Anecf\StoreAnecfRequest;
use App\Models\Anecf;
use App\Models\Company;
use App\Services\Cancellations\AnecfService;
use Illuminate\Http\Request;

class AnecfController extends Controller
{
    public function __construct(protected AnecfService $service){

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
    public function store(StoreAnecfRequest $request, Company $company)
    {
        $anecf = $this->service->createAnecf($company,$request->validated());

        dd($anecf);
    }

    /**
     * Display the specified resource.
     */
    public function show(Anecf $anecf)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Anecf $anecf)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Anecf $anecf)
    {
        //
    }
}
