<?php

namespace App\Actions\Cancellations\Anecf;

use App\Models\Company;

class PrepareAnecfRequestAction
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function handle(Company $company, array $request): array
    {
        $cancellations = collect($request['cancellations']);

        $data = [
            'RncEmisor' => $company->identification,
            'CantidadeNCFAnulados' => $cancellations->sum('quantity'),
            'FechaHoraAnulacioneNCF' => date('d-m-Y H:i:s'),
        ];

        foreach ($request['cancellations'] as $key => $cancellation) {
            $item = [
                'NoLinea' => $key + 1,
                'TipoeCF' => $cancellation['type'],
                'CantidadeNCFAnulados' => $cancellation['quantity'],
            ];

            foreach ($cancellation['sequence_ranges'] as $sequenceRange) {
                $item['TablaRangoSecuenciasAnuladaseNCF'][] = [
                    'SecuenciaeNCFDesde' => $sequenceRange['from'],
                    'SecuenciaeNCFHasta' => $sequenceRange['to'],
                ];
            }

            $data['DetalleAnulacion'][] = $item;
        }

        return $data;
    }
}
