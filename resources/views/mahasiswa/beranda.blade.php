@extends('layouts.app')

@php
    $gambar = [
        'latar' => 'images/bg-beranda.jpeg', 
        'maskot' => 'images/maskot.png',
        'hp' => 'images/mockup-hp.png',
    ];
    $ada = fn (string $kunci) => file_exists(public_path($gambar[$kunci]));
@endphp

@section('skeleton')
    <div class="mx-auto grid max-w-6xl gap-8 px-5 pt-10 md:grid-cols-2 md:pt-36">
        <div class="space-y-4">
            <div class="tulang h-7 w-48"></div>
            <div class="tulang h-9 w-full"></div>
            <div class="tulang h-9 w-4/5"></div>
            <div class="tulang h-20 w-full"></div>
            <div class="flex gap-3"><div class="tulang h-11 w-40"></div><div class="tulang h-11 w-32"></div></div>
        </div>
        <div class="tulang mx-auto h-96 w-52"></div>
    </div>
@endsection

@section('isi')
<section class="relative isolate flex min-h-dvh items-center overflow-hidden bg-maron-muda bg-cover bg-bottom"
         @if ($ada('latar')) style="background-image: url('{{ asset($gambar['latar']) }}')" @endif>
    {{-- Lapisan putih rata agar tulisan tetap terbaca di atas gambar --}}
    <div class="absolute inset-0 -z-10 bg-white/75"></div>

    <div class="mx-auto grid w-full max-w-6xl items-center gap-10 px-5 pb-28 pt-10 md:grid-cols-[1.15fr_.85fr] md:pb-12 md:pt-28">
        <div>
            <p class="muncul kapsul inline-flex items-center gap-2 px-4 py-1.5 text-xs font-bold uppercase tracking-wide">
                <i class="fa-solid fa-graduation-cap text-maron" aria-hidden="true"></i> Untuk mahasiswa
            </p>

            <h1 class="muncul mt-5 text-[2rem] font-extrabold leading-[1.15] tracking-tight sm:text-5xl lg:text-[3.25rem]" style="--jeda: 80ms">
                Bingung pilih <span class="text-maron">tempat magang?</span><br>
                Temukan yang <span class="text-maron">paling cocok.</span>
            </h1>

            <p class="muncul mt-4 max-w-md text-base leading-relaxed text-tinta/75" style="--jeda: 160ms">
                Tentukan apa yang penting buatmu, lalu lihat urutan tempat magang beserta alasannya.
            </p>

            <div class="muncul mt-7 flex flex-wrap gap-3" style="--jeda: 240ms">
                <a href="{{ route('mulai') }}" class="tombol tombol-utama">
                    Mulai sekarang <i class="fa-solid fa-arrow-right text-xs" aria-hidden="true"></i>
                </a>
                <button type="button" data-buka="cara-pakai" class="tombol tombol-garis">Cara pakai</button>
            </div>

            <!-- @if ($ada('maskot'))
                <img src="{{ asset($gambar['maskot']) }}" alt="" class="muncul mt-8 h-32 w-auto md:h-44" style="--jeda: 320ms">
            @endif -->
        </div>

        <div class="muncul flex justify-center" style="--jeda: 200ms">
            @if ($ada('hp'))
                <img src="{{ asset($gambar['hp']) }}" alt="Tampilan aplikasi di HP" class="melayang w-full max-w-sm">
            @else
                <div class="melayang w-56 rounded-[2.5rem] border-8 border-tinta bg-white p-4 shadow-2xl shadow-maron/20 sm:w-64" aria-hidden="true">
                    <div class="mx-auto h-4 w-20 rounded-full bg-tinta"></div>
                    <p class="mt-5 text-[11px] font-bold uppercase tracking-wide text-tinta/50">Contoh tampilan</p>
                    <p class="text-base font-extrabold text-maron">Urutan untukmu</p>
                    @foreach (['Tempat A' => 'w-full', 'Tempat B' => 'w-4/5', 'Tempat C' => 'w-3/5'] as $nama => $lebar)
                        <div class="mt-3 rounded-2xl border border-maron-garis p-3">
                            <p class="flex items-center gap-2 text-sm font-bold">
                                <span class="grid size-6 place-items-center rounded-full bg-maron text-xs text-white">{{ $loop->iteration }}</span>
                                {{ $nama }}
                            </p>
                            <div class="mt-2 h-1.5 rounded-full bg-maron-muda"><div class="h-full rounded-full bg-maron {{ $lebar }}"></div></div>
                        </div>
                    @endforeach
                    <div class="mt-4 h-9 rounded-full bg-maron-muda"></div>
                </div>
            @endif
        </div>
    </div>
</section>
@endsection
