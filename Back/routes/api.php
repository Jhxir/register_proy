<?php

use App\Http\Controllers\Api\AttendanceController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CourseController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\GradeController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\StudentController;
use App\Http\Controllers\Api\TeacherController;
use Illuminate\Support\Facades\Route;

// Auth (pública)
Route::post('/login',  [AuthController::class, 'login']);

// Rutas protegidas con Sanctum
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me',      [AuthController::class, 'me']);

    // Dashboard
    Route::get('/dashboard/stats', [DashboardController::class, 'stats']);

    // CRUD
    Route::apiResource('students',   StudentController::class);
    Route::apiResource('teachers',   TeacherController::class);
    Route::apiResource('courses',    CourseController::class);
    Route::apiResource('grades',     GradeController::class);
    Route::apiResource('payments',   PaymentController::class);

    // Asistencia (bulk create)
    Route::get('/attendance',              [AttendanceController::class, 'index']);
    Route::post('/attendance',             [AttendanceController::class, 'store']);
    Route::put('/attendance/{attendance}', [AttendanceController::class, 'update']);
    Route::delete('/attendance/{attendance}', [AttendanceController::class, 'destroy']);
});
