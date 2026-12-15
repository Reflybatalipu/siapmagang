<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PerbandinganTempat extends Model
{
    protected $table = 'perbandingan_tempat';

    protected $fillable = ['kriteria_id', 'alternatif_a_id', 'alternatif_b_id', 'dipilih_id', 'intensitas'];

    protected function casts(): array
    {
        return ['kriteria_id' => 'integer', 'alternatif_a_id' => 'integer', 'alternatif_b_id' => 'integer', 'dipilih_id' => 'integer', 'intensitas' => 'integer'];
    }
}
