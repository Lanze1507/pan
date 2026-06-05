@extends('layouts.app')

@section('content')
<div class="top">
    <div>
        <h1>{{ $product->name }}</h1>
        <div class="muted">{{ $product->sku }} · {{ $product->category->name }}</div>
    </div>
    <div class="actions">
        <a class="btn" href="{{ route('products.edit', $product) }}">Editar</a>
        <a class="btn" href="{{ route('products.index') }}">Volver</a>
    </div>
</div>

<div class="grid stats">
    <div class="card"><div class="stat-label">Precio</div><div class="stat-value">Q {{ number_format($product->price, 2) }}</div></div>
    <div class="card"><div class="stat-label">Costo</div><div class="stat-value">Q {{ number_format($product->cost, 2) }}</div></div>
    <div class="card"><div class="stat-label">Stock</div><div class="stat-value">{{ $product->stock }}</div></div>
    <div class="card"><div class="stat-label">Minimo</div><div class="stat-value">{{ $product->minimum_stock }}</div></div>
</div>

<section class="card" style="margin-top: 16px;">
    <h2>Movimientos recientes</h2>
    <table>
        <thead><tr><th>Fecha</th><th>Tipo</th><th>Cantidad</th><th>Antes</th><th>Despues</th><th>Referencia</th></tr></thead>
        <tbody>
        @forelse ($product->inventoryMovements as $movement)
            <tr>
                <td>{{ $movement->moved_at->format('d/m/Y H:i') }}</td>
                <td>{{ ucfirst($movement->type) }}</td>
                <td>{{ $movement->quantity }}</td>
                <td>{{ $movement->stock_before }}</td>
                <td>{{ $movement->stock_after }}</td>
                <td>{{ $movement->reference }}</td>
            </tr>
        @empty
            <tr><td colspan="6">Sin movimientos.</td></tr>
        @endforelse
        </tbody>
    </table>
</section>
@endsection
