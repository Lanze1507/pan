@extends('layouts.app')

@section('content')
<div class="top"><h1>Nuevo producto</h1></div>
<form class="form card" method="post" action="{{ route('products.store') }}">
    @include('products._form', ['product' => null])
</form>
@endsection
