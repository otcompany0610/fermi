<?php

namespace App\Http\Controllers;

use App\Actions\CreateXmlAction;
use App\Actions\PrepareInvoiceRequestAction;
use App\Actions\PrepareSignedXmlAction;
use App\Enums\Env;
use App\Enums\InvoiceType;
use App\Enums\Status;
use App\Enums\XmlType;
use App\Http\Requests\Company\CheckCertRequest;
use App\Http\Requests\Company\StoreCertRequest;
use App\Http\Requests\Company\StoreInvoiceRequest;
use App\Http\Requests\Company\StoreWhitelistRequest;
use App\Http\Resources\Company\CertResource;
use App\Http\Resources\Company\FileConnectorResource;
use App\Http\Resources\Company\InvoiceResource;
use App\Http\Resources\Company\UpdatedCertResource;
use App\Http\Resources\Company\WhitelistResource;
use App\Jobs\SendToDGII;
use App\Models\Company;
use App\Models\Invoice;
use App\Models\Xml;
use App\Services\SignManagerService;
use Barryvdh\DomPDF\Facade\Pdf;
use Http\Discovery\Exception\NotFoundException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class CompanyController extends Controller
{
    public function __construct()
    {
        //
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
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Company $company)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Company $company)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Company $company)
    {
        //
    }

    public function storeCert(StoreCertRequest $request, Company $company, SignManagerService $signManager)
    {
        $file = $request->file('cert');
        $filename = date('YmdHmi').'-'.$file->getClientOriginalName();
        $content = $file->getContent();
        $certPassword = $request->cert_password;

        if (! $signManager->verifyP12($content, $certPassword)) {
            throw new NotFoundException(__('validation.current_password'));
        }

        $path = $file->storeAs('companies/'.$company->id.'/certs', $filename);

        $cert = $company
            ->certs()
            ->create([
                'cert_path' => $path,
                'password' => $certPassword,
                'due_date' => $request->due_date,
            ]);

        return new CertResource($cert);
    }

    public function storeWhitelist(StoreWhitelistRequest $request, Company $company)
    {
        $whitelists = $company->whitelists()->create($request->validated());

        return new WhitelistResource($whitelists);
    }

    public function checkCertStatus(Request $request, Company $company)
    {
        $cert = $company->activeCert;

        return new CertResource($cert);
    }

    public function updateCert(CheckCertRequest $request, Company $company)
    {
        $certs = $company
            ->certs()
            ->latest('id')
            ->take(2)
            ->get();

        $currentCert = $certs->first();
        $previousCert = $certs->skip(1)->first();
        $inputPassword = $request->cert_password;

        if (! $currentCert || ! $previousCert) {
            throw new NotFoundException(__('Not Found'));
        }

        if ($inputPassword !== $currentCert?->password || $inputPassword !== $previousCert->password) {
            throw new NotFoundException(__('validation.current_password'));
        }

        return new UpdatedCertResource($currentCert);
    }

    public function storeInvoice(StoreInvoiceRequest $request, Company $company, CreateXmlAction $createXmlAction, PrepareInvoiceRequestAction $prepareInvoiceRequestAction, PrepareSignedXmlAction $prepareSignedXmlAction)
    {
        \DB::beginTransaction();

        $model = $company->invoices()->create($request->validated());
        $model->lines()->createMany($request->lines);

        $data = [
            'type' => XmlType::ecf,
            'invoice_id' => $model->id,
        ];

        if (isset($request->signed_xml_base64)) {
            $data['external_sign'] = true;
            $xml = $createXmlAction->handle($company, $data, base64_decode($request->signed_xml_base64));
        } else {
            $invoice = $prepareInvoiceRequestAction->handle($company, $request->validated());
            $signedXml = $prepareSignedXmlAction->handle($company, $invoice, 2);
            $xml = $createXmlAction->handle($company, $data, $signedXml);

            if ($model->type === InvoiceType::consumeInvoice && (float)$model->total_amount <= config('dgii.rules.fc_limit')) {
                $data['type'] = XmlType::rfce;
                $invoice['CodigoSeguridadeCF'] = $xml->security_code;
                $signedXml = $prepareSignedXmlAction->handle($company, $invoice, 4);
                $xml = $createXmlAction->handle($company, $data, $signedXml);
            }
        }

        $dgiiResponse = $xml->dgiiResponse()->create([
            'status' => Status::state1,
            'env' => $company->dgii_env ?? Env::testecf,
        ]);

        if ($company->auto_send_dgii) {
            SendToDGII::dispatch($dgiiResponse);
        }

        \DB::commit();

        return new InvoiceResource($model);
    }

    public function showInvoice(Company $company, string $id)
    {
        if (\Str::isUuid($id) === false) {
            throw new NotFoundException(__('Not Found'));
        }

        $invoice = $company->invoices()->findOrFail($id);

        return new InvoiceResource($invoice);
    }

    public function searchInvoice(Company $company, string $sequenceNumber)
    {
        $invoice = $company->invoices()
            ->where('sequence_number', $sequenceNumber)
            ->latest()
            ->firstOrFail();

        return new InvoiceResource($invoice);
    }

    public function searchInvoiceVoxel(Company $company, string $sequenceNumber)
    {
        $invoice = $company->invoices()
            ->where('sequence_number', $sequenceNumber)
            ->latest()
            ->firstOrFail();

        return new FileConnectorResource($invoice);
    }

    public function downloadInvoiceXml(Company $company, string $id)
    {
        if (\Str::isUuid($id) === false) {
            throw new NotFoundException(__('Not Found'));
        }

        $invoice = $company->invoices()->findOrFail($id);

        $xml = \Storage::get($invoice?->xml->signed_xml_path);

        return response()->json(['xml' => base64_encode($xml)]);
    }

    public function downloadInvoice(Invoice $invoice)
    {
        $qr = base64_encode(QrCode::format('svg')
            ->size(80)
            ->generate($invoice?->xml->dgii_qr_url));

        $logoBase64 = null;

        if ($invoice?->company->logo) {
            $path = storage_path('app/private/'.$invoice?->company->logo);

            if (file_exists($path)) {
                $logoBase64 = base64_encode(file_get_contents($path));
            }
        }

        $pdf = Pdf::loadView('invoice.pdf', [
            'qr' => $qr,
            'invoice' => $invoice,
            'logoBase64' => $logoBase64,
        ]);

        $pdf->setPaper('A4');

        return $pdf->stream("{$invoice?->sequence_number}.pdf");
    }

    public function downloadXml(Xml $xml)
    {
        $fileName = basename($xml?->signed_xml_path);

        if (! Storage::exists($xml?->signed_xml_path)) {
            abort(404);
        }

        return Storage::download($xml?->signed_xml_path, $fileName, [
            'Content-Type' => 'application/xml',
        ]);
    }
}
