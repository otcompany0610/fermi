<?php

namespace App\Imports;

use App\DTOs\Imports\TestSetEcfArrayMapper;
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

class TestSetEcfImport implements ToCollection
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

        if (! $collection->first()?->has('CasoPrueba')) {
            throw new \RuntimeException(__('Not Found'));
        }

        $company = $this->tenant;

        DB::transaction(function () use ($collection, $company) {
            $xmlService = app(XmlService::class);
            $xmlRepository = app(XmlRepository::class);

            foreach ($collection as $item) {
                $xml = new Xml([
                    'type' => XmlType::ecf,
                    'company_id' => $company,
                ]);

                $convertedData = (new TestSetEcfArrayMapper)->map($item->toArray());
                $xmlContent = $xmlService->generateDGIIXML($xml->type, $convertedData);
                $xmlRepository->signXML($xml, $xmlContent, xmlData: $convertedData);

                $xml->save();
            }
        });
    }
}
