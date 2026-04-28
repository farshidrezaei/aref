<?php

use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;


Route::apiResource('users', UserController::class);
Route::apiResource('posts', PostController::class);

Route::get('profile', [ProfileController::class, 'get']);

Route::get('stats', [ProfileController::class, 'stats']);

Route::get('test', function () {
    return 'test';
});
