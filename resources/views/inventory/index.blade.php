@extends('layouts.app')

@section('content')
<div class="top">
    <div>
        <h1>Inventario</h1>
        <div class="muted">Entradas, salidas y ajustes de stock</div>
    </div>
    <a class="btn primary" href="{{ route('inventory.create') }}">Nuevo movimiento</a>
</div>

<table>
    <thead><tr><th>Fecha</th><th>Producto</th><th>Tipo</th><th>Cantidad</th><th>Antes</th><th>Despues</th><th>Motivo</th></tr></thead>
    <tbody>
    @forelse ($movements as $movement)
        <tr>
            <td>{{ $movement->moved_at->format('d/m/Y H:i') }}</td>
            <td>{{ $movement->product->name }}</td>
            <td><span class="badge">{{ ucfirst($movement->type) }}</span></td>
            <td>{{ $movement->quantity }}</td>
            <td>{{ $movement->stock_before }}</td>
            <td>{{ $movement->stock_after }}</td>
            <td>{{ $movement->reason }}<div class="muted">{{ $movement->reference }}</div></td>
        </tr>
    @empty
        <tr><td colspan="7">No hay movimientos registrados.</td></tr>
    @endforelse
    </tbody>
</table>
<div class="pagination">{{ $movements->links() }}</div>
@endsection
