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
        // Data kelayakan (Tabel 4 laporan). Tanggal verifikasi sengaja kosong:
        // isi lewat menu admin setelah data dicocokkan dengan sumbernya.
        $kelayakan = [
            'Diskominfo' => [
                'persyaratan' => 'Mahasiswa aktif Program Studi Sistem Informasi (jalur kerja sama/pengantar resmi kampus).',
                'kuota' => 'Terbatas sesuai kebutuhan teknis tim pengembang aplikasi/website OPD (tidak dipublikasikan terbuka).',
                'periode' => 'Periode 2026',
                'status_penerimaan' => 'dibuka',
            ],
            'BPMP' => [
                'persyaratan' => "WNI dengan NIK valid\nLulusan D3/S1 dari perguruan tinggi terdaftar di Kemdiktisaintek/Kemendikbudristek\nPaling lama 1 tahun sejak tanggal ijazah\nBelum pernah mengikuti Program Pemagangan Nasional\nSehat jasmani dan rohani",
                'kuota' => '7 lowongan pada portal MagangHub dengan unit yang berbeda',
                'periode' => 'Periode 2026',
                'status_penerimaan' => 'dibuka',
            ],
            'BPS' => [
                'persyaratan' => "WNI (dibuktikan dengan NIK)\nFresh graduate (maksimal 1 tahun sejak tanggal ijazah)\nBerasal dari perguruan tinggi yang terdaftar di Kemendiktisaintek",
                'kuota' => '8 kuota: Kehumasan dan Publisitas (2), Pengelola Keuangan (2), Statistisi (3), Pranata Komputer (1)',
                'periode' => 'Pendaftaran 15-28 Juli 2026; pelaksanaan mulai 10 Agustus 2026 (6 bulan)',
                'status_penerimaan' => 'belum_pasti',
            ],
            'PT Telkom' => [
                'persyaratan' => "Mahasiswa aktif D3/S1 minimal semester 5 atau fresh graduate\nProgram studi relevan (Informatika/Sistem Informasi/TI)\nCV berbasis ATS, transkrip nilai, dan KTP\nSurat rekomendasi prodi dan portofolio proyek/kode",
                'kuota' => 'Bervariasi per role teknis sesuai kebutuhan unit kerja (portal Magenta BUMN)',
                'periode' => 'Okt 2025 - Mar 2026; Batch 1 Mar - Jul 2026 (5-6 bulan)',
                'status_penerimaan' => 'belum_pasti',
            ],
        ];
        foreach ($kelayakan as $nama => $data) {
            $t = Alternatif::firstOrCreate(['nama' => $nama], ['aktif' => true]);
            // Jangan menimpa data yang sudah diisi admin
            if ($t->persyaratan === null) {
                $t->fill($data)->save();
            }
            $tempat[] = $t->id;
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
