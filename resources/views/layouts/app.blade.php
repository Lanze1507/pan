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
        .money { font-weight: 800; white-space: nowrap; }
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
        .btn.danger { color: #b42318; }
        .actions { display: flex; gap: 8px; align-items: center; flex-wrap: wrap; }
        .alert {
            padding: 12px 14px;
            border-radius: 8px;
            margin-bottom: 16px;
            background: #ecfdf3;
            color: #166534;
            border: 1px solid #abefc6;
        }
        .errors {
            padding: 12px 14px;
            border-radius: 8px;
            margin-bottom: 16px;
            background: #fef3f2;
            color: #b42318;
            border: 1px solid #fecdca;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 8px;
            overflow: hidden;
        }
        th, td {
            padding: 12px;
            border-bottom: 1px solid var(--line);
            text-align: left;
            vertical-align: top;
        }
        th {
            background: #f9fafb;
            color: var(--muted);
            font-size: 12px;
            text-transform: uppercase;
        }
        tr:last-child td { border-bottom: 0; }
        .badge {
            display: inline-flex;
            padding: 4px 8px;
            border-radius: 999px;
            background: var(--soft);
            color: var(--brand);
            font-size: 12px;
            font-weight: 800;
        }
        .badge.bad { background: #fef3f2; color: #b42318; }
        .badge.ok { background: #ecfdf3; color: #166534; }
        .form { display: grid; gap: 14px; max-width: 980px; }
        .fields { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; }
        label { display: grid; gap: 6px; font-weight: 700; font-size: 14px; }
        input, select, textarea {
            width: 100%;
            min-height: 40px;
            border: 1px solid var(--line);
            border-radius: 7px;
            padding: 9px 10px;
            font: inherit;
            background: #fff;
        }
        textarea { min-height: 90px; }
        .full { grid-column: 1 / -1; }
        .pagination { margin-top: 16px; }
        .pagination nav { display: flex; flex-direction: column; gap: 10px; font-size: 13px; color: var(--muted); }
        .pagination nav > div:first-child { display: none; }
        .pagination nav > div:last-child { display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; }
        .pagination p { margin: 0; }
        .pagination span[aria-current="page"] span,
        .pagination a,
        .pagination nav > div:last-child span > span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 34px;
            height: 34px;
            padding: 0 10px;
            border: 1px solid var(--line);
            background: #fff;
            border-radius: 7px;
            font-size: 13px;
            line-height: 1;
        }
        .pagination span[aria-current="page"] span { background: var(--brand); border-color: var(--brand); color: #fff; font-weight: 800; }
        .pagination a:hover { border-color: var(--brand); color: var(--brand); }
        .pagination svg { width: 16px; height: 16px; }
        .pagination .hidden { display: flex; gap: 6px; align-items: center; flex-wrap: wrap; }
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
                <a class="{{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">Dashboard</a>
                <a class="{{ request()->routeIs('products.*') ? 'active' : '' }}" href="{{ route('products.index') }}">Productos</a>
                <a class="{{ request()->routeIs('inventory.*') ? 'active' : '' }}" href="{{ route('inventory.index') }}">Inventario</a>
                <a href="#">Ventas</a>
                <a href="#">Pedidos</a>
                <a class="{{ request()->routeIs('customers.*') ? 'active' : '' }}" href="{{ route('customers.index') }}">Clientes</a>
            </nav>
        </aside>
        <main>
            @if (session('success'))
                <div class="alert">{{ session('success') }}</div>
            @endif
            @if ($errors->any())
                <div class="errors">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif
            @yield('content')
        </main>
    </div>
</body>
</html>
