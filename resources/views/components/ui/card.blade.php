@props(['title' => null])

<div class="card shadow-sm">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h5 class="mb-0">{{ $title }}</h5>
    {{ $action ?? '' }}
  </div>

  <div class="card-body">
    {{ $slot }}
  </div>
</div>