@extends('layouts.app')

@section('content')
<div class="top"><h1>Nuevo movimiento</h1></div>
<form class="form card" method="post" action="{{ route('inventory.store') }}">
    @csrf
    <div class="fields">
        <label>Producto
            <select name="product_id" required>
                @foreach ($products as $product)
                    <option value="{{ $product->id }}" @selected(old('product_id') == $product->id)>{{ $product->name }} - Stock {{ $product->stock }}</option>
                @endforeach
            </select>
        </label>
        <label>Tipo
            <select name="type" required>
                @foreach (['entrada', 'salida', 'ajuste'] as $type)
                    <option value="{{ $type }}" @selected(old('type') === $type)>{{ ucfirst($type) }}</option>
                @endforeach
            </select>
        </label>
        <label>Cantidad
            <input type="number" min="1" name="quantity" value="{{ old('quantity', 1) }}" required>
        </label>
        <label>Fecha
            <input type="datetime-local" name="moved_at" value="{{ old('moved_at', now()->format('Y-m-d\\TH:i')) }}" required>
        </label>
        <label>Motivo
            <input name="reason" value="{{ old('reason') }}" required>
        </label>
        <label>Referencia
            <input name="reference" value="{{ old('reference') }}">
        </label>
    </div>
    <div class="actions">
        <button class="btn primary" type="submit">Guardar movimiento</button>
        <a class="btn" href="{{ route('inventory.index') }}">Cancelar</a>
    </div>
</form>
@endsection
