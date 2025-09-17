@extends('layouts.template')

@section('content')
<x-ui.card>
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Productos</h4>
    <a href="{{ route('productos.create') }}" class="btn btn-primary">
      <i class="ti ti-plus me-1"></i> Nuevo producto
    </a>
  </div>
  <x-ui.table>
    <thead>
      <tr>
        <th>ID</th>
        <th>SKU</th>
        <th>Nombre</th>
        <th class="text-end">Precio Neto</th>
        <th class="text-end">Precio Venta</th>
        <th class="text-center">Stock</th>
        <th class="text-end">Acciones</th>
      </tr>
    </thead>
    <tbody>
    @forelse($items as $p)
      <tr>
        <td>{{ $p->id }}</td>
        <td class="text-muted">{{ $p->sku }}</td>
        <td>{{ $p->nombre }}</td>
        <td class="text-end">${{ number_format($p->precio_neto,0,',','.') }}</td>
        <td class="text-end">${{ number_format($p->precio_venta,0,',','.') }}</td>
        <td class="text-center">{{ $p->stock_actual }}</td>
        <td>
          <x-ui.actions>
            <a href="{{ route('productos.show',$p) }}" class="btn btn-sm btn-outline-secondary">Ver</a>
            <a href="{{ route('productos.edit',$p) }}" class="btn btn-sm btn-primary">Editar</a>
            <form action="{{ route('productos.destroy',$p) }}" method="POST" onsubmit="return confirm('¿Eliminar producto?')">
              @csrf @method('DELETE')
              <button class="btn btn-sm btn-danger">Eliminar</button>
            </form>
          </x-ui.actions>
        </td>
      </tr>
    @empty
      <tr><td colspan="7" class="text-center text-muted py-4">No hay productos aún.</td></tr>
    @endforelse
    </tbody>
  </x-ui.table>

  <div class="mt-3">{{ $items->links() }}</div>
</x-ui.card>
@endsection
