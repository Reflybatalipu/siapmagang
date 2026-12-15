<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kriteria extends Model
{
    protected $table = 'kriteria';
    protected $fillable = ['kode', 'nama', 'atribut', 'boleh_diubah'];
    protected $casts = ['boleh_diubah' => 'boolean'];

    public function pedomanSkor() { return $this->hasMany(PedomanSkor::class); }
}
