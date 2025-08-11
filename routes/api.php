<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\API\BookController;
use App\Http\Controllers\API\ReviewController;
use App\Http\Controllers\Api\BookApiController;

Route::post('/register', [RegisteredUserController::class, 'store']);
Route::post('/login', [AuthenticatedSessionController::class, 'store']);
Route::post('/logout', [LogoutController::class, 'destroy']);

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});



Route::get('/login', [AuthenticatedSessionController::class, 'create'])
    ->name('login'); // ← GET /login (画面)

Route::post('/login', [AuthenticatedSessionController::class, 'store']); // 既にあるならOK
Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');



Route::apiResource('books', BookController::class);

// 書籍の一覧取得
Route::middleware('auth:sanctum')->apiResource('reviews', ReviewController::class);

// 書籍の平均評価を取得
Route::get('/books/{id}/rating', [\App\Http\Controllers\API\BookController::class, 'averageRating']);

// レビューの新規登録
Route::middleware('auth:sanctum')->post('/books/{id}/reviews', [ReviewController::class, 'store']);

//レビューの更新
Route::middleware('auth:sanctum')->put('/reviews/{id}', [ReviewController::class, 'update']);

//レビューの削除
Route::middleware('auth:sanctum')->delete('/reviews/{id}', [ReviewController::class, 'destroy']);


Route::middleware('auth:sanctum')->group(function () {
    Route::get('/books', [BookApiController::class, 'index']);
});

Route::middleware('auth')->get('/books', function () {
    return view('books.index'); // Bladeだけ返す
});
