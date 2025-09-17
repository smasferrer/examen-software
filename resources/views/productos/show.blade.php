@extends('layouts.template')

@section('content')
<x-ui.card :title="'Producto #'.$producto->id">
  <div class="row">
    <div class="col-md-4">
      <img src="{{ $producto->imagen_url }}" class="img-fluid rounded border">
    </div>
    <div class="col-md-8">
      <dl class="row">
        <dt class="col-sm-3">SKU</dt>          <dd class="col-sm-9">{{ $producto->sku }}</dd>
        <dt class="col-sm-3">Nombre</dt>       <dd class="col-sm-9">{{ $producto->nombre }}</dd>
        <dt class="col-sm-3">Precio neto</dt>  <dd class="col-sm-9">${{ number_format($producto->precio_neto,0,',','.') }}</dd>
        <dt class="col-sm-3">Precio venta</dt> <dd class="col-sm-9">${{ number_format($producto->precio_venta,0,',','.') }}</dd>
        <dt class="col-sm-3">Stock</dt>        <dd class="col-sm-9">{{ $producto->stock_actual }}</dd>
      </dl>
      <x-ui.actions>
        <a href="{{ route('productos.edit',$producto) }}" class="btn btn-primary">Editar</a>
        <a href="{{ route('productos.index') }}" class="btn btn-outline-secondary">Volver</a>
      </x-ui.actions>
    </div>
  </div>
</x-ui.card>
@endsection