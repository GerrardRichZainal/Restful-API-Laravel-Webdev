<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\MemberController;

// Default Sanctum route (biarkan saja)
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// RESTful API Routes
Route::apiResource('members', MemberController::class);
Route::apiResource('books', BookController::class);
