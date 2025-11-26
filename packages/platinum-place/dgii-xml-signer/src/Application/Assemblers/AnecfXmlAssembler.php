<?php

namespace PlatinumPlace\DgiiXmlSigner\Application\Assemblers;

use App\Repositories\CertRepository;
use DGII\Signer\DGIISigner;
use PlatinumPlace\DgiiXmlSigner\Application\Contracts\ViewRendererInterface;
use PlatinumPlace\DgiiXmlSigner\Application\DTOs\AnecfDTO;
use PlatinumPlace\DgiiXmlSigner\Application\DTOs\SignXmlDTO;

class AnecfXmlAssembler
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function execute(AnecfDTO $anecfDTO): array
    {
        $data = [
            'RncEmisor' => $anecfDTO->senderIdentification,
            'CantidadeNCFAnulados' => $anecfDTO->cancellations->sum('quantity'),
            'FechaHoraAnulacioneNCF' => date('d-m-Y H:i:s'),
        ];

        foreach ($anecfDTO->cancellations as $key => $cancellation) {
            $item = [
                'NoLinea' => $key + 1,
                'TipoeCF' => $cancellation->type,
                'CantidadeNCFAnulados' => $cancellation->quantity,
            ];

            foreach ($cancellation->sequenceRanges as $sequenceRange) {
                $item['TablaRangoSecuenciasAnuladaseNCF'][] = [
                    'SecuenciaeNCFDesde' => $sequenceRange->from,
                    'SecuenciaeNCFHasta' => $sequenceRange->to,
                ];
            }

            $data['DetalleAnulacion'][] = $item;
        }

        return $data;
    }
}
