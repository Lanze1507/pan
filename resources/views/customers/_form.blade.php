@csrf
<div class="fields">
    <label>Nombre
        <input name="name" value="{{ old('name', $customer->name ?? '') }}" required>
    </label>
    <label>NIT
        <input name="nit" value="{{ old('nit', $customer->nit ?? '') }}">
    </label>
    <label>Telefono
        <input name="phone" value="{{ old('phone', $customer->phone ?? '') }}">
    </label>
    <label>Email
        <input type="email" name="email" value="{{ old('email', $customer->email ?? '') }}">
    </label>
    <label class="full">Direccion
        <input name="address" value="{{ old('address', $customer->address ?? '') }}">
    </label>
    <label class="full">Notas
        <textarea name="notes">{{ old('notes', $customer->notes ?? '') }}</textarea>
    </label>
</div>
<div class="actions">
    <button class="btn primary" type="submit">Guardar</button>
    <a class="btn" href="{{ route('customers.index') }}">Cancelar</a>
</div>
