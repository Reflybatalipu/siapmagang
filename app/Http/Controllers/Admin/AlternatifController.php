<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Alternatif;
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
        return view('admin.tempat-form', ['alternatif' => $alternatif]);
    }

    private function simpan(Request $request, Alternatif $alternatif)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:150', Rule::unique('alternatif')->ignore($alternatif->id)],
            'alamat' => 'nullable|string|max:255',
        ]);

        // Random Index yang tersedia hanya sampai 10
        $lain = Alternatif::where('aktif', true)->whereKeyNot($alternatif->id ?? 0)->count();
        if ($request->boolean('aktif') && $lain >= 10) {
            return back()->withInput()->withErrors(['aktif' => 'Maksimal 10 tempat aktif.']);
        }

        $alternatif->fill([
            'nama' => $data['nama'],
            'alamat' => $data['alamat'] ?? null,
            'aktif' => $request->boolean('aktif'),
        ])->save();

        return redirect()->route('admin.tempat.index')->with('sukses', "{$alternatif->nama} tersimpan.");
    }
}
