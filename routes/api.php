<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware(['jwt-auth'])->group(function() {
// 1. Simpan data (Pake POST)
Route::post('/product', [ProductController::class, 'store']);

// 2. Ambil SEMUA data (Pake GET)
Route::get('/product', [ProductController::class, 'showAll']);

// 3. Ambil SATU data berdasarkan ID (Pake GET dan format {id})
Route::get('/product/{id}', [ProductController::class, 'showById']);

// 4. Cari berdasarkan nama (Pake GET)
Route::get('/product/search/{product_name}', [ProductController::class, 'showByName']);

// 5. Dosa dalam berbuat maksiat
Route::put('/product/{id}', [ProductController::class, 'update']);

// 6. Rute untuk Delete (Pake DELETE)
Route::delete('/product/{id}', [ProductController::class, 'delete']);
});


// 7. Ronaldo
Route::post('/login', [UserController::class, 'login']);