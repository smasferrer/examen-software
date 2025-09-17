<x-guest-layout>

@push('page-css')
  <link rel="stylesheet" href="{{ asset('template/assets/vendor/css/pages/page-auth.css') }}">
@endpush

@section('content')
<div class="container-xxl">
  <div class="authentication-wrapper authentication-basic container-p-y">
    <div class="authentication-inner">

      <!-- Card del login -->
      <div class="card">
        <div class="card-body">

          <!-- Logo -->
          <div class="app-brand justify-content-center mb-4">
            <a href="{{ url('/') }}" class="app-brand-link">
              <span class="app-brand-logo demo">
                <img src="{{ asset('template/assets/img/logo.png') }}" alt="Logo" height="40">
              </span>
              <span class="app-brand-text demo text-body fw-bolder">VentasFix</span>
            </a>
          </div>

          <!-- Título -->
          <h4 class="mb-2">Bienvenido 👋</h4>
          <p class="mb-4">Inicia sesión para acceder al backoffice</p>

          <!-- Formulario de login -->
          <form id="formAuthentication" class="mb-3" method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Email -->
            <div class="mb-3">
              <label for="email" class="form-label">Correo</label>
              <input type="email"
                     class="form-control @error('email') is-invalid @enderror"
                     id="email"
                     name="email"
                     placeholder="ejemplo@correo.cl"
                     value="{{ old('email') }}"
                     required
                     autofocus />
              @error('email')
                <span class="invalid-feedback">{{ $message }}</span>
              @enderror
            </div>

            <!-- Password -->
            <div class="mb-3 form-password-toggle">
              <label for="password" class="form-label">Contraseña</label>
              <div class="input-group input-group-merge">
                <input type="password"
                       class="form-control @error('password') is-invalid @enderror"
                       id="password"
                       name="password"
                       placeholder="••••••••"
                       required />
                <span class="input-group-text cursor-pointer"><i class="ti ti-eye-off"></i></span>
              </div>
              @error('password')
                <span class="invalid-feedback">{{ $message }}</span>
              @enderror
            </div>

            <!-- Recordarme -->
            <div class="mb-3">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" id="remember" name="remember" />
                <label class="form-check-label" for="remember">Recordarme</label>
              </div>
            </div>

            <!-- Botón -->
            <div class="mb-3">
              <button class="btn btn-primary d-grid w-100" type="submit">Ingresar</button>
            </div>
          </form>

        </div>
      </div>

    </div>
  </div>
</div>
@endsection

@push('page-js')
  <script src="{{ asset('template/assets/vendor/libs/@form-validation/bootstrap5.js') }}"></script>
  <script src="{{ asset('template/assets/vendor/libs/@form-validation/auto-focus.js') }}"></script>
  <script src="{{ asset('template/assets/js/pages-auth.js') }}"></script>
@endpush
</x-guest-layout>