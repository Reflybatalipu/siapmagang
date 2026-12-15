<?php

namespace App\Http\Controllers;

use App\Models\Alternatif;
use App\Models\BobotWawancara;
use App\Models\Kriteria;
use App\Models\Sesi;
use App\Services\AhpCalculator;
use App\Services\Explanation;
use App\Services\Ranking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PenilaianController extends Controller
{
    private const BATAS_CR = 0.1;

    public function __construct(
        private AhpCalculator $ahp,
        private Ranking $ranking,
        private Explanation $explanation,
    ) {}

    public function mulai()
    {
        return view('mahasiswa.data-diri');
    }

    public function simpanSesi(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:100',
            'sumber_bobot' => 'required|in:sendiri,wawancara',
        ]);

        $sesi = Sesi::create($data + ['token' => Str::random(40)]);

        $tujuan = $sesi->sumber_bobot === 'sendiri' ? 'perbandingan' : 'skor';

        return redirect()->route($tujuan, $sesi);
    }

    public function perbandingan(Sesi $sesi)
    {
        if ($sesi->selesai_at) {
            return redirect()->route('hasil', $sesi);
        }
        abort_unless($sesi->sumber_bobot === 'sendiri', 404);

        // Nilai slider: negatif = condong ke kiri (A), 0 = sama, positif = condong ke kanan (B)
        $jawaban = [];
        foreach ($sesi->perbandingan as $p) {
            $arah = $p->dipilih_id === $p->kriteria_a_id ? -1 : 1;
            $jawaban["{$p->kriteria_a_id}_{$p->kriteria_b_id}"] = $arah * ($p->intensitas - 1);
        }

        return view('mahasiswa.perbandingan', [
            'sesi' => $sesi,
            'pasangan' => $this->pasanganKriteria(),
            'jawaban' => $jawaban,
        ]);
    }

    public function simpanPerbandingan(Request $request, Sesi $sesi)
    {
        abort_unless($sesi->sumber_bobot === 'sendiri' && ! $sesi->selesai_at, 403);

        $pasangan = $this->pasanganKriteria();

        $aturan = [];
        foreach ($pasangan as [$a, $b]) {
            $aturan["jawaban.{$a->id}_{$b->id}"] = 'required|integer|between:-8,8';
        }
        $jawaban = $request->validate($aturan)['jawaban'];

        foreach ($pasangan as [$a, $b]) {
            $nilai = (int) $jawaban["{$a->id}_{$b->id}"];

            $sesi->perbandingan()->updateOrCreate(
                ['kriteria_a_id' => $a->id, 'kriteria_b_id' => $b->id],
                [
                    'dipilih_id' => match ($nilai <=> 0) { -1 => $a->id, 1 => $b->id, 0 => null },
                    'intensitas' => abs($nilai) + 1,
                ],
            );
        }

        $ahp = $this->hitungBobot($sesi);
        $sesi->update(['cr' => $ahp['cr']]);

        if ($ahp['cr'] > self::BATAS_CR) {
            return back()->withInput()->with('tinjau', $ahp['pertentangan']);
        }

        return redirect()->route('skor', $sesi);
    }

    public function skor(Sesi $sesi)
    {
        if ($sesi->selesai_at) {
            return redirect()->route('hasil', $sesi);
        }
        if (! $this->bobotSiap($sesi)) {
            return redirect()->route('perbandingan', $sesi);
        }

        return view('mahasiswa.skor', [
            'sesi' => $sesi,
            'kriteria' => Kriteria::where('boleh_diubah', true)->orderBy('kode')->get(),
            'alternatif' => $this->alternatifLengkap(),
        ]);
    }

    public function simpanSkor(Request $request, Sesi $sesi)
    {
        abort_unless($this->bobotSiap($sesi) && ! $sesi->selesai_at, 403);

        $alternatif = $this->alternatifLengkap();
        $bolehDiubah = Kriteria::where('boleh_diubah', true)->pluck('id');

        $aturan = [];
        foreach ($alternatif as $a) {
            foreach ($bolehDiubah as $k) {
                $aturan["skor.{$a->id}.{$k}"] = 'required|integer|between:1,5';
            }
        }
        $ubahan = $request->validate($aturan)['skor'] ?? [];

        DB::transaction(function () use ($sesi, $alternatif, $ubahan) {
            $skor = [];
            foreach ($alternatif as $a) {
                $skor[$a->id] = $a->skor->pluck('skor', 'kriteria_id')->all();

                foreach ($ubahan[$a->id] ?? [] as $k => $nilai) {
                    if ((int) $nilai !== (int) $skor[$a->id][$k]) {
                        $sesi->skorUbahan()->updateOrCreate(
                            ['alternatif_id' => $a->id, 'kriteria_id' => $k],
                            ['skor' => $nilai],
                        );
                        $skor[$a->id][$k] = (int) $nilai;
                    }
                }
            }

            $ahp = $this->hitungBobot($sesi);

            foreach ($this->ranking->hitung($skor, $ahp['bobot']) as $urutan => $h) {
                $sesi->hasil()->create([
                    'alternatif_id' => $h['alternatif_id'],
                    'skor' => $h['skor'],
                    'peringkat' => $urutan + 1,
                    'rincian' => [
                        'bobot' => $ahp['bobot'],
                        'normal' => $h['normal'],
                        'skor' => $skor[$h['alternatif_id']],
                    ],
                ]);
            }

            $sesi->update(['cr' => $ahp['cr'], 'selesai_at' => now()]);
        });

        return redirect()->route('hasil', $sesi);
    }

    public function hasil(Sesi $sesi)
    {
        abort_unless($sesi->selesai_at, 404);

        $hasil = $sesi->hasil()->with('alternatif')->get();
        $kriteria = Kriteria::pluck('nama', 'id');

        return view('mahasiswa.hasil', [
            'sesi' => $sesi,
            'hasil' => $hasil,
            'kriteria' => $kriteria,
            'alasan' => $this->explanation->buat($hasil, $kriteria->all()),
        ]);
    }

    /** Semua pasangan kriteria, urut sesuai kode (15 pasang untuk 6 kriteria). */
    private function pasanganKriteria(): array
    {
        $kriteria = Kriteria::orderBy('kode')->get()->values();

        $pasangan = [];
        foreach ($kriteria as $i => $a) {
            foreach ($kriteria->slice($i + 1) as $b) {
                $pasangan[] = [$a, $b];
            }
        }

        return $pasangan;
    }

    private function hitungBobot(Sesi $sesi): array
    {
        $perbandingan = $sesi->sumber_bobot === 'sendiri'
            ? $sesi->perbandingan()->get()
            : BobotWawancara::all();

        return $this->ahp->hitung(Kriteria::orderBy('kode')->pluck('id')->all(), $perbandingan);
    }

    private function bobotSiap(Sesi $sesi): bool
    {
        return $sesi->sumber_bobot === 'wawancara'
            || ($sesi->cr !== null && $sesi->cr <= self::BATAS_CR);
    }

    /** Hanya tempat aktif yang skornya sudah terisi untuk semua kriteria. */
    private function alternatifLengkap()
    {
        return Alternatif::where('aktif', true)
            ->with('skor')
            ->has('skor', '=', Kriteria::count())
            ->orderBy('nama')
            ->get();
    }
}
