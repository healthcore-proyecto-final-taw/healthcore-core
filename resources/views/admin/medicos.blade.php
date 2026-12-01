@extends('admin.layout')
@section('titulo', 'Médicos')

@section('contenido')
<h1>Médicos <span>del sistema</span></h1>
<p class="sub">Solo los médicos activos pueden entrar al centro clínico.</p>

<div class="caja">
    <h2>Nuevo médico</h2>
    <form method="post" action="/admin/medicos" class="fila">
        @csrf
        <div class="campo"><label>Nombre</label><input name="nombre" value="{{ old('nombre') }}" required></div>
        <div class="campo"><label>Cédula</label><input name="cedula" value="{{ old('cedula') }}" required></div>
        <div class="campo"><label>Correo</label><input type="email" name="email" value="{{ old('email') }}" required></div>
        <div class="campo"><label>Contraseña</label><input type="password" name="password" required></div>
        <button class="btn" type="submit">Registrar</button>
    </form>
</div>

<div class="caja">
    <table>
        <thead>
            <tr><th>Nombre</th><th>Cédula</th><th>Correo</th><th>Estado</th><th></th></tr>
        </thead>
        <tbody>
        @forelse ($medicos as $m)
            <tr>
                <td>{{ $m->nombre }}</td>
                <td>{{ $m->cedula }}</td>
                <td>{{ $m->email }}</td>
                <td>@if ($m->activo)<span class="etq">Activo</span>@else<span class="etq gris">Inactivo</span>@endif</td>
                <td>
                    <form method="post" action="/admin/medicos/{{ $m->id }}/estado">
                        @csrf
                        <button class="btn chico {{ $m->activo ? 'rojo' : '' }}" type="submit">{{ $m->activo ? 'Desactivar' : 'Activar' }}</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="vacio">No hay médicos</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
