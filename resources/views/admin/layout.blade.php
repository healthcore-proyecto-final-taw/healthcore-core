<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo') · Health-Core</title>
    @yield('head')
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: system-ui, -apple-system, "Segoe UI", sans-serif; font-size: 14px; color: #1d2b36; background: #f3f6f8; }
        a { color: #0f766e; text-decoration: none; }
        nav { position: fixed; top: 0; bottom: 0; left: 0; width: 210px; padding: 22px 14px; background: #12343b; color: #cfe3e6; }
        nav .marca { display: block; margin: 0 8px 26px; color: #fff; font-size: 18px; font-weight: 700; }
        nav a.link { display: block; padding: 10px 12px; margin-bottom: 4px; border-radius: 8px; color: #b7d0d4; }
        nav a.link:hover, nav a.link.activo { background: #1d4a52; color: #fff; }
        nav form { position: absolute; bottom: 20px; left: 14px; right: 14px; font-size: 12px; }
        nav button { margin-top: 6px; padding: 0; border: 0; background: none; color: #7fd1c7; cursor: pointer; font: inherit; }
        main { margin-left: 210px; padding: 30px 36px; }
        h1 { margin: 0 0 4px; font-size: 24px; }
        .sub { margin: 0 0 22px; color: #6b7c88; }
        .caja { background: #fff; border: 1px solid #e1e8ec; border-radius: 10px; padding: 18px; margin-bottom: 18px; }
        .caja h2 { margin: 0 0 14px; font-size: 16px; }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 8px 10px; font-size: 11px; text-transform: uppercase; color: #6b7c88; border-bottom: 1px solid #e1e8ec; }
        td { padding: 10px; border-bottom: 1px solid #eef2f4; }
        tr:last-child td { border-bottom: 0; }
        .fila { display: flex; flex-wrap: wrap; gap: 12px; align-items: flex-end; }
        .campo { display: flex; flex-direction: column; gap: 5px; }
        .campo label { font-size: 12px; color: #4b5d69; font-weight: 600; }
        input, select { padding: 8px 10px; border: 1px solid #cbd6dc; border-radius: 7px; font: inherit; min-width: 160px; }
        .btn { padding: 9px 14px; border: 0; border-radius: 7px; background: #0f766e; color: #fff; font: inherit; font-weight: 600; cursor: pointer; }
        .btn.rojo { background: #b42318; }
        .btn.chico { padding: 5px 10px; font-size: 12px; }
        .etq { display: inline-block; padding: 2px 8px; border-radius: 20px; font-size: 11px; font-weight: 700; background: #e6f4f1; color: #0f766e; }
        .etq.rojo { background: #fdecea; color: #b42318; }
        .etq.gris { background: #edf0f2; color: #64748b; }
        .aviso { padding: 12px 14px; margin-bottom: 18px; border-radius: 8px; background: #e6f4f1; color: #0f5e57; }
        .aviso.error { background: #fdecea; color: #9a2b20; }
        .clave { display: block; margin-top: 6px; font-family: monospace; font-size: 14px; word-break: break-all; }
        .vacio { color: #6b7c88; text-align: center; padding: 20px; }
        .caja { overflow-x: auto; }

        /* en pantallas chicas el menu pasa arriba */
        @media (max-width: 800px) {
            nav { position: static; width: auto; padding: 12px 14px; display: flex; flex-wrap: wrap; align-items: center; gap: 4px; }
            nav .marca { margin: 0 12px 0 0; width: 100%; margin-bottom: 8px; }
            nav a.link { margin: 0; padding: 7px 10px; }
            nav form { position: static; width: 100%; margin-top: 8px; }
            main { margin-left: 0; padding: 20px 14px; }
            input:not([type=checkbox]), select { min-width: 0; width: 100%; }
            .fila { flex-direction: column; align-items: stretch; }
        }
    </style>
</head>
<body>
<nav>
    <span class="marca">Health-Core</span>
    <a class="link {{ request()->is('admin/nodos*') ? 'activo' : '' }}" href="/admin/nodos">Nodos y API Keys</a>
    <a class="link {{ request()->is('admin/medicos*') ? 'activo' : '' }}" href="/admin/medicos">Médicos</a>
    <a class="link {{ request()->is('admin/medicamentos*') ? 'activo' : '' }}" href="/admin/medicamentos">Medicamentos</a>
    <a class="link {{ request()->is('admin/auditoria*') ? 'activo' : '' }}" href="/admin/auditoria">Auditoría</a>
    <form method="post" action="/admin/logout">
        @csrf
        {{ auth()->user()->email }}<br>
        <button type="submit">Cerrar sesión</button>
    </form>
</nav>
<main>
    @if (session('ok'))<div class="aviso">{{ session('ok') }}</div>@endif
    @if ($errors->any())<div class="aviso error">{{ $errors->first() }}</div>@endif
    @yield('contenido')
</main>
</body>
</html>
