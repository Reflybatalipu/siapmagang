<?php

namespace App\Services;

class Explanation
{
    /**
     * Membandingkan peringkat 1 dan 2: selisih = bobot x (skor normal 1 - skor normal 2).
     *
     * @param  iterable  $hasil  urut peringkat, berisi alternatif->nama dan rincian
     * @param  array<int, string>  $namaKriteria
     */
    public function buat(iterable $hasil, array $namaKriteria): ?string
    {
        $hasil = collect($hasil)->values();
        if ($hasil->count() < 2) {
            return null;
        }

        [$satu, $dua] = [$hasil[0], $hasil[1]];

        $selisih = [];
        foreach ($satu->rincian['bobot'] as $k => $bobot) {
            $selisih[$k] = $bobot * ($satu->rincian['normal'][$k] - $dua->rincian['normal'][$k]);
        }
        arsort($selisih);

        $unggul = array_keys(array_filter($selisih, fn ($s) => $s > 0));
        $kalah = array_keys(array_filter(array_reverse($selisih, true), fn ($s) => $s < 0));

        if (! $unggul) {
            return "{$satu->alternatif->nama} dan {$dua->alternatif->nama} memiliki nilai yang sama.";
        }

        $sebut = fn (array $ids) => implode(' dan ', array_map(
            fn ($k) => $namaKriteria[$k],
            array_slice($ids, 0, 2),
        ));

        $kalimat = "{$satu->alternatif->nama} berada di atas {$dua->alternatif->nama} terutama karena unggul di {$sebut($unggul)}";

        return $kalimat.($kalah ? ", walaupun kalah di {$sebut($kalah)}." : '.');
    }
}