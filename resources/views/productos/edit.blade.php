@extends('layouts.template')

@section('content')
<x-ui.card title="Editar producto">
  <form action="{{ route('productos.update', $producto) }}" method="POST">
    @method('PUT')
    @include('productos._form', ['btnText' => 'Actualizar'])
  </form>
</x-ui.card>
@endsection