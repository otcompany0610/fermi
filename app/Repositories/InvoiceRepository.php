<?php

namespace App\Repositories;

use App\Actions\Company\BuildInvoiceRequestUseCase;
use App\Enums\InvoiceType;
use App\Enums\XmlType;
use App\Models\Invoice;
use App\Services\DGIIAPIService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Throwable;

class InvoiceRepository extends BaseRepository
{
    public function __construct(Invoice $model, protected XmlRepository $xmlRepository, protected DGIIAPIService $DGIIAPIService)
    {
        parent::__construct($model);
    }

    /**
     * @throws Throwable
     */
    public function store(array $data): Model
    {
        return DB::transaction(function () use ($data) {
            $model = parent::store($data);

            $model->lines()->createMany($data['lines']);

            $this->createXmlFromInvoice($model, $data);

            return $model;
        });
    }

    /**
     * @throws Throwable
     */
    public function createXmlFromInvoice(Invoice|Model $model, ?array $requestData = []): void
    {
        $data = [
            'company_id' => $model->company_id,
            'invoice_id' => $model->id,
            'type' => XmlType::ecf,
            'xml_data' => (new BuildInvoiceRequestUseCase)->map($model, $requestData),
        ];

        if (isset($requestData['signed_xml_base64'])) {
            $data['external_sign'] = true;
            $xml = $this->xmlRepository->storeFromBase64($data, base64_decode($requestData['signed_xml_base64']));
        } else {
            $xml = $this->xmlRepository->store($data);

            if ($model->type === InvoiceType::consumeInvoice && $model->total_amount <= config('dgii.rules.fc_limit')) {
                $data['type'] = XmlType::rfce;
                $data['xml_data']['CodigoSeguridadeCF'] = $xml->security_code;
                $xml = $this->xmlRepository->store($data);
            }
        }

        $this->xmlRepository->createDgiiResponse($xml);
    }

    public function getDGIIQRLink(Invoice $model): ?string
    {
        return $model?->xml->type === XmlType::rfce ?
            $this->DGIIAPIService->getRFCEQRLink(
                $model?->company->dgii_env,
                $model?->company->identification,
                $model?->sequence_number,
                $model?->total_amount,
                $model?->security_code,
            ) :
            $this->DGIIAPIService->getQRLink(
                $model?->company->dgii_env,
                $model?->company->identification,
                $model?->sequence_number,
                $model?->total_amount,
                $model?->security_code,
                $model?->date_release,
                $model?->signature_date,
                $model?->buyer_identification,
            );
    }
}
