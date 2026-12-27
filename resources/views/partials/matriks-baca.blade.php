{{-- Matriks hanya-baca. Variabel: $daftar (daftar nama berurutan), $grid (dari TampilanMatriks::susun) --}}
@php $huruf = range('A', 'J'); @endphp
<div class="overflow-x-auto rounded-3xl border border-maron-garis bg-white p-2">
    <table class="w-full border-separate border-spacing-1 text-center text-sm">
        <thead>
            <tr class="text-maron">
                <th></th>
                @foreach ($daftar as $j => $nama)
                    <th scope="col" class="min-w-12 py-1 font-extrabold"><abbr title="{{ $nama }}" class="no-underline">{{ $huruf[$j] }}</abbr></th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach ($daftar as $i => $nama)
                <tr>
                    <th scope="row" class="pr-1 text-left text-xs font-bold leading-tight">
                        <span class="text-maron">{{ $huruf[$i] }}</span> {{ $nama }}
                    </th>
                    @foreach ($daftar as $j => $_)
                        @php $sel = $grid[$i][$j]; @endphp
                        <td>
                            @if ($i === $j)
                                <span class="grid h-11 place-items-center rounded-xl bg-maron-muda font-bold text-tinta/50">1</span>
                            @elseif ($i < $j)
                                <span class="grid h-11 min-w-12 place-items-center rounded-xl border border-maron bg-white font-bold tabular-nums">{{ $sel['teks'] }}</span>
                            @else
                                <span class="grid h-11 min-w-12 place-items-center rounded-xl bg-maron-muda tabular-nums text-tinta/70">{{ $sel['teks'] }}</span>
                            @endif
                        </td>
                    @endforeach
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
