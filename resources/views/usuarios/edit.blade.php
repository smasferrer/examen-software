@extends('layouts.template')

@section('content')
<x-ui.card title="Editar usuario">
  <form action="{{ route('usuarios.update', $usuario) }}" method="POST">
    @method('PUT')
    @include('usuarios._form', ['btnText' => 'Actualizar'])
  </form>
</x-ui.card>
@endsection