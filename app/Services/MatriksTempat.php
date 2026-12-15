<?php

namespace App\Services;

/**
 * Bobot lokal tempat pada satu kriteria.
 * Baris perbandingan: alternatif_a_id, alternatif_b_id, dipilih_id, intensitas.
 */
class MatriksTempat
{
    public const BATAS_CR = 0.1;

    public function __construct(private AhpCalculator $ahp) {}

    /**
     * Tempat yang ikut diperingkat: perbandingannya lengkap di semua kriteria.
     * Tempat yang lebih dulu dibuat (id kecil) didahulukan.
     *
     * @param  int[]  $tempatIds  tempat aktif, urut id
     * @param  int[]  $kriteriaIds
     * @return int[]
     */
    public function yangLengkap(array $tempatIds, array $kriteriaIds, iterable $baris): array
    {
        $ada = [];
        foreach ($baris as $p) {
            $ada[$p['kriteria_id']][$this->kunci($p['alternatif_a_id'], $p['alternatif_b_id'])] = true;
        }

        $lengkap = [];
        foreach ($tempatIds as $calon) {
            foreach ($lengkap as $lain) {
                foreach ($kriteriaIds as $k) {
                    if (! isset($ada[$k][$this->kunci($calon, $lain)])) {
                        continue 3;
                    }
                }
            }
            $lengkap[] = $calon;
        }

        return $lengkap;
    }

    /**
     * @param  int[]  $tempatIds
     * @param  iterable  $baris  perbandingan untuk SATU kriteria
     * @return array{bobot: array<int, float>, cr: float, pertentangan: array}
     */
    public function hitung(array $tempatIds, iterable $baris): array
    {
        $masukan = [];
        foreach ($baris as $p) {
            if (in_array($p['alternatif_a_id'], $tempatIds) && in_array($p['alternatif_b_id'], $tempatIds)) {
                $masukan[] = [
                    'kriteria_a_id' => $p['alternatif_a_id'],
                    'kriteria_b_id' => $p['alternatif_b_id'],
                    'dipilih_id' => $p['dipilih_id'],
                    'intensitas' => $p['intensitas'],
                ];
            }
        }

        return $this->ahp->hitung($tempatIds, $masukan);
    }

    /** @return array<int, array{0: int, 1: int}> semua pasangan, urut seperti daftar tempat */
    public function pasangan(array $tempatIds): array
    {
        $hasil = [];
        foreach (array_values($tempatIds) as $i => $a) {
            foreach (array_slice(array_values($tempatIds), $i + 1) as $b) {
                $hasil[] = [$a, $b];
            }
        }

        return $hasil;
    }

    /** Nilai pilihan di layar: negatif = tempat pertama, 0 = sama, positif = tempat kedua. */
    public function keNilai(array|object $p): int
    {
        $arah = $p['dipilih_id'] === $p['alternatif_a_id'] ? -1 : 1;

        return $p['dipilih_id'] === null ? 0 : $arah * ($p['intensitas'] - 1);
    }

    public function dariNilai(int $nilai, int $a, int $b): array
    {
        return [
            'alternatif_a_id' => $a,
            'alternatif_b_id' => $b,
            'dipilih_id' => match ($nilai <=> 0) { -1 => $a, 1 => $b, 0 => null },
            'intensitas' => abs($nilai) + 1,
        ];
    }

    private function kunci(int $a, int $b): string
    {
        return min($a, $b).'_'.max($a, $b);
    }
}
