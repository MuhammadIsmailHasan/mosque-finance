<?php

use Illuminate\Support\Carbon;

if (! function_exists('rupiah')) {
    function rupiah(int|string|null $value): string
    {
        $amount = (int) $value;

        return ($amount < 0 ? '-' : '').'Rp '.number_format(abs($amount), 0, ',', '.');
    }
}

if (! function_exists('tanggal')) {
    function tanggal(mixed $date, string $format = 'j M Y'): string
    {
        return Carbon::parse($date)->locale('id')->translatedFormat($format);
    }
}

if (! function_exists('bulan_label')) {
    function bulan_label(string $period): string
    {
        return Carbon::createFromFormat('!Y-m', $period)->locale('id')->translatedFormat('F Y');
    }
}

if (! function_exists('excel_safe')) {
    function excel_safe(?string $value): string
    {
        $value = (string) $value;

        return preg_match('/^[=+\-@\t\r]/', $value) ? "'".$value : $value;
    }
}
