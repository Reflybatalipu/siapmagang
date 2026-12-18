@php
    $menu = [
        ['rute' => 'beranda', 'ikon' => 'fa-house', 'teks' => 'Beranda'],
        ['rute' => 'mulai', 'ikon' => 'fa-clipboard-check', 'teks' => 'Mulai Penilaian'],
        ['rute' => 'riwayat.saya', 'ikon' => 'fa-clock-rotate-left', 'teks' => 'Riwayat'],
    ];
@endphp

{{-- HP: mengambang di bawah, hanya ikon. Desktop: di atas, ikon dan tulisan. --}}
<nav aria-label="Menu utama"
     class="kapsul fixed inset-x-4 bottom-[calc(1rem+env(safe-area-inset-bottom))] z-40 mx-auto flex max-w-sm items-center justify-around p-1.5
            md:bottom-auto md:top-5 md:max-w-4xl md:justify-between md:pl-6">
    <span class="hidden items-center gap-2 font-extrabold text-maron md:flex">
        <i class="fa-solid fa-briefcase" aria-hidden="true"></i> Pilih Magang
    </span>

    <div class="contents md:flex md:items-center md:gap-1">
        @foreach ($menu as $m)
            <a href="{{ route($m['rute']) }}" class="menu" aria-label="{{ $m['teks'] }}"
               @if (request()->routeIs($m['rute'])) aria-current="page" @endif>
                <i class="fa-solid {{ $m['ikon'] }} text-lg md:text-sm" aria-hidden="true"></i>
                <span class="hidden md:inline">{{ $m['teks'] }}</span>
            </a>
        @endforeach

        <button type="button" data-buka="cara-pakai" class="menu" aria-label="Cara pakai">
            <i class="fa-solid fa-circle-question text-lg md:text-sm" aria-hidden="true"></i>
            <span class="hidden md:inline">Cara Pakai</span>
        </button>
    </div>
</nav>
