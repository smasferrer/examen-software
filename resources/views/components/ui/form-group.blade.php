@props(['label' => null, 'for' => null, 'help' => null])
<div class="mb-3">
  @if($label)
    <label for="{{ $for }}" class="form-label">{{ $label }}</label>
  @endif
  {{ $slot }}
  @if($help)
    <div class="form-text">{{ $help }}</div>
  @endif
  @error($for) <div class="text-danger small mt-1">{{ $message }}</div> @enderror
</div>