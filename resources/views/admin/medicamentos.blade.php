@extends('admin.layout')
@section('titulo', 'Medicamentos')

@section('contenido')
<h1>Medicamentos</h1>
<p class="sub">Catálogo que usan el centro clínico y los dispensadores. Los controlados se vigilan en la auditoría.</p>

<div class="caja">
    <h2>Nuevo medicamento</h2>
    <form method="post" action="/admin/medicamentos" class="fila">
        @csrf
        <div class="campo"><label>Clave</label><input name="clave" placeholder="MED-007" value="{{ old('clave') }}" required></div>
        <div class="campo"><label>Nombre</label><input name="nombre" value="{{ old('nombre') }}" required></div>
        <div class="campo"><label>Precio</label><input type="number" step="0.01" min="0" name="precio" value="{{ old('precio') }}" required></div>
        <div class="campo"><label><input type="checkbox" name="controlado" value="1" style="min-width:0"> Controlado</label></div>
        <button class="btn" type="submit">Agregar</button>
    </form>
</div>

<div class="caja">
    <table>
        <thead>
            <tr><th>Clave</th><th>Nombre</th><th>Tipo</th><th>Precio y control</th></tr>
        </thead>
        <tbody>
        @forelse ($medicamentos as $m)
            <tr>
                <td>{{ $m->clave }}</td>
                <td>{{ $m->nombre }}</td>
                <td>@if ($m->controlado)<span class="etq rojo">Controlado</span>@else<span class="etq gris">Libre</span>@endif</td>
                <td>
                    <form method="post" action="/admin/medicamentos/{{ $m->id }}" class="fila">
                        @csrf
                        @method('PUT')
                        <input type="number" step="0.01" min="0" name="precio" value="{{ $m->precio }}" style="min-width:0;width:100px">
                        <label><input type="checkbox" name="controlado" value="1" style="min-width:0" {{ $m->controlado ? 'checked' : '' }}> Controlado</label>
                        <button class="btn chico" type="submit">Guardar</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="4" class="vacio">No hay medicamentos</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
