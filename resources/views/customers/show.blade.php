@extends('layouts.app')

@section('content')
<div class="top">
    <div>
        <h1>{{ $customer->name }}</h1>
        <div class="muted">NIT {{ $customer->nit ?? 'Sin NIT' }}</div>
    </div>
    <div class="actions">
        <a class="btn" href="{{ route('customers.edit', $customer) }}">Editar</a>
        <a class="btn" href="{{ route('customers.index') }}">Volver</a>
    </div>
</div>

<section class="card">
    <h2>Datos del cliente</h2>
    <p>{{ $customer->phone }} · {{ $customer->email }}</p>
    <p class="muted">{{ $customer->address }}</p>
    <p>{{ $customer->notes }}</p>
</section>

<div class="grid" style="grid-template-columns: repeat(2, minmax(0, 1fr)); margin-top: 16px;">
    <section class="card">
        <h2>Ventas recientes</h2>
        <table>
            <thead><tr><th>Factura</th><th>Fecha</th><th>Total</th></tr></thead>
            <tbody>
            @forelse ($customer->sales as $sale)
                <tr><td>{{ $sale->invoice_number }}</td><td>{{ $sale->sold_at->format('d/m/Y') }}</td><td class="money">Q {{ number_format($sale->total, 2) }}</td></tr>
            @empty
                <tr><td colspan="3">Sin ventas.</td></tr>
            @endforelse
            </tbody>
        </table>
    </section>
    <section class="card">
        <h2>Pedidos recientes</h2>
        <table>
            <thead><tr><th>Pedido</th><th>Entrega</th><th>Total</th></tr></thead>
            <tbody>
            @forelse ($customer->orders as $order)
                <tr><td>{{ $order->order_number }}</td><td>{{ $order->delivery_date->format('d/m/Y') }}</td><td class="money">Q {{ number_format($order->total, 2) }}</td></tr>
            @empty
                <tr><td colspan="3">Sin pedidos.</td></tr>
            @endforelse
            </tbody>
        </table>
    </section>
</div>
@endsection
