@extends('layouts.app')

@section('judul', 'Riwayat pemilihanmu')

@push('kepala')
    <meta name="robots" content="noindex, nofollow">
@endpush

@section('isi')
<div class="halaman">
    <h1 class="muncul text-2xl font-extrabold">Riwayat pemilihanmu</h1>
    <p class="muncul mt-1 text-base text-tinta/70">Hasil yang pernah kamu lihat di perangkat ini. Buka lagi kapan saja.</p>

    <ul data-riwayat class="mt-5 space-y-3"></ul>

    <div data-kosong hidden class="kartu mt-5 text-center">
        <i class="fa-solid fa-clock-rotate-left text-3xl text-maron" aria-hidden="true"></i>
        <p class="mt-3 text-base font-bold">Belum ada riwayat</p>
        <p class="mt-1 text-sm text-tinta/70">Selesaikan satu penilaian dan hasilnya akan muncul di sini.</p>
        <a href="{{ route('mulai') }}" class="tombol tombol-utama mt-4">Mulai Penilaian</a>
    </div>

    <noscript>
        <div class="pesan-salah mt-5">Riwayat membutuhkan JavaScript. Kamu tetap bisa membuka hasil lewat tautan atau QR yang sudah disimpan.</div>
    </noscript>

    <button type="button" data-hapus-semua hidden class="tombol tombol-garis mt-6 w-full">
        <i class="fa-solid fa-trash-can" aria-hidden="true"></i> Hapus riwayat di perangkat ini
    </button>
    <p class="mt-3 text-xs leading-relaxed text-tinta/60">
        Riwayat disimpan di browser ini saja. Jika ganti perangkat atau menghapus data browser, riwayat hilang, tetapi hasil tetap bisa dibuka lewat tautan atau QR yang kamu simpan.
    </p>
</div>

<template id="templat-riwayat">
    <li class="kartu flex items-center gap-3">
        <a data-buka href="#" class="min-w-0 grow">
            <p data-nama class="truncate text-base font-bold"></p>
            <p data-teratas class="truncate text-sm font-semibold text-maron"></p>
            <p data-tanggal class="text-xs text-tinta/60"></p>
        </a>
        <button type="button" data-hapus class="grid size-11 shrink-0 place-items-center rounded-full text-tinta/60 transition hover:bg-maron-muda hover:text-maron" aria-label="Hapus dari riwayat">
            <i class="fa-solid fa-xmark" aria-hidden="true"></i>
        </button>
    </li>
</template>
@endsection
