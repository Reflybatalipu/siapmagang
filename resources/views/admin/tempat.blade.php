@extends('layouts.admin')

@section('judul', 'Tempat Magang')

@section('isi')
<h1 class="text-2xl font-extrabold">Tempat magang</h1>

<a href="{{ route('admin.tempat.create') }}" class="tombol tombol-utama mt-4 w-full">
    <i class="fa-solid fa-plus" aria-hidden="true"></i> Tambah tempat
</a>

<ul class="mt-4 space-y-3">
    @foreach ($alternatif as $a)
        <li>
            <a href="{{ route('admin.tempat.edit', $a) }}" class="kartu flex items-center gap-3 transition hover:border-maron">
                <div class="grow">
                    <p class="text-base font-bold">{{ $a->nama }}</p>
                    <p class="text-sm text-tinta/60">
                        {{ $a->aktif ? 'Aktif' : 'Nonaktif' }}
                        @if ($a->skor_count < $jumlahKriteria)
                            , skor belum lengkap
                        @endif
                    </p>
                </div>
                <i class="fa-solid fa-pen text-maron" aria-hidden="true"></i>
            </a>
        </li>
    @endforeach
</ul>
@endsection
