<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

if (!function_exists('hasPermission')) {
    function hasPermission(string $menuName, string $permissionName): bool
    {
        $user = Auth::user();
        if (!$user) {
            return false;
        }

        return DB::table('user_permission')
            ->join('menu_permission', 'user_permission.menu_permission_id', '=', 'menu_permission.id')
            ->join('menu', 'menu_permission.menu_id', '=', 'menu.id')
            ->join('permission', 'menu_permission.permission_id', '=', 'permission.id')
            ->where('user_permission.user_id', $user->id)
            ->where('menu.nama', $menuName)
            ->where('permission.nama', $permissionName)
            ->exists();
    }
}

if (! function_exists('formatPhoneID')) {
    /**
     * Format nomor HP Indonesia menjadi internasional (62)
     * Contoh: 0812-3456-7890 -> 6281234567890
     */
    function formatPhoneID($number)
    {
        // Hapus karakter non-digit
        $number = preg_replace('/\D/', '', $number);

        // Jika diawali 0, ganti jadi 62
        if (substr($number, 0, 1) === '0') {
            $number = '62' . substr($number, 1);
        }

        return $number;
    }
}


if (!function_exists('rupiah')) {
    /**
     * Format angka menjadi format mata uang Rupiah (Rp).
     *
     * @param  float|int|string  $angka
     * @param  bool  $withPrefix
     * @return string
     */
    function rupiah($angka, $withPrefix = true)
    {
        // Pastikan angka numerik
        $angka = is_numeric($angka) ? $angka : 0;

        $hasil = number_format($angka, 0, ',', '.');

        return $withPrefix ? 'Rp ' . $hasil : $hasil;
    }
}
