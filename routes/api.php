<?php

use App\Http\Controllers\Api\DepartmentController;
use App\Http\Controllers\Api\NewsController;
use App\Http\Controllers\Api\ProfessionController;
use App\Http\Controllers\Api\SchoolController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::get('/schools', [SchoolController::class, 'index']);
    Route::get('/departments', [DepartmentController::class, 'index']);
    Route::get('/professions', [ProfessionController::class, 'index']);

    Route::get('/news', [NewsController::class, 'index']);
    Route::post('/news', [NewsController::class, 'store']);
});
