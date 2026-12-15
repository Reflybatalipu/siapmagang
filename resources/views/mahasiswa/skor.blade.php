@extends('layouts.app')

@section('judul', 'Sesuaikan dengan dirimu')

@section('isi')
<div class="halaman muncul">
    <h1 class="text-2xl font-extrabold">Sesuaikan dengan dirimu</h1>
    <p class="mt-1 text-base text-tinta/70">Angka sudah terisi. Ubah hanya kalau menurutmu berbeda.</p>

    @include('partials.galat')

    @foreach ($kriteria as $k)
        <details class="kartu mt-4 py-3">
            <summary class="text-sm font-bold text-maron">Arti angka untuk {{ $k->nama }}</summary>
            <ul class="mt-2 space-y-1 text-sm">
                @foreach ($k->pedomanSkor->sortByDesc('skor') as $p)
                    <li><b>{{ $p->skor }}</b> : {{ $p->keterangan }}</li>
                @endforeach
            </ul>
        </details>
    @endforeach

    <form method="POST" action="{{ route('skor.simpan', $sesi) }}" class="mt-5 space-y-4">
        @csrf

        @foreach ($alternatif as $a)
            <section class="kartu">
                <h2 class="flex items-center gap-2 text-lg font-extrabold">
                    <i class="fa-solid fa-building text-maron" aria-hidden="true"></i> {{ $a->nama }}
                </h2>

                @foreach ($kriteria as $k)
                    @php $terpilih = old("skor.{$a->id}.{$k->id}", $a->skor->firstWhere('kriteria_id', $k->id)->skor); @endphp
                    <fieldset class="mt-4">
                        <legend class="text-sm font-bold">{{ $k->nama }}</legend>
                        <div class="mt-2 grid grid-cols-5 gap-2">
                            @foreach (range(1, 5) as $n)
                                <label>
                                    <input type="radio" name="skor[{{ $a->id }}][{{ $k->id }}]" value="{{ $n }}" class="peer sr-only"
                                           @checked((int) $terpilih === $n)>
                                    <span class="pilihan">{{ $n }}</span>
                                </label>
                            @endforeach
                        </div>
                    </fieldset>
                @endforeach
            </section>
        @endforeach

        <button class="tombol tombol-utama w-full">
            <i class="fa-solid fa-ranking-star" aria-hidden="true"></i> Lihat hasil
        </button>
    </form>
</div>
@endsection
