<?php

namespace Database\Seeders;

use App\Models\Alternatif;
use App\Models\Kriteria;
use App\Models\PerbandinganTempat;
use Illuminate\Database\Seeder;

class SpkSeeder extends Seeder
{
    public function run(): void
    {
        // [nama, atribut, boleh disesuaikan mahasiswa]
        $daftarKriteria = [
            'C1' => ['Bidang', 'benefit', true],
            'C2' => ['Jarak/Lokasi', 'cost', true],
            'C3' => ['Lingkungan', 'benefit', false],
            'C4' => ['Biaya', 'cost', false],
            'C5' => ['Kualitas Mentor', 'benefit', false],
            'C6' => ['Reputasi', 'benefit', false],
        ];

        $kriteria = [];
        foreach ($daftarKriteria as $kode => [$nama, $atribut, $bolehDiubah]) {
            $kriteria[$kode] = Kriteria::updateOrCreate(
                ['kode' => $kode],
                ['nama' => $nama, 'atribut' => $atribut, 'boleh_diubah' => $bolehDiubah],
            )->id;
        }

        $tempat = [];
        foreach (['Diskominfo', 'BPMP', 'BPS', 'PT Telkom'] as $nama) {
            $tempat[] = Alternatif::firstOrCreate(['nama' => $nama], ['aktif' => true])->id;
        }

        // Matriks antartempat (Tabel pada laporan). Urutan pasangan:
        // Diskominfo-BPMP, Diskominfo-BPS, Diskominfo-Telkom, BPMP-BPS, BPMP-Telkom, BPS-Telkom.
        // Angka positif: tempat pertama lebih unggul. Negatif: tempat kedua. 1: sama.
        $matriks = [
            'C1' => [5, 3, 3, -3, -3, 1],
            'C2' => [-5, 1, 1, 5, 5, 3],
            'C3' => [3, 3, 1, -3, -3, -3],
            'C4' => [5, -3, -3, -5, -5, 1],
            'C5' => [3, 1, 5, -3, 1, 3],
            'C6' => [-3, 3, -3, 3, 1, -3],
        ];
        $pasangan = [[0, 1], [0, 2], [0, 3], [1, 2], [1, 3], [2, 3]];

        foreach ($matriks as $kode => $nilai) {
            foreach ($pasangan as $i => [$x, $y]) {
                [$a, $b, $v] = [$tempat[$x], $tempat[$y], $nilai[$i]];
                // Pasangan selalu disimpan dengan id kecil di depan
                if ($a > $b) {
                    [$a, $b, $v] = [$b, $a, $v === 1 ? 1 : -$v];
                }
                PerbandinganTempat::updateOrCreate(
                    ['kriteria_id' => $kriteria[$kode], 'alternatif_a_id' => $a, 'alternatif_b_id' => $b],
                    [
                        'dipilih_id' => $v === 1 ? null : ($v > 0 ? $a : $b),
                        'intensitas' => abs($v),
                    ],
                );
            }
        }
    }
}
