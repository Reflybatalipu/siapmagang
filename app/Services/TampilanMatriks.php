<?php

namespace App\Services;

/**
 * Menyusun matriks perbandingan berpasangan untuk dibaca di layar (bukan untuk dihitung).
 * Nilai dibaca "baris dibanding kolom": 3 berarti baris unggul, 1/3 berarti kolom unggul.
 */
class TampilanMatriks
{
    /**
     * @param  int[]  $ids  urutan baris/kolom
     * @param  array<int, array{0:int,1:int,2:?int,3:int}>  $pasangan  [a, b, dipilih_id, intensitas]
     * @return array<int, array<int, array{teks:string, kosong:bool}>>
     */
    public static function susun(array $ids, array $pasangan): array
    {
        $peta = [];
        foreach ($pasangan as [$a, $b, $dipilih, $intensitas]) {
            $peta[$a][$b] = [$dipilih, (int) $intensitas];
            $peta[$b][$a] = [$dipilih, (int) $intensitas];
        }

        $grid = [];
        foreach ($ids as $i => $baris) {
            foreach ($ids as $j => $kolom) {
                if ($i === $j) {
                    $grid[$i][$j] = ['teks' => '1', 'kosong' => false];

                    continue;
                }
                if (! isset($peta[$baris][$kolom])) {
                    $grid[$i][$j] = ['teks' => '-', 'kosong' => true];

                    continue;
                }
                [$dipilih, $n] = $peta[$baris][$kolom];
                $teks = match (true) {
                    $dipilih === null || $n <= 1 => '1',
                    $dipilih === $baris => (string) $n,
                    default => '1/'.$n,
                };
                $grid[$i][$j] = ['teks' => $teks, 'kosong' => false];
            }
        }

        return $grid;
    }
}
