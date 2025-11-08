<?xml version="1.0" encoding="UTF-8"?>
<data>
@foreach($registros as $time)
    <time>
        <nome>{{ $time->nome }}</nome>
        <pais>{{ $time->pais }}</pais>
        <estadio>{{ $time->estadio }}</estadio>
        <data_fundacao>{{ $time->data_fundacao }}</data_fundacao>
        <is_campeao_mundial>{{ $time->is_campeao_mundial ? 'true' : 'false' }}</is_campeao_mundial>
        <quantidade_titulos_nacionais>{{ $time->quantidade_titulos_nacionais }}</quantidade_titulos_nacionais>
        <valor_mercado>{{ $time->valor_mercado }}</valor_mercado>
        <data_fundacao>{{ $time->data_fundacao }}</data_fundacao>
    </time>
@endforeach
</data>