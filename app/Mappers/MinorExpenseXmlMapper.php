<?php

namespace App\Mappers;

use App\DTOs\MinorExpense;

class MinorExpenseXmlMapper
{
    public function map(MinorExpense $document): array
    {
        $xml = [
            'IdDoc' => [
                'TipoeCF' => $document->documentType,
                'eNCF' => $document->sequenceNumber,
                'FechaVencimientoSecuencia' => $document->sequenceExpirationDate,
                'TipoIngresos' => $document->incomeType,
                'TipoPago' => $document->paymentTypeLabel,
                'TotalPaginas' => $document->totalPages,
            ],
            'Emisor' => [
                'RNCEmisor' => $document->issuerIdentification,
                'RazonSocialEmisor' => $document->issuerName,
                //                'NombreComercial' => 'XYZ Market',
                //                'Sucursal' => 'Sucursal Principal',
                //                'DireccionEmisor' => 'Av. 27 de Febrero #123',
                //                'Municipio' => 'Santo Domingo',
                //                'Provincia' => 'Distrito Nacional',
                //                'TablaTelefonoEmisor' => [
                //                    ['TelefonoEmisor' => '8095551234'],
                //                    ['TelefonoEmisor' => '8295555678']
                //                ],
                //                'CorreoEmisor' => 'info@xyzmarket.do',
                //                'WebSite' => 'https://www.xyzmarket.do',
                //                'ActividadEconomica' => '4711',
                //                'NumeroFacturaInterna' => 'FAC-2025-00123',
                //                'NumeroPedidoInterno' => 'PED-2025-00456',
                //                'InformacionAdicionalEmisor' => 'Sucursal abierta de lunes a viernes.',
                'FechaEmision' => $document->issueDate,
            ],
            'Totales' => [
                'MontoExento' => $document->exemptAmount,
                'MontoTotal' => $document->totalAmount,
                //                'MontoPeriodo' => 15000.75,
                //                'SaldoAnterior' => 5000.00,
                //                'MontoAvancePago' => 3000.00,
                //                'ValorPagar' => 12000.75
            ],
            //            'OtraMoneda' => [
            //                'TipoMoneda' => 'USD',
            //                'TipoCambio' => 58.75,
            //                'MontoExentoOtraMoneda' => 0.00,
            //                'MontoTotalOtraMoneda' => 255.34
            //            ],
            //            'Subtotales' => [
            //                [
            //                    'NumeroSubTotal' => 1,
            //                    'DescripcionSubtotal' => 'Subtotal por productos electrónicos',
            //                    'Orden' => 1,
            //                    'SubTotalExento' => 0.00,
            //                    'MontoSubTotal' => 1526.00,
            //                    'Lineas' => '1,2'
            //                ],
            //                [
            //                    'NumeroSubTotal' => 2,
            //                    'DescripcionSubtotal' => 'Subtotal por accesorios',
            //                    'Orden' => 2,
            //                    'SubTotalExento' => 0.00,
            //                    'MontoSubTotal' => 74.00,
            //                    'Lineas' => '3'
            //                ]
            //            ],
            //            'Paginacion' => [
            //                [
            //                    'PaginaNo' => 1,
            //                    'NoLineaDesde' => 1,
            //                    'NoLineaHasta' => 10,
            //                    'SubtotalExentoPagina' => 0.00,
            //                    'MontoSubtotalPagina' => 1200.00,
            //                ],
            //                [
            //                    'PaginaNo' => 2,
            //                    'NoLineaDesde' => 11,
            //                    'NoLineaHasta' => 20,
            //                    'SubtotalExentoPagina' => 0.00,
            //                    'MontoSubtotalPagina' => 800.00,
            //                ],
            //            ],
            //            'InformacionReferencia' => [
            //                'NCFModificado' => 'B010000000123',
            //                'RNCOtroContribuyente' => '131231231',
            //                'FechaNCFModificado' => '2025-07-01',
            //                'CodigoModificacion' => '01'
            //            ],
        ];

        foreach ($document->lines as $key => $line) {
            $xml['DetallesItems'][] = [
                'NumeroLinea' => $key + 1,
                //                    'TablaCodigosItem' => [
                //                        [
                //                            'TipoCodigo' => 'INT',
                //                            'CodigoItem' => 'A001'
                //                        ],
                //                        [
                //                            'TipoCodigo' => 'EAN',
                //                            'CodigoItem' => '1234567890123'
                //                        ]
                //                    ],
                'IndicadorFacturacion' => $line->billingIndicator,
                'NombreItem' => $line->name,
                'IndicadorBienoServicio' => $line->goodsOrServicesIndicator,
                //                    'DescripcionItem' => 'Laptop de alto rendimiento, 16GB RAM, 512GB SSD',
                'CantidadItem' => $line->quantity,
                //                    'UnidadMedida' => 'UND',
                'PrecioUnitarioItem' => $line->unitPrice,
                //                    'OtraMonedaDetalle' => [
                //                        'PrecioOtraMoneda' => 12.78,
                //                        'DescuentoOtraMoneda' => 1.00,
                //                        'RecargoOtraMoneda' => 0.50,
                //                        'MontoItemOtraMoneda' => 25.56
                //                    ],
                'MontoItem' => $line->amount,
            ];
        }

        return $xml;
    }
}
