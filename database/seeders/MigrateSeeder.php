<?php

namespace Database\Seeders;

use App\Enums\XmlType;
use App\Models\Xml;
use App\Services\DGIIAPIService;
use DGII\XML\DGIIXMLManager;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class MigrateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Obtener el total de registros a procesar
        $totalRecords = Xml::whereIn('type',[2,4])->count();

        $this->command->info("Iniciando migración de {$totalRecords} registros XML...");

        $processedCount = 0;
        $successCount = 0;
        $skippedCount = 0;
        $errorCount = 0;

        Xml::whereIn('type',[2,4])->chunk(100, function ($xmls) use (&$processedCount, &$successCount, &$skippedCount, &$errorCount, $totalRecords) {
            foreach ($xmls as $xml) {
                $processedCount++;

                $this->command->info("Procesando registro {$processedCount}/{$totalRecords} - ID: {$xml->id}");

                if (!empty($xml?->signed_xml_path) && !Storage::exists($xml?->signed_xml_path)) {
                    $skippedCount++;
                    $this->command->warn("  ⚠️  Archivo XML no encontrado, saltando...");
                    continue;
                }

                try {
                    DB::transaction(function () use ($xml) {
                        $DGIIAPIService = app(DGIIAPIService::class);

                        $a = Storage::get($xml->signed_xml_path);
                        $xmlContent = simplexml_load_string($a);

                        $date = (string)$xmlContent?->Encabezado?->Emisor->FechaEmision;
                        $total = (string)$xmlContent?->Encabezado->Totales->MontoTotal;
                        $buyer = (string)$xmlContent?->Encabezado?->Comprador?->RNCComprador;
                        $security_code = DGIIXMLManager::getSecurityCodeFromSignedXML($a);
                        $signature_date =DGIIXMLManager::getSignatureDateFromSignedXML($a);

                        $url = $xml->type === XmlType::rfce ?
                            $DGIIAPIService->getRFCEQRLink(
                                'ecf',
                                '130403899',
                                $xml?->sequence_number,
                                $total,
                                $security_code,
                            ) :
                            $DGIIAPIService->getQRLink(
                                'ecf',
                                '130403899',
                                $xml?->sequence_number,
                                $total,
                                $security_code,
                                $date,
                                $signature_date,
                                $buyer,
                            );

                        $xml->update([
                            'dgii_qr_url' => $url,
                        ]);
                    });

                    $successCount++;
                    $this->command->info("  ✅ Actualizado exitosamente - Tipo: {$xml->type->value}");

                } catch (\Exception $e) {
                    $errorCount++;
                    $this->command->error("  ❌ Error al procesar: " . $e->getMessage());
                }

                // Mostrar progreso cada 10 registros
                if ($processedCount % 10 === 0) {
                    $percentage = round(($processedCount / $totalRecords) * 100, 2);
                    $this->command->info("Progreso: {$percentage}% ({$processedCount}/{$totalRecords})");
                }
            }
        });

        // Resumen final
        $this->command->info("\n" . str_repeat('=', 50));
        $this->command->info("RESUMEN DE LA MIGRACIÓN:");
        $this->command->info("Total procesados: {$processedCount}");
        $this->command->info("Exitosos: {$successCount}");
        $this->command->info("Saltados: {$skippedCount}");
        $this->command->info("Errores: {$errorCount}");
        $this->command->info(str_repeat('=', 50));

        if ($errorCount > 0) {
            $this->command->warn("⚠️  Se encontraron {$errorCount} errores durante la migración.");
        } else {
            $this->command->info("🎉 Migración completada exitosamente!");
        }
    }
}
