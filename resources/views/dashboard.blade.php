@extends('layouts.app')

@section('content')
<div class="top">
    <div>
        <h1>Dashboard</h1>
        <div class="muted">Base administrativa para la panaderia</div>
    </div>
    <a class="btn primary" href="#">Listo para construir</a>
</div>

<section class="card empty">
    <div>
        <h2>Proyecto inicial configurado</h2>
        <p class="muted">
            Esta primera version deja Laravel 13 instalado, la conexion MySQL preparada para Laragon
            y el layout administrativo base. En los siguientes commits agregaremos migraciones, datos,
            productos, inventario, ventas, pedidos y clientes.
        </p>
    </div>
</section>

<div class="grid stats" style="margin-top: 16px;">
    <div class="card"><div class="stat-label">Productos</div><div class="stat-value">0</div></div>
    <div class="card"><div class="stat-label">Clientes</div><div class="stat-value">0</div></div>
    <div class="card"><div class="stat-label">Ventas</div><div class="stat-value">Q 0.00</div></div>
    <div class="card"><div class="stat-label">Pedidos</div><div class="stat-value">0</div></div>
</div>
@endsection
