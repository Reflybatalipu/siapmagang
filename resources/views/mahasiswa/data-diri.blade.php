@extends('layouts.app')

@section('judul', 'Mulai Penilaian')

@section('isi')
<div class="halaman muncul">
    <h1 class="text-2xl font-extrabold">Kenalan dulu, ya</h1>
    <p class="mt-1 text-base text-tinta/70">Isi data singkat sebelum mulai.</p>

    @include('partials.galat')

    <form method="POST" action="{{ route('mulai.simpan') }}" class="mt-6 space-y-5">
        @csrf

        <label class="block text-sm font-bold">
            Nama
            <input type="text" name="nama" value="{{ old('nama') }}" required maxlength="100" autocomplete="name" class="isian">
        </label>

        <fieldset>
            <legend class="text-sm font-bold">Mau pakai penilaian siapa?</legend>
            @php
                $opsi = [
                    'sendiri' => ['fa-user-check', 'Penilaianku sendiri', '15 pertanyaan singkat, hasilnya sesuai dirimu.'],
                    'wawancara' => ['fa-users', 'Hasil wawancara', 'Lebih cepat, langsung ke langkah berikutnya.'],
                ];
            @endphp
            @foreach ($opsi as $nilai => [$ikon, $judul, $ket])
                <label class="mt-3 block">
                    <input type="radio" name="sumber_bobot" value="{{ $nilai }}" class="peer sr-only"
                           @checked(old('sumber_bobot', 'sendiri') === $nilai)>
                    <span class="pilihan justify-start gap-4 p-4 text-left">
                        <i class="fa-solid {{ $ikon }} w-6 text-lg" aria-hidden="true"></i>
                        <span>
                            <span class="block text-base font-bold">{{ $judul }}</span>
                            <span class="block text-sm font-normal opacity-80">{{ $ket }}</span>
                        </span>
                    </span>
                </label>
            @endforeach
        </fieldset>

        <button class="tombol tombol-utama w-full">
            Lanjut <i class="fa-solid fa-arrow-right text-xs" aria-hidden="true"></i>
        </button>
    </form>
</div>
@endsection
