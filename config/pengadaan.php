<?php

return [
    'lv1' => [
        'tanah' => '2', // Sesuaikan dengan kode di database Anda
        'peralatan' => '3', // Kode untuk Peralatan & Mesin
        'gedung' => '4', // Sesuaikan dengan kode di database Anda
        'jalan' => '5', // Kode untuk Jalan & Jaringan
        'atl' => '6', // Kode untuk Aset Tetap Lainnya
        'kdp' => '7', // Kode untuk Konstruksi Dalam Pengerjaan
        'takberwujud' => '8', // Kode untuk Aset Takberwujud
    ],

    'unit' => [
        // ID ini akan digunakan untuk unit yang memiliki hak akses global
        // di sistem pengadaan, misalnya Unit Layanan Pengadaan (ULP) atau unit pusat.
        'pusat' => env('PENGADAAN_UNIT_PUSAT_ID', 1),
    ],
];
