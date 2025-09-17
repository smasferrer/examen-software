@csrf
<div class="row g-3">
  <div class="col-md-3">
    <label class="form-label">SKU</label>
    <input type="text" name="sku"
           value="{{ old('sku', $producto->sku ?? '') }}"
           class="form-control @error('sku') is-invalid @enderror">
    @error('sku') <div class="invalid-feedback">{{ $message }}</div> @enderror
  </div>

  <div class="col-md-5">
    <label class="form-label">Nombre</label>
    <input type="text" name="nombre"
           value="{{ old('nombre', $producto->nombre ?? '') }}"
           class="form-control @error('nombre') is-invalid @enderror">
    @error('nombre') <div class="invalid-feedback">{{ $message }}</div> @enderror
  </div>

  <div class="col-md-4">
    <label class="form-label">Imagen (URL)</label>
    <input type="url" name="imagen_url"
           value="{{ old('imagen_url', $producto->imagen_url ?? '') }}"
           class="form-control @error('imagen_url') is-invalid @enderror">
    @error('imagen_url') <div class="invalid-feedback">{{ $message }}</div> @enderror
  </div>

  <div class="col-md-6">
    <label class="form-label">Descripción corta</label>
    <input type="text" name="descripcion_corta"
           value="{{ old('descripcion_corta', $producto->descripcion_corta ?? '') }}"
           class="form-control @error('descripcion_corta') is-invalid @enderror">
    @error('descripcion_corta') <div class="invalid-feedback">{{ $message }}</div> @enderror
  </div>

  <div class="col-md-6">
    <label class="form-label">Descripción larga</label>
    <textarea name="descripcion_larga" rows="3"
              class="form-control @error('descripcion_larga') is-invalid @enderror">{{ old('descripcion_larga', $producto->descripcion_larga ?? '') }}</textarea>
    @error('descripcion_larga') <div class="invalid-feedback">{{ $message }}</div> @enderror
  </div>

  <div class="col-md-3">
    <label class="form-label">Precio neto</label>
    <input type="number" name="precio_neto" min="0"
           value="{{ old('precio_neto', $producto->precio_neto ?? '') }}"
           class="form-control @error('precio_neto') is-invalid @enderror">
    @error('precio_neto') <div class="invalid-feedback">{{ $message }}</div> @enderror
  </div>

  <div class="col-md-3">
    <label class="form-label">Precio venta (opcional)</label>
    <input type="number" name="precio_venta" min="0"
           value="{{ old('precio_venta', $producto->precio_venta ?? '') }}"
           class="form-control @error('precio_venta') is-invalid @enderror">
    @error('precio_venta') <div class="invalid-feedback">{{ $message }}</div> @enderror
    <small class="text-muted">Si lo dejas vacío, se calcula 19% sobre neto.</small>
  </div>

  <div class="col-md-2">
    <label class="form-label">Stock actual</label>
    <input type="number" name="stock_actual" min="0"
           value="{{ old('stock_actual', $producto->stock_actual ?? 0) }}"
           class="form-control @error('stock_actual') is-invalid @enderror">
    @error('stock_actual') <div class="invalid-feedback">{{ $message }}</div> @enderror
  </div>

  <div class="col-md-2">
    <label class="form-label">Stock mínimo</label>
    <input type="number" name="stock_minimo" min="0"
           value="{{ old('stock_minimo', $producto->stock_minimo ?? 0) }}"
           class="form-control @error('stock_minimo') is-invalid @enderror">
    @error('stock_minimo') <div class="invalid-feedback">{{ $message }}</div> @enderror
  </div>

  <div class="col-md-2">
    <label class="form-label">Stock bajo</label>
    <input type="number" name="stock_bajo" min="0"
           value="{{ old('stock_bajo', $producto->stock_bajo ?? 0) }}"
           class="form-control @error('stock_bajo') is-invalid @enderror">
    @error('stock_bajo') <div class="invalid-feedback">{{ $message }}</div> @enderror
  </div>

  <div class="col-md-2">
    <label class="form-label">Stock alto</label>
    <input type="number" name="stock_alto" min="0"
           value="{{ old('stock_alto', $producto->stock_alto ?? 0) }}"
           class="form-control @error('stock_alto') is-invalid @enderror">
    @error('stock_alto') <div class="invalid-feedback">{{ $message }}</div> @enderror
  </div>
</div>

<div class="mt-4 d-flex gap-2">
  <a href="{{ route('productos.index') }}" class="btn btn-outline-secondary">Cancelar</a>
  <button class="btn btn-primary">{{ $btnText ?? 'Guardar' }}</button>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const neto = document.getElementById('precio_neto');
  const venta = document.getElementById('precio_venta');
  if (!neto || !venta) return;

  const calc = () => {
    if (!venta.value && neto.value) {
      const n = parseInt(neto.value, 10) || 0;
      venta.value = Math.round(n * 1.19);
    }
  };
  neto.addEventListener('change', calc);
  neto.addEventListener('keyup', calc);
});
</script>