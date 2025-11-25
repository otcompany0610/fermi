<?php

namespace App\Imports;

use App\Models\Company;
use App\Models\Invoice;
use App\Repositories\InvoiceRepository;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class InvoiceImport implements ToModel, WithHeadingRow
{
    public function __construct(protected string $tenant)
    {
    }

    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        $data = [
            "observations" => $row['observacion'],
            "total_taxes_1" => $row['total_iva'],
            "total_amount_taxed_1" => $row['base'],
            "company_id" => $this->tenant,
            "sequence_number" => $row['ncf'],
            "date_release" => \Carbon\Carbon::createFromFormat('d/m/Y', $row['fecha'])->format('d-m-Y'),
            "sequence_due_date" => "31-12-2025",
            "payment_type" => 2,
            "payment_deadline" => \Carbon\Carbon::createFromFormat('d/m/Y', $row['fecha'])->addDays(30)->format('d-m-Y'),
            "buyer_corporate_name" => $row['nombre_cliente'],
            "buyer_identification" => $row['rnc_del_cliente'],
            "total_amount_taxed" => $row['base'],
            "total_taxes" => $row['total_iva'],
            "total_amount" =>$row['total_documento'],
            "lines" => [
                [
                    "name" => $row['referencia'],
                    "type" => 2,
                    "tax_type" => 1,
                    "unit_price" => $row['base'],
                    "amount_taxed" => $row['base'],
                    "taxes" =>$row['total_iva'],
                    "amount" =>$row['base'],
                    "quantity" => 1
                ]
            ]
        ];

        return app(InvoiceRepository::class)->store($data);
    }
}
