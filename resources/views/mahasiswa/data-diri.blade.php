@extends('layouts.app')

@section('judul', 'Mulai Penilaian')

@section('isi')
<div class="halaman muncul">
    <h1 class="text-2xl font-extrabold">Kenalan dulu, ya</h1>
    <p class="mt-1 text-base text-tinta/70">Isi data singkat sebelum mulai.</p>

    @include('partials.galat')

    <form method="POST" action="{{ route('mulai.simpan') }}" class="mt-6 space-y-5">
        @csrf

        <label class="block text-sm font-bold">
            Nama
            <input type="text" name="nama" value="{{ old('nama') }}" required maxlength="100" autocomplete="name" class="isian">
        </label>

        <button class="tombol tombol-utama w-full">
            Lanjut <i class="fa-solid fa-arrow-right text-xs" aria-hidden="true"></i>
        </button>
    </form>
</div>
@endsection
