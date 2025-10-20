<?php

use App\Http\Controllers\Api\ProjectApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// API pública
Route::prefix('v1')->group(function () {
    Route::get('/projects', [ProjectApiController::class, 'index']);
    Route::get('/projects/{project}', [ProjectApiController::class, 'show']);
    Route::get('/{username}/projects', [ProjectApiController::class, 'userProjects']);
});

// API protegida
Route::prefix('v1')->middleware('auth:sanctum')->group(function () {
    Route::apiResource('my-projects', ProjectApiController::class)->except(['show']);
});