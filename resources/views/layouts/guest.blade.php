<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <title>{{ config('app.name','VentasFix') }}</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="{{ asset('template/assets/vendor/fonts/fontawesome.css') }}">
  <link rel="stylesheet" href="{{ asset('template/assets/vendor/fonts/tabler-icons.css') }}">
  <link rel="stylesheet" href="{{ asset('template/assets/vendor/fonts/flag-icons.css') }}">

  <link rel="stylesheet" href="{{ asset('template/assets/vendor/css/rtl/core.css') }}">
  <link rel="stylesheet" href="{{ asset('template/assets/vendor/css/rtl/theme-default.css') }}">
  <link rel="stylesheet" href="{{ asset('template/assets/css/demo.css') }}">

  @stack('page-css')
    </head>
    <body>
        @yield('content', $slot ?? '')
        <script src="{{ asset('template/assets/vendor/js/helpers.js') }}"></script>
        <script src="{{ asset('template/assets/js/config.js') }}"></script>
        <script src="{{ asset('template/assets/vendor/js/bootstrap.js') }}"></script>
        @stack('page-js')
    </body>
</html>
