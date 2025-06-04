<?php

namespace App\Imports;

use App\Enums\XmlType;
use App\Models\Xml;
use App\Repositories\XmlRepository;
use App\Services\XmlService;
use App\Traits\Imports\FiltersTrait;
use Exception;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\ToCollection;
use Throwable;

class TestSetAcecfImport implements ToCollection
{
    use FiltersTrait;

    public function __construct(protected string $tenant) {}

    /**
     * @throws Exception
     * @throws Throwable
     */
    public function collection(Collection $collection): void
    {
        $collection = $this->filterCollection($collection);

        if (! $collection->first()->has('FechaHoraAprobacionComercial')) {
            throw new \RuntimeException(__('validation.required', ['attribute' => 'FechaHoraAprobacionComercial']));
        }

        $company = $this->tenant;

        DB::transaction(function () use ($collection, $company) {
            $xmlRepository = app(XmlRepository::class);

            foreach ($collection as $item) {
                $xml = new Xml([
                    'type' => XmlType::acecf,
                    'company_id' => $company,
                ]);

                $xmlRepository->signXML($xml, $item->toArray());
            }
        });
    }
}
