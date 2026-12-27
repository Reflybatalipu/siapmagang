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
    <fieldset class="space-y-4 rounded-3xl border border-maron-garis p-4">
        <legend class="px-2 text-sm font-extrabold">Kelayakan (dari sumber resmi)</legend>
        <label class="block text-sm font-bold">
            Status penerimaan
            <select name="status_penerimaan" class="isian">
                @foreach (\App\Services\Kelayakan::LABEL as $nilai => $nama)
                    <option value="{{ $nilai }}" @selected(old('status_penerimaan', $alternatif->status_penerimaan) === $nilai)>{{ $nama }}</option>
                @endforeach
            </select>
        </label>
        <label class="block text-sm font-bold">
            Persyaratan
            <textarea name="persyaratan" rows="5" maxlength="3000" class="isian h-auto py-3">{{ old('persyaratan', $alternatif->persyaratan) }}</textarea>
        </label>
        <label class="block text-sm font-bold">
            Kuota
            <input type="text" name="kuota" value="{{ old('kuota', $alternatif->kuota) }}" maxlength="255" class="isian">
        </label>
        <label class="block text-sm font-bold">
            Periode
            <input type="text" name="periode" value="{{ old('periode', $alternatif->periode) }}" maxlength="255" class="isian">
        </label>
        <label class="block text-sm font-bold">
            Tautan sumber
            <input type="url" name="sumber_url" value="{{ old('sumber_url', $alternatif->sumber_url) }}" maxlength="500" class="isian" placeholder="https://">
        </label>
        <label class="block text-sm font-bold">
            Tanggal diverifikasi
            <input type="date" name="diverifikasi_at" value="{{ old('diverifikasi_at', $alternatif->diverifikasi_at?->toDateString()) }}" max="{{ now()->toDateString() }}" class="isian">
        </label>
        <p class="text-xs text-tinta/70">Tempat berstatus "Tidak menerima" tidak ikut diperingkat. "Belum pasti" tetap diperingkat dengan peringatan. Data lebih dari 90 hari ditandai perlu diperiksa.</p>
    </fieldset>

    <label class="flex h-11 items-center gap-3 text-sm font-bold">
        <input type="checkbox" name="aktif" value="1" class="size-5 accent-maron" @checked(old('_token') ? old('aktif') : $alternatif->aktif)>
        Ikut diperingkat
    </label>

    <p class="text-sm text-tinta/70">Penilaian tempat diisi di menu Matriks. Tempat baru ikut diperingkat setelah matriksnya lengkap.</p>

    <button class="tombol tombol-utama w-full">Simpan</button>
</form>
@endsection
