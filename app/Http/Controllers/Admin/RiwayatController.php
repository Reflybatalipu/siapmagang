<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Alternatif;
use App\Services\TampilanMatriks;
use App\Models\Hasil;
use App\Models\Kriteria;
use App\Models\Sesi;
use Illuminate\Http\Request;

class RiwayatController extends Controller
{
    private const ZONA = 'Asia/Makassar';

    public function index(Request $request)
    {
        $sesi = $this->saring($request)
            ->with('hasil.alternatif')
            ->latest('selesai_at')
            ->paginate(10)
            ->withQueryString();

        $teratas = Hasil::where('peringkat', 1)
            ->selectRaw('alternatif_id, count(*) as jumlah')
            ->groupBy('alternatif_id')
            ->orderByDesc('jumlah')
            ->with('alternatif')
            ->first();

        return view('admin.riwayat', [
            'sesi' => $sesi,
            'total' => Sesi::whereNotNull('selesai_at')->count(),
            'teratas' => $teratas,
            'zona' => self::ZONA,
        ]);
    }

    public function detail(Sesi $sesi)
    {
        abort_unless($sesi->selesai_at, 404);

        $sesi->load('hasil.alternatif', 'perbandingan', 'matriksTempat');

        // Matriks kriteria sesuai jawaban mahasiswa (urut kode kriteria)
        $urutKriteria = Kriteria::orderBy('kode')->get();
        $idKriteria = $urutKriteria->pluck('id')->all();
        $gridKriteria = TampilanMatriks::susun(
            $idKriteria,
            $sesi->perbandingan->map(fn ($p) => [$p->kriteria_a_id, $p->kriteria_b_id, $p->dipilih_id, $p->intensitas])->all(),
        );

        // Matriks tempat yang diubah mahasiswa, satu per kriteria
        $matriksTempat = [];
        foreach ($sesi->matriksTempat->groupBy('kriteria_id') as $idK => $baris) {
            $ids = $baris->pluck('alternatif_a_id')->merge($baris->pluck('alternatif_b_id'))->unique()->sort()->values()->all();
            $matriksTempat[] = [
                'kriteria' => $urutKriteria->firstWhere('id', $idK)?->nama,
                'daftar' => array_map(fn ($id) => Alternatif::find($id)?->nama, $ids),
                'grid' => TampilanMatriks::susun(
                    $ids,
                    $baris->map(fn ($p) => [$p->alternatif_a_id, $p->alternatif_b_id, $p->dipilih_id, $p->intensitas])->all(),
                ),
            ];
        }

        return view('admin.detail', [
            'sesi' => $sesi,
            'kriteria' => Kriteria::pluck('nama', 'id'),
            'daftarKriteria' => $urutKriteria->pluck('nama')->all(),
            'gridKriteria' => $gridKriteria,
            'matriksTempat' => $matriksTempat,
            'bobot' => collect($sesi->hasil->first()?->rincian['bobot'] ?? [])->sortDesc(),
            'zona' => self::ZONA,
        ]);
    }

    /** CSV dengan pemisah titik koma dan desimal koma, sesuai Excel berbahasa Indonesia. */
    public function ekspor(Request $request)
    {
        $kriteria = Kriteria::orderBy('kode')->pluck('nama', 'id');
        $query = $this->saring($request)->with('hasil.alternatif')->orderBy('id');

        return response()->streamDownload(function () use ($kriteria, $query) {
            $file = fopen('php://output', 'w');
            fwrite($file, "\xEF\xBB\xBF"); // BOM supaya Excel membaca UTF-8

            $this->tulis($file, [
                'No Sesi', 'Waktu (WITA)', 'Nama', 'CR', 'Tempat', 'Peringkat', 'Skor',
                ...$kriteria->map(fn ($nama) => "Bobot $nama")->values()->all(),
            ]);

            $query->chunk(100, function ($daftar) use ($file, $kriteria) {
                foreach ($daftar as $sesi) {
                    foreach ($sesi->hasil as $h) {
                        $this->tulis($file, [
                            $sesi->id,
                            $sesi->selesai_at->timezone(self::ZONA)->format('d/m/Y H:i'),
                            $this->aman($sesi->nama),
                            $this->angka($sesi->cr),
                            $this->aman($h->alternatif->nama),
                            $h->peringkat,
                            $this->angka($h->skor),
                            ...$kriteria->keys()->map(fn ($id) => $this->angka($h->rincian['bobot'][$id] ?? 0))->all(),
                        ]);
                    }
                }
            });

            fclose($file);
        }, 'riwayat-spk-magang-'.now(self::ZONA)->format('Ymd-His').'.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function saring(Request $request)
    {
        return Sesi::query()
            ->whereNotNull('selesai_at')
            ->when($request->string('cari')->trim()->value(), fn ($q, $cari) => $q->where('nama', 'like', "%{$cari}%"));
    }

    private function tulis($file, array $baris): void
    {
        fputcsv($file, $baris, ';', '"', '');
    }

    private function angka(?float $nilai): string
    {
        // Ekspor berisi data, bukan tampilan: presisi 6 desimal agar bisa dicocokkan dengan hitungan manual
        return number_format($nilai ?? 0, 6, ',', '');
    }

    /** Mencegah isian pengguna dijalankan sebagai rumus oleh Excel. */
    private function aman(string $teks): string
    {
        return preg_match('/^[=+\-@\t\r]/', $teks) ? "'".$teks : $teks;
    }
}
