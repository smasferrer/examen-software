@extends('layouts.template')

@section('content')
<x-ui.card title="Nuevo producto">
  <form action="{{ route('productos.store') }}" method="POST">
    @include('productos._form', ['btnText' => 'Crear'])
  </form>
</x-ui.card>
@endsection