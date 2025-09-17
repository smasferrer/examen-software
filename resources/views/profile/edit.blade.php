@extends('layouts.template')

@section('content')
<div class="row g-4">

  {{-- Datos de la cuenta --}}
  <div class="col-12">
    <x-ui.card title="Información de perfil">
      @if (session('status') === 'profile-updated')
        <div class="alert alert-success mb-3">Perfil actualizado correctamente.</div>
      @endif

      <form method="POST" action="{{ route('profile.update') }}" class="row g-3">
        @csrf
        @method('PATCH')

        <div class="col-md-6">
          <label class="form-label">Nombre</label>
          <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                 value="{{ old('name', $user->name) }}" required autofocus>
          @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-6">
          <label class="form-label">Email</label>
          <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                 value="{{ old('email', $user->email) }}" required>
          @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-12">
          <button class="btn btn-primary">Guardar</button>
        </div>
      </form>
    </x-ui.card>
  </div>

  {{-- Cambiar contraseña (Breeze expone la ruta password.update) --}}
  <div class="col-12">
    <x-ui.card title="Actualizar contraseña">
      @if (session('status') === 'password-updated')
        <div class="alert alert-success mb-3">Contraseña actualizada.</div>
      @endif

      <form method="POST" action="{{ route('password.update') }}" class="row g-3">
        @csrf
        @method('PUT')

        <div class="col-md-6">
          <label class="form-label">Contraseña actual</label>
          <input type="password" name="current_password" class="form-control @error('current_password') is-invalid @enderror" autocomplete="current-password">
          @error('current_password') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-3">
          <label class="form-label">Nueva contraseña</label>
          <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" autocomplete="new-password">
          @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-3">
          <label class="form-label">Confirmar contraseña</label>
          <input type="password" name="password_confirmation" class="form-control" autocomplete="new-password">
        </div>

        <div class="col-12">
          <button class="btn btn-primary">Guardar</button>
        </div>
      </form>
    </x-ui.card>
  </div>

  {{-- Eliminar cuenta --}}
  <div class="col-12">
    <x-ui.card title="Eliminar cuenta">
      <p class="text-muted mb-3">
        Una vez que elimines tu cuenta, todos tus datos serán eliminados permanentemente.
        Descarga cualquier información que quieras conservar.
      </p>

      <form method="POST" action="{{ route('profile.destroy') }}" onsubmit="return confirm('¿Seguro que deseas eliminar tu cuenta? Esta acción no se puede deshacer.')">
        @csrf
        @method('DELETE')

        <div class="row g-3 align-items-end">
          <div class="col-md-4">
            <label class="form-label">Confirma con tu contraseña</label>
            <input type="password" name="password" class="form-control @error('userDeletion.password') is-invalid @enderror">
            @error('userDeletion.password') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>
          <div class="col-md-8">
            <button class="btn btn-danger">Eliminar cuenta</button>
          </div>
        </div>
      </form>
    </x-ui.card>
  </div>

</div>
@endsection