<?php

namespace App\Imports;

use App\DTOs\ImporterDataToInvoiceLine;
use App\Enums\PaymentType;
use App\Models\Invoice;
use App\Repositories\InvoiceRepository;
use App\Traits\Imports\FiltersTrait;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\ToCollection;
use Illuminate\Support\Collection;

class InvoicesImport implements ToCollection
{
    use FiltersTrait;

    public function __construct(protected string $tenant)
    {
    }

    public function collection(Collection $collection)
    {
        $collection = $this->filterCollection($collection);

        DB::transaction(function () use ($collection) {
            foreach ($collection as $item) {
                $record = new Invoice([
                    'sequence_number' => $item['NCF'],
                    'total_amount_taxed' => $item['Base imponible'],
                    'total_taxes' => $item['Total IVA'],
                    'total_amount' => $item['Total factura'],
                    'date_release' => $item['Fecha'],
                    'sequence_due_date' => $item['Vencimiento'],
                    'company_id' => $this->tenant,
                ]);

                if (!empty($item['NIF proveedor'])) {
                    $record->buyer_corporate_name = $item['Nombre proveedor'];
                    $record->buyer_identification = $item['NIF proveedor'];
                }

                $record->payment_type = PaymentType::credit;
                $record->payment_deadline = Carbon::parse($record->date_release)->addDays(30);

                if (!empty($item['Total IRPF'])) {
                    $record->total_isr_retained = $item['Total IRPF'];
                    $record->total_itbis_retained = $item['Total IVA'];
                    $record->total_amount += $record->total_itbis_retained + $item['Total IRPF'];
                }

                $record->save();

                $line = ImporterDataToInvoiceLine::convert(array_merge($record->toArray(), ['reference' => $item['Referencia']]), $record->type);
                $record->lines()->create($line);

                app(InvoiceRepository::class)->createXmlFromInvoice($record);
            }
        });
    }
}
