@extends('layouts.template')

@section('content')
<x-ui.card>
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Detalle usuario</h4>
    <a href="{{ route('usuarios.create') }}" class="btn btn-primary mb-3"><i class="ti ti-plus me-1"></i> Nuevo usuario</a>
  </div>
<div class="container py-4">
  <dl class="row">
    <dt class="col-sm-2">ID</dt><dd class="col-sm-10">{{ $usuario->id }}</dd>
    <dt class="col-sm-2">RUT</dt><dd class="col-sm-10">{{ $usuario->rut }}</dd>
    <dt class="col-sm-2">Nombre</dt><dd class="col-sm-10">{{ $usuario->nombre }}</dd>
    <dt class="col-sm-2">Apellido</dt><dd class="col-sm-10">{{ $usuario->apellido }}</dd>
    <dt class="col-sm-2">Email</dt><dd class="col-sm-10">{{ $usuario->email }}</dd>
  </dl>
  <a href="{{ route('usuarios.index') }}" class="btn btn-secondary">Volver</a>
</div>
</x-ui.card>
@endsection