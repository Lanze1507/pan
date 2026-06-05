@extends('layouts.app')

@section('content')
<div class="top">
    <div>
        <h1>Clientes</h1>
        <div class="muted">Directorio para ventas y pedidos</div>
    </div>
    <a class="btn primary" href="{{ route('customers.create') }}">Nuevo cliente</a>
</div>

<form class="actions" method="get" style="margin-bottom: 14px;">
    <input name="search" value="{{ request('search') }}" placeholder="Buscar cliente, NIT o telefono">
    <button class="btn" type="submit">Buscar</button>
</form>

<table>
    <thead><tr><th>Cliente</th><th>NIT</th><th>Telefono</th><th>Email</th><th></th></tr></thead>
    <tbody>
    @forelse ($customers as $customer)
        <tr>
            <td><strong>{{ $customer->name }}</strong><div class="muted">{{ $customer->address }}</div></td>
            <td>{{ $customer->nit }}</td>
            <td>{{ $customer->phone }}</td>
            <td>{{ $customer->email }}</td>
            <td class="actions">
                <a class="btn" href="{{ route('customers.show', $customer) }}">Ver</a>
                <a class="btn" href="{{ route('customers.edit', $customer) }}">Editar</a>
                <form method="post" action="{{ route('customers.destroy', $customer) }}">
                    @csrf @method('DELETE')
                    <button class="btn danger" type="submit">Eliminar</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="5">No hay clientes registrados.</td></tr>
    @endforelse
    </tbody>
</table>
<div class="pagination">{{ $customers->links() }}</div>
@endsection
