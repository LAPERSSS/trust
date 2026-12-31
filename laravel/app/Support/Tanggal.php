<?php

namespace App\Support;

class Tanggal
{
    private const BULAN = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

    private const HARI = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

    public static function format(string $tanggal, bool $pakaiTahun = true): string
    {
        $waktu = strtotime($tanggal);
        $hasil = date('j', $waktu) . ' ' . self::BULAN[date('n', $waktu)];

        return $pakaiTahun ? $hasil . ' ' . date('Y', $waktu) : $hasil;
    }

    public static function hari(string $tanggal): string
    {
        return self::HARI[date('w', strtotime($tanggal))];
    }

    public static function rentang(string $mulai, string $selesai): string
    {
        if ($mulai === $selesai) {
            return self::format($mulai);
        }
        if (substr($mulai, 0, 7) === substr($selesai, 0, 7)) {
            return date('j', strtotime($mulai)) . '–' . self::format($selesai);
        }

        $bedaTahun = substr($mulai, 0, 4) !== substr($selesai, 0, 4);

        return self::format($mulai, $bedaTahun) . ' – ' . self::format($selesai);
    }

    public static function hariLagi(string $tanggal): string
    {
        $selisih = date_diff(date_create('today'), date_create($tanggal))->days;

        return $selisih === 1 ? 'besok' : "$selisih hari lagi";
    }
}
