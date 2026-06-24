<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'message' => 'Driver CRUD API (варіант 47). Див. /api/drivers.',
    ]);
});
