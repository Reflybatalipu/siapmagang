<?php

namespace Tests\Unit;

use App\Services\AhpCalculator;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class AhpCalculatorTest extends TestCase
{
    public function test_bobot_dan_cr_sama_dengan_hitungan_manual(): void
    {
        // [a, b, dipilih, intensitas], 0 = sama penting
        $data = [
            [1, 2, 0, 1], [1, 3, 1, 5], [1, 4, 1, 3], [1, 5, 1, 3], [1, 6, 1, 3],
            [2, 3, 2, 3], [2, 4, 2, 3], [2, 5, 2, 3], [2, 6, 2, 3],
            [3, 4, 3, 3], [3, 5, 0, 1], [3, 6, 0, 1],
            [4, 5, 5, 3], [4, 6, 0, 1], [5, 6, 0, 1],
        ];
        $perbandingan = array_map(fn ($d) => [
            'kriteria_a_id' => $d[0],
            'kriteria_b_id' => $d[1],
            'dipilih_id' => $d[2] ?: null,
            'intensitas' => $d[3],
        ], $data);

        $hasil = (new AhpCalculator)->hitung([1, 2, 3, 4, 5, 6], $perbandingan);

        $this->assertEqualsWithDelta(0.3149, $hasil['bobot'][1], 0.0001);
        $this->assertEqualsWithDelta(0.0735, $hasil['bobot'][4], 0.0001);
        $this->assertEqualsWithDelta(0.0447, $hasil['cr'], 0.0001);
    }

    public function test_menolak_perbandingan_yang_belum_lengkap(): void
    {
        $this->expectException(InvalidArgumentException::class);

        (new AhpCalculator)->hitung([1, 2, 3], []);
    }
}
