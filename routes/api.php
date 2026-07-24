<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/my', function () {
        return 'code';
    });

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
