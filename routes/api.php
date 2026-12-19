<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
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

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
use App\Http\Controllers\ProductController;

Route::prefix('Products')->group(function () {
    Route::get('/index', [ProductController::class, 'index']);
    Route::get('/show/{id}', [ProductController::class, 'show']);
});
Route::prefix('Books')->group(function () {

    Route::get('/index', [BookController::class, 'index']);

    Route::get('/show/{id}', [BookController::class, 'show']);

    Route::post('/create', [BookController::class, 'create']);

    Route::put('/update/{id}', [BookController::class, 'update']);

    Route::delete('/delete/{id}', [BookController::class, 'delete']);

});