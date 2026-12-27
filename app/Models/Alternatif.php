<?php

namespace App\Models;

use App\Services\Kelayakan;
use Illuminate\Database\Eloquent\Model;

class Alternatif extends Model
{
    protected $table = 'alternatif';

    protected $fillable = [
        'nama', 'alamat', 'aktif', 'persyaratan', 'kuota', 'periode',
        'status_penerimaan', 'sumber_url', 'diverifikasi_at',
    ];

    protected function casts(): array
    {
        return ['aktif' => 'boolean', 'diverifikasi_at' => 'date'];
    }

    public function labelStatus(): string
    {
        return Kelayakan::label($this->status_penerimaan);
    }

    public function peringatan(): ?string
    {
        return Kelayakan::peringatan($this->status_penerimaan, $this->diverifikasi_at?->toDateString());
    }

    public function hasil()
    {
        return $this->hasMany(Hasil::class);
    }
}
