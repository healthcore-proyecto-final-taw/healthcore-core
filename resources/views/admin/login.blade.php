<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Entrar · Health-Core</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Urbanist:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; display: grid; place-items: center; padding: 16px; font-family: "Urbanist", system-ui, sans-serif; font-size: 14px; color: #16181d;
               background: linear-gradient(180deg, #c3ccd8 0%, #dde2e9 45%, #eef0f3 100%) fixed; }
        form { width: 100%; max-width: 380px; padding: 32px; background: #fff; border-radius: 26px; box-shadow: 0 10px 40px rgba(22,24,29,.08); }
        .logo { display: grid; place-items: center; width: 42px; height: 42px; margin-bottom: 22px; border-radius: 50%; background: #16181d; }
        .logo i { display: inline-block; width: 2px; margin: 0 1px; border-radius: 2px; background: #fff; }
        h1 { margin: 0 0 6px; font-size: 34px; font-weight: 300; letter-spacing: -0.02em; line-height: 1.1; }
        h1 span { color: #8a909c; }
        p { margin: 0 0 24px; color: #6c7280; }
        label { display: block; margin-bottom: 6px; font-size: 12px; font-weight: 500; color: #6c7280; }
        input { width: 100%; padding: 11px 14px; margin-bottom: 14px; border: 1px solid transparent; border-radius: 14px; background: #f3f4f6; font: inherit; outline: none; }
        input:focus { border-color: #aebcf5; background: #fff; }
        button { width: 100%; padding: 12px; margin-top: 6px; border: 0; border-radius: 22px; background: #16181d; color: #fff; font: inherit; font-weight: 500; cursor: pointer; }
        button:hover { background: #33363d; }
        .error { padding: 11px 14px; margin-bottom: 14px; border-radius: 14px; background: #fbe4d9; color: #9c4219; }
    </style>
</head>
<body>
<form method="post" action="/admin/login">
    @csrf
    <div class="logo"><span><i style="height:9px"></i><i style="height:16px"></i><i style="height:11px"></i><i style="height:16px"></i><i style="height:9px"></i></span></div>
    <h1>Health-Core <span>admin</span></h1>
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
