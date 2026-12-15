<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hasil extends Model
{
    protected $table = 'hasil';
    protected $fillable = ['sesi_id', 'alternatif_id', 'skor', 'peringkat', 'rincian'];
    protected $casts = ['skor' => 'float', 'rincian' => 'array'];

    public function sesi() { return $this->belongsTo(Sesi::class); }
    public function alternatif() { return $this->belongsTo(Alternatif::class); }
}
