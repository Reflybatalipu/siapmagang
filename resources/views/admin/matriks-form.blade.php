@extends('layouts.admin')

@section('judul', 'Matriks '.$kriteria->nama)

@section('isi')
<a href="{{ route('admin.matriks.index') }}" class="inline-flex h-11 items-center gap-2 text-sm font-bold text-maron">
    <i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Matriks tempat
</a>
<h1 class="text-2xl font-extrabold">{{ $kriteria->nama }}</h1>
<p class="mt-1 text-sm text-tinta/70">Isi kotak putih: seberapa unggul tempat di <b>baris</b> dibanding tempat di <b>kolom</b>. Angka 3 berarti baris lebih unggul, 1/3 berarti kolom lebih unggul.</p>

@include('partials.galat')

@php
    $daftar = array_values($tempat->all());
    $huruf = range('A', 'J');
@endphp

<form method="POST" action="{{ route('admin.matriks.update', $kriteria) }}" class="mt-4">
    @csrf
    @method('PUT')

    <div class="overflow-x-auto rounded-3xl border border-maron-garis p-2">
        <table data-matriks="{{ count($daftar) }}" class="w-full border-separate border-spacing-1 text-center text-sm">
            <thead>
                <tr class="text-maron">
                    <th></th>
                    @foreach ($daftar as $j => $t)
                        <th scope="col" class="min-w-12 py-1 font-extrabold"><abbr title="{{ $t->nama }}" class="no-underline">{{ $huruf[$j] }}</abbr></th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach ($daftar as $i => $baris)
                    <tr>
                        <th scope="row" class="pr-1 text-left text-xs font-bold leading-tight">
                            <span class="text-maron">{{ $huruf[$i] }}</span> {{ $baris->nama }}
                        </th>
                        @foreach ($daftar as $j => $kolom)
                            <td>
                                @if ($i === $j)
                                    <span class="grid h-11 place-items-center rounded-xl bg-maron-muda font-bold text-tinta/50">1</span>
                                @elseif ($i < $j)
                                    @php
                                        $kunci = "{$baris->id}_{$kolom->id}";
                                        $terpilih = (string) old("nilai.$kunci", $awal[$kunci] ?? '');
                                    @endphp
                                    <select name="nilai[{{ $kunci }}]" data-i="{{ $i }}" data-j="{{ $j }}" required
                                            aria-label="{{ $baris->nama }} dibanding {{ $kolom->nama }}"
                                            class="h-11 w-full min-w-12 cursor-pointer appearance-none rounded-xl border border-maron bg-white text-center font-bold [text-align-last:center] focus:ring-4 focus:ring-maron-muda">
                                        @if ($terpilih === '')
                                            <option value="">-</option>
                                        @endif
                                        @foreach (range(-8, 8) as $v)
                                            <option value="{{ $v }}" @selected($terpilih === (string) $v)>{{ $v <= 0 ? abs($v) + 1 : '1/'.($v + 1) }}</option>
                                        @endforeach
                                    </select>
                                @else
                                    <span data-cermin="{{ $j }}-{{ $i }}" class="grid h-11 place-items-center rounded-xl bg-maron-muda text-tinta/70">-</span>
                                @endif
                            </td>
                        @endforeach
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <h2 class="mt-5 text-lg font-extrabold">Bobot lokal</h2>
    <ul class="kartu mt-2 space-y-2 text-base">
        @foreach ($daftar as $i => $t)
            <li class="flex justify-between gap-3">
                <span><b class="text-maron">{{ $huruf[$i] }}</b> {{ $t->nama }}</span>
                <span data-bobot="{{ $i }}" class="tabular-nums">-</span>
            </li>
        @endforeach
        <li class="flex justify-between gap-3 font-bold text-maron">
            <span>CR</span><span data-cr class="tabular-nums" aria-live="polite">-</span>
        </li>
    </ul>

    <button class="tombol tombol-utama mt-5 w-full">Simpan</button>
</form>
@endsection
