<?php

namespace Tests\Unit;

use App\Services\TampilanMatriks;
use PHPUnit\Framework\TestCase;

class TampilanMatriksTest extends TestCase
{
    public function test_baris_unggul_tampil_bulat_dan_kebalikannya_pecahan(): void
    {
        $grid = TampilanMatriks::susun([1, 2, 3], [
            [1, 2, 1, 5],     // 1 unggul atas 2
            [1, 3, 3, 3],     // 3 unggul atas 1
            [2, 3, null, 1],  // sama
        ]);

        $this->assertSame('1', $grid[0][0]['teks']);
        $this->assertSame('5', $grid[0][1]['teks']);
        $this->assertSame('1/5', $grid[1][0]['teks']);
        $this->assertSame('1/3', $grid[0][2]['teks']);
        $this->assertSame('3', $grid[2][0]['teks']);
        $this->assertSame('1', $grid[1][2]['teks']);
        $this->assertSame('1', $grid[2][1]['teks']);
    }

    public function test_pasangan_yang_tidak_ada_ditandai_kosong(): void
    {
        $grid = TampilanMatriks::susun([1, 2], []);

        $this->assertTrue($grid[0][1]['kosong']);
        $this->assertFalse($grid[0][0]['kosong']);
    }
}
