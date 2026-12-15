<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hasil extends Model
{
    protected $table = 'hasil';

    protected $fillable = ['sesi_id', 'alternatif_id', 'skor', 'peringkat', 'rincian'];

    protected function casts(): array
    {
        return ['skor' => 'float', 'peringkat' => 'integer', 'rincian' => 'array'];
    }

    public function alternatif()
    {
        return $this->belongsTo(Alternatif::class);
    }
}
