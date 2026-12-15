<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alternatif extends Model
{
    protected $table = 'alternatif';
    protected $fillable = ['nama', 'alamat', 'aktif'];
    protected $casts = ['aktif' => 'boolean'];

    public function skor() { return $this->hasMany(SkorAlternatif::class); }
    public function hasil() { return $this->hasMany(Hasil::class); }
}
