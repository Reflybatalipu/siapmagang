<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Alternatif;
use App\Models\Kriteria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AlternatifController extends Controller
{
    public function index()
    {
        return view('admin.tempat', [
            'alternatif' => Alternatif::withCount('skor')->orderBy('nama')->get(),
            'jumlahKriteria' => Kriteria::count(),
        ]);
    }

    public function create()
    {
        return $this->form(new Alternatif(['aktif' => true]));
    }

    public function store(Request $request)
    {
        return $this->simpan($request, new Alternatif);
    }

    public function edit(Alternatif $alternatif)
    {
        return $this->form($alternatif);
    }

    public function update(Request $request, Alternatif $alternatif)
    {
        return $this->simpan($request, $alternatif);
    }

    private function form(Alternatif $alternatif)
    {
        return view('admin.tempat-form', [
            'alternatif' => $alternatif,
            'kriteria' => Kriteria::with('pedomanSkor')->orderBy('kode')->get(),
            'skor' => $alternatif->skor()->get()->keyBy('kriteria_id'),
        ]);
    }

    private function simpan(Request $request, Alternatif $alternatif)
    {
        $aturan = [
            'nama' => ['required', 'string', 'max:150', Rule::unique('alternatif')->ignore($alternatif->id)],
            'alamat' => 'nullable|string|max:255',
        ];
        $ids = Kriteria::pluck('id');
        foreach ($ids as $id) {
            $aturan["skor.$id"] = 'required|integer|between:1,5';
            $aturan["sumber.$id"] = 'nullable|string|max:255';
            $aturan["penilai.$id"] = 'nullable|integer|min:0|max:1000';
        }
        $data = $request->validate($aturan);

        DB::transaction(function () use ($request, $alternatif, $data, $ids) {
            $alternatif->fill([
                'nama' => $data['nama'],
                'alamat' => $data['alamat'] ?? null,
                'aktif' => $request->boolean('aktif'),
            ])->save();

            foreach ($ids as $id) {
                $alternatif->skor()->updateOrCreate(['kriteria_id' => $id], [
                    'skor' => $data['skor'][$id],
                    'sumber' => $data['sumber'][$id] ?? null,
                    'jumlah_penilai' => $data['penilai'][$id] ?? 0,
                ]);
            }
        });

        return redirect()->route('admin.tempat.index')->with('sukses', "{$alternatif->nama} tersimpan.");
    }
}
