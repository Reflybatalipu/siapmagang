<?php

namespace App\Http\Controllers;

use App\Models\Alternatif;
use App\Services\Kelayakan;
use App\Models\Kriteria;
use App\Models\PerbandinganTempat;
use App\Models\Sesi;
use App\Services\AhpCalculator;
use App\Services\Explanation;
use App\Services\MatriksTempat;
use App\Services\Ranking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PenilaianController extends Controller
{
    private const BATAS_CR = 0.1;

    public function __construct(
        private AhpCalculator $ahp,
        private MatriksTempat $matriks,
        private Ranking $ranking,
        private Explanation $explanation,
    ) {}

    public function mulai()
    {
        return view('mahasiswa.data-diri');
    }

    public function simpanSesi(Request $request)
    {
        $data = $request->validate(['nama' => 'required|string|max:100']);

        $sesi = Sesi::create($data + ['token' => Str::random(40)]);

        return redirect()->route('perbandingan', $sesi);
    }

    public function perbandingan(Sesi $sesi)
    {
        if ($sesi->selesai_at) {
            return redirect()->route('hasil', $sesi);
        }

        // Nilai pilihan: negatif = condong ke kiri (A), 0 = sama, positif = condong ke kanan (B)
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
        abort_if($sesi->selesai_at, 403);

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

        return redirect()->route('sesuaikan', $sesi);
    }

    /** Mahasiswa boleh mengubah perbandingan tempat untuk Bidang dan Jarak. */
    public function sesuaikan(Sesi $sesi)
    {
        if ($sesi->selesai_at) {
            return redirect()->route('hasil', $sesi);
        }
        if (! $this->bobotSiap($sesi)) {
            return redirect()->route('perbandingan', $sesi);
        }

        [$tempat, $baris] = $this->dataTempat();

        $awal = [];
        foreach ($baris as $p) {
            $awal[$p->kriteria_id]["{$p->alternatif_a_id}_{$p->alternatif_b_id}"] = $this->matriks->keNilai($p);
        }

        return view('mahasiswa.sesuaikan', [
            'sesi' => $sesi,
            'kriteria' => Kriteria::where('boleh_diubah', true)->orderBy('kode')->get(),
            'tempat' => $tempat,
            'pasangan' => $this->matriks->pasangan($tempat->keys()->all()),
            'awal' => $awal,
        ]);
    }

    public function simpanSesuaikan(Request $request, Sesi $sesi)
    {
        abort_unless($this->bobotSiap($sesi) && ! $sesi->selesai_at, 403);

        [$tempat, $baris] = $this->dataTempat();
        $ids = $tempat->keys()->all();
        $pasangan = $this->matriks->pasangan($ids);
        $kriteria = Kriteria::orderBy('kode')->get();

        $aturan = [];
        foreach ($kriteria->where('boleh_diubah', true) as $k) {
            foreach ($pasangan as [$a, $b]) {
                $aturan["tempat.{$k->id}.{$a}_{$b}"] = 'required|integer|between:-8,8';
            }
        }
        $isian = $request->validate($aturan)['tempat'] ?? [];

        $lokal = [];
        $ubahan = [];
        $salah = [];
        foreach ($kriteria as $k) {
            $admin = $baris->where('kriteria_id', $k->id);
            $pakai = $admin;

            if (isset($isian[$k->id])) {
                $pakai = [];
                $berbeda = false;
                foreach ($pasangan as [$a, $b]) {
                    $nilai = (int) $isian[$k->id]["{$a}_{$b}"];
                    $pakai[] = $this->matriks->dariNilai($nilai, $a, $b);
                    $asal = $admin->first(fn ($p) => $p->alternatif_a_id === $a && $p->alternatif_b_id === $b);
                    $berbeda = $berbeda || $nilai !== $this->matriks->keNilai($asal);
                }
                if ($berbeda) {
                    foreach ($pakai as $p) {
                        $ubahan[] = ['kriteria_id' => $k->id] + $p;
                    }
                }
            }

            $hasil = $this->matriks->hitung($ids, $pakai);
            $lokal[$k->id] = $hasil['bobot'];

            // Matriks admin sudah diperiksa saat disimpan; yang diperiksa di sini isian mahasiswa
            if (isset($isian[$k->id]) && $hasil['cr'] > self::BATAS_CR) {
                $salah["tempat.{$k->id}"] = $this->pesanBentrok($k->nama, $hasil['pertentangan'], $tempat);
            }
        }

        if ($salah) {
            throw ValidationException::withMessages($salah);
        }

        DB::transaction(function () use ($sesi, $ids, $lokal, $ubahan, $kriteria) {
            $sesi->matriksTempat()->delete();
            foreach ($ubahan as $u) {
                $sesi->matriksTempat()->create($u);
            }

            $ahp = $this->hitungBobot($sesi);

            $nilai = [];
            foreach ($ids as $a) {
                foreach ($kriteria as $k) {
                    $nilai[$a][$k->id] = $lokal[$k->id][$a];
                }
            }

            foreach ($this->ranking->hitung($nilai, $ahp['bobot']) as $urutan => $h) {
                $sesi->hasil()->create([
                    'alternatif_id' => $h['alternatif_id'],
                    'skor' => $h['skor'],
                    'peringkat' => $urutan + 1,
                    'rincian' => [
                        'bobot' => $ahp['bobot'],
                        'normal' => $h['normal'], // bobot lokal tempat ini
                        'disesuaikan' => array_values(array_unique(array_column($ubahan, 'kriteria_id'))),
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
            'belumBisa' => Alternatif::where('aktif', true)->where('status_penerimaan', Kelayakan::TIDAK_MENERIMA)->orderBy('nama')->get(),
        ]);
    }

    /** @return array{0: \Illuminate\Support\Collection, 1: \Illuminate\Support\Collection} */
    private function dataTempat(): array
    {
        $aktif = Alternatif::where('aktif', true)
            ->where('status_penerimaan', '!=', Kelayakan::TIDAK_MENERIMA)
            ->orderBy('id')->get()->keyBy('id');
        $baris = PerbandinganTempat::all();

        $lengkap = $this->matriks->yangLengkap($aktif->keys()->all(), Kriteria::pluck('id')->all(), $baris);
        abort_if(count($lengkap) < 3, 503, 'Data tempat magang belum lengkap. Hubungi admin.');

        $baris = $baris->filter(
            fn ($p) => in_array($p->alternatif_a_id, $lengkap) && in_array($p->alternatif_b_id, $lengkap)
        );

        // filter, bukan only(): only() pada koleksi Eloquent membuang kunci id
        return [$aktif->filter(fn ($t) => in_array($t->id, $lengkap)), $baris];
    }

    private function pesanBentrok(string $kriteria, array $pertentangan, $tempat): string
    {
        $daftar = array_map(
            fn ($t) => "{$tempat[$t['a']]->nama} dan {$tempat[$t['b']]->nama}",
            $pertentangan,
        );

        return "Jawaban untuk {$kriteria} saling bertentangan. Periksa lagi: ".implode('; ', $daftar).'.';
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
        return $this->ahp->hitung(
            Kriteria::orderBy('kode')->pluck('id')->all(),
            $sesi->perbandingan()->get(),
        );
    }

    private function bobotSiap(Sesi $sesi): bool
    {
        return $sesi->cr !== null && $sesi->cr <= self::BATAS_CR;
    }
}
