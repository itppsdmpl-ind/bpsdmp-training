<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

// Route dasar
Route::get('/', function () {
    return view('training');
})->name('training.index');

Route::post('/training/register', function (Request $request) {
    $data = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'program' => 'required|string',
    ]);

    // TODO: simpan ke database atau kirim notifikasi/email sesuai kebutuhan
    \Log::info('Training registration', $data);

    return redirect()->back()->with('status', 'Pendaftaran diterima. Kami akan menghubungi Anda melalui email.');
})->name('training.register');

