<?php

namespace Database\Seeders;

use App\Models\Alternatif;
use App\Models\BobotWawancara;
use App\Models\Kriteria;
use Illuminate\Database\Seeder;

class SpkSeeder extends Seeder
{
    public function run(): void
    {
        // [nama, atribut, boleh_diubah, pedoman skor 5 sampai 1]
        $daftarKriteria = [
            'C1' => ['Bidang', 'benefit', true, ['≥80% tugas sesuai bidang', '60 sampai <80%', '40 sampai <60%', '20 sampai <40%', '<20%']],
            'C2' => ['Jarak/Lokasi', 'cost', true, ['≤5 km', '>5 sampai 10 km', '>10 sampai 15 km', '>15 sampai 20 km', '>20 km']],
            'C3' => ['Lingkungan', 'benefit', false, ['5 indikator terpenuhi', '4 indikator', '3 indikator', '2 indikator', '0-1 indikator, atau ada keluhan perundungan/pelecehan']],
            'C4' => ['Biaya', 'cost', false, ['≤Rp1 juta', '>Rp1 sampai 2 juta', '>Rp2 sampai 3 juta', '>Rp3 sampai 4 juta', '>Rp4 juta']],
            'C5' => ['Kualitas Mentor', 'benefit', false, [
                'Ilmu tinggi dan sesuai bidang, pengalaman >5 tahun, bimbingan terjadwal, umpan balik rutin',
                'Kompeten, pengalaman 3-5 tahun, bimbingan cukup rutin, umpan balik jelas',
                'Kompeten, waktu terbatas, membimbing saat diminta',
                'Kurang menguasai bidang atau sangat sibuk, arahan kurang',
                'Tidak ada mentor atau tidak pernah membimbing',
            ]],
            'C6' => ['Reputasi', 'benefit', false, [
                'Dikenal luas, >10 tahun, bersertifikasi/penghargaan, MoU aktif dengan kampus',
                'Dikenal di daerah, 5-10 tahun, cukup sertifikasi/penghargaan',
                'Dikenal terbatas di kota/kabupaten, 3-5 tahun, belum ada MoU formal',
                'Baru dikenal, 1-3 tahun, informasi publik terbatas',
                'Hampir tidak ada informasi, <1 tahun, atau ada keluhan mahasiswa magang',
            ]],
        ];

        $id = [];
        foreach ($daftarKriteria as $kode => [$nama, $atribut, $bolehDiubah, $pedoman]) {
            $kriteria = Kriteria::updateOrCreate(
                ['kode' => $kode],
                ['nama' => $nama, 'atribut' => $atribut, 'boleh_diubah' => $bolehDiubah],
            );
            $id[$kode] = $kriteria->id;

            foreach ($pedoman as $i => $keterangan) {
                $kriteria->pedomanSkor()->updateOrCreate(['skor' => 5 - $i], ['keterangan' => $keterangan]);
            }
        }

        // skor urut C1 sampai C6
        $daftarAlternatif = [
            'Diskominfo' => [5, 2, 4, 5, 5, 5],
            'BPMP' => [4, 4, 5, 4, 5, 5],
            'BPS' => [3, 5, 4, 5, 4, 5],
            'PT Telkom' => [3, 5, 3, 5, 5, 5],
        ];

        foreach ($daftarAlternatif as $nama => $skor) {
            $alternatif = Alternatif::updateOrCreate(['nama' => $nama]);
            foreach (array_values($id) as $i => $kriteriaId) {
                $alternatif->skor()->updateOrCreate(['kriteria_id' => $kriteriaId], ['skor' => $skor[$i]]);
            }
        }

        // [kriteria A, kriteria B, yang dipilih (null = sama penting), intensitas]
        $wawancara = [
            ['C1', 'C2', null, 1], ['C1', 'C3', 'C1', 5], ['C1', 'C4', 'C1', 3], ['C1', 'C5', 'C1', 3], ['C1', 'C6', 'C1', 3],
            ['C2', 'C3', 'C2', 3], ['C2', 'C4', 'C2', 3], ['C2', 'C5', 'C2', 3], ['C2', 'C6', 'C2', 3],
            ['C3', 'C4', 'C3', 3], ['C3', 'C5', null, 1], ['C3', 'C6', null, 1],
            ['C4', 'C5', 'C5', 3], ['C4', 'C6', null, 1],
            ['C5', 'C6', null, 1],
        ];

        foreach ($wawancara as [$a, $b, $dipilih, $intensitas]) {
            BobotWawancara::updateOrCreate(
                ['kriteria_a_id' => $id[$a], 'kriteria_b_id' => $id[$b]],
                ['dipilih_id' => $dipilih ? $id[$dipilih] : null, 'intensitas' => $intensitas],
            );
        }
    }
}