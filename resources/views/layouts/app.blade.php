<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#800000">
    <title>@yield('judul', 'Pilih Magang')</title>
    @stack('kepala')
    <script>
        document.documentElement.classList.add('memuat');
        // Cadangan: skeleton tidak boleh menutup halaman terus-menerus
        setTimeout(() => document.documentElement.classList.remove('memuat'), 4000);
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-dvh font-sans antialiased">
    @sectionMissing('tanpa_nav')
        @include('partials.nav')
    @endif

    <div class="skeleton fixed inset-0 z-30 overflow-hidden bg-white" aria-hidden="true">
        @hasSection('skeleton')
            @yield('skeleton')
        @else
            @include('partials.skeleton')
        @endif
    </div>

    <main>
        @yield('isi')
    </main>

    @include('partials.cara-pakai')
</body>
</html>
