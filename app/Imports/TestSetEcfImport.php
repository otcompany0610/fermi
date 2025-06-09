<?php

namespace App\Imports;

use App\DTOs\TestSetEcfArrayMapper;
use App\Enums\InvoiceType;
use App\Enums\XmlType;
use App\Models\Xml;
use App\Repositories\XmlRepository;
use App\Traits\Imports\FiltersTrait;
use Exception;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\ToCollection;
use Throwable;

class TestSetEcfImport implements ToCollection
{
    use FiltersTrait;

    public function __construct(protected string $tenant)
    {
    }

    /**
     * @throws Exception
     * @throws Throwable
     */
    public function collection(Collection $collection): void
    {
        $collection = $this->filterCollection($collection);

        if (!$collection->first()?->has('CasoPrueba')) {
            throw new \RuntimeException(__('Not Found'));
        }

        $company = $this->tenant;

        DB::transaction(function () use ($collection, $company) {
            $xmlRepository = app(XmlRepository::class);

            foreach ($collection as $item) {
                $data = [
                    'type' => XmlType::ecf,
                    'company_id' => $company,
                    'xml_data' => (new TestSetEcfArrayMapper)->map($item->toArray()),
                ];

                $model = $xmlRepository->store($data);

                if (
                    $data['IdDoc']['TipoeCF'] === InvoiceType::consumeInvoice &&
                    (float)$data['Totales']['MontoTotal'] >= config('dgii.rules.fc_limit')
                ) {
                    $data['type'] = XmlType::rfce;
                    $data['xml_data']['CodigoSeguridadeCF'] = $model->security_code;
                    $xmlRepository->store($data);
                }
            }
        });
    }
}
