<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>{{ config('app.name', 'VentasFix') }}</title>

  <link rel="preconnect" href="https://fonts.bunny.net">
  <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-100">
  <div class="min-h-screen flex">

    {{-- Sidebar --}}
    <aside class="w-64 bg-white border-r hidden md:block">
      <div class="h-16 flex items-center px-6 border-b">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-2">
          <x-application-logo class="h-8 w-8 text-indigo-600" />
          <span class="font-semibold">VentasFix</span>
        </a>
      </div>

      <nav class="p-3">
        <ul class="space-y-1 text-sm">
          <li>
            <a href="{{ route('dashboard') }}"
               class="flex items-center gap-2 px-3 py-2 rounded-md
               {{ request()->routeIs('dashboard') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-700 hover:bg-gray-50' }}">
              <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M3 10l9-7 9 7v10a2 2 0 0 1-2 2h-4v-7H9v7H5a2 2 0 0 1-2-2z"/></svg>
              Dashboard
            </a>
          </li>
          <li>
            <a href="{{ route('productos.index') }}"
               class="flex items-center gap-2 px-3 py-2 rounded-md
               {{ request()->routeIs('productos.*') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-700 hover:bg-gray-50' }}">
              <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M20 7H4V5h16v2zm0 4H4V9h16v2zm0 4H4v-2h16v2z"/></svg>
              Productos
            </a>
          </li>
          <li>
            <a href="{{ route('clientes.index') }}"
               class="flex items-center gap-2 px-3 py-2 rounded-md
               {{ request()->routeIs('clientes.*') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-700 hover:bg-gray-50' }}">
              <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M12 12a5 5 0 1 0-5-5 5 5 0 0 0 5 5zm0 2c-4 0-8 2-8 6v2h16v-2c0-4-4-6-8-6z"/></svg>
              Clientes
            </a>
          </li>
          <li>
            <a href="{{ route('usuarios.index') }}"
               class="flex items-center gap-2 px-3 py-2 rounded-md
               {{ request()->routeIs('usuarios.*') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-700 hover:bg-gray-50' }}">
              <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M16 11a4 4 0 1 0-4-4 4 4 0 0 0 4 4zm-8 0a4 4 0 1 0-4-4 4 4 0 0 0 4 4zm0 2c-3.3 0-6 1.7-6 4v3h6v-3a6.5 6.5 0 0 1 2-4zm8 0c-3.3 0-6 1.7-6 4v3h12v-3c0-2.3-2.7-4-6-4z"/></svg>
              Usuarios
            </a>
          </li>
        </ul>
      </nav>
    </aside>

    {{-- Contenedor principal --}}
    <div class="flex-1 flex flex-col min-w-0">

      {{-- Topbar --}}
      <header class="h-16 bg-white border-b flex items-center justify-between px-4 md:px-6">
        <div class="flex items-center gap-3">
          {{-- botón de menú para móvil si lo necesitas en el futuro --}}
          <h1 class="text-lg font-semibold">@yield('title', 'Dashboard')</h1>
        </div>

        <div class="flex items-center gap-4">
          <span class="text-sm text-gray-600 hidden sm:inline">{{ Auth::user()->name }}</span>

          <x-dropdown align="right" width="48">
            <x-slot name="trigger">
              <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-600 bg-white hover:text-gray-800 focus:outline-none">
                Cuenta
                <svg class="ms-1 w-4 h-4" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 10.94l3.71-3.71a.75.75 0 111.06 1.06l-4.24 4.24a.75.75 0 01-1.06 0L5.21 8.29a.75.75 0 01.02-1.08z" clip-rule="evenodd"/></svg>
              </button>
            </x-slot>
            <x-slot name="content">
              <x-dropdown-link :href="route('profile.edit')">Perfil</x-dropdown-link>
              <form method="POST" action="{{ route('logout') }}">
                @csrf
                <x-dropdown-link :href="route('logout')"
                  onclick="event.preventDefault(); this.closest('form').submit();">
                  Salir
                </x-dropdown-link>
              </form>
            </x-slot>
          </x-dropdown>
        </div>
      </header>

      {{-- Contenido --}}
      <main class="p-4 md:p-6">
        {{ $slot }}
      </main>
    </div>
  </div>
</body>
</html>