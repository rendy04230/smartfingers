<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('user.landing');
});

Route::get('/admin', function () {
    return view('admin.login');
});

Route::post('/admin/login', [AdminController::class, 'login'])->name('admin.login');

Route::get('/belajar', function () {
    return view('user.belajar');
});

// Halaman input nama + kelas
Route::get('/materi/register', function () {
    return view('materi.register');
})->name('materi.register');

// Proses input dan simpan session
Route::post('/materi/dashboard', function (Request $request) {
    $request->validate([
        'nama' => 'required|string|max:100',
        'kelas' => 'required|string|max:50'
    ]);

    session([
        'nama' => $request->nama,
        'kelas' => $request->kelas
    ]);

    return redirect('/materi/dashboard');
})->name('materi.dashboard');

// Halaman dashboard belajar
Route::get('/materi/dashboard', function () {
    if (!session('nama') || !session('kelas')) {
        return redirect('/materi/register');
    }
    return view('materi.dashboard');
})->name('materi.dashboard');

