<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo') · Health-Core</title>
    @yield('head')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Urbanist:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; font-family: "Urbanist", system-ui, sans-serif; font-size: 14px; color: #16181d;
               background: linear-gradient(180deg, #c3ccd8 0%, #dde2e9 35%, #eef0f3 70%) fixed; }
        a { color: inherit; text-decoration: none; }

        header { display: flex; align-items: center; gap: 8px; padding: 18px 32px; }
        .marca { display: flex; align-items: center; gap: 10px; margin-right: 14px; font-size: 17px; font-weight: 500; }
        .logo { display: grid; place-items: center; width: 36px; height: 36px; border-radius: 50%; background: #16181d; }
        .logo i { display: inline-block; width: 2px; margin: 0 1px; border-radius: 2px; background: #fff; }
        .menu { display: flex; gap: 6px; }
        .menu a { padding: 8px 15px; border-radius: 20px; background: rgba(255,255,255,.75); font-weight: 500; white-space: nowrap; }
        .menu a:hover { background: #fff; }
        .menu a.activo { background: #16181d; color: #fff; }
        .usuario { display: flex; align-items: center; gap: 8px; margin-left: auto; }
        .usuario span { padding: 8px 14px; border-radius: 20px; background: rgba(255,255,255,.75); color: #5b616d; }
        .usuario button { padding: 8px 14px; border: 0; border-radius: 20px; background: #fff; font: inherit; font-weight: 500; cursor: pointer; }

        main { max-width: 1200px; margin: 0 auto; padding: 22px 32px 50px; }
        h1 { margin: 0 0 6px; font-size: 42px; font-weight: 300; letter-spacing: -0.02em; }
        h1 span { color: #8a909c; }
        .sub { margin: 0 0 26px; color: #6c7280; font-size: 15px; }
        .caja { background: #fff; border-radius: 22px; padding: 22px; margin-bottom: 16px; overflow-x: auto; box-shadow: 0 1px 2px rgba(22,24,29,.04); }
        .caja h2 { display: flex; align-items: center; gap: 8px; margin: 0 0 16px; font-size: 16px; font-weight: 600; }
        .caja h2 small { padding: 2px 9px; border-radius: 20px; background: #16181d; color: #fff; font-size: 11px; }

        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 8px 12px; font-size: 12px; font-weight: 500; color: #8a909c; border-bottom: 1px solid #eceef1; }
        td { padding: 13px 12px; border-bottom: 1px solid #f1f2f4; }
        tr:last-child td { border-bottom: 0; }
        tbody tr:hover td { background: #fafbfc; }

        .fila { display: flex; flex-wrap: wrap; gap: 12px; align-items: flex-end; }
        .campo { display: flex; flex-direction: column; gap: 6px; }
        .campo label { font-size: 12px; color: #6c7280; font-weight: 500; }
        input, select { padding: 10px 14px; border: 1px solid transparent; border-radius: 14px; background: #f3f4f6; font: inherit; min-width: 170px; outline: none; }
        input:focus, select:focus { border-color: #aebcf5; background: #fff; }
        input[type=checkbox] { min-width: 0; margin: 0; accent-color: #16181d; }
        label:has(input[type=checkbox]) { display: inline-flex; align-items: center; gap: 6px; min-height: 40px; color: #16181d !important; font-size: 14px !important; }
        td .fila { align-items: center; }
        .btn { padding: 10px 18px; border: 0; border-radius: 20px; background: #16181d; color: #fff; font: inherit; font-weight: 500; cursor: pointer; }
        .btn:hover { background: #33363d; }
        .btn.rojo { background: #fff; color: #c2541f; box-shadow: inset 0 0 0 1px #e9a585; }
        .btn.rojo:hover { background: #fdf1eb; }
        .btn.chico { padding: 6px 13px; font-size: 12px; }

        .etq { display: inline-block; padding: 3px 10px; border-radius: 20px; font-size: 12px; font-weight: 500; background: #e3e8fd; color: #3a4a9c; }
        .etq.rojo { background: #fbe4d9; color: #b8501f; }
        .etq.gris { background: #eef0f2; color: #6c7280; }
        .aviso { padding: 14px 18px; margin-bottom: 16px; border-radius: 18px; background: #e3e8fd; color: #2e3d85; }
        .aviso.error { background: #fbe4d9; color: #9c4219; }
        .clave { display: block; margin-top: 8px; padding: 10px 14px; border-radius: 12px; background: #fff; font-family: ui-monospace, monospace; font-size: 14px; word-break: break-all; }
        .vacio { color: #8a909c; text-align: center; padding: 24px; }

        /* en pantallas chicas el menu se recorre de lado */
        @media (max-width: 800px) {
            header { flex-wrap: wrap; padding: 14px; }
            .menu { order: 3; width: 100%; overflow-x: auto; scrollbar-width: none; }
            main { padding: 16px 14px 40px; }
            h1 { font-size: 32px; }
            .usuario span { display: none; }
            input:not([type=checkbox]), select { min-width: 0; width: 100%; }
            .fila { flex-direction: column; align-items: stretch; }
        }
    </style>
</head>
<body>
<header>
    <a class="marca" href="/admin/nodos">
        <span class="logo"><span><i style="height:8px"></i><i style="height:14px"></i><i style="height:10px"></i><i style="height:14px"></i><i style="height:8px"></i></span></span>
        Health-Core
    </a>
    <nav class="menu">
        <a class="{{ request()->is('admin/nodos*') ? 'activo' : '' }}" href="/admin/nodos">Nodos y API Keys</a>
        <a class="{{ request()->is('admin/medicos*') ? 'activo' : '' }}" href="/admin/medicos">Médicos</a>
        <a class="{{ request()->is('admin/medicamentos*') ? 'activo' : '' }}" href="/admin/medicamentos">Medicamentos</a>
        <a class="{{ request()->is('admin/auditoria*') ? 'activo' : '' }}" href="/admin/auditoria">Auditoría</a>
    </nav>
    <form class="usuario" method="post" action="/admin/logout">
        @csrf
        <span>{{ auth()->user()->email }}</span>
        <button type="submit">Cerrar sesión</button>
    </form>
</header>
<main>
    @if (session('ok'))<div class="aviso">{{ session('ok') }}</div>@endif
    @if ($errors->any())<div class="aviso error">{{ $errors->first() }}</div>@endif
    @yield('contenido')
</main>
</body>
</html>
