@extends('layouts.app')

@section('judul', 'Mana yang lebih penting?')
@section('tanpa_nav', true)

@php
    $arti = [
        'Bidang' => 'Tugasnya sesuai jurusanmu',
        'Jarak/Lokasi' => 'Dekat dari tempat tinggal',
        'Lingkungan' => 'Nyaman untuk bekerja',
        'Biaya' => 'Pengeluaran selama magang',
        'Kualitas Mentor' => 'Dibimbing dengan baik',
        'Reputasi' => 'Nama baik instansi',
    ];
    $tingkat = [2 => 'Sedikit lebih', 4 => 'Lebih', 6 => 'Sangat lebih', 8 => 'Jauh lebih'];
    $tinjau = session('tinjau', []);

    $namaKriteria = [];
    foreach ($pasangan as [$a, $b]) {
        $namaKriteria[$a->id] = $a->nama;
        $namaKriteria[$b->id] = $b->nama;
    }

    // Kalimat memakai istilah yang sama dengan tombol pilihan
    $kalimat = function (int $a, int $b, float $v) use ($namaKriteria, $tingkat) {
        if (abs($v - 1) < 0.001) {
            return "{$namaKriteria[$a]} sama penting dengan {$namaKriteria[$b]}";
        }
        [$utama, $lain] = $v > 1 ? [$a, $b] : [$b, $a];
        $label = strtolower($tingkat[(int) round($v > 1 ? $v : 1 / $v) - 1] ?? 'lebih');

        return "{$namaKriteria[$utama]} {$label} penting daripada {$namaKriteria[$lain]}";
    };
@endphp

@section('isi')
<form method="POST" action="{{ route('perbandingan.simpan', $sesi) }}" id="form-banding" class="mx-auto max-w-lg px-5 pb-10 pt-5 md:pt-10">
    @csrf

    <div class="flex items-center justify-between text-sm font-bold">
        <a href="{{ route('beranda') }}" data-keluar class="inline-flex h-11 items-center gap-2 text-tinta/60 hover:text-maron">
            <i class="fa-solid fa-xmark" aria-hidden="true"></i> Keluar
        </a>
        <span data-hitungan aria-live="polite">{{ count($pasangan) }} pertanyaan</span>
    </div>
    <div class="h-2 overflow-hidden rounded-full bg-maron-muda">
        <div data-bilah class="h-full w-0 rounded-full bg-maron transition-all duration-300"></div>
    </div>

    @include('partials.galat')

    @if ($tinjau)
        <section data-ringkasan class="mt-6" aria-labelledby="judul-tabrakan">
            <h1 id="judul-tabrakan" class="text-xl font-extrabold">Ada jawaban yang bertabrakan</h1>
            <p class="mt-1 text-sm text-tinta/70">Tiga jawaban ini tidak sejalan. Ubah yang paling tidak sesuai dengan pendapatmu.</p>

            @php
                $bentrok = array_map(fn ($t) => "{$t['a']}_{$t['b']}", $tinjau);
                $singkat = ['Jarak/Lokasi' => 'Jarak', 'Kualitas Mentor' => 'Mentor'];
            @endphp

            <div class="mt-4 grid grid-cols-3 gap-2">
                @foreach ($pasangan as [$a, $b])
                    @php
                        $kunci = "{$a->id}_{$b->id}";
                        $merah = in_array($kunci, $bentrok);
                    @endphp
                    <button type="button" data-lompat="{{ $kunci }}" data-kotak="{{ $kunci }}"
                            aria-label="Pertanyaan {{ $loop->iteration }}: {{ $a->nama }} dan {{ $b->nama }}{{ $merah ? ', bertabrakan' : '' }}"
                            class="flex min-h-20 flex-col items-center justify-center rounded-2xl border-2 p-1.5 text-center transition duration-200 active:scale-95 data-diubah:border-maron data-diubah:bg-maron-muda data-diubah:text-maron {{ $merah ? 'border-red-600 bg-red-50 text-red-700' : 'border-maron-garis' }}">
                        <span class="text-lg font-extrabold leading-none">
                            {{ $loop->iteration }}
                            @if ($merah)
                                <i class="fa-solid fa-triangle-exclamation text-xs" aria-hidden="true"></i>
                            @endif
                        </span>
                        <span class="mt-1 text-[11px] font-semibold leading-tight">{{ $singkat[$a->nama] ?? $a->nama }}<br>{{ $singkat[$b->nama] ?? $b->nama }}</span>
                    </button>
                @endforeach
            </div>
            <p class="mt-2 text-xs text-tinta/60">Kotak merah bertabrakan. Ketuk kotak untuk membukanya.</p>

            <ol class="mt-5 space-y-3">
                @foreach ($tinjau as $t)
                    <li class="kartu data-diubah:border-maron data-diubah:bg-maron-muda" data-butir="{{ $t['a'] }}_{{ $t['b'] }}">
                        <p class="text-sm text-tinta/60">Kamu memilih</p>
                        <p class="text-base font-bold">{{ $kalimat($t['a'], $t['b'], $t['nilai']) }}</p>
                        @if ($t['saran'] !== null)
                            <p class="mt-2 text-sm font-semibold text-maron">
                                <i class="fa-solid fa-lightbulb mr-1" aria-hidden="true"></i>
                                Saran: {{ $kalimat($t['a'], $t['b'], $t['saran']) }}.
                            </p>
                        @endif
                        <button type="button" data-lompat="{{ $t['a'] }}_{{ $t['b'] }}" class="tombol tombol-garis mt-3">
                            <i class="fa-solid fa-pen text-xs" aria-hidden="true"></i> Ubah ini
                        </button>
                    </li>
                @endforeach
            </ol>
        </section>

        <button type="button" data-ke-ringkasan hidden class="mt-4 inline-flex h-11 items-center gap-2 text-sm font-bold text-maron">
            <i class="fa-solid fa-list" aria-hidden="true"></i> Lihat yang bertabrakan
        </button>
    @endif

    @foreach ($pasangan as [$a, $b])
        @php
            $kunci = "{$a->id}_{$b->id}";
            $terpilih = old("jawaban.$kunci", $jawaban[$kunci] ?? '');
        @endphp
        <fieldset data-langkah="{{ $kunci }}" class="muncul mt-6">
            <legend class="w-full text-center text-xl font-extrabold">Mana yang lebih penting buatmu?</legend>

            <div class="mt-5 grid grid-cols-2 gap-3">
                @foreach ([-1 => $a, 1 => $b] as $arah => $k)
                    <div class="space-y-2">
                        <div class="flex min-h-28 flex-col items-center justify-center rounded-3xl bg-maron-muda p-3 text-center">
                            <p class="text-base font-extrabold text-maron">{{ $k->nama }}</p>
                            <p class="mt-1 text-xs text-tinta/70">{{ $arti[$k->nama] ?? '' }}</p>
                        </div>
                        @foreach ($tingkat as $nilai => $label)
                            <label class="block">
                                <input type="radio" name="jawaban[{{ $kunci }}]" value="{{ $arah * $nilai }}" class="peer sr-only"
                                       aria-label="{{ $k->nama }} {{ $label }} penting" @checked((string) $terpilih === (string) ($arah * $nilai))>
                                <span class="pilihan">{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                @endforeach
            </div>

            <label class="mt-3 block">
                <input type="radio" name="jawaban[{{ $kunci }}]" value="0" class="peer sr-only" @checked((string) $terpilih === '0')>
                <span class="pilihan"><i class="fa-solid fa-equals mr-2" aria-hidden="true"></i> Sama penting</span>
            </label>
        </fieldset>
    @endforeach

    <div data-tombol class="mt-6 flex justify-between gap-3">
        <button type="button" data-kembali class="tombol tombol-garis">
            <i class="fa-solid fa-arrow-left text-xs" aria-hidden="true"></i> Kembali
        </button>
        <button type="button" data-lanjut class="tombol tombol-utama disabled:opacity-40">Lanjut</button>
        <button type="submit" data-kirim class="tombol tombol-utama ml-auto disabled:opacity-40">Selesai</button>
    </div>
</form>
@endsection
