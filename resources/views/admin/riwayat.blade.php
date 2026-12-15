@extends('layouts.admin')

@section('judul', 'Riwayat')

@section('isi')
<h1 class="text-2xl font-extrabold">Riwayat penilaian</h1>

<div class="mt-4 grid grid-cols-2 gap-3">
    <div class="kartu">
        <p class="text-sm text-tinta/70">Total pengisian</p>
        <p class="mt-1 text-2xl font-extrabold text-maron">{{ $total }}</p>
    </div>
    <div class="kartu">
        <p class="text-sm text-tinta/70">Paling sering nomor 1</p>
        <p class="mt-1 text-base font-extrabold text-maron">{{ $teratas?->alternatif->nama ?? '-' }}</p>
    </div>
</div>

<form method="GET" class="mt-4 flex gap-2">
    <input type="search" name="cari" value="{{ request('cari') }}" placeholder="Cari nama" aria-label="Cari nama" class="isian !mt-0">
    <button class="tombol tombol-utama !h-12" aria-label="Cari">
        <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
    </button>
</form>

<a href="{{ route('admin.ekspor', request()->only('cari')) }}" download class="tombol tombol-garis mt-3 w-full">
    <i class="fa-solid fa-file-csv" aria-hidden="true"></i> Ekspor ke Excel (CSV)
</a>

<ul class="mt-5 space-y-3">
    @foreach ($sesi as $s)
        <li>
            <a href="{{ route('admin.riwayat.detail', $s) }}" class="kartu flex items-center gap-3 transition hover:border-maron">
                <div class="grow">
                    <p class="text-base font-bold">{{ $s->nama }}</p>
                    <p class="text-sm text-tinta/60">{{ $s->selesai_at->timezone($zona)->format('d/m/Y H:i') }}</p>
                    <p class="mt-1 text-sm font-semibold text-maron">
                        <i class="fa-solid fa-trophy mr-1" aria-hidden="true"></i>{{ $s->hasil->first()?->alternatif->nama }}
                    </p>
                </div>
                <i class="fa-solid fa-chevron-right text-maron" aria-hidden="true"></i>
            </a>
        </li>
    @endforeach
</ul>

@if ($sesi->isEmpty())
    <p class="kartu mt-3 text-center text-sm text-tinta/70">Belum ada data.</p>
@endif

<div class="mt-5 flex items-center justify-between gap-3">
    @if ($sesi->previousPageUrl())
        <a href="{{ $sesi->previousPageUrl() }}" class="tombol tombol-garis">Sebelumnya</a>
    @else
        <span></span>
    @endif
    <span class="text-sm font-semibold">{{ $sesi->currentPage() }} / {{ $sesi->lastPage() }}</span>
    @if ($sesi->nextPageUrl())
        <a href="{{ $sesi->nextPageUrl() }}" class="tombol tombol-garis">Berikutnya</a>
    @else
        <span></span>
    @endif
</div>
@endsection
