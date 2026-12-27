@extends('layouts.app')

@section('judul', 'Hasil untukmu')

@php
    $tertinggi = $hasil->first()?->skor ?: 1;
    $bobot = collect($hasil->first()?->rincian['bobot'] ?? [])->sortDesc();
@endphp

@push('kepala')
    {{-- Tautan hasil bersifat pribadi, jangan diindeks mesin pencari --}}
    <meta name="robots" content="noindex, nofollow">
@endpush

@section('isi')
<div class="halaman">
    <h1 class="muncul text-2xl font-extrabold">Hasil untuk {{ $sesi->nama }}</h1>
    <p class="muncul mt-1 text-base text-tinta/70">Urutan tempat magang yang paling cocok.</p>

    @if ($alasan)
        <div class="muncul mt-5 flex gap-3 rounded-3xl bg-maron p-5 text-white" style="--jeda: 80ms">
            <i class="fa-solid fa-lightbulb mt-1" aria-hidden="true"></i>
            <p class="text-base leading-relaxed">{{ $alasan }}</p>
        </div>
    @endif

    <ol class="mt-5 space-y-3">
        @foreach ($hasil as $h)
            <li class="kartu muncul" style="--jeda: {{ 160 + $loop->index * 80 }}ms">
                <div class="flex items-center gap-3">
                    <span class="grid size-10 shrink-0 place-items-center rounded-full bg-maron-muda font-extrabold text-maron">{{ $h->peringkat }}</span>
                    <p class="grow text-base font-bold">{{ $h->alternatif->nama }}</p>
                    <p class="text-sm font-bold tabular-nums text-maron">{{ number_format($h->skor, 4, ',', '.') }}</p>
                </div>
                <div class="mt-3 h-2 rounded-full bg-maron-muda" aria-hidden="true">
                    <div class="h-full rounded-full bg-maron" style="width: {{ round($h->skor / $tertinggi * 100, 1) }}%"></div>
                </div>
            </li>
        @endforeach
    </ol>

    <h2 class="mt-8 text-lg font-extrabold">Cek dulu sebelum mendaftar</h2>
    <p class="mt-1 text-sm text-tinta/70">Peringkat di atas hanya menilai kecocokan. Pastikan kamu memenuhi syarat dan tempatnya sedang menerima.</p>
    <div class="mt-3 space-y-3">
        @foreach ($hasil as $h)
            @php($t = $h->alternatif)
            <details class="kartu" @if ($loop->first) open @endif>
                <summary class="flex cursor-pointer items-center gap-2 text-base font-bold">
                    <span class="grow">{{ $t->nama }}</span>
                    <span class="rounded-full bg-maron-muda px-3 py-1 text-xs font-bold text-maron">{{ $t->labelStatus() }}</span>
                </summary>
                <dl class="mt-3 space-y-2 text-sm leading-relaxed">
                    <div><dt class="font-bold">Persyaratan</dt><dd class="whitespace-pre-line text-tinta/80">{{ $t->persyaratan ?: 'Belum dicatat.' }}</dd></div>
                    <div><dt class="font-bold">Kuota</dt><dd class="text-tinta/80">{{ $t->kuota ?: 'Belum dicatat.' }}</dd></div>
                    <div><dt class="font-bold">Periode</dt><dd class="text-tinta/80">{{ $t->periode ?: 'Belum dicatat.' }}</dd></div>
                    <div><dt class="font-bold">Diverifikasi</dt><dd class="text-tinta/80">{{ $t->diverifikasi_at?->translatedFormat('j F Y') ?? 'Belum diverifikasi' }}</dd></div>
                </dl>
                @if ($t->peringatan())
                    <p class="mt-3 flex gap-2 rounded-2xl bg-maron-muda p-3 text-sm font-semibold text-maron">
                        <i class="fa-solid fa-triangle-exclamation mt-0.5" aria-hidden="true"></i>
                        <span>{{ $t->peringatan() }}</span>
                    </p>
                @endif
                @if ($t->sumber_url)
                    <a href="{{ $t->sumber_url }}" target="_blank" rel="noopener noreferrer" class="mt-3 inline-flex h-11 items-center gap-2 text-sm font-bold text-maron underline">
                        <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i> Buka sumber
                    </a>
                @endif
            </details>
        @endforeach
    </div>

    @if ($belumBisa->isNotEmpty())
        <h2 class="mt-8 text-lg font-extrabold">Belum bisa dipilih</h2>
        <p class="mt-1 text-sm text-tinta/70">Tempat berikut sedang tidak menerima mahasiswa magang, jadi tidak ikut diperingkat.</p>
        <ul class="mt-3 space-y-2">
            @foreach ($belumBisa as $t)
                <li class="kartu text-sm"><span class="font-bold">{{ $t->nama }}</span>
                    @if ($t->periode) <span class="text-tinta/70"> · {{ $t->periode }}</span> @endif
                </li>
            @endforeach
        </ul>
    @endif

    <h2 class="mt-8 text-lg font-extrabold">Seberapa penting tiap hal</h2>
    @php
        // Pembulatan hanya untuk tampilan: metode sisa terbesar agar jumlah persen selalu 100.
        $persen = array_map(fn ($n) => (int) floor($n * 100), $bobot);
        $sisa = array_map(fn ($n) => $n * 100 - floor($n * 100), $bobot);
        arsort($sisa);
        foreach (array_slice(array_keys($sisa), 0, 100 - array_sum($persen)) as $id) {
            $persen[$id]++;
        }
    @endphp
    <div class="kartu mt-3 space-y-3">
        @foreach ($bobot as $id => $nilai)
            <div>
                <div class="flex justify-between text-sm font-semibold">
                    <span>{{ $kriteria[$id] }}</span>
                    <span class="tabular-nums">{{ $persen[$id] }}%</span>
                </div>
                <div class="mt-1 h-2 rounded-full bg-maron-muda" aria-hidden="true">
                    <div class="h-full rounded-full bg-maron" style="width: {{ round($nilai * 100, 1) }}%"></div>
                </div>
            </div>
        @endforeach
    </div>

    <section class="kartu mt-8" data-simpan data-token="{{ $sesi->token }}" data-nama="{{ $sesi->nama }}"
             data-waktu="{{ $sesi->selesai_at->toIso8601String() }}" data-teratas="{{ $hasil->first()?->alternatif->nama }}">
        <h2 class="text-lg font-extrabold">Simpan hasil ini</h2>
        <p class="mt-1 text-sm leading-relaxed text-tinta/70">Scan kode QR atau buka tautannya kapan saja untuk melihat halaman ini lagi.</p>

        <div class="mt-4 flex justify-center">
            <canvas data-qr class="size-48 rounded-2xl border border-maron-garis" role="img" aria-label="Kode QR untuk membuka hasil ini"></canvas>
        </div>

        <label class="mt-4 block text-sm font-semibold" for="tautan-hasil">Tautan hasil</label>
        <input id="tautan-hasil" data-tautan class="isian text-sm" type="text" readonly value="{{ url()->current() }}">

        <div class="mt-3 grid grid-cols-2 gap-2">
            <button type="button" data-unduh class="tombol tombol-utama px-3">
                <i class="fa-solid fa-download" aria-hidden="true"></i> Unduh QR
            </button>
            <button type="button" data-salin class="tombol tombol-garis px-3">
                <i class="fa-regular fa-copy" aria-hidden="true"></i> <span>Salin tautan</span>
            </button>
        </div>
        <button type="button" data-bagikan hidden class="tombol tombol-garis mt-2 w-full">
            <i class="fa-solid fa-share-nodes" aria-hidden="true"></i> Bagikan
        </button>

        <p class="mt-4 flex gap-2 text-xs leading-relaxed text-tinta/70">
            <i class="fa-solid fa-lock mt-0.5" aria-hidden="true"></i>
            <span>Siapa pun yang memegang tautan atau QR ini bisa melihat hasilmu. Bagikan hanya kepada orang yang kamu percaya.</span>
        </p>
        <p class="mt-2 text-xs text-tinta/70">
            Hasil ini juga tersimpan di <a href="{{ route('riwayat.saya') }}" class="font-semibold text-maron underline">Riwayat</a> pada perangkat ini.
        </p>
    </section>

    <a href="{{ route('mulai') }}" class="tombol tombol-garis mt-6 w-full">
        <i class="fa-solid fa-rotate-right" aria-hidden="true"></i> Coba lagi
    </a>
</div>
@endsection
