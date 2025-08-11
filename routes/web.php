<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return ['Laravel' => app()->version()];
});


use App\Http\Controllers\Auth\AuthenticatedSessionController;

Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login'); // 画面
Route::post('/login', [AuthenticatedSessionController::class, 'store']);                // 認証
Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->middleware('auth')->name('logout');

Route::middleware('auth')->get('/books', fn() => view('books.index'));


// routes/web.php
Route::view('/', 'demo');   // http://127.0.0.1:8000 で表示

require __DIR__.'/auth.php';
