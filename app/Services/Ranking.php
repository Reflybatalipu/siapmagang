<?php

namespace App\Services;

class Ranking
{
    /**
     * Nilai berupa bobot lokal tiap tempat (jumlah per kriteria = 1), sehingga
     * pembagian dengan total kolom tidak mengubah nilainya.
     *
     * @param  array<int, array<int, float>>  $skor  [alternatif_id => [kriteria_id => skor]]
     * @param  array<int, float>  $bobot  [kriteria_id => bobot]
     * @return array  urut dari peringkat 1
     */
    public function hitung(array $skor, array $bobot): array
    {
        $total = [];
        foreach (array_keys($bobot) as $k) {
            $total[$k] = array_sum(array_column($skor, $k));
        }

        $hasil = [];
        foreach ($skor as $alternatifId => $nilai) {
            $normal = [];
            $akhir = 0;
            foreach ($bobot as $k => $w) {
                $normal[$k] = $nilai[$k] / $total[$k];
                $akhir += $w * $normal[$k];
            }
            $hasil[] = ['alternatif_id' => $alternatifId, 'skor' => $akhir, 'normal' => $normal];
        }

        usort($hasil, fn ($x, $y) => $y['skor'] <=> $x['skor']);

        return $hasil;
    }
}
