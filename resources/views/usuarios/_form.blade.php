@php($isEdit = isset($usuario))
@csrf
<div class="row g-3">
  <div class="col-md-3">
    <label class="form-label">RUT</label>
    <input type="text" name="rut"
           value="{{ old('rut', $usuario->rut ?? '') }}"
           class="form-control @error('rut') is-invalid @enderror">
    @error('rut') <div class="invalid-feedback">{{ $message }}</div> @enderror
  </div>

  <div class="col-md-3">
    <label class="form-label">Nombre</label>
    <input type="text" name="nombre"
           value="{{ old('nombre', $usuario->nombre ?? '') }}"
           class="form-control @error('nombre') is-invalid @enderror">
    @error('nombre') <div class="invalid-feedback">{{ $message }}</div> @enderror
  </div>

  <div class="col-md-3">
    <label class="form-label">Apellido</label>
    <input type="text" name="apellido"
           value="{{ old('apellido', $usuario->apellido ?? '') }}"
           class="form-control @error('apellido') is-invalid @enderror">
    @error('apellido') <div class="invalid-feedback">{{ $message }}</div> @enderror
  </div>

  <div class="col-md-3">
    <label class="form-label">Alias / Nombre a mostrar</label>
    <input type="text" name="name"
           value="{{ old('name', $usuario->name ?? '') }}"
           class="form-control @error('name') is-invalid @enderror">
    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
  </div>

  <div class="col-md-6">
    <label class="form-label">Email</label>
    <input type="email" name="email"
           value="{{ old('email', $usuario->email ?? '') }}"
           class="form-control @error('email') is-invalid @enderror">
    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
  </div>

  <div class="col-md-3">
    <label class="form-label">Password {{ $isEdit ? '(opcional)' : '' }}</label>
    <input type="password" name="password"
           @if(!$isEdit) required @endif
           class="form-control @error('password') is-invalid @enderror">
    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
    @if($isEdit)
      <small class="text-muted">Déjalo en blanco para no cambiarlo.</small>
    @endif
  </div>

  <div class="col-md-3">
    <label class="form-label">Confirmación</label>
    <input type="password" name="password_confirmation" @if(!$isEdit) required @endif
           class="form-control">
  </div>
</div>

<div class="mt-4 d-flex gap-2">
  <a href="{{ route('usuarios.index') }}" class="btn btn-outline-secondary">Cancelar</a>
  <button class="btn btn-primary">{{ $btnText ?? 'Guardar' }}</button>
</div>