<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Alternatif;
use App\Models\Kriteria;
use App\Models\PerbandinganTempat;
use App\Services\MatriksTempat;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class MatriksController extends Controller
{
    public function __construct(private MatriksTempat $matriks) {}

    public function index()
    {
        $tempat = $this->tempatAktif();
        $semua = PerbandinganTempat::all();
        $ids = $tempat->keys()->all();
        $pasangan = $this->matriks->pasangan($ids);

        $daftar = Kriteria::orderBy('kode')->get()->map(function ($k) use ($semua, $ids, $pasangan) {
            $baris = $semua->where('kriteria_id', $k->id);
            $terisi = collect($pasangan)->filter(
                fn ($p) => $baris->contains(fn ($b) => $b->alternatif_a_id === $p[0] && $b->alternatif_b_id === $p[1])
            )->count();
            $lengkap = count($ids) >= 3 && $terisi === count($pasangan);

            return [
                'kriteria' => $k,
                'terisi' => $terisi,
                'jumlah' => count($pasangan),
                'cr' => $lengkap ? $this->matriks->hitung($ids, $baris)['cr'] : null,
            ];
        });

        $lengkapIds = $this->matriks->yangLengkap($ids, Kriteria::pluck('id')->all(), $semua);

        return view('admin.matriks', [
            'daftar' => $daftar,
            'belumMasuk' => $tempat->except($lengkapIds),
        ]);
    }

    public function edit(Kriteria $kriteria)
    {
        $tempat = $this->tempatAktif();

        $awal = [];
        foreach (PerbandinganTempat::where('kriteria_id', $kriteria->id)->get() as $p) {
            $awal["{$p->alternatif_a_id}_{$p->alternatif_b_id}"] = $this->matriks->keNilai($p);
        }

        $ids = $tempat->keys()->all();
        $pasangan = $this->matriks->pasangan($ids);
        $bobot = null;
        if (count($ids) >= 3 && ! array_diff(array_map(fn ($p) => "{$p[0]}_{$p[1]}", $pasangan), array_keys($awal))) {
            $bobot = $this->matriks->hitung($ids, PerbandinganTempat::where('kriteria_id', $kriteria->id)->get());
        }

        return view('admin.matriks-form', compact('kriteria', 'tempat', 'pasangan', 'awal', 'bobot'));
    }

    /** Hanya disimpan kalau konsisten (CR <= 0,1). */
    public function update(Request $request, Kriteria $kriteria)
    {
        $tempat = $this->tempatAktif();
        $ids = $tempat->keys()->all();
        abort_if(count($ids) < 3, 422, 'Minimal 3 tempat aktif.');

        $pasangan = $this->matriks->pasangan($ids);
        $aturan = [];
        foreach ($pasangan as [$a, $b]) {
            $aturan["nilai.{$a}_{$b}"] = 'required|integer|between:-8,8';
        }
        $nilai = $request->validate($aturan)['nilai'];

        $baris = array_map(
            fn ($p) => $this->matriks->dariNilai((int) $nilai["{$p[0]}_{$p[1]}"], $p[0], $p[1]),
            $pasangan,
        );
        $hasil = $this->matriks->hitung($ids, $baris);

        if ($hasil['cr'] > MatriksTempat::BATAS_CR) {
            $bentrok = implode('; ', array_map(
                fn ($t) => "{$tempat[$t['a']]->nama} dan {$tempat[$t['b']]->nama}",
                $hasil['pertentangan'],
            ));
            throw ValidationException::withMessages([
                'nilai' => 'Belum disimpan. CR '.number_format($hasil['cr'], 4, ',', '.')." (batas 0,1). Periksa: {$bentrok}.",
            ]);
        }

        foreach ($baris as $p) {
            PerbandinganTempat::updateOrCreate(
                ['kriteria_id' => $kriteria->id, 'alternatif_a_id' => $p['alternatif_a_id'], 'alternatif_b_id' => $p['alternatif_b_id']],
                ['dipilih_id' => $p['dipilih_id'], 'intensitas' => $p['intensitas']],
            );
        }

        return redirect()->route('admin.matriks.edit', $kriteria)->with('sukses', "Matriks {$kriteria->nama} tersimpan.");
    }

    private function tempatAktif()
    {
        return Alternatif::where('aktif', true)->orderBy('id')->get()->keyBy('id');
    }
}
