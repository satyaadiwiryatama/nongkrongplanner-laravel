<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::get('/', fn() => view('index'));
Route::get('/login', fn() => view('login'))->name('login');
Route::get('/register', fn() => view('register'))->name('register');
Route::get('/registerwithemail', fn() => view('registerwithemail'))->name('register.email');
Route::get('/forgot-password', fn() => view('forgotPassword'))->name('password.request');
Route::get('/reset-password', fn() => view('resetPassword'))->name('password.reset');

// Handle POST from reset password form (simple example)
Route::post('/password/reset', function (Request $request) {
	// contoh sederhana: validasi dan kembalikan pesan
	$request->validate(['email' => 'required|email']);

	// Di aplikasi nyata, di sini Anda akan mencari user dan kirim email reset
	// Untuk sekarang, kita hanya redirect kembali dengan pesan session
	return back()->with('status', 'Jika email terdaftar, link reset password telah dikirim.');
})->name('password.reset.post');
