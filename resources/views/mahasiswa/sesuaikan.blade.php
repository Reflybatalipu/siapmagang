@extends('layouts.app')

@section('judul', 'Sesuaikan dengan dirimu')

@php
    $tanya = [
        'Bidang' => 'Mana yang tugasnya lebih sesuai minatmu?',
        'Jarak/Lokasi' => 'Mana yang lebih dekat dari tempat tinggalmu?',
    ];
@endphp

@section('isi')
<div class="halaman muncul">
    <h1 class="text-2xl font-extrabold">Sesuaikan dengan dirimu</h1>
    <p class="mt-1 text-base text-tinta/70">Sudah terisi dari data tim. Buka dan ubah hanya kalau menurutmu berbeda.</p>

    @include('partials.galat')

    <form method="POST" action="{{ route('sesuaikan.simpan', $sesi) }}" class="mt-5 space-y-4">
        @csrf

        @foreach ($kriteria as $k)
            <details class="kartu" @if ($errors->has("tempat.{$k->id}")) open @endif>
                <summary class="text-base font-extrabold text-maron">{{ $k->nama }}</summary>
                <p class="mt-2 text-sm text-tinta/70">{{ $tanya[$k->nama] ?? "Bandingkan tempat untuk {$k->nama}." }}</p>
                @include('partials.banding-tempat', ['nama' => "tempat[{$k->id}]", 'awal' => $awal[$k->id] ?? []])
            </details>
        @endforeach

        <button class="tombol tombol-utama w-full">
            <i class="fa-solid fa-ranking-star" aria-hidden="true"></i> Lihat hasil
        </button>
    </form>
</div>
@endsection
