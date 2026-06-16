<?php

use App\Http\Controllers\Api\AcademicEventController;
use App\Http\Controllers\Api\AttendanceController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BookController;
use App\Http\Controllers\Api\CourseController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\GradeController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\StudentController;
use App\Http\Controllers\Api\TeacherController;
use Illuminate\Support\Facades\Route;

// Auth (pública)
Route::post('/login', [AuthController::class, 'login']);

// Rutas protegidas con Sanctum
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout',           [AuthController::class, 'logout']);
    Route::get('/me',                [AuthController::class, 'me']);
    Route::put('/profile',           [AuthController::class, 'updateProfile']);
    Route::put('/profile/password',  [AuthController::class, 'changePassword']);
    Route::get('/search',            [AuthController::class, 'search']);

    // Dashboard
    Route::get('/dashboard/stats', [DashboardController::class, 'stats']);

    // CRUD recursos
    Route::apiResource('students', StudentController::class);
    Route::apiResource('teachers', TeacherController::class);
    Route::apiResource('courses',  CourseController::class);
    Route::apiResource('grades',   GradeController::class);
    Route::apiResource('payments', PaymentController::class);

    // Libros
    Route::get('/books/categories',  [BookController::class, 'categories']);
    Route::get('/books',             [BookController::class, 'index']);
    Route::post('/books',            [BookController::class, 'store']);
    Route::put('/books/{book}',      [BookController::class, 'update']);
    Route::delete('/books/{book}',   [BookController::class, 'destroy']);

    // Eventos académicos
    Route::apiResource('events', AcademicEventController::class)->parameters(['events' => 'academicEvent']);

    // Asistencia
    Route::get('/attendance',                 [AttendanceController::class, 'index']);
    Route::post('/attendance',                [AttendanceController::class, 'store']);
    Route::put('/attendance/{attendance}',    [AttendanceController::class, 'update']);
    Route::delete('/attendance/{attendance}', [AttendanceController::class, 'destroy']);
});
