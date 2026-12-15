{{-- $nama: awalan nama isian; $pasangan, $tempat, $awal --}}
@foreach ($pasangan as [$a, $b])
    @php
        $kunci = "{$a}_{$b}";
        $dot = str_replace(['[', ']'], ['.', ''], $nama);
        $terpilih = (string) old("$dot.$kunci", $awal[$kunci] ?? '');
        $pilihan = [];
        foreach ([[-1, $a, [8, 6, 4, 2]], [1, $b, [2, 4, 6, 8]]] as [$arah, $id, $langkah]) {
            if ($arah === 1) {
                $pilihan['0'] = 'Sama saja';
            }
            foreach ($langkah as $n) {
                $label = [2 => 'sedikit lebih', 4 => 'lebih', 6 => 'sangat lebih', 8 => 'jauh lebih'][$n];
                $pilihan[(string) ($arah * $n)] = "{$tempat[$id]->nama} {$label}";
            }
        }
        // Nilai antara (2, 4, 6, 8 skala Saaty) hanya muncul kalau sudah tersimpan
        if ($terpilih !== '' && ! array_key_exists($terpilih, $pilihan)) {
            $id = (int) $terpilih < 0 ? $a : $b;
            $pilihan[$terpilih] = "{$tempat[$id]->nama} (nilai ".(abs((int) $terpilih) + 1).')';
        }
    @endphp
    <label class="mt-3 block text-sm font-bold">
        {{ $tempat[$a]->nama }} atau {{ $tempat[$b]->nama }}?
        <select name="{{ $nama }}[{{ $kunci }}]" required class="isian cursor-pointer">
            @if ($terpilih === '')
                <option value="">Pilih</option>
            @endif
            @foreach ($pilihan as $nilai => $label)
                <option value="{{ $nilai }}" @selected($terpilih === (string) $nilai)>{{ $label }}</option>
            @endforeach
        </select>
    </label>
@endforeach
