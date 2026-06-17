<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ApiScheduleController;
use App\Http\Controllers\Api\ApiAttendanceController;
use App\Http\Controllers\Api\ApiPengumumanController;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/schedules', [ApiScheduleController::class, 'getJadwal']);
    Route::post('/attendances', [ApiAttendanceController::class, 'store']);
    Route::get('/pengumumans', [ApiPengumumanController::class, 'getPengumuman']);
    Route::post('/logout', [AuthController::class, 'logout']);
});