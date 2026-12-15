<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kriteria extends Model
{
    protected $table = 'kriteria';

    protected $fillable = ['kode', 'nama', 'atribut', 'boleh_diubah'];

    protected function casts(): array
    {
        return ['boleh_diubah' => 'boolean'];
    }
}
