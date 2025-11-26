<?php

namespace App\Http\Controllers;

use App\Http\Requests\Invoice\SearchInvoicesRequest;
use App\Http\Requests\Invoice\UpdateInvoiceRequest;
use App\Http\Resources\Invoice\FileConnectorResource;
use App\Http\Resources\Invoice\InvoiceResource;
use App\Imports\InvoiceImport;
use App\Imports\InvoicesImport;
use App\Repositories\InvoiceRepository;
use App\Repositories\XmlRepository;
use Barryvdh\DomPDF\Facade\Pdf;
use Http\Discovery\Exception\NotFoundException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use Modules\SentXml\Presentation\Http\Requests\StoreInvoiceRequest;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Throwable;

class InvoiceController extends Controller
{
    public function __construct(protected InvoiceRepository $repository, protected XmlRepository $xmlRepository) {}

    /**
     * Display a listing of the resource.
     */
    public function index(SearchInvoicesRequest $request, string $tenant)
    {
        $list = $this->repository->search($request->validated());

        return InvoiceResource::collection($list);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @throws Throwable
     */
    public function store(StoreInvoiceRequest $request, string $tenant)
    {
        $model = $this->repository->store($request->validated());

        return new InvoiceResource($model);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $tenant, string $id)
    {
        $model = $this->repository->getById($id);

        return new InvoiceResource($model);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateInvoiceRequest $request, string $tenant, string $id)
    {
        $model = $this->repository->update($id, $request->validated());

        return new InvoiceResource($model);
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

        return new InvoiceResource($model);
    }

    public function searchBySequenceNumber(string $tenant, string $sequenceNumber)
    {
        //        $condition = $this->xmlRepository->validateSequenceNumber($sequenceNumber, $tenant);
        //
        //        if ($condition) {
        //            throw new NotFoundException(__('Sequence consumed'));
        //        }

        $models = $this->repository->search(['sequence_number' => $sequenceNumber, 'company_id' => $tenant]);

        if ($models->isEmpty()) {
            throw new NotFoundException(__('Not Found'));
        }

        return new InvoiceResource($models->last());
    }

    public function download(string $tenant, string $id)
    {
        $model = $this->repository->getById($id);

        $qr = base64_encode(QrCode::format('svg')
            ->size(80)
            ->generate($model?->xml->dgii_qr_url));

        $logoBase64 = null;

        if ($model->company->logo) {
            $path = storage_path('app/private/'.$model->company->logo);

            if (file_exists($path)) {
                $logoBase64 = base64_encode(file_get_contents($path));
            }
        }

        $pdf = Pdf::loadView('invoice.pdf', [
            'qr' => $qr,
            'invoice' => $model,
            'logoBase64' => $logoBase64,
        ]);

        $pdf->setPaper('A4');

        return $pdf->stream("{$model->sequence_number}.pdf");
    }

    public function searchVoxelBySequenceNumber(string $tenant, string $sequenceNumber)
    {
        $models = $this->repository->search(['sequence_number' => $sequenceNumber, 'company_id' => $tenant]);

        if ($models->isEmpty()) {
            throw new NotFoundException(__('Not Found'));
        }

        return new FileConnectorResource($models->last());
    }

    //    public function import(Request $request, string $tenant)
    //    {
    //        $file = $request->file('invoices');
    //
    //        $filename = $file->getClientOriginalName();
    //        $path = $file->storeAs('invoices', $filename);
    //
    //        Excel::import(new InvoicesImport($tenant), Storage::path($path));
    //
    //        return response()->noContent();
    //    }

    public function invoiceXml(string $tenant, string $id)
    {
        $model = $this->repository->getById($id);

        $xml = \Storage::get($model->xml->signed_xml_path);

        return [
            'xml' => base64_encode($xml),
        ];
    }

    public function import(Request $request, string $tenant)
    {
        $file = $request->file('invoices');

        $filename = $file->getClientOriginalName();
        $path = $file->storeAs('invoices', $filename);

        Excel::import(new InvoiceImport($tenant), Storage::path($path));

        return response()->noContent();
    }
}
