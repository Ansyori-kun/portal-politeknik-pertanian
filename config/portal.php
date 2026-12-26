<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Akun Admin Awal
    |--------------------------------------------------------------------------
    |
    | Kredensial admin awal yang dipakai oleh UserSeeder. Nilai diambil dari
    | .env sehingga tidak ada password yang tersimpan di dalam kode.
    |
    */

    'admin' => [
        'name' => env('ADMIN_NAME', 'Administrator Portal'),
        'email' => env('ADMIN_EMAIL'),
        'password' => env('ADMIN_PASSWORD'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Pembatasan Percobaan Login
    |--------------------------------------------------------------------------
    |
    | Jumlah maksimum percobaan login gagal per kombinasi email + alamat IP
    | dalam jendela waktu tertentu (detik) sebelum pengguna dikunci sementara.
    |
    */

    'login' => [
        'max_attempts' => (int) env('LOGIN_MAX_ATTEMPTS', 5),
        'decay_seconds' => (int) env('LOGIN_DECAY_SECONDS', 60),
    ],

];
