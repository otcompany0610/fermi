<?php

namespace App\Http\Controllers;

use App\Http\Requests\Invoice\SearchInvoicesRequest;
use App\Http\Requests\Invoice\StoreInvoiceRequest;
use App\Http\Resources\InvoiceResource;
use App\Models\Invoice;
use App\Repositories\InvoiceRepository;
use App\Repositories\XmlRepository;
use Barryvdh\DomPDF\Facade\Pdf;
use Http\Discovery\Exception\NotFoundException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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
        $data = $request->validated();
        $data['company_id'] = $tenant;

        $records = $this->repository->search($data);

        return InvoiceResource::collection($records);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @throws Throwable
     */
    public function store(StoreInvoiceRequest $request, string $tenant)
    {
        $data = $request->validated();
        $data['company_id'] = $tenant;

        $record = DB::transaction(function () use ($data) {
            $record = Invoice::create($data);

            $record->lines()->createMany($data['lines']);

            $record->load('lines');

            $this->repository->createXmlFromInvoice($record);

            return $record;
        });

        return new InvoiceResource($record);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $tenant, string $id)
    {
        $record = $this->repository->getById($id, ['lines']);

        return new InvoiceResource($record);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $tenant, string $id)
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
        //        $condition = $this->xmlRepository->validateSequenceNumber($sequenceNumber, $tenant);
        //
        //        if ($condition) {
        //            throw new NotFoundException(__('Sequence consumed'));
        //        }

        $records = $this->repository->search(['sequence_number' => $sequenceNumber, 'company_id' => $tenant]);

        if ($records->isEmpty()) {
            throw new NotFoundException(__('Not Found'));
        }

        return new InvoiceResource($records->last());
    }

    public function download(string $tenant, string $id)
    {
        $record = $this->repository->getById($id);

        $qr = base64_encode(QrCode::format('svg')
            ->size(80)
            ->generate($record?->dgii_qr_url));

        $pdf = Pdf::loadView('invoice.pdf', [
            'qr' => $qr,
            'invoice' => $record,
        ]);

        $pdf->setPaper('A4');

        return $pdf->download("{$record->sequence_number}.pdf");
    }
}
