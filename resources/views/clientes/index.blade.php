@extends('layouts.template')

@section('content')
<x-ui.card>
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Clientes</h4>
    <a href="{{ route('clientes.create') }}" class="btn btn-primary">
      <i class="ti ti-plus me-1"></i> Nuevo cliente
    </a>
  </div>

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  <div class="table-responsive">
    <table class="table table-hover align-middle">
      <thead>
        <tr>
          <th>ID</th>
          <th>RUT Empresa</th>
          <th>Razón Social</th>
          <th>Rubro</th>
          <th>Teléfono</th>
          <th>Contacto</th>
          <th class="text-end">Acciones</th>
        </tr>
      </thead>
      <tbody>
        @forelse($items as $c)
          <tr>
            <td>{{ $c->id }}</td>
            <td>{{ $c->rut_empresa }}</td>
            <td>{{ $c->razon_social }}</td>
            <td>{{ $c->rubro }}</td>
            <td>{{ $c->telefono }}</td>
            <td>
              {{ $c->contacto_nombre }}<br>
              <small class="text-muted">{{ $c->contacto_email }}</small>
            </td>
            <td class="text-end">
              <a href="{{ route('clientes.show', $c) }}" class="btn btn-sm btn-outline-secondary">Ver</a>
              <a href="{{ route('clientes.edit', $c) }}" class="btn btn-sm btn-warning">Editar</a>
              <form action="{{ route('clientes.destroy', $c) }}" method="POST" class="d-inline">
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar cliente?')">Eliminar</button>
              </form>
            </td>
          </tr>
        @empty
          <tr><td colspan="7" class="text-center text-muted">No hay clientes aún.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  {{ $items->links() }}
</x-ui.card>
@endsection