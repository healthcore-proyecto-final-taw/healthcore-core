@extends('admin.layout')
@section('titulo', 'Nodos')

@section('contenido')
<h1>Nodos <span>y API Keys</span></h1>
<p class="sub">Cada centro clínico y dispensador se identifica con su propia API Key.</p>

@if (session('clave'))
    <div class="aviso">
        Copia la API Key ahora, no se vuelve a mostrar:
        <span class="clave">{{ session('clave') }}</span>
    </div>
@endif

<div class="caja">
    <h2>Nuevo nodo</h2>
    <form method="post" action="/admin/nodos" class="fila">
        @csrf
        <div class="campo">
            <label>Nombre</label>
            <input name="nombre" required>
        </div>
        <div class="campo">
            <label>Tipo</label>
            <select name="tipo">
                <option value="clinico">Centro clínico</option>
                <option value="dispensador">Dispensador</option>
            </select>
        </div>
        <button class="btn" type="submit">Generar API Key</button>
    </form>
</div>

<div class="caja">
    <table>
        <thead>
            <tr><th>ID</th><th>Nombre</th><th>Tipo</th><th>Estado</th><th>Creado</th><th></th></tr>
        </thead>
        <tbody>
        @forelse ($nodos as $n)
            <tr>
                <td>{{ $n->id }}</td>
                <td>{{ $n->nombre }}</td>
                <td>{{ $n->tipo == 'clinico' ? 'Centro clínico' : 'Dispensador' }}</td>
                <td>
                    @if ($n->activo)<span class="etq">Activa</span>@else<span class="etq rojo">Revocada</span>@endif
                </td>
                <td>{{ $n->created_at->format('d/m/Y H:i') }}</td>
                <td>
                    @if ($n->activo)
                        <form method="post" action="/admin/nodos/{{ $n->id }}/revocar" onsubmit="return confirm('¿Revocar la API Key de {{ $n->nombre }}?')">
                            @csrf
                            <button class="btn rojo chico" type="submit">Revocar</button>
                        </form>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="vacio">No hay nodos</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
