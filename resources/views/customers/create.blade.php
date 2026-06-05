@extends('layouts.app')

@section('content')
<div class="top"><h1>Nuevo cliente</h1></div>
<form class="form card" method="post" action="{{ route('customers.store') }}">
    @include('customers._form', ['customer' => null])
</form>
@endsection
