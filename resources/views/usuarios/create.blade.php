@extends('layouts.template')

@section('content')
<x-ui.card title="Nuevo usuario">
  <form action="{{ route('usuarios.store') }}" method="POST">
    @include('usuarios._form', ['btnText' => 'Crear'])
  </form>
</x-ui.card>
@endsection