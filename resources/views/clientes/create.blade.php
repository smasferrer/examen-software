@extends('layouts.template')

@section('content')
<x-ui.card title="Nuevo cliente">
  <form action="{{ route('clientes.store') }}" method="POST">
    @include('clientes._form', ['btnText' => 'Crear'])
  </form>
</x-ui.card>
@endsection