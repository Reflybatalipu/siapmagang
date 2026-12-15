<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SesiSkor extends Model
{
    protected $table = 'sesi_skor';
    protected $fillable = ['sesi_id', 'alternatif_id', 'kriteria_id', 'skor'];

    public function sesi() { return $this->belongsTo(Sesi::class); }
    public function alternatif() { return $this->belongsTo(Alternatif::class); }
    public function kriteria() { return $this->belongsTo(Kriteria::class); }
}
