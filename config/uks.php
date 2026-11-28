<?php

/*
|--------------------------------------------------------------------------
| Konfigurasi SIM-UKS
|--------------------------------------------------------------------------
*/

return [

    /*
    |--------------------------------------------------------------------------
    | Kode Pendaftaran Petugas UKS
    |--------------------------------------------------------------------------
    | Dibutuhkan saat registrasi mandiri role "petugas" di halaman /register.
    | Bagikan kode ini hanya kepada guru/petugas UKS yang resmi.
    | Ubah melalui .env: UKS_KODE_PENDAFTARAN=kode-rahasia-anda
    */

    'kode_pendaftaran' => env('UKS_KODE_PENDAFTARAN', 'UKS-PETUGAS-2026'),

];
