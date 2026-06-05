@extends('layouts.app')

@section('content')
<div class="top"><h1>Editar producto</h1></div>
<form class="form card" method="post" action="{{ route('products.update', $product) }}">
    @method('PUT')
    @include('products._form')
</form>
@endsection
