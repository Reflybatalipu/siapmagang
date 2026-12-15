<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sesi extends Model
{
    protected $table = 'sesi';
    protected $fillable = ['token', 'nama', 'jurusan', 'sumber_bobot', 'cr', 'selesai_at'];
    protected $casts = ['cr' => 'float', 'selesai_at' => 'datetime'];

    public function getRouteKeyName() { return 'token'; }
    public function perbandingan() { return $this->hasMany(Perbandingan::class); }
    public function skorUbahan() { return $this->hasMany(SesiSkor::class); }
    public function hasil() { return $this->hasMany(Hasil::class)->orderBy('peringkat'); }
}
