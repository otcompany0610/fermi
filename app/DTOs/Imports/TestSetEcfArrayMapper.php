<?php

namespace App\DTOs\Imports;

class TestSetEcfArrayMapper
{
    public function map(array $flatArray): array
    {
        $result = [
            'IdDoc' => [],
            'Emisor' => [],
            'Comprador' => [],
            'InformacionesAdicionales' => [],
            'DetallesItems' => [],
            'Subtotales' => [],
            'DescuentosORecargos' => [],
            'Paginacion' => [],
            'Totales' => [],
            'InformacionReferencia' => [],
        ];

        self::processBasicFields($flatArray, $result);
        self::processIndexedItems($flatArray, $result);

        foreach ($result as $section => $content) {
            if (empty($content)) {
                unset($result[$section]);
            }
        }

        return $result;
    }

    private static function processBasicFields(array $flatArray, array &$result): void
    {
        $mapping = [
            'TipoeCF' => 'IdDoc', 'BancoPago' => 'IdDoc', 'NumeroCuentaPago' => 'IdDoc', 'eNCF' => 'IdDoc',
            'ENCF' => 'IdDoc', 'IndicadorNotaCredito' => 'IdDoc',
            'IndicadorMontoGravado' => 'IdDoc', 'TipoIngresos' => 'IdDoc', 'TipoPago' => 'IdDoc', 'FechaVencimientoSecuencia' => 'IdDoc',
            'RNCEmisor' => 'Emisor', 'RazonSocialEmisor' => 'Emisor', 'NombreComercial' => 'Emisor', 'DireccionEmisor' => 'Emisor',
            'Municipio' => 'Emisor', 'Provincia' => 'Emisor', 'CorreoEmisor' => 'Emisor', 'WebSite' => 'Emisor',
            'ActividadEconomica' => 'Emisor', 'CodigoVendedor' => 'Emisor', 'NumeroFacturaInterna' => 'Emisor', 'NumeroPedidoInterno' => 'Emisor',
            'ZonaVenta' => 'Emisor', 'RutaVenta' => 'Emisor', 'InformacionAdicionalEmisor' => 'Emisor', 'FechaEmision' => 'Emisor',
            'RNCComprador' => 'Comprador', 'RazonSocialComprador' => 'Comprador', 'IdentificadorExtranjero' => 'Comprador',
            'ContactoComprador' => 'Comprador', 'CorreoComprador' => 'Comprador',
            'DireccionComprador' => 'Comprador', 'MunicipioComprador' => 'Comprador', 'ProvinciaComprador' => 'Comprador', 'FechaEntrega' => 'Comprador',
            'ContactoEntrega' => 'Comprador', 'DireccionEntrega' => 'Comprador', 'TelefonoAdicional' => 'Comprador', 'FechaOrdenCompra' => 'Comprador',
            'NumeroOrdenCompra' => 'Comprador', 'CodigoInternoComprador' => 'Comprador', 'ResponsablePago' => 'Comprador',
            'InformacionAdicionalComprador' => 'Comprador',
            'FechaEmbarque' => 'InformacionesAdicionales', 'NumeroEmbarque' => 'InformacionesAdicionales', 'NumeroContenedor' => 'InformacionesAdicionales',
            'NumeroReferencia' => 'InformacionesAdicionales',
            'PesoBruto' => 'InformacionesAdicionales', 'PesoNeto' => 'InformacionesAdicionales', 'UnidadPesoBruto' => 'InformacionesAdicionales',
            'UnidadPesoNeto' => 'InformacionesAdicionales',
            'CantidadBulto' => 'InformacionesAdicionales', 'UnidadBulto' => 'InformacionesAdicionales', 'VolumenBulto' => 'InformacionesAdicionales',
            'UnidadVolumen' => 'InformacionesAdicionales',
            'MontoGravadoTotal' => 'Totales', 'MontoGravadoI1' => 'Totales', 'MontoGravadoI2' => 'Totales', 'MontoGravadoI3' => 'Totales',
            'ITBIS1' => 'Totales', 'ITBIS2' => 'Totales', 'ITBIS3' => 'Totales', 'TotalITBIS' => 'Totales', 'TotalITBIS1' => 'Totales',
            'TotalITBIS2' => 'Totales', 'TotalITBIS3' => 'Totales', 'MontoExento' => 'Totales', 'MontoImpuestoAdicional' => 'Totales',
            'MontoTotal' => 'Totales', 'MontoNoFacturable' => 'Totales', 'MontoPeriodo' => 'Totales', 'SaldoAnterior' => 'Totales',
            'MontoAvancePago' => 'Totales', 'ValorPagar' => 'Totales', 'TotalITBISRetenido' => 'Totales', 'TotalISRRetencion' => 'Totales',
            'TotalITBISPercepcion' => 'Totales', 'TotalISRPercepcion' => 'Totales',
            'NCFModificado' => 'InformacionReferencia', 'RNCOtroContribuyente' => 'InformacionReferencia', 'FechaNCFModificado' => 'InformacionReferencia',
            'CodigoModificacion' => 'InformacionReferencia', 'RazonModificacion' => 'InformacionReferencia',
        ];

        foreach ($flatArray as $rawKey => $value) {
            $key = trim($rawKey);
            if (strpos($key, '[') !== false) {
                continue;
            }
            if (! isset($mapping[$key])) {
                continue;
            }
            $section = $mapping[$key];
            if ($key === 'ENCF') {
                $result['IdDoc']['eNCF'] = $value;
            } else {
                $result[$section][$key] = $value;
            }
        }
    }

    private static function processIndexedItems(array $flatArray, array &$result): void
    {
        $groups = [];
        foreach ($flatArray as $rawKey => $value) {
            if (preg_match('/^(.+)\[(\d+)\]\[(\d+)\]$/', trim($rawKey), $m)) {
                [$all, $field, $i, $j] = $m;
                $groups[(int) $i]['nested'][$field][(int) $j] = $value;
            } elseif (preg_match('/^(.+)\[(\d+)\]$/', trim($rawKey), $m2)) {
                [$all, $field, $i] = $m2;
                $groups[(int) $i]['simple'][$field] = $value;
            }
        }

        foreach ($groups as $idx => $parts) {
            $fields = $parts['simple'] ?? [];
            if (! empty($parts['nested'])) {
                foreach ($parts['nested'] as $fName => $subs) {
                    $fields[$fName] = $subs;
                }
            }

            self::processDetallesItems($fields, $result);
            self::processTelefonoEmisor($fields, $result);
            self::processTablaFormasPago($fields, $result);
            self::processSubtotales($fields, $result);
            self::processDescuentosORecargos($fields, $result);
            self::processPaginacion($fields, $result);
            self::processImpuestosAdicionales($fields, $result, $idx);
        }
    }

    private static function processImpuestosAdicionales(array $f, array &$r, $idx): void
    {
        if (isset($f['TipoImpuesto']) && is_array($f['TipoImpuesto'])) {
            $r['Totales']['ImpuestosAdicionales'] = [];
            foreach ($f['TipoImpuesto'] as $subIdx => $type) {
                $impuesto = [];

                if (isset($f['TipoImpuesto'][$subIdx])) {
                    $impuesto['TipoImpuesto'] = $f['TipoImpuesto'][$subIdx];
                }
                if (isset($f['TasaImpuestoAdicional'][$subIdx])) {
                    $impuesto['TasaImpuestoAdicional'] = $f['TasaImpuestoAdicional'][$subIdx];
                }
                if (isset($f['MontoImpuestoSelectivoConsumoEspecifico'][$subIdx])) {
                    $impuesto['MontoImpuestoSelectivoConsumoEspecifico'] = $f['MontoImpuestoSelectivoConsumoEspecifico'][$subIdx];
                }
                if (isset($f['MontoImpuestoSelectivoConsumoAdvalorem'][$subIdx])) {
                    $impuesto['MontoImpuestoSelectivoConsumoAdvalorem'] = $f['MontoImpuestoSelectivoConsumoAdvalorem'][$subIdx];
                }
                if (isset($f['OtrosImpuestosAdicionales'][$subIdx])) {
                    $impuesto['OtrosImpuestosAdicionales'] = $f['OtrosImpuestosAdicionales'][$subIdx];
                }

                if (! empty($impuesto)) {
                    $r['Totales']['ImpuestosAdicionales'][] = $impuesto;
                }
            }
        }
    }

    private static function processDetallesItems(array $f, array &$r): void
    {
        $itemKeys = [
            'NumeroLinea', 'IndicadorFacturacion', 'NombreItem', 'IndicadorBienoServicio',
            'DescripcionItem', 'CantidadItem', 'UnidadMedida', 'FechaElaboracion', 'FechaVencimientoItem',
            'PrecioUnitarioItem', 'DescuentoMonto', 'RecargoMonto', 'MontoItem', 'MontoITBISRetenido'.'MontoISRRetenido',
            'IndicadorAgenteRetencionoPercepcion', 'CantidadReferencia', 'UnidadReferencia', 'GradosAlcohol', 'PrecioUnitarioReferencia',
        ];
        $item = [];
        foreach ($itemKeys as $k) {
            if (isset($f[$k])) {
                $item[$k] = $f[$k];
            }
        }
        if (isset($f['TipoImpuesto']) && is_array($f['TipoImpuesto'])) {
            $item['TablaImpuestoAdicional'] = [];
            foreach ($f['TipoImpuesto'] as $subIdx => $type) {
                $item['TablaImpuestoAdicional'][] = [
                    'TipoImpuesto' => $f['TipoImpuesto'][$subIdx] ?? null,
                ];
            }
        }
        if (isset($f['Subcantidad']) && is_array($f['Subcantidad'])) {
            $item['TablaSubcantidad'] = [];
            foreach ($f['Subcantidad'] as $subIdx => $type) {
                $item['TablaSubcantidad'][] = [
                    'Subcantidad' => $f['Subcantidad'][$subIdx] ?? null,
                    'CodigoSubcantidad' => $f['CodigoSubcantidad'][$subIdx] ?? null,
                ];
            }
        }
        if (isset($f['MontoITBISRetenido']) && isset($f['MontoISRRetenido'])) {
            $item['Retencion'] = [
                'IndicadorAgenteRetencionoPercepcion' => $f['IndicadorAgenteRetencionoPercepcion'] ?? null,
                'MontoISRRetenido' => $f['MontoISRRetenido'] ?? null,
                'MontoITBISRetenido' => $f['MontoITBISRetenido'] ?? null,
            ];
        }
        if (isset($f['MontoISRRetenido']) && ! isset($f['MontoITBISRetenido'])) {
            $item['Retencion'] = [
                'IndicadorAgenteRetencionoPercepcion' => $f['IndicadorAgenteRetencionoPercepcion'] ?? null,
                'MontoISRRetenido' => $f['MontoISRRetenido'] ?? null,
            ];
        }
        if (isset($f['TipoCodigo']) && is_array($f['TipoCodigo'])) {
            $item['TablaCodigosItem'] = [];
            foreach ($f['TipoCodigo'] as $subIdx => $type) {
                $item['TablaCodigosItem'][] = [
                    'TipoCodigo' => $f['TipoCodigo'][$subIdx] ?? null,
                    'CodigoItem' => $f['CodigoItem'][$subIdx] ?? null,
                ];
            }
        }
        if (isset($f['TipoSubDescuento']) && is_array($f['TipoSubDescuento'])) {
            $item['TablaSubDescuento'] = [];
            foreach ($f['TipoSubDescuento'] as $subIdx => $type) {
                $item['TablaSubDescuento'][] = [
                    'TipoSubDescuento' => $type,
                    'SubDescuentoPorcentaje' => $f['SubDescuentoPorcentaje'][$subIdx] ?? null,
                    'MontoSubDescuento' => $f['MontoSubDescuento'][$subIdx] ?? null,
                ];
            }
        }
        if (isset($f['TipoSubRecargo']) && is_array($f['TipoSubRecargo'])) {
            $item['TablaSubRecargo'] = [];
            foreach ($f['TipoSubRecargo'] as $subIdx => $type) {
                $item['TablaSubRecargo'][] = [
                    'TipoSubRecargo' => $type,
                    'SubRecargoPorcentaje' => $f['SubRecargoPorcentaje'][$subIdx] ?? null,
                    'MontoSubRecargo' => $f['MontosubRecargo'][$subIdx] ?? null,
                ];
            }
        }
        if (! empty($item)) {
            $r['DetallesItems'][] = $item;
        }
    }

    private static function processTelefonoEmisor(array $f, array &$r): void
    {
        if (isset($f['TelefonoEmisor'])) {
            $r['Emisor']['TablaTelefonoEmisor'][] = ['TelefonoEmisor' => $f['TelefonoEmisor']];
        }
    }

    private static function processTablaFormasPago(array $f, array &$r): void
    {
        if (isset($f['FormaPago']) || isset($f['MontoPago'])) {
            $r['IdDoc']['TablaFormasPago'][] = [
                'FormaPago' => $f['FormaPago'] ?? '',
                'MontoPago' => $f['MontoPago'] ?? '',
            ];
        }
    }

    private static function processSubtotales(array $f, array &$r): void
    {
        $keys = [
            'NumeroSubTotal', 'DescripcionSubtotal', 'Orden', 'SubTotalMontoGravadoTotal',
            'SubTotalMontoGravadoI1', 'SubTotalMontoGravadoI2', 'SubTotalMontoGravadoI3',
            'SubTotaITBIS', 'SubTotaITBIS1', 'SubTotaITBIS2', 'SubTotaITBIS3',
            'SubTotalImpuestoAdicional', 'SubTotalExento', 'MontoSubTotal', 'Lineas',
        ];
        $s = [];
        foreach ($keys as $k) {
            if (isset($f[$k])) {
                $s[$k] = $f[$k];
            }
        }
        if (! empty($s)) {
            $r['Subtotales'][] = $s;
        }
    }

    private static function processDescuentosORecargos(array $f, array &$r): void
    {
        $keys = [
            'NumeroLinea', 'TipoAjuste', 'IndicadorNorma1007', 'DescripcionDescuentooRecargo', 'TipoValor',
            'ValorDescuentooRecargo', 'MontoDescuentooRecargo', 'MontoDescuentooRecargoOtraMoneda',
            'IndicadorFacturacionDescuentooRecargo',
        ];
        $d = [];
        foreach ($keys as $k) {
            if (isset($f[$k])) {
                $d[$k] = $f[$k];
            }
        }
        if (count($d) > 1) {
            $r['DescuentosORecargos'][] = $d;
        }
    }

    private static function processPaginacion(array $f, array &$r): void
    {
        $keys = [
            'PaginaNo', 'NoLineaDesde', 'NoLineaHasta', 'SubtotalMontoGravadoPagina', 'SubtotalMontoGravado1Pagina',
            'SubtotalMontoGravado2Pagina', 'SubtotalMontoGravado3Pagina', 'SubtotalExentoPagina', 'SubtotalItbisPagina',
            'SubtotalItbis1Pagina', 'SubtotalItbis2Pagina', 'SubtotalItbis3Pagina', 'SubtotalImpuestoAdicionalPagina',
            'MontoSubtotalPagina', 'SubtotalMontoNoFacturablePagina',
        ];
        $p = [];
        foreach ($keys as $k) {
            if (isset($f[$k])) {
                $p[$k] = $f[$k];
            }
        }
        if (isset($f['SubtotalImpuestoSelectivoConsumoEspecificoPagina']) || isset($f['SubtotalOtrosImpuesto'])) {
            $p['SubtotalImpuestoAdicional'] = [
                'SubtotalImpuestoSelectivoConsumoEspecificoPagina' => $f['SubtotalImpuestoSelectivoConsumoEspecificoPagina'] ?? '',
                'SubtotalOtrosImpuesto' => $f['SubtotalOtrosImpuesto'] ?? '',
            ];
        }
        if (! empty($p)) {
            $r['Paginacion'][] = $p;
        }
    }
}
