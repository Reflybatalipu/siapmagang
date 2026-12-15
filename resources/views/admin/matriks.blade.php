@extends('layouts.admin')

@section('judul', 'Matriks Tempat')

@section('isi')
<h1 class="text-2xl font-extrabold">Matriks tempat</h1>
<p class="mt-1 text-sm text-tinta/70">Bandingkan antartempat untuk setiap kriteria.</p>

@if ($belumMasuk->isNotEmpty())
    <p class="pesan-salah mt-4" role="alert">Belum ikut diperingkat karena matriksnya belum lengkap: {{ $belumMasuk->pluck('nama')->join(', ') }}.</p>
@endif

<ul class="mt-4 space-y-3">
    @foreach ($daftar as $d)
        <li>
            <a href="{{ route('admin.matriks.edit', $d['kriteria']) }}" class="kartu flex items-center gap-3 transition hover:border-maron">
                <div class="grow">
                    <p class="text-base font-bold">{{ $d['kriteria']->nama }}</p>
                    <p class="text-sm text-tinta/60">
                        @if ($d['cr'] === null)
                            {{ $d['terisi'] }} dari {{ $d['jumlah'] }} terisi
                        @else
                            CR {{ number_format($d['cr'], 4, ',', '.') }}, {{ $d['cr'] <= 0.1 ? 'konsisten' : 'belum konsisten' }}
                        @endif
                    </p>
                </div>
                <i class="fa-solid fa-pen text-maron" aria-hidden="true"></i>
            </a>
        </li>
    @endforeach
</ul>
@endsection
