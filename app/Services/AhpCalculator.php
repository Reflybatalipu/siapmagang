<?php

namespace App\Services;

use InvalidArgumentException;

class AhpCalculator
{
    private const RANDOM_INDEX = [3 => 0.58, 4 => 0.90, 5 => 1.12, 6 => 1.24, 7 => 1.32, 8 => 1.41, 9 => 1.45, 10 => 1.49];

    /**
     * Dipakai untuk matriks kriteria maupun matriks tempat.
     *
     * @param  int[]  $kriteriaIds  id baris matriks (kriteria atau tempat)
     * @param  iterable  $perbandingan  berisi kriteria_a_id, kriteria_b_id, dipilih_id, intensitas
     * @return array{bobot: array<int, float>, cr: float, pertentangan: array}
     */
    public function hitung(array $kriteriaIds, iterable $perbandingan): array
    {
        $n = count($kriteriaIds);
        if (! isset(self::RANDOM_INDEX[$n])) {
            throw new InvalidArgumentException('Jumlah yang dibandingkan harus 3 sampai 10.');
        }

        $matriks = $this->susunMatriks($kriteriaIds, $perbandingan);

        $jumlahKolom = [];
        foreach ($kriteriaIds as $j) {
            $jumlahKolom[$j] = array_sum(array_column($matriks, $j));
        }

        $bobot = [];
        foreach ($kriteriaIds as $i) {
            $total = 0;
            foreach ($kriteriaIds as $j) {
                $total += $matriks[$i][$j] / $jumlahKolom[$j];
            }
            $bobot[$i] = $total / $n;
        }

        $lambda = 0;
        foreach ($kriteriaIds as $i) {
            $baris = 0;
            foreach ($kriteriaIds as $j) {
                $baris += $matriks[$i][$j] * $bobot[$j];
            }
            $lambda += $baris / $bobot[$i] / $n;
        }

        return [
            'bobot' => $bobot,
            'cr' => (($lambda - $n) / ($n - 1)) / self::RANDOM_INDEX[$n],
            'pertentangan' => $this->cariPertentangan(array_values($kriteriaIds), $matriks, $bobot),
        ];
    }

    private function susunMatriks(array $ids, iterable $perbandingan): array
    {
        $matriks = [];
        foreach ($ids as $id) {
            $matriks[$id][$id] = 1.0;
        }

        foreach ($perbandingan as $p) {
            $a = $p['kriteria_a_id'];
            $b = $p['kriteria_b_id'];
            $t = (int) $p['intensitas'];
            // Nilai kebalikan dibulatkan 2 desimal supaya sama dengan hitungan manual (1/3 = 0,33)
            [$matriks[$a][$b], $matriks[$b][$a]] = match ($p['dipilih_id']) {
                null => [1.0, 1.0],
                $a => [(float) $t, round(1 / $t, 2)],
                $b => [round(1 / $t, 2), (float) $t],
                default => throw new InvalidArgumentException('Pilihan tidak sesuai pasangan.'),
            };
        }

        foreach ($ids as $id) {
            if (count($matriks[$id]) !== count($ids)) {
                throw new InvalidArgumentException('Perbandingan belum lengkap.');
            }
        }

        return $matriks;
    }

    /**
     * Sasaran: jawaban yang paling jauh dari pola seluruh jawaban (bobot).
     * Lalu dicari kriteria ketiga yang paling jelas menunjukkan tabrakannya.
     * "saran" hanya diisi pada jawaban sasaran.
     *
     * @return array<int, array{a: int, b: int, nilai: float, saran: ?float}>
     */
    private function cariPertentangan(array $ids, array $matriks, array $bobot): array
    {
        $terburuk = 0;
        $sasaran = null;
        foreach ($ids as $x => $a) {
            foreach (array_slice($ids, $x + 1) as $b) {
                $saran = $this->keSkala($bobot[$a] / $bobot[$b]);
                if (abs($saran - $matriks[$a][$b]) < 1e-9) {
                    continue;
                }
                $selisih = abs(log($matriks[$a][$b] * $bobot[$b] / $bobot[$a]));
                if ($selisih > $terburuk) {
                    $terburuk = $selisih;
                    $sasaran = [$a, $b, $saran];
                }
            }
        }

        if (! $sasaran) {
            return [];
        }

        [$a, $b, $saran] = $sasaran;
        $terburuk = -1;
        foreach (array_diff($ids, [$a, $b]) as $k) {
            $selisih = abs(log($matriks[$a][$k] * $matriks[$k][$b] / $matriks[$a][$b]));
            if ($selisih > $terburuk) {
                $terburuk = $selisih;
                $ketiga = $k;
            }
        }

        // Urutan a-b harus sama dengan urutan pertanyaan di layar
        $urutan = array_flip($ids);
        $butir = function (int $i, int $j, ?float $usul = null) use ($matriks, $urutan) {
            [$i, $j] = $urutan[$i] < $urutan[$j] ? [$i, $j] : [$j, $i];

            return ['a' => $i, 'b' => $j, 'nilai' => $matriks[$i][$j], 'saran' => $usul];
        };

        return [$butir($a, $b, $saran), $butir($a, $ketiga), $butir($b, $ketiga)];
    }

    /** Membulatkan ke pilihan yang tersedia di layar. */
    private function keSkala(float $ideal): float
    {
        $hasil = 1.0;
        foreach ([0.11, 0.14, 0.2, 0.33, 3, 5, 7, 9] as $pilihan) {
            if (abs(log($pilihan / $ideal)) < abs(log($hasil / $ideal))) {
                $hasil = (float) $pilihan;
            }
        }

        return $hasil;
    }
}
