<?php

namespace App\Support;

use Carbon\Carbon;

class Fmt
{
    public static function rp($n): string
    {
        return 'Rp ' . number_format((float) $n, 0, ',', '.');
    }

    /** Contoh: "Minggu, 1 November 2026" */
    public static function tanggal(?Carbon $d = null): string
    {
        return ($d ?? now())->locale('id')->translatedFormat('l, j F Y');
    }

    /** Contoh: "01/11/2026 10:15" */
    public static function waktu($d): string
    {
        return $d ? Carbon::parse($d)->format('d/m/Y H:i') : '-';
    }
}
