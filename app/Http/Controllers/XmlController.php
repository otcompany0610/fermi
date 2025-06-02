<?php

namespace App\Http\Controllers;

use App\Enums\XmlType;
use App\Http\Requests\Xml\SignerRequest;
use App\Http\Requests\Xml\StoreXmlRequest;
use App\Http\Requests\Xml\TestSetRequest;
use App\Http\Resources\XmlResource;
use App\Imports\TestSetAcecfImport;
use App\Imports\TestSetImport;
use App\Models\Xml;
use App\Repositories\XmlRepository;
use App\Services\SignerService;
use App\Services\XmlService;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use Throwable;

class XmlController extends Controller
{
    public function __construct(protected XmlRepository $repository, protected XmlService $service, protected SignerService $signerService)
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
     *
     * @throws Throwable
     */
    public function store(StoreXmlRequest $request, string $tenant)
    {
        $data = $request->validated();
        $data['company_id'] = $tenant;

        $record = new Xml($data);

        $xmlContent = $this->service->generateDGIIXML($record->type, $data['xml_data']);
        $this->repository->signXML($record, $xmlContent, xmlData: $data['xml_data']);

        $record->save();

        return new XmlResource($record);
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
     *
     * @throws Throwable
     */
    public function update(StoreXmlRequest $request, string $tenant, string $id)
    {
        $data = $request->validated();
        $data['company_id'] = $tenant;

        $record = Xml::findOrFail($id);

        $record->fill($data);

        $xmlContent = $this->service->generateDGIIXML($record->type, $data['xml_data']);
        $this->repository->signXML($record, $xmlContent, xmlData: $data['xml_data']);

        $record->save();

        return new XmlResource($record);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    /**
     * @throws Throwable
     */
    public function signer(SignerRequest $request, string $tenant)
    {
        $data = $request->validated();
        $data['company_id'] = $tenant;

        $record = new Xml($data);

        $file = $request->file('xml');
        $filename = date('YmdHmi') . '-' . $file->getClientOriginalName();
        $xmlContent = $file->getContent();
        $signedXml = $this->repository->signXML($record, $xmlContent, $filename);

        $record->save();

        return response()->streamDownload(function () use ($signedXml) {
            echo $signedXml;
        }, $filename, ['Content-Type' => 'application/xml']);
    }

    public function testSet(TestSetRequest $request, string $tenant)
    {
        $file = $request->file('test_set');

        $filename = $file->getClientOriginalName();
        $path = $file->storeAs('test-sets', $filename);

        $import = match ($request->type) {
            XmlType::ecf->value => new TestSetImport($tenant)->onlySheets(0),
            XmlType::acecf->value => new TestSetAcecfImport($tenant),
            default => throw new \RuntimeException(__('Server Error')),
        };

        Excel::import($import, Storage::path($path));

        return response()->noContent();
    }

    public function download(string $tenant, string $id)
    {
        $record = Xml::findOrFail($id);

        $fileName = basename($record->signed_xml_path);

        if (!Storage::exists($record->signed_xml_path)) {
            abort(404);
        }

        return Storage::download($record->signed_xml_path, $fileName, [
            'Content-Type' => 'application/xml',
        ]);
    }

    public function downloadSource(string $tenant, string $id)
    {
        $record = Xml::findOrFail($id);

        $fileName = basename($record->integral_signed_xml_path);

        if (!Storage::exists($record->integral_signed_xml_path)) {
            abort(404);
        }

        return Storage::download($record->integral_signed_xml_path, $fileName, [
            'Content-Type' => 'application/xml',
        ]);
    }
}
