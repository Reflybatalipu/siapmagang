<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BobotWawancara extends Model
{
    protected $table = 'bobot_wawancara';
    protected $fillable = ['kriteria_a_id', 'kriteria_b_id', 'dipilih_id', 'intensitas'];

    public function kriteriaA() { return $this->belongsTo(Kriteria::class); }
    public function kriteriaB() { return $this->belongsTo(Kriteria::class); }
    public function dipilih() { return $this->belongsTo(Kriteria::class); }
}
