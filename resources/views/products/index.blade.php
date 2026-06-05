@extends('layouts.app')

@section('content')
<div class="top">
    <div>
        <h1>Productos</h1>
        <div class="muted">Catalogo, precios en quetzales y existencias</div>
    </div>
    <a class="btn primary" href="{{ route('products.create') }}">Nuevo producto</a>
</div>

<form class="actions" method="get" style="margin-bottom: 14px;">
    <input name="search" value="{{ request('search') }}" placeholder="Buscar por nombre o SKU">
    <button class="btn" type="submit">Buscar</button>
</form>

<table>
    <thead><tr><th>Producto</th><th>Categoria</th><th>Precio</th><th>Stock</th><th>Estado</th><th></th></tr></thead>
    <tbody>
    @forelse ($products as $product)
        <tr>
            <td><strong>{{ $product->name }}</strong><div class="muted">{{ $product->sku }}</div></td>
            <td>{{ $product->category->name }}</td>
            <td class="money">Q {{ number_format($product->price, 2) }}</td>
            <td><span class="badge {{ $product->low_stock ? 'bad' : 'ok' }}">{{ $product->stock }} {{ $product->unit }}</span></td>
            <td>{{ $product->is_active ? 'Activo' : 'Inactivo' }}</td>
            <td class="actions">
                <a class="btn" href="{{ route('products.show', $product) }}">Ver</a>
                <a class="btn" href="{{ route('products.edit', $product) }}">Editar</a>
                <form method="post" action="{{ route('products.destroy', $product) }}">
                    @csrf @method('DELETE')
                    <button class="btn danger" type="submit">Eliminar</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="6">No hay productos registrados.</td></tr>
    @endforelse
    </tbody>
</table>
<div class="pagination">{{ $products->links() }}</div>
@endsection
