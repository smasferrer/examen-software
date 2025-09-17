@csrf
<div class="row g-3">
  <div class="col-md-4">
    <label class="form-label">RUT Empresa</label>
    <input type="text" name="rut_empresa"
           value="{{ old('rut_empresa', $cliente->rut_empresa ?? '') }}"
           class="form-control @error('rut_empresa') is-invalid @enderror">
    @error('rut_empresa') <div class="invalid-feedback">{{ $message }}</div> @enderror
  </div>

  <div class="col-md-8">
    <label class="form-label">Razón social</label>
    <input type="text" name="razon_social"
           value="{{ old('razon_social', $cliente->razon_social ?? '') }}"
           class="form-control @error('razon_social') is-invalid @enderror">
    @error('razon_social') <div class="invalid-feedback">{{ $message }}</div> @enderror
  </div>

  <div class="col-md-4">
    <label class="form-label">Rubro</label>
    <input type="text" name="rubro"
           value="{{ old('rubro', $cliente->rubro ?? '') }}"
           class="form-control @error('rubro') is-invalid @enderror">
    @error('rubro') <div class="invalid-feedback">{{ $message }}</div> @enderror
  </div>

  <div class="col-md-4">
    <label class="form-label">Teléfono</label>
    <input type="text" name="telefono"
           value="{{ old('telefono', $cliente->telefono ?? '') }}"
           class="form-control @error('telefono') is-invalid @enderror">
    @error('telefono') <div class="invalid-feedback">{{ $message }}</div> @enderror
  </div>

  <div class="col-md-4">
    <label class="form-label">Dirección</label>
    <input type="text" name="direccion"
           value="{{ old('direccion', $cliente->direccion ?? '') }}"
           class="form-control @error('direccion') is-invalid @enderror">
    @error('direccion') <div class="invalid-feedback">{{ $message }}</div> @enderror
  </div>

  <div class="col-md-6">
    <label class="form-label">Contacto (nombre)</label>
    <input type="text" name="contacto_nombre"
           value="{{ old('contacto_nombre', $cliente->contacto_nombre ?? '') }}"
           class="form-control @error('contacto_nombre') is-invalid @enderror">
    @error('contacto_nombre') <div class="invalid-feedback">{{ $message }}</div> @enderror
  </div>

  <div class="col-md-6">
    <label class="form-label">Contacto (email)</label>
    <input type="email" name="contacto_email"
           value="{{ old('contacto_email', $cliente->contacto_email ?? '') }}"
           class="form-control @error('contacto_email') is-invalid @enderror">
    @error('contacto_email') <div class="invalid-feedback">{{ $message }}</div> @enderror
  </div>
</div>

<div class="mt-4 d-flex gap-2">
  <a href="{{ route('clientes.index') }}" class="btn btn-outline-secondary">Cancelar</a>
  <button class="btn btn-primary">{{ $btnText ?? 'Guardar' }}</button>
</div>