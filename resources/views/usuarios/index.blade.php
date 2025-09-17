@extends('layouts.template')

@section('content')
<x-ui.card>
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Usuarios</h4>
    <a href="{{ route('usuarios.create') }}" class="btn btn-primary"><i class="ti ti-plus me-1"></i> Nuevo usuario</a>
  </div>  

  @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif

  <x-ui.table>
    <thead><tr>
      <th>ID</th><th>RUT</th><th>Nombre</th><th>Apellido</th><th>Email</th><th></th>
    </tr></thead>
    <tbody>
      @foreach($items as $u)
        <tr>
          <td>{{ $u->id }}</td>
          <td>{{ $u->rut }}</td>
          <td>{{ $u->nombre }}</td>
          <td>{{ $u->apellido }}</td>
          <td>{{ $u->email }}</td>
          <td class="text-end">
            <a href="{{ route('usuarios.show',$u) }}" class="btn btn-sm btn-secondary">Ver</a>
            <a href="{{ route('usuarios.edit',$u) }}" class="btn btn-sm btn-warning">Editar</a>
            <form action="{{ route('usuarios.destroy',$u) }}" method="POST" class="d-inline">
              @csrf @method('DELETE')
              <button class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar?')">Eliminar</button>
            </form>
          </td>
        </tr>
      @endforeach
    </tbody>
</x-ui.table>

  {{ $items->links() }}
</x-ui.card>
@endsection
