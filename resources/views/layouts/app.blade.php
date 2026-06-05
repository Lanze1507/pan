<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Panaderia') }}</title>
    <style>
        :root {
            --ink: #1f2933;
            --muted: #667085;
            --line: #e4e7ec;
            --brand: #9a3412;
            --brand-dark: #7c2d12;
            --surface: #ffffff;
            --page: #f8fafc;
            --soft: #fff7ed;
        }

        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, Segoe UI, sans-serif;
            color: var(--ink);
            background: var(--page);
        }
        a { color: inherit; text-decoration: none; }
        .shell { display: grid; grid-template-columns: 240px 1fr; min-height: 100vh; }
        aside { background: #111827; color: #f9fafb; padding: 24px 18px; }
        .brand { font-size: 22px; font-weight: 800; margin-bottom: 26px; }
        nav a {
            display: block;
            padding: 11px 12px;
            border-radius: 8px;
            color: #d1d5db;
            margin-bottom: 5px;
        }
        nav a:hover, nav a.active { background: #374151; color: #fff; }
        main { padding: 28px; }
        .top {
            display: flex;
            justify-content: space-between;
            gap: 16px;
            align-items: center;
            margin-bottom: 22px;
        }
        h1 { margin: 0; font-size: 28px; }
        h2 { font-size: 18px; margin: 0 0 14px; }
        .muted { color: var(--muted); }
        .card {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 8px;
            padding: 20px;
        }
        .grid { display: grid; gap: 16px; }
        .stats { grid-template-columns: repeat(4, minmax(0, 1fr)); }
        .stat-label { color: var(--muted); font-size: 13px; }
        .stat-value { font-size: 28px; font-weight: 800; margin-top: 6px; }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 38px;
            padding: 8px 13px;
            border-radius: 7px;
            border: 1px solid var(--line);
            background: #fff;
            font-weight: 700;
        }
        .btn.primary { background: var(--brand); color: #fff; border-color: var(--brand); }
        .btn.primary:hover { background: var(--brand-dark); }
        .empty {
            min-height: 360px;
            display: grid;
            align-content: center;
            gap: 12px;
        }
        .empty p { max-width: 720px; line-height: 1.6; margin: 0; }

        @media (max-width: 900px) {
            .shell { grid-template-columns: 1fr; }
            aside { position: static; }
            main { padding: 18px; }
            .top { align-items: flex-start; flex-direction: column; }
            .stats { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <div class="shell">
        <aside>
            <div class="brand">Panaderia</div>
            <nav>
                <a class="active" href="{{ route('dashboard') }}">Dashboard</a>
                <a href="#">Productos</a>
                <a href="#">Inventario</a>
                <a href="#">Ventas</a>
                <a href="#">Pedidos</a>
                <a href="#">Clientes</a>
            </nav>
        </aside>
        <main>
            @yield('content')
        </main>
    </div>
</body>
</html>
