@extends('layouts.app')

@section('content')
<div class="top"><h1>Editar cliente</h1></div>
<form class="form card" method="post" action="{{ route('customers.update', $customer) }}">
    @method('PUT')
    @include('customers._form')
</form>
@endsection
