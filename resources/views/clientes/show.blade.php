@extends('layouts.template')

@section('content')
<x-ui.card title="Detalle cliente">
  <div class="row g-3">
    <div class="col-md-3"><strong>ID</strong><div>{{ $cliente->id }}</div></div>
    <div class="col-md-3"><strong>RUT Empresa</strong><div>{{ $cliente->rut_empresa }}</div></div>
    <div class="col-md-3"><strong>Razón Social</strong><div>{{ $cliente->razon_social }}</div></div>

    <div class="col-md-3"><strong>Rubro</strong><div>{{ $cliente->rubro }}</div></div>
    <div class="col-md-3"><strong>Teléfono</strong><div>{{ $cliente->telefono }}</div></div>
    <div class="col-md-3"><strong>Dirección</strong><div>{{ $cliente->direccion }}</div></div>

    <div class="col-md-3"><strong>Contacto</strong><div>{{ $cliente->contacto_nombre }}</div></div>
    <div class="col-md-3"><strong>Email contacto</strong><div>{{ $cliente->contacto_email }}</div></div>
  </div>

  <div class="mt-4">
    <a href="{{ route('clientes.index') }}" class="btn btn-outline-secondary">Volver</a>
  </div>
</x-ui.card>
@endsection