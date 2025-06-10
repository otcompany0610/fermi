<?php

namespace App\Http\Controllers;

use App\Enums\XmlType;
use App\Http\Requests\Xml\SignerRequest;
use App\Http\Requests\Xml\StoreXmlRequest;
use App\Http\Requests\Xml\TestSetRequest;
use App\Http\Requests\Xml\UpdateXmlRequest;
use App\Http\Resources\XmlResource;
use App\Imports\TestSetAcecfImport;
use App\Imports\TestSetImport;
use App\Models\Xml;
use App\Repositories\XmlRepository;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use Throwable;

class XmlController extends Controller
{
    public function __construct(protected XmlRepository $repository) {}

    /**
     * Display a listing of the resource.
     */
    public function index(string $tenant)
    {
        $list = $this->repository->search();

        return XmlResource::collection($list);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @throws Throwable
     */
    public function store(StoreXmlRequest $request, string $tenant)
    {
        $model = $this->repository->store($request->validated());

        return new XmlResource($model);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $tenant, string $id)
    {
        $model = $this->repository->getById($id);

        return new XmlResource($model);
    }

    /**
     * Update the specified resource in storage.
     *
     * @throws Throwable
     */
    public function update(UpdateXmlRequest $request, string $tenant, string $id)
    {
        $model = $this->repository->update($id, $request->validated());

        return new XmlResource($model);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $tenant, string $id)
    {
        $this->repository->destroy($id);

        return response()->noContent();
    }

    public function restore(string $tenant, string $id)
    {
        $model = $this->repository->restore($id);

        return new XmlResource($model);
    }

    /**
     * @throws Throwable
     */
    public function signer(SignerRequest $request, string $tenant)
    {
        $record = new Xml($request->validated());

        $file = $request->file('xml');
        $filename = date('YmdHmi').'-'.$file->getClientOriginalName();
        $xmlContent = $file->getContent();
        $signedXml = $this->repository->signXML($record, xmlContent: $xmlContent, xmlName: $filename);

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

        if (! Storage::exists($record->signed_xml_path)) {
            abort(404);
        }

        return Storage::download($record->signed_xml_path, $fileName, [
            'Content-Type' => 'application/xml',
        ]);
    }
}
