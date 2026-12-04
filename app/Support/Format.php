<?php

namespace App\Support;

class Format
{
    /** 12500 -> "Rp 12.500" */
    public static function rp(int|float|null $angka): string
    {
        return 'Rp ' . number_format((float) $angka, 0, ',', '.');
    }

    /** 3.50 -> "3,5" ; 2.00 -> "2" */
    public static function angka(int|float|string|null $angka, int $maks = 2): string
    {
        $teks = number_format((float) $angka, $maks, ',', '.');

        return str_contains($teks, ',') ? rtrim(rtrim($teks, '0'), ',') : $teks;
    }
}
