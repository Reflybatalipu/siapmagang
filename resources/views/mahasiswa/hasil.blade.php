@extends('layouts.app')

@section('judul', 'Hasil untukmu')

@php
    $tertinggi = $hasil->first()?->skor ?: 1;
    $bobot = collect($hasil->first()?->rincian['bobot'] ?? [])->sortDesc();
@endphp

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

    <a href="{{ route('mulai') }}" class="tombol tombol-garis mt-6 w-full">
        <i class="fa-solid fa-rotate-right" aria-hidden="true"></i> Coba lagi
    </a>
</div>
@endsection
