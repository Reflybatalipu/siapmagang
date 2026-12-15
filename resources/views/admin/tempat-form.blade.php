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

    @foreach ($kriteria as $k)
        <fieldset class="kartu">
            <legend class="px-2 text-base font-extrabold text-maron">{{ $k->nama }}</legend>

            <div class="grid grid-cols-5 gap-2">
                @foreach (range(1, 5) as $n)
                    <label>
                        <input type="radio" name="skor[{{ $k->id }}]" value="{{ $n }}" required class="peer sr-only"
                               @checked((int) old("skor.{$k->id}", $skor->get($k->id)?->skor) === $n)>
                        <span class="pilihan">{{ $n }}</span>
                    </label>
                @endforeach
            </div>

            <details class="mt-3 text-sm">
                <summary class="font-bold">Arti angka</summary>
                <ul class="mt-2 space-y-1">
                    @foreach ($k->pedomanSkor->sortByDesc('skor') as $p)
                        <li><b>{{ $p->skor }}</b> : {{ $p->keterangan }}</li>
                    @endforeach
                </ul>
            </details>

            <label class="mt-3 block text-sm font-bold">
                Sumber data
                <input type="text" name="sumber[{{ $k->id }}]" value="{{ old("sumber.{$k->id}", $skor->get($k->id)?->sumber) }}" maxlength="255" class="isian">
            </label>
            <label class="mt-3 block text-sm font-bold">
                Jumlah penilai
                <input type="number" name="penilai[{{ $k->id }}]" value="{{ old("penilai.{$k->id}", $skor->get($k->id)?->jumlah_penilai) }}" min="0" max="1000" inputmode="numeric" class="isian">
            </label>
        </fieldset>
    @endforeach

    <button class="tombol tombol-utama w-full">Simpan</button>
</form>
@endsection
