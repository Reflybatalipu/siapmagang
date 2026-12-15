<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sesi extends Model
{
    protected $table = 'sesi';

    protected $fillable = ['token', 'nama', 'cr', 'selesai_at'];

    protected function casts(): array
    {
        return ['cr' => 'float', 'selesai_at' => 'datetime'];
    }

    public function getRouteKeyName(): string
    {
        return 'token';
    }

    public function perbandingan()
    {
        return $this->hasMany(Perbandingan::class);
    }

    /** Jawaban mahasiswa yang berbeda dari matriks admin. */
    public function matriksTempat()
    {
        return $this->hasMany(SesiPerbandinganTempat::class);
    }

    public function hasil()
    {
        return $this->hasMany(Hasil::class)->orderBy('peringkat');
    }
}
