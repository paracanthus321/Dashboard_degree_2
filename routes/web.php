<?php

use Illuminate\Support\Facades\Route;

// Dashboard utama
Route::get('/', function () {
    return view('dashboard');
});

// API untuk terima data dari drone (nanti)
Route::post('/api/sensor-data', function () {
    // Simpan data dari drone ke database
    return response()->json(['success' => true]);
});

// API untuk ambil sample
Route::post('/api/take-sample', function () {
    // Kirim perintah ke drone
    return response()->json(['message' => 'Command sent to drone']);
});


Route::get('/', function () {
    return view('main');
});
