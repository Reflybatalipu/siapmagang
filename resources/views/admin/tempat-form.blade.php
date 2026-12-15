@extends('layouts.admin')

@section('judul', $alternatif->exists ? 'Ubah Tempat' : 'Tambah Tempat')

@section('isi')
<a href="{{ route('admin.tempat.index') }}" class="inline-flex h-11 items-center gap-2 text-sm font-bold text-maron">
    <i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Tempat magang
</a>
<h1 class="text-2xl font-extrabold">{{ $alternatif->exists ? 'Ubah tempat' : 'Tambah tempat' }}</h1>

@include('partials.galat')

<form method="POST" class="mt-5 space-y-4"
      action="{{ $alternatif->exists ? route('admin.tempat.update', $alternatif) : route('admin.tempat.store') }}">
    @csrf
    @if ($alternatif->exists)
        @method('PUT')
    @endif

    <label class="block text-sm font-bold">
        Nama tempat
        <input type="text" name="nama" value="{{ old('nama', $alternatif->nama) }}" required maxlength="150" class="isian">
    </label>
    <label class="block text-sm font-bold">
        Alamat
        <input type="text" name="alamat" value="{{ old('alamat', $alternatif->alamat) }}" maxlength="255" class="isian">
    </label>
    <label class="flex h-11 items-center gap-3 text-sm font-bold">
        <input type="checkbox" name="aktif" value="1" class="size-5 accent-maron" @checked(old('_token') ? old('aktif') : $alternatif->aktif)>
        Ikut diperingkat
    </label>

    <p class="text-sm text-tinta/70">Penilaian tempat diisi di menu Matriks. Tempat baru ikut diperingkat setelah matriksnya lengkap.</p>

    <button class="tombol tombol-utama w-full">Simpan</button>
</form>
@endsection
