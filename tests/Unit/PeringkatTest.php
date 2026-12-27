<?php

namespace Tests\Unit;

use App\Services\AhpCalculator;
use App\Services\MatriksTempat;
use App\Services\Ranking;
use PHPUnit\Framework\TestCase;

/** Angka harapan diambil dari hitungan manual di laporan. */
class PeringkatTest extends TestCase
{
    public function test_prioritas_global_sama_dengan_laporan(): void
    {
        $ahp = new AhpCalculator;
        $matriks = new MatriksTempat($ahp);

        // 1 = sama, positif = pertama lebih unggul, negatif = kedua
        $baris = fn (array $pasangan, array $nilai, string $a, string $b) => array_map(fn ($p, $n) => [
            $a => $p[0], $b => $p[1],
            'dipilih_id' => $n === 1 ? null : ($n > 0 ? $p[0] : $p[1]),
            'intensitas' => abs($n),
        ], $pasangan, $nilai);

        $kriteria = $ahp->hitung(range(1, 6), $baris(
            $matriks->pasangan(range(1, 6)),
            [1, 5, 3, 3, 3, 3, 3, 3, 3, 3, 1, 1, -3, 1, 1],
            'kriteria_a_id', 'kriteria_b_id',
        ));

        $tempat = [1, 2, 3, 4]; // Diskominfo, BPMP, BPS, PT Telkom
        $antarTempat = [
            1 => [5, 3, 3, -3, -3, 1],
            2 => [-5, 1, 1, 5, 5, 3],
            3 => [3, 3, 1, -3, -3, -3],
            4 => [5, -3, -3, -5, -5, 1],
            5 => [3, 1, 5, -3, 1, 3],
            6 => [-3, 3, -3, 3, 1, -3],
        ];

        $lokal = [];
        foreach ($antarTempat as $k => $nilai) {
            $hasil = $matriks->hitung($tempat, $baris($matriks->pasangan($tempat), $nilai, 'alternatif_a_id', 'alternatif_b_id'));
            $this->assertLessThanOrEqual(0.1, $hasil['cr']);
            foreach ($hasil['bobot'] as $t => $w) {
                $lokal[$t][$k] = $w;
            }
        }

        $peringkat = (new Ranking)->hitung($lokal, $kriteria['bobot']);

        $this->assertSame([1, 2, 3, 4], array_column($peringkat, 'alternatif_id'));
        foreach ([0.3175, 0.2631, 0.2117, 0.2077] as $i => $harapan) {
            $this->assertEqualsWithDelta($harapan, $peringkat[$i]['skor'], 0.0001);
        }
    }
}
