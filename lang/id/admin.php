<?php

return [

    'context' => [
        'default_admin' => 'Admin Arena',
        'role_super_admin' => 'Super Admin',
        'shift_day' => 'Shift Siang',
        'shift_day_short' => 'Siang',
        'shift_night' => 'Shift Malam',
        'shift_night_short' => 'Malam',
        'closed_today' => 'Tutup hari ini',
        'closed' => 'Tutup',
    ],

    'days' => [
        0 => 'Minggu',
        1 => 'Senin',
        2 => 'Selasa',
        3 => 'Rabu',
        4 => 'Kamis',
        5 => 'Jumat',
        6 => 'Sabtu',
    ],

    'status' => [
        'unit' => [
            'ready' => 'Tersedia',
            'maintenance' => 'Maintenance',
        ],
        'reservation' => [
            'pending' => 'Menunggu Check-In',
            'checked_in' => 'Sudah Check-In',
            'completed' => 'Selesai',
            'cancelled' => 'Dibatalkan',
            'no_show' => 'Tidak Datang',
        ],
        'payment' => [
            'unpaid' => 'Belum Bayar',
            'dp' => 'DP Terbayar',
            'paid' => 'Lunas',
        ],
    ],

    'channel' => [
        'online' => 'Online App',
        'walk_in' => 'Walk-In QR',
    ],

    'settings' => [
        'saved' => 'Pengaturan sistem berhasil disimpan.',
        'password_saved' => 'Password berhasil diperbarui.',
        'password_mismatch' => 'Password saat ini tidak cocok.',
    ],

    'auth' => [
        'idle_logout' => 'Sesi berakhir karena tidak ada aktivitas. Silakan masuk kembali.',
    ],

];
