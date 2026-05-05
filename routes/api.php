<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApiController;

Route::post('/ingest', [ApiController::class, 'ingest']);

Route::middleware('auth:sanctum')->get('/dashboard', [ApiController::class, 'dashboard']);

Route::get('/command', [App\Http\Controllers\ApiController::class, 'getCommand']);
Route::post('/command/done', [App\Http\Controllers\ApiController::class, 'markCommandDone']);