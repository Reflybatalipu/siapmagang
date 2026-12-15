<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Perbandingan extends Model
{
    protected $table = 'perbandingan';
    protected $fillable = ['sesi_id', 'kriteria_a_id', 'kriteria_b_id', 'dipilih_id', 'intensitas'];

    public function sesi() { return $this->belongsTo(Sesi::class); }
    public function kriteriaA() { return $this->belongsTo(Kriteria::class); }
    public function kriteriaB() { return $this->belongsTo(Kriteria::class); }
    public function dipilih() { return $this->belongsTo(Kriteria::class); }
}
