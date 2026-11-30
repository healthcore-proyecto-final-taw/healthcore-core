<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Entrar · Health-Core</title>
    <style>
        body { margin: 0; min-height: 100vh; display: grid; place-items: center; font-family: system-ui, -apple-system, "Segoe UI", sans-serif; font-size: 14px; background: #f3f6f8; color: #1d2b36; }
        form { width: 340px; padding: 30px; background: #fff; border: 1px solid #e1e8ec; border-radius: 12px; }
        h1 { margin: 0 0 4px; font-size: 22px; }
        p { margin: 0 0 20px; color: #6b7c88; }
        label { display: block; margin-bottom: 5px; font-size: 12px; font-weight: 600; color: #4b5d69; }
        input { width: 100%; padding: 9px 10px; margin-bottom: 14px; border: 1px solid #cbd6dc; border-radius: 7px; font: inherit; }
        button { width: 100%; padding: 10px; border: 0; border-radius: 7px; background: #0f766e; color: #fff; font: inherit; font-weight: 600; cursor: pointer; }
        .error { padding: 10px; margin-bottom: 14px; border-radius: 7px; background: #fdecea; color: #9a2b20; }
    </style>
</head>
<body>
<form method="post" action="/admin/login">
    @csrf
    <h1>Health-Core</h1>
    <p>Panel de administración del núcleo</p>
    @if ($errors->any())<div class="error">{{ $errors->first() }}</div>@endif
    <label>Correo</label>
    <input type="email" name="email" value="{{ old('email') }}" required autofocus>
    <label>Contraseña</label>
    <input type="password" name="password" required>
    <button type="submit">Entrar</button>
</form>
</body>
</html>
