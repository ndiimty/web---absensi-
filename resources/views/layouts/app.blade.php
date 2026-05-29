<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Dashboard Absensi — Golqi Chicken')</title>

  {{-- Google Fonts --}}
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">

  {{-- Chart.js CDN --}}
  <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.js"></script>

  {{-- App CSS (letakkan style.css di public/css/style.css) --}}
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">

  {{-- Stack untuk CSS tambahan per halaman --}}
  @stack('styles')
</head>
<body>

  {{-- ══ TOAST ══ --}}
  <div class="toast" id="toast"></div>

  {{-- ══ HEADER ══ --}}
  @include('partials.header')

  <div class="layout">

    {{-- ══ SIDEBAR ══ --}}
    @include('partials.sidebar')

    {{-- ══ MAIN CONTENT ══ --}}
    <main>
      @yield('content')
    </main>

  </div>{{-- /layout --}}

  {{-- ══ MODALS (global, bisa dipakai semua halaman) ══ --}}
  @stack('modals')

  {{-- App JS (letakkan script.js di public/js/script.js) --}}
  <script src="{{ asset('js/script.js') }}"></script>

  {{-- Stack untuk JS tambahan per halaman --}}
  @stack('scripts')

</body>
</html>