<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PedomanSkor extends Model
{
   protected $table = 'pedoman_skor';
    protected $fillable = ['kriteria_id', 'skor', 'keterangan'];

    public function kriteria() { return $this->belongsTo(Kriteria::class); }
}
