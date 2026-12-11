<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Práctica Login') - {{ config('app.name') }}</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: system-ui, Segoe UI, Arial, sans-serif; background: #f4f6f9; color: #1f2937; }
        header { background: #1F3A5F; color: #fff; padding: 14px 32px; display: flex; justify-content: space-between; align-items: center; }
        header a.logo { color: #fff; text-decoration: none; font-weight: 700; font-size: 18px; }
        nav { display: flex; gap: 10px; align-items: center; }
        .btn { display: inline-block; padding: 8px 16px; border-radius: 6px; border: 1px solid transparent; font-size: 14px; cursor: pointer; text-decoration: none; font-family: inherit; }
        .btn-primary { background: #fff; color: #1F3A5F; }
        .btn-outline { border-color: #fff; color: #fff; background: transparent; }
        .btn-blue { background: #1F3A5F; color: #fff; width: 100%; padding: 10px; }
        .saludo { margin-right: 6px; }
        main { max-width: 960px; margin: 40px auto; padding: 0 20px; }
        .card { background: #fff; border-radius: 10px; padding: 28px; box-shadow: 0 1px 3px rgba(0,0,0,.08); max-width: 420px; margin: 0 auto; }
        .card.wide { max-width: none; }
        h1 { margin-top: 0; color: #1F3A5F; }
        label { display: block; margin: 14px 0 6px; font-size: 14px; font-weight: 600; }
        input { width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 14px; }
        .error { color: #b91c1c; font-size: 13px; margin-top: 4px; }
        .ok { background: #dcfce7; color: #166534; padding: 10px; border-radius: 6px; margin-bottom: 12px; font-size: 14px; }
        .muted { color: #64748b; font-size: 14px; }
        code { background: #eef2f7; padding: 2px 6px; border-radius: 4px; word-break: break-all; }
        form.inline { display: inline; }
    </style>
</head>
<body>
    <header>
        <a href="{{ route('home') }}" class="logo">{{ config('app.name') }}</a>
        <nav>
            @if (session('token'))
                <span class="saludo">Hola, {{ session('name') }}</span>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="btn btn-outline">Cerrar sesión</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-primary">Iniciar sesión</a>
                <a href="{{ route('register') }}" class="btn btn-outline">Crear cuenta</a>
            @endif
        </nav>
    </header>

    <main>
        @yield('content')
    </main>
</body>
</html>
