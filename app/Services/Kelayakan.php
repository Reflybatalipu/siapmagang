<?php

namespace App\Services;

use DateTimeImmutable;

/**
 * Aturan kelayakan tempat magang. Ini penyaring ya/tidak, bukan kriteria AHP.
 * - tidak_menerima : tidak diikutkan dalam peringkat
 * - belum_pasti    : tetap diperingkat, disertai peringatan
 * - dibuka         : diperingkat
 */
class Kelayakan
{
    public const DIBUKA = 'dibuka';

    public const BELUM_PASTI = 'belum_pasti';

    public const TIDAK_MENERIMA = 'tidak_menerima';

    /** Data dianggap perlu diperiksa ulang setelah sekian hari. */
    public const BATAS_HARI = 90;

    public const LABEL = [
        self::DIBUKA => 'Dibuka',
        self::BELUM_PASTI => 'Belum pasti',
        self::TIDAK_MENERIMA => 'Tidak menerima',
    ];

    public static function daftarStatus(): array
    {
        return array_keys(self::LABEL);
    }

    public static function label(?string $status): string
    {
        return self::LABEL[$status] ?? self::LABEL[self::BELUM_PASTI];
    }

    public static function ikutPeringkat(?string $status): bool
    {
        return $status !== self::TIDAK_MENERIMA;
    }

    /** True bila belum pernah diverifikasi atau sudah lewat batas hari. */
    public static function perluDiperiksa(?string $diverifikasi, ?DateTimeImmutable $sekarang = null): bool
    {
        if (! $diverifikasi) {
            return true;
        }

        $sekarang ??= new DateTimeImmutable('today');
        $selisih = (int) $sekarang->diff(new DateTimeImmutable($diverifikasi))->format('%r%a');

        return -$selisih > self::BATAS_HARI;
    }

    /** Kalimat peringatan singkat untuk halaman hasil; null bila tidak ada. */
    public static function peringatan(?string $status, ?string $diverifikasi, ?DateTimeImmutable $sekarang = null): ?string
    {
        $pesan = [];
        if ($status === self::BELUM_PASTI) {
            $pesan[] = 'Penerimaan belum pasti.';
        }
        if (self::perluDiperiksa($diverifikasi, $sekarang)) {
            $pesan[] = $diverifikasi
                ? 'Datanya sudah lebih dari '.self::BATAS_HARI.' hari.'
                : 'Datanya belum diverifikasi.';
        }

        return $pesan ? implode(' ', $pesan).' Periksa lagi ke sumbernya sebelum mendaftar.' : null;
    }
}
