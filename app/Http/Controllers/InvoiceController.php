<?php

namespace App\Http\Controllers;

use App\DTOs\MinorExpense;
use App\DTOs\MinorExpenseLine;
use App\Enums\InvoiceType;
use App\Enums\PaymentType;
use App\Enums\XmlType;
use App\Http\Requests\StoreInvoiceRequest;
use App\Http\Resources\FileConnectorResource;
use App\Http\Resources\InvoiceResource;
use App\Models\Company;
use App\Models\Invoice;
use App\Models\Xml;
use App\Services\BaseSaveXmlService;
use App\Services\SaveMinorExpenseXmlService;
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
     *
     * @throws \Throwable
     */
    public function store(StoreInvoiceRequest $request, string $tenant)
    {
        $company = Company::find($tenant);
        $data = $request->validated();

        $xml = new Xml([
            'sequence_number' => $data['sequence_number'],
            'company_id' => $company->id,
            'type' => XmlType::ecf->value,
            'external_sign',
        ]);

        if (isset($data['signed_xml_base64'])) {
            $xml->external_sign = true;
            $xml->signed_xml_path = app(BaseSaveXmlService::class)->execute($company, base64_decode($data['signed_xml_base64']));
        } else {
            $type = InvoiceType::getTypeFromSequenceNumber($request->sequence_number);

            if ($type === InvoiceType::minorExpense->value) {
                $document = new MinorExpense;

                $document->sequenceNumber = $data['sequence_number'];
                $document->sequenceExpirationDate = $data['sequence_due_date'];
                $document->paymentTypeLabel = PaymentType::from($data['payment_type'])->getLabel();
                $document->issuerIdentification = $company->identification;
                $document->issuerName = $company->corporate_name;
                $document->issueDate = $data['date_release'];
                $document->exemptAmount = $data['total_amount_taxed'];
                $document->totalAmount = $data['total_amount_taxed'];

                foreach ($data['lines'] as $line) {
                    $documentLine = new MinorExpenseLine;

                    $documentLine->name = $line['name'];
                    $documentLine->goodsOrServicesIndicator = $line['type'];
                    $documentLine->quantity = $line['quantity'];
                    $documentLine->unitPrice = $line['unit_price'];
                    $documentLine->amount = $line['amount'];

                    $document->lines[] = $documentLine;
                }

                $xml->signed_xml_path = app(SaveMinorExpenseXmlService::class)->execute($company, $document);
            }
        }

        $xml->save();

        $invoice = Invoice::create($data);
        $invoice->lines()->createMany($data['lines']);

        $xml->update(['invoice_id' => $invoice->id]);

        return new InvoiceResource($invoice);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $invoice = Invoice::findOrFail($id);

        return new InvoiceResource($invoice);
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
        $invoice = Invoice::currentForCompany($tenant, $sequenceNumber)->firstOrFail();

        return new InvoiceResource($invoice);
    }

    public function searchVoxelBySequenceNumber(string $tenant, string $sequenceNumber)
    {
        $invoice = Invoice::currentForCompany($tenant, $sequenceNumber)->firstOrFail();

        return new FileConnectorResource($invoice);
    }
}
