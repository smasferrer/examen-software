<!DOCTYPE html>
<html lang="es"
  class="light-style layout-menu-fixed"
  dir="ltr"
  data-theme="theme-default"
  data-assets-path="{{ asset('template/assets') }}/"
  data-template="vertical-menu-template">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <title>{{ config('app.name', 'VentasFix') }}</title>

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

  <!-- Icon Fonts -->
  <link rel="stylesheet" href="{{ asset('template/assets/vendor/fonts/fontawesome.css') }}">
  <link rel="stylesheet" href="{{ asset('template/assets/vendor/fonts/tabler-icons.css') }}">
  <link rel="stylesheet" href="{{ asset('template/assets/vendor/fonts/flag-icons.css') }}">

  <!-- Core CSS -->
  <link rel="stylesheet" href="{{ asset('template/assets/vendor/css/rtl/core.css') }}">
  <link rel="stylesheet" href="{{ asset('template/assets/vendor/css/rtl/theme-default.css') }}">
  <link rel="stylesheet" href="{{ asset('template/assets/css/demo.css') }}">

  <!-- Vendors CSS -->
  <link rel="stylesheet" href="{{ asset('template/assets/vendor/libs/node-waves/node-waves.css') }}">
  <link rel="stylesheet" href="{{ asset('template/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') }}">
  <link rel="stylesheet" href="{{ asset('template/assets/vendor/libs/typeahead-js/typeahead.css') }}">

  @stack('page-css')
</head>
<body>
  <div class="layout-wrapper layout-content-navbar">
    <div class="layout-container">
      @auth
      <!-- ===== Sidebar ===== -->
      <aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
        <div class="app-brand demo">
          <a href="{{ route('dashboard') }}" class="app-brand-link">
            
            <span class="app-brand-text demo menu-text fw-bold">VentasFix</span>
          </a>
        </div>

        <ul class="menu-inner py-1">
          <li class="menu-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <a href="{{ route('dashboard') }}" class="menu-link">
              <i class="menu-icon ti ti-smart-home"></i>
              <div>Dashboard</div>
            </a>
          </li>

          <li class="menu-item {{ request()->is('productos*') ? 'active' : '' }}">
            <a href="{{ route('productos.index') }}" class="menu-link">
              <i class="menu-icon ti ti-package"></i>
              <div>Productos</div>
            </a>
          </li>

          <li class="menu-item {{ request()->is('clientes*') ? 'active' : '' }}">
            <a href="{{ route('clientes.index') }}" class="menu-link">
              <i class="menu-icon ti ti-building-store"></i>
              <div>Clientes</div>
            </a>
          </li>

          <li class="menu-item {{ request()->is('usuarios*') ? 'active' : '' }}">
            <a href="{{ route('usuarios.index') }}" class="menu-link">
              <i class="menu-icon ti ti-users"></i>
              <div>Usuarios</div>
            </a>
          </li>
        </ul>
      </aside>
      @endauth
      <!-- ===== Fin Sidebar ===== -->

      <!-- Layout container -->
      <div class="layout-page">

        <!-- Navbar -->
        <nav class="layout-navbar navbar navbar-expand-xl align-items-center bg-navbar-theme" id="layout-navbar">
          <div class="container-fluid">

            {{-- Toggler del SIDEBAR (solo móvil) --}}
            <a href="javascript:void(0)" class="layout-menu-toggle navbar-nav align-items-xl-center me-3 d-xl-none">
              <i class="ti ti-menu-2 ti-sm"></i>
            </a>

            {{-- (opcional) Título / logo pequeño en la barra --}}
            <div class="navbar-brand app-brand d-none d-xl-flex align-items-center">
              <a href="{{ route('dashboard') }}" class="app-brand-link">
                <span class="app-brand-text fw-bold">VentasFix</span>
              </a>
            </div>

            {{-- Zona derecha: usuario --}}
            <ul class="navbar-nav ms-auto align-items-center">

              @auth
              <li class="nav-item dropdown dropdown-user">
                <a class="nav-link dropdown-toggle hide-arrow" href="#" data-bs-toggle="dropdown">
                  <div class="avatar avatar-online">
                    <img
                      src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}"
                      alt="avatar"
                      class="w-px-40 h-auto rounded-circle">
                  </div>
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                  <li>
                    <a class="dropdown-item" href="{{ route('profile.edit') }}">
                      <i class="ti ti-user-check me-2"></i>
                      <span class="align-middle">Mi Perfil</span>
                    </a>
                  </li>
                  <li><hr class="dropdown-divider"></li>
                  <li>
                    <form method="POST" action="{{ route('logout') }}">
                      @csrf
                      <button class="dropdown-item" type="submit">
                        <i class="ti ti-logout me-2"></i>
                        <span class="align-middle">Cerrar sesión</span>
                      </button>
                    </form>
                  </li>
                </ul>
              </li>
              @endauth

            </ul>
          </div>
        </nav>
        <!-- /Navbar -->

        <!-- Content wrapper -->
        <div class="content-wrapper">
          <div class="container-xxl flex-grow-1 container-p-y">
            @yield('content')
          </div>
        </div>
        <!-- /Content wrapper -->
        
      </div>
      <!-- /Layout page -->
    </div>
    @auth
    <div class="layout-overlay layout-menu-toggle"></div>
    @endauth
  </div>

  <!-- Core JS -->
  <script src="{{ asset('template/assets/vendor/js/helpers.js') }}"></script>
  <script src="{{ asset('template/assets/js/config.js') }}"></script>
  <script src="{{ asset('template/assets/vendor/js/bootstrap.js') }}"></script>
  <script src="{{ asset('template/assets/vendor/js/menu.js') }}"></script>

  <!-- Vendors JS -->
  <script src="{{ asset('template/assets/vendor/libs/node-waves/node-waves.js') }}"></script>
  <script src="{{ asset('template/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') }}"></script>
  <script src="{{ asset('template/assets/vendor/libs/typeahead-js/typeahead.js') }}"></script>

  @stack('page-js')
</body>
</html>