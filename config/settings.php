<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Nilai default pengaturan sistem
    |--------------------------------------------------------------------------
    | Dipakai saat baris setting belum ada di database. Semua nilai disimpan
    | sebagai string di tabel `settings`.
    */

    'defaults' => [
        'locale' => 'id',
        'theme' => 'sky',
        'timezone' => 'Asia/Jakarta',
        'time_format' => '24',
        'branch_name' => 'Senopati Main Lounge',
        'node_id' => 'PLY-JKT-01',
        'cluster' => 'Arena Cluster 01',
        'address' => 'Senopati, Jakarta Selatan',
        'idle_timeout' => '30',
    ],

    /*
    |--------------------------------------------------------------------------
    | Opsi yang boleh dipilih
    |--------------------------------------------------------------------------
    */

    'locales' => [
        'id' => 'Bahasa Indonesia',
        'en' => 'English',
    ],

    'themes' => [
        'sky' => 'Biru Langit',
        'sunset' => 'Senja',
        'mint' => 'Mint',
        'dark' => 'Gelap',
    ],

    'timezones' => [
        'Asia/Jakarta' => 'WIB — Asia/Jakarta',
        'Asia/Makassar' => 'WITA — Asia/Makassar',
        'Asia/Jayapura' => 'WIT — Asia/Jayapura',
        'UTC' => 'UTC',
    ],

    'time_formats' => [
        '24' => '24 Jam (13:00)',
        '12' => '12 Jam (01:00 PM)',
    ],

    /*
    |--------------------------------------------------------------------------
    | Batas idle timeout (menit)
    |--------------------------------------------------------------------------
    */

    'idle_timeout_min' => 5,
    'idle_timeout_max' => 240,
];
