<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Perbandingan extends Model
{
    protected $table = 'perbandingan';

    protected $fillable = ['sesi_id', 'kriteria_a_id', 'kriteria_b_id', 'dipilih_id', 'intensitas'];

    protected function casts(): array
    {
        return ['kriteria_a_id' => 'integer', 'kriteria_b_id' => 'integer', 'dipilih_id' => 'integer', 'intensitas' => 'integer'];
    }
}
