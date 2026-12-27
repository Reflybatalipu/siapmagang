@extends('layouts.admin')

@section('judul', 'Detail Riwayat')

@section('isi')
<a href="{{ route('admin.riwayat') }}" class="inline-flex h-11 items-center gap-2 text-sm font-bold text-maron">
    <i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Riwayat
</a>
<h1 class="text-2xl font-extrabold">{{ $sesi->nama }}</h1>
<p class="text-sm text-tinta/70">
    {{ $sesi->selesai_at->timezone($zona)->format('d/m/Y H:i') }} WITA
</p>

<h2 class="mt-6 text-lg font-extrabold">Peringkat</h2>
<ol class="kartu mt-2 space-y-2">
    @foreach ($sesi->hasil as $h)
        <li class="flex justify-between gap-3 text-base">
            <span><b class="text-maron">{{ $h->peringkat }}.</b> {{ $h->alternatif->nama }}</span>
            <span class="tabular-nums">{{ number_format($h->skor, 4, ',', '.') }}</span>
        </li>
    @endforeach
</ol>

@if ($bobot->isNotEmpty())
    <h2 class="mt-6 text-lg font-extrabold">Bobot kriteria</h2>
    <ul class="kartu mt-2 space-y-2 text-base">
        @foreach ($bobot as $id => $nilai)
            <li class="flex justify-between gap-3">
                <span>{{ $kriteria[$id] }}</span>
                <span class="tabular-nums">{{ number_format($nilai, 4, ',', '.') }}</span>
            </li>
        @endforeach
        <li class="flex justify-between gap-3 border-t border-maron-garis pt-2 font-bold text-maron">
            <span>CR</span><span class="tabular-nums">{{ number_format($sesi->cr, 4, ',', '.') }}</span>
        </li>
    </ul>
@endif

@if ($sesi->perbandingan->isNotEmpty())
    <h2 class="mt-6 text-lg font-extrabold">Matriks perbandingan kriteria</h2>
    <p class="mt-1 text-sm text-tinta/70">Baca baris dibanding kolom. Angka 3 berarti baris lebih penting, 1/3 berarti kolom lebih penting. Kotak berbingkai adalah jawaban mahasiswa, kotak merah muda adalah kebalikannya.</p>
    <div class="mt-3">
        @include('partials.matriks-baca', ['daftar' => $daftarKriteria, 'grid' => $gridKriteria])
    </div>
@endif

@foreach ($matriksTempat as $m)
    @if ($loop->first)
        <h2 class="mt-6 text-lg font-extrabold">Perbandingan tempat yang disesuaikan</h2>
        <p class="mt-1 text-sm text-tinta/70">Hanya kriteria yang diubah mahasiswa dari nilai admin.</p>
    @endif
    <h3 class="mt-4 text-base font-bold">{{ $m['kriteria'] }}</h3>
    <div class="mt-2">
        @include('partials.matriks-baca', ['daftar' => $m['daftar'], 'grid' => $m['grid']])
    </div>
@endforeach
@endsection
