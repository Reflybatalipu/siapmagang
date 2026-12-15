@extends('layouts.admin')

@section('judul', 'Matriks '.$kriteria->nama)

@section('isi')
<a href="{{ route('admin.matriks.index') }}" class="inline-flex h-11 items-center gap-2 text-sm font-bold text-maron">
    <i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Matriks tempat
</a>
<h1 class="text-2xl font-extrabold">{{ $kriteria->nama }}</h1>

@include('partials.galat')

<form method="POST" action="{{ route('admin.matriks.update', $kriteria) }}" class="mt-2">
    @csrf
    @method('PUT')
    @include('partials.banding-tempat', ['nama' => 'nilai'])
    <button class="tombol tombol-utama mt-5 w-full">Simpan</button>
</form>

@if ($bobot)
    <h2 class="mt-6 text-lg font-extrabold">Bobot lokal tersimpan</h2>
    <ul class="kartu mt-2 space-y-2 text-base">
        @foreach ($tempat as $id => $t)
            <li class="flex justify-between gap-3">
                <span>{{ $t->nama }}</span>
                <span class="tabular-nums">{{ number_format($bobot['bobot'][$id], 4, ',', '.') }}</span>
            </li>
        @endforeach
        <li class="flex justify-between gap-3 font-bold text-maron">
            <span>CR</span><span class="tabular-nums">{{ number_format($bobot['cr'], 4, ',', '.') }}</span>
        </li>
    </ul>
@endif
@endsection
