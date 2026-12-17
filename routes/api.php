<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/sveiciens', function () {
    return response()->json([
        'zinajums' => 'Sveiks no Laravel backend!',
        'statuss' => 'ok',
    ]);
});
