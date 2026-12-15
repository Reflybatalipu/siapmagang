<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SkorAlternatif extends Model
{
    protected $table = 'skor_alternatif';
    protected $fillable = ['alternatif_id', 'kriteria_id', 'skor', 'sumber', 'jumlah_penilai'];

    public function alternatif() { return $this->belongsTo(Alternatif::class); }
    public function kriteria() { return $this->belongsTo(Kriteria::class); }
}
