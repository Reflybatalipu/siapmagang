<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Alternatif;
use App\Services\Kelayakan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AlternatifController extends Controller
{
    public function index()
    {
        return view('admin.tempat', ['alternatif' => Alternatif::orderBy('nama')->get()]);
    }

    public function create()
    {
        return $this->form(new Alternatif(['aktif' => true, 'status_penerimaan' => Kelayakan::BELUM_PASTI]));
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
        return view('admin.tempat-form', ['alternatif' => $alternatif]);
    }

    private function simpan(Request $request, Alternatif $alternatif)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:150', Rule::unique('alternatif')->ignore($alternatif->id)],
            'alamat' => 'nullable|string|max:255',
            'persyaratan' => 'nullable|string|max:3000',
            'kuota' => 'nullable|string|max:255',
            'periode' => 'nullable|string|max:255',
            'status_penerimaan' => ['required', Rule::in(Kelayakan::daftarStatus())],
            'sumber_url' => 'nullable|url|max:500',
            'diverifikasi_at' => 'nullable|date|before_or_equal:today',
        ]);

        // Random Index yang tersedia hanya sampai 10
        $lain = Alternatif::where('aktif', true)->whereKeyNot($alternatif->id ?? 0)->count();
        if ($request->boolean('aktif') && $lain >= 10) {
            return back()->withInput()->withErrors(['aktif' => 'Maksimal 10 tempat aktif.']);
        }

        $alternatif->fill([
            'nama' => $data['nama'],
            'alamat' => $data['alamat'] ?? null,
            'persyaratan' => $data['persyaratan'] ?? null,
            'kuota' => $data['kuota'] ?? null,
            'periode' => $data['periode'] ?? null,
            'status_penerimaan' => $data['status_penerimaan'],
            'sumber_url' => $data['sumber_url'] ?? null,
            'diverifikasi_at' => $data['diverifikasi_at'] ?? null,
            'aktif' => $request->boolean('aktif'),
        ])->save();

        return redirect()->route('admin.tempat.index')->with('sukses', "{$alternatif->nama} tersimpan.");
    }
}
