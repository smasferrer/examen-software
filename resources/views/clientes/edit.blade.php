@extends('layouts.template')

@section('content')
<x-ui.card title="Editar cliente">
  <form action="{{ route('clientes.update', $cliente) }}" method="POST">
    @method('PUT')
    @include('clientes._form', ['btnText' => 'Actualizar'])
  </form>
</x-ui.card>
@endsection