<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SesiPerbandinganTempat extends Model
{
    protected $table = 'sesi_perbandingan_tempat';

    protected $fillable = ['sesi_id', 'kriteria_id', 'alternatif_a_id', 'alternatif_b_id', 'dipilih_id', 'intensitas'];

    protected function casts(): array
    {
        return ['kriteria_id' => 'integer', 'alternatif_a_id' => 'integer', 'alternatif_b_id' => 'integer', 'dipilih_id' => 'integer', 'intensitas' => 'integer'];
    }
}
