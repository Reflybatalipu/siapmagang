@extends('layouts.app')

@section('judul', 'Hasil untukmu')

@php
    $tertinggi = $hasil->first()?->skor ?: 1;
    $bobot = collect($hasil->first()?->rincian['bobot'] ?? [])->sortDesc();
@endphp

@push('kepala')
    {{-- Tautan hasil bersifat pribadi, jangan diindeks mesin pencari --}}
    <meta name="robots" content="noindex, nofollow">
@endpush

@section('isi')
<div class="halaman">
    <h1 class="muncul text-2xl font-extrabold">Hasil untuk {{ $sesi->nama }}</h1>
    <p class="muncul mt-1 text-base text-tinta/70">Urutan tempat magang yang paling cocok.</p>

    @if ($alasan)
        <div class="muncul mt-5 flex gap-3 rounded-3xl bg-maron p-5 text-white" style="--jeda: 80ms">
            <i class="fa-solid fa-lightbulb mt-1" aria-hidden="true"></i>
            <p class="text-base leading-relaxed">{{ $alasan }}</p>
        </div>
    @endif

    <ol class="mt-5 space-y-3">
        @foreach ($hasil as $h)
            <li class="kartu muncul" style="--jeda: {{ 160 + $loop->index * 80 }}ms">
                <div class="flex items-center gap-3">
                    <span class="grid size-10 shrink-0 place-items-center rounded-full bg-maron-muda font-extrabold text-maron">{{ $h->peringkat }}</span>
                    <p class="grow text-base font-bold">{{ $h->alternatif->nama }}</p>
                    <p class="text-sm font-bold tabular-nums text-maron">{{ number_format($h->skor, 4, ',', '.') }}</p>
                </div>
                <div class="mt-3 h-2 rounded-full bg-maron-muda" aria-hidden="true">
                    <div class="h-full rounded-full bg-maron" style="width: {{ round($h->skor / $tertinggi * 100, 1) }}%"></div>
                </div>
            </li>
        @endforeach
    </ol>

    <h2 class="mt-8 text-lg font-extrabold">Seberapa penting tiap hal</h2>
    <div class="kartu mt-3 space-y-3">
        @foreach ($bobot as $id => $nilai)
            <div>
                <div class="flex justify-between text-sm font-semibold">
                    <span>{{ $kriteria[$id] }}</span>
                    <span class="tabular-nums">{{ round($nilai * 100) }}%</span>
                </div>
                <div class="mt-1 h-2 rounded-full bg-maron-muda" aria-hidden="true">
                    <div class="h-full rounded-full bg-maron" style="width: {{ round($nilai * 100, 1) }}%"></div>
                </div>
            </div>
        @endforeach
    </div>

    <section class="kartu mt-8" data-simpan data-token="{{ $sesi->token }}" data-nama="{{ $sesi->nama }}"
             data-waktu="{{ $sesi->selesai_at->toIso8601String() }}" data-teratas="{{ $hasil->first()?->alternatif->nama }}">
        <h2 class="text-lg font-extrabold">Simpan hasil ini</h2>
        <p class="mt-1 text-sm leading-relaxed text-tinta/70">Scan kode QR atau buka tautannya kapan saja untuk melihat halaman ini lagi.</p>

        <div class="mt-4 flex justify-center">
            <canvas data-qr class="size-48 rounded-2xl border border-maron-garis" role="img" aria-label="Kode QR untuk membuka hasil ini"></canvas>
        </div>

        <label class="mt-4 block text-sm font-semibold" for="tautan-hasil">Tautan hasil</label>
        <input id="tautan-hasil" data-tautan class="isian text-sm" type="text" readonly value="{{ url()->current() }}">

        <div class="mt-3 grid grid-cols-2 gap-2">
            <button type="button" data-unduh class="tombol tombol-utama px-3">
                <i class="fa-solid fa-download" aria-hidden="true"></i> Unduh QR
            </button>
            <button type="button" data-salin class="tombol tombol-garis px-3">
                <i class="fa-regular fa-copy" aria-hidden="true"></i> <span>Salin tautan</span>
            </button>
        </div>
        <button type="button" data-bagikan hidden class="tombol tombol-garis mt-2 w-full">
            <i class="fa-solid fa-share-nodes" aria-hidden="true"></i> Bagikan
        </button>

        <p class="mt-4 flex gap-2 text-xs leading-relaxed text-tinta/70">
            <i class="fa-solid fa-lock mt-0.5" aria-hidden="true"></i>
            <span>Siapa pun yang memegang tautan atau QR ini bisa melihat hasilmu. Bagikan hanya kepada orang yang kamu percaya.</span>
        </p>
        <p class="mt-2 text-xs text-tinta/70">
            Hasil ini juga tersimpan di <a href="{{ route('riwayat.saya') }}" class="font-semibold text-maron underline">Riwayat</a> pada perangkat ini.
        </p>
    </section>

    <a href="{{ route('mulai') }}" class="tombol tombol-garis mt-6 w-full">
        <i class="fa-solid fa-rotate-right" aria-hidden="true"></i> Coba lagi
    </a>
</div>
@endsection
