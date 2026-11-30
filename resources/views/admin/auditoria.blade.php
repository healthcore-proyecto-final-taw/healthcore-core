@extends('admin.layout')
@section('titulo', 'Auditoría')
@section('head')
    <meta http-equiv="refresh" content="15">
@endsection

@section('contenido')
<h1>Auditoría de consumos</h1>
<p class="sub">Cada medicamento entregado por un dispensador. Se actualiza sola cada 15 segundos.</p>

<div class="caja">
    <form method="get" action="/admin/auditoria" class="fila">
        <div class="campo">
            <label>Dispensador</label>
            <select name="nodo">
                <option value="">Todos</option>
                @foreach ($nodos as $n)
                    <option value="{{ $n->id }}" {{ request('nodo') == $n->id ? 'selected' : '' }}>{{ $n->nombre }}</option>
                @endforeach
            </select>
        </div>
        <div class="campo">
            <label><input type="checkbox" name="controlados" value="1" style="min-width:0" {{ request('controlados') ? 'checked' : '' }}> Solo controlados</label>
        </div>
        <button class="btn" type="submit">Filtrar</button>
    </form>
</div>

@if ($totales->count())
<div class="caja">
    <h2>Piezas entregadas</h2>
    <table>
        <thead><tr><th>Medicamento</th><th>Tipo</th><th>Piezas</th></tr></thead>
        <tbody>
        @foreach ($totales as $t)
            <tr>
                <td>{{ $t['medicamento']->clave }} · {{ $t['medicamento']->nombre }}</td>
                <td>@if ($t['medicamento']->controlado)<span class="etq rojo">Controlado</span>@else<span class="etq gris">Libre</span>@endif</td>
                <td>{{ $t['piezas'] }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endif

<div class="caja">
    <h2>Movimientos</h2>
    <table>
        <thead>
            <tr><th>Fecha</th><th>Receta</th><th>Medicamento</th><th>Cantidad</th><th>Dispensador</th></tr>
        </thead>
        <tbody>
        @forelse ($consumos as $c)
            <tr>
                <td>{{ $c->created_at->timezone('America/Mexico_City')->format('d/m/Y H:i:s') }}</td>
                <td>{{ $c->receta->folio }}</td>
                <td>
                    {{ $c->medicamento->clave }} · {{ $c->medicamento->nombre }}
                    @if ($c->medicamento->controlado) <span class="etq rojo">Controlado</span>@endif
                </td>
                <td>{{ $c->cantidad }}</td>
                <td>{{ $c->nodo->nombre }}</td>
            </tr>
        @empty
            <tr><td colspan="5" class="vacio">Sin consumos registrados</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
