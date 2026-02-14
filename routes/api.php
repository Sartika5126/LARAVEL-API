<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\UserApiController;
use App\Http\Controllers\Api\ProdukController;

Route::apiResource('users', UserApiController::class);
Route::apiResource('produks', ProdukController::class);