<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\DgiiResponse;
use App\Models\Invoice;
use App\Models\Xml;
use DGII\XML\DGIIXMLManager;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BackupSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::transaction(function () {
            $path = base_path('database/backup.txt');

            $file = \File::get($path);
            $lines = explode("\n", $file);

            $parsing = false;
            $imported = 0;
            $r = [];

            foreach ($lines as $line) {
                $line = trim($line);

                if ($line === '') {
                    continue;
                }

                if (str_starts_with($line, 'COPY')) {
                    $parsing = true;

                    continue;
                }

                if ($parsing) {
                    if ($line === '\.') {
                        break;
                    }

                    $fields = explode("\t", $line);

                    if($fields[3] !== '\N'){
                        continue;
                    }

                    $key = $fields[11];

                    if (!isset($r[$key])) {
                        $r[$key] = [];
                    }



                    $r[$key][] = $fields;

                    $imported++;
                }
            }

            $path = base_path('database/backup2.txt');

            $file = \File::get($path);
            $lines = explode("\n", $file);

            $parsing = false;
            $imported = 0;

            foreach ($lines as $line) {
                $line = trim($line);

                if ($line === '') {
                    continue;
                }

                if (str_starts_with($line, 'COPY')) {
                    $parsing = true;

                    continue;
                }

                if ($parsing) {
                    if ($line === '\.') {
                        break;
                    }

                    $fields = explode("\t", $line);

                    if($fields[3] !== '\N'){
                        continue;
                    }

                    $invoice = new Invoice();
                    $invoice->created_at = $fields[1] ?? '';
                    $invoice->updated_at = $fields[2] ?? '';
                    $invoice->sequence_number = $fields[11] ?? '';
                    $invoice->company_id = Company::query()->findOrFail('01972d26-dd15-72b2-9da5-3a90a6ecd2d5')->id;
                    $invoice->payment_type = $fields[7] ?? '';
                    $invoice->type = $fields[9] ?? '';
                    $invoice->date_release = $fields[10] ?? '';
                    if($fields[12] !== '\N' and $invoice->type->value !== 43){
                        $invoice->buyer_corporate_name = $fields[12] ?? '';
                    }
                    if($fields[13] !== '\N' and $invoice->type->value !== 43){
                        $invoice->buyer_identification = $fields[13] ?? '';
                    }
                    $invoice->sequence_due_date = $fields[14] ?? '';
                    $invoice->payment_deadline = $fields[15] ?? '';
                    $invoice->total_amount_taxed = $fields[16] ?? '';
                    if($fields[17] !== '\N'){
                        $invoice->total_taxes = $fields[17] ?? '';
                    }
                    $invoice->total_amount = $fields[18] ?? '';

                    if($fields[19] !== '\N'){
                        $invoice->total_itbis_retained = $fields[19] ?? '';
                    }

                    if($fields[20] !== '\N'){
                        $invoice->total_isr_retained = $fields[20] ?? '';
                    }

                    if($fields[23] !== 'f'){
                        $invoice->buyer_is_foreigner = true;
                    }

                    if($fields[24] !== '\N'){
                        $invoice->total_discounts = $fields[24] ?? '';
                    }

                    if($fields[25] !== '\N'){
                        $invoice->total_surcharges = $fields[25] ?? '';
                    }
                    $invoice->save();

                    $end = end($r[$fields[0]]);

                    $xml = new Xml();

                    if ($invoice->type->value === 32 and $invoice->total_amount <= config('dgii.rules.fc_limit')) {
                        $xml->type = 4;
                    } else {
                        $xml->type = 2;
                    }

                    $rawXml = $end[15] ?? '';

                    $xmlClean = str_replace(['\\n', '\\r', '\\t', '\n', '\r', '\t'], ["\n", "\r", "\t", "\n", "\r", "\t"], $rawXml);

                    $xmlName = DGIIXMLManager::generateNameFromXML($xmlClean);
                    $xml->signed_xml_path = 'xmls/' . Str::uuid() . '/' . $xmlName. '.xml';
                    \Storage::put($xml->signed_xml_path, $xmlClean);

                    $xml->sequence_number = DGIIXMLManager::getSequenceNumberFromXML($xmlClean);
                    $xml->security_code = DGIIXMLManager::getSecurityCodeFromSignedXML($xmlClean);
                    $xml->signature_date = DGIIXMLManager::getSignatureDateFromSignedXML($xmlClean);
                    $xml->company_id = Company::query()->findOrFail('01972d26-dd15-72b2-9da5-3a90a6ecd2d5')->id;
                    $xml->invoice_id = $invoice->id;
                    $xml->created_at = $end[1] ?? '';
                    $xml->updated_at = $end[2] ?? '';
                    $xml->save();

                    $dgiiResponse = new DgiiResponse();

                    $dgiiResponse->xml_id = $xml->id;
                    $dgiiResponse->status = 'Aceptado';
                    $dgiiResponse->env = Company::query()->findOrFail('01972d26-dd15-72b2-9da5-3a90a6ecd2d5')->dgii_env;

                    if($fields[14] !== '\N'){
                        $dgiiResponse->response = $end[14] ?? '';
                    }

                    if(isset($dgiiResponse->response['trackId'])){
                        $dgiiResponse->track_id = $dgiiResponse->response['trackId'];
                    }

                    $dgiiResponse->sequence_consumed = true;

                    if(isset($dgiiResponse->response['fechaRecepcion'])){
                        $dgiiResponse->date_received = $dgiiResponse->response['fechaRecepcion'];
                    }

                    $dgiiResponse->save();

                }
                $imported++;
            }
        });
    }
}
