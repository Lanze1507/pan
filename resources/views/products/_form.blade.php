@csrf
<div class="fields">
    <label>Categoria
        <select name="category_id" required>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id ?? '') == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
    </label>
    <label>SKU
        <input name="sku" value="{{ old('sku', $product->sku ?? '') }}" required>
    </label>
    <label>Nombre
        <input name="name" value="{{ old('name', $product->name ?? '') }}" required>
    </label>
    <label>Unidad
        <input name="unit" value="{{ old('unit', $product->unit ?? 'unidad') }}" required>
    </label>
    <label>Precio venta (Q)
        <input type="number" step="0.01" min="0" name="price" value="{{ old('price', $product->price ?? '') }}" required>
    </label>
    <label>Costo (Q)
        <input type="number" step="0.01" min="0" name="cost" value="{{ old('cost', $product->cost ?? '') }}" required>
    </label>
    <label>Stock
        <input type="number" min="0" name="stock" value="{{ old('stock', $product->stock ?? 0) }}" required>
    </label>
    <label>Stock minimo
        <input type="number" min="0" name="minimum_stock" value="{{ old('minimum_stock', $product->minimum_stock ?? 5) }}" required>
    </label>
    <label class="full">Descripcion
        <textarea name="description">{{ old('description', $product->description ?? '') }}</textarea>
    </label>
    <label>
        <span><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active ?? true))> Activo</span>
    </label>
</div>
<div class="actions">
    <button class="btn primary" type="submit">Guardar</button>
    <a class="btn" href="{{ route('products.index') }}">Cancelar</a>
</div>
