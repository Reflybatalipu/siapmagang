<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BobotWawancara;
use App\Models\Kriteria;
use App\Models\Sesi;
use Illuminate\Http\Request;

/**
 * Data untuk Power Query di Excel. Satu arah: sistem ke Excel.
 * Angka desimal dikirim sebagai bilangan bulat (x 1.000.000) supaya
 * tidak terpengaruh pengaturan koma atau titik di komputer.
 */
class SinkronExcelController extends Controller
{
    private const SKALA = 1_000_000;

    /** Satu baris per pengisian: 15 jawaban, CR, dan bobot. */
    public function sesi(Request $request)
    {
        $this->cekToken($request);

        $ids = Kriteria::orderBy('kode')->pluck('id')->all();
        $pasangan = [];
        foreach ($ids as $i => $a) {
            foreach (array_slice($ids, $i + 1) as $b) {
                $pasangan[] = [$a, $b];
            }
        }
        $wawancara = BobotWawancara::all();

        $baris = [[
            'no_sesi', 'waktu_wita', 'nama', 'sumber_bobot', 'cr_x1juta',
            ...array_map(fn ($k) => sprintf('P%02d', $k + 1), array_keys($pasangan)),
            ...array_map(fn ($k) => sprintf('bobot_C%d_x1juta', $k + 1), array_keys($ids)),
        ]];

        foreach ($this->daftarSesi(['perbandingan', 'hasil']) as $s) {
            $jawaban = $s->sumber_bobot === 'sendiri' ? $s->perbandingan : $wawancara;
            $bobot = $s->hasil->first()?->rincian['bobot'] ?? [];

            $baris[] = [
                $s->id,
                $s->selesai_at->timezone('Asia/Makassar')->format('d/m/Y H:i'),
                preg_match('/^[=+\-@\t\r]/', $s->nama) ? "'".$s->nama : $s->nama,
                $s->sumber_bobot,
                (int) round($s->cr * self::SKALA),
                ...array_map(fn ($p) => $this->kode($jawaban, ...$p), $pasangan),
                ...array_map(fn ($id) => (int) round(($bobot[$id] ?? 0) * self::SKALA), $ids),
            ];
        }

        return $this->csv($baris);
    }

    /** Satu baris per tempat di tiap pengisian: skor yang dipakai dan hasil sistem. */
    public function skor(Request $request)
    {
        $this->cekToken($request);

        $ids = Kriteria::orderBy('kode')->pluck('id')->all();
        $baris = [[
            'no_sesi', 'tempat', 'peringkat', 'skor_akhir_x1juta',
            ...array_map(fn ($k) => 'C'.($k + 1), array_keys($ids)),
        ]];

        foreach ($this->daftarSesi(['hasil.alternatif']) as $s) {
            foreach ($s->hasil as $h) {
                $baris[] = [
                    $s->id,
                    $h->alternatif->nama,
                    $h->peringkat,
                    (int) round($h->skor * self::SKALA),
                    ...array_map(fn ($id) => $h->rincian['skor'][$id] ?? 0, $ids),
                ];
            }
        }

        return $this->csv($baris);
    }

    private function cekToken(Request $request): void
    {
        $token = (string) config('services.ekspor.token');

        abort_unless($token !== '' && hash_equals($token, (string) $request->query('token')), 404);
    }

    private function daftarSesi(array $relasi)
    {
        return Sesi::whereNotNull('selesai_at')->with($relasi)->orderBy('id')->lazy(100);
    }

    /** Positif = kriteria A dipilih, negatif = kriteria B dipilih, 1 = sama penting. */
    private function kode(iterable $jawaban, int $a, int $b): int
    {
        foreach ($jawaban as $p) {
            if ($p->kriteria_a_id === $a && $p->kriteria_b_id === $b) {
                return match ($p->dipilih_id) {
                    null => 1,
                    $a => $p->intensitas,
                    default => -$p->intensitas,
                };
            }
        }

        return 1;
    }

    private function csv(array $baris)
    {
        $file = fopen('php://temp', 'r+');
        fwrite($file, "\xEF\xBB\xBF");
        foreach ($baris as $b) {
            fputcsv($file, $b, ';', '"', '');
        }
        rewind($file);

        return response(stream_get_contents($file), 200, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}