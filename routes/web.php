<?php

use Illuminate\Support\Facades\Route;

// ======= AUTH =======

Route::get('/', function () {
    return view('Auth.login');
})->name('login');

Route::post('/login-proses', function () {

    // contoh login berhasil langsung ke dashboard
    return redirect()->route('dashboard');

})->name('login.proses');


// ======= DASHBOARD =======

Route::get('/dashboard', function () {
    return view('Dashboard.index');
})->name('dashboard');


// ======= LUPA PASSWORD =======

Route::get('/lupa-password', function () {
    return view('Auth.lupa_password');
})->name('password.lupa');

Route::post('/lupa-password/kirim', function () {

    // TODO: generate OTP, simpan ke DB, kirim ke email

    return response()->json([
        'status'  => 'success',
        'message' => 'Kode verifikasi telah dikirim.',
    ]);

})->name('password.kirim');


// ======= VERIFIKASI EMAIL =======

Route::get('/lupa-password/verifikasi', function () {
    return view('Auth.verifikasi_email');
})->name('password.verifikasi');

Route::post('/lupa-password/verifikasi/kirim', function () {

    // TODO: validasi kode OTP dari DB

    return response()->json([
        'status'  => 'success',
        'message' => 'Kode valid.',
    ]);

})->name('password.verifikasi.kirim');


// ======= RESET PASSWORD =======

Route::get('/lupa-password/reset', function () {
    return view('Auth.reset_password');
})->name('password.reset');

Route::post('/lupa-password/reset/simpan', function () {

    // TODO: update password di DB

    return response()->json([
        'status'  => 'success',
        'message' => 'Password berhasil diubah.',
    ]);

})->name('password.reset.simpan');