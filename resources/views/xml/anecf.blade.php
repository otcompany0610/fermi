<?= '<?xml version="1.0" encoding="utf-8"?>' ?>
<ANECF>
    <Encabezado>
        <Version>1.0</Version>
        <RncEmisor>{{ $RncEmisor }}</RncEmisor>
        <CantidadeNCFAnulados>{{ $CantidadeNCFAnulados }}</CantidadeNCFAnulados>
        <FechaHoraAnulacioneNCF>{{ $FechaHoraAnulacioneNCF }}</FechaHoraAnulacioneNCF>
    </Encabezado>
    <DetalleAnulacion>
        <Anulacion>
            <NoLinea>{{ $NoLinea }}</NoLinea>
            <TipoeCF>{{ $TipoeCF }}</TipoeCF>
            <TablaRangoSecuenciasAnuladaseNCF>
                @foreach($TablaRangoSecuenciasAnuladaseNCF as $SecuenciaeNCFDesde)
                    <Secuencias>
                        <SecuenciaeNCFDesde>{{ $SecuenciaeNCFDesde['SecuenciaeNCFDesde'] }}</SecuenciaeNCFDesde>
                        <SecuenciaeNCFHasta>{{ $SecuenciaeNCFDesde['SecuenciaeNCFHasta'] }}</SecuenciaeNCFHasta>
                    </Secuencias>
                @endforeach
            </TablaRangoSecuenciasAnuladaseNCF>
            <CantidadeNCFAnulados>{{ $CantidadeNCFAnulados }}</CantidadeNCFAnulados>
        </Anulacion>
    </DetalleAnulacion>
</ANECF>
