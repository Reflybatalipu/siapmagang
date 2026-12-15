<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#800000">
    <title>@yield('judul', 'Admin')</title>
    <script>
        document.documentElement.classList.add('memuat');
        setTimeout(() => document.documentElement.classList.remove('memuat'), 4000);
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-dvh font-sans antialiased">
    @auth
        <nav aria-label="Menu admin"
             class="kapsul fixed inset-x-4 bottom-[calc(1rem+env(safe-area-inset-bottom))] z-40 mx-auto flex max-w-sm items-center justify-around p-1.5 md:bottom-auto md:top-5 md:max-w-xl">
            <a href="{{ route('admin.riwayat') }}" class="menu" aria-label="Riwayat"
               @if (request()->routeIs('admin.riwayat*')) aria-current="page" @endif>
                <i class="fa-solid fa-clock-rotate-left" aria-hidden="true"></i><span class="hidden md:inline">Riwayat</span>
            </a>
            <a href="{{ route('admin.tempat.index') }}" class="menu" aria-label="Tempat magang"
               @if (request()->routeIs('admin.tempat.*')) aria-current="page" @endif>
                <i class="fa-solid fa-building" aria-hidden="true"></i><span class="hidden md:inline">Tempat Magang</span>
            </a>
            <a href="{{ route('admin.matriks.index') }}" class="menu" aria-label="Matriks tempat"
               @if (request()->routeIs('admin.matriks.*')) aria-current="page" @endif>
                <i class="fa-solid fa-table-cells" aria-hidden="true"></i><span class="hidden md:inline">Matriks</span>
            </a>
            <form method="POST" action="{{ route('admin.keluar') }}">
                @csrf
                <button class="menu" aria-label="Keluar">
                    <i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i><span class="hidden md:inline">Keluar</span>
                </button>
            </form>
        </nav>
    @endauth

    <div class="skeleton fixed inset-0 z-30 overflow-hidden bg-white" aria-hidden="true">
        @include('partials.skeleton')
    </div>

    <main class="halaman">
        @if (session('sukses'))
            <p class="kartu mb-4 text-sm font-bold text-maron" role="status">
                <i class="fa-solid fa-circle-check mr-2" aria-hidden="true"></i>{{ session('sukses') }}
            </p>
        @endif

        @yield('isi')
    </main>
</body>
</html>
