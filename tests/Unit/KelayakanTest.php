<?php

namespace Tests\Unit;

use App\Services\Kelayakan;
use DateTimeImmutable;
use PHPUnit\Framework\TestCase;

class KelayakanTest extends TestCase
{
    public function test_hanya_tidak_menerima_yang_keluar_dari_peringkat(): void
    {
        $this->assertTrue(Kelayakan::ikutPeringkat('dibuka'));
        $this->assertTrue(Kelayakan::ikutPeringkat('belum_pasti'));
        $this->assertFalse(Kelayakan::ikutPeringkat('tidak_menerima'));
    }

    public function test_data_lebih_dari_90_hari_perlu_diperiksa(): void
    {
        $hariIni = new DateTimeImmutable('2026-12-27');

        $this->assertFalse(Kelayakan::perluDiperiksa('2026-12-01', $hariIni));
        $this->assertFalse(Kelayakan::perluDiperiksa('2026-09-28', $hariIni)); // tepat 90 hari
        $this->assertTrue(Kelayakan::perluDiperiksa('2026-09-27', $hariIni));  // 91 hari
        $this->assertTrue(Kelayakan::perluDiperiksa(null, $hariIni));
    }

    public function test_peringatan_menyebut_status_dan_usia_data(): void
    {
        $hariIni = new DateTimeImmutable('2026-12-27');

        $this->assertNull(Kelayakan::peringatan('dibuka', '2026-12-20', $hariIni));
        $this->assertStringContainsString('belum pasti', mb_strtolower(Kelayakan::peringatan('belum_pasti', '2026-12-20', $hariIni)));
        $this->assertStringContainsString('belum diverifikasi', Kelayakan::peringatan('dibuka', null, $hariIni));
    }
}
