@extends('layouts.admin')

@section('judul', 'Detail Riwayat')

@section('isi')
<a href="{{ route('admin.riwayat') }}" class="inline-flex h-11 items-center gap-2 text-sm font-bold text-maron">
    <i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Riwayat
</a>
<h1 class="text-2xl font-extrabold">{{ $sesi->nama }}</h1>
<p class="text-sm text-tinta/70">
    {{ $sesi->selesai_at->timezone($zona)->format('d/m/Y H:i') }} WITA,
    CR {{ number_format($sesi->cr, 4, ',', '.') }}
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

@if ($sesi->perbandingan->isNotEmpty())
    <h2 class="mt-6 text-lg font-extrabold">Jawaban perbandingan</h2>
    <ul class="kartu mt-2 space-y-3 text-sm">
        @foreach ($sesi->perbandingan as $p)
            <li>
                <p class="text-tinta/60">{{ $kriteria[$p->kriteria_a_id] }} vs {{ $kriteria[$p->kriteria_b_id] }}</p>
                <p class="font-bold">
                    {{ $p->dipilih_id ? $kriteria[$p->dipilih_id].' (nilai '.$p->intensitas.')' : 'Sama penting' }}
                </p>
            </li>
        @endforeach
    </ul>
@endif

@if ($sesi->matriksTempat->isNotEmpty())
    <h2 class="mt-6 text-lg font-extrabold">Perbandingan tempat yang disesuaikan</h2>
    <ul class="kartu mt-2 space-y-3 text-sm">
        @foreach ($sesi->matriksTempat as $p)
            <li>
                <p class="text-tinta/60">{{ $kriteria[$p->kriteria_id] }}: {{ $tempat[$p->alternatif_a_id] }} vs {{ $tempat[$p->alternatif_b_id] }}</p>
                <p class="font-bold">{{ $p->dipilih_id ? $tempat[$p->dipilih_id].' (nilai '.$p->intensitas.')' : 'Sama' }}</p>
            </li>
        @endforeach
    </ul>
@endif
@endsection
