<?php

namespace Modules\Cancellations\Presentation\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Repositories\CertRepository;
use DGII\Signer\DGIISigner;
use Illuminate\Http\Request;

class CancelSequenceNumberController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request, string $tenant)
    {
        $data = $request->all();

        $company = Company::find($tenant);

        $xml = [
            'RncEmisor' => $company->identification,
            'CantidadeNCFAnulados' => collect($data['cancellations'])->sum('quantity'),
        ];

        foreach ($data['cancellations'] as $key => $cancellation) {
            $item = [
                'NoLinea' => $key + 1,
                'TipoeCF' => $cancellation['type'],
                'CantidadeNCFAnulados' => $cancellation['quantity'],
            ];

            foreach ($cancellation['sequence_ranges'] as $range) {
                $item['TablaRangoSecuenciasAnuladaseNCF'][] = [
                    'SecuenciaeNCFDesde' => $range['from'],
                    'SecuenciaeNCFHasta' => $range['to'],
                ];
            }

            $xml['DetalleAnulacion'][] = $item;
        }

        $xmlContent = view('dgii-xml-signer::anecf', $xml)->render();

        $cert = app(CertRepository::class)->getCert($tenant);
        $signedXml = DGIISigner::sing($cert->content, $cert->password, $xmlContent);

        $xmlPath = 'companies/'.$tenant.'/xmls/cancellations/'.now()->timestamp.'.xml';
        \Storage::put($xmlPath, $signedXml);

        return response()->json(['xml' => $signedXml]);
    }
}
