<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\OperationController;
use App\Http\Controllers\Api\AppointmentController;
use App\Http\Controllers\Api\AdminController;

// ================= AUTH =================
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// ================= PUBLIC =================
Route::get('/operations', [OperationController::class, 'index']);

// ================= PROTECTED (USER) =================
Route::middleware('auth:sanctum')->group(function () {

    // Infos utilisateur connecté
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // Rendez-vous
    Route::post('/appointments', [AppointmentController::class, 'store']);
    Route::get('/appointments', [AppointmentController::class, 'userAppointments']);
    Route::get('/appointments/{id}', [AppointmentController::class, 'show']);

});

// ================= ADMIN =================
Route::middleware('auth:sanctum')->group(function () {

    Route::get('/admin/appointments', [AdminController::class, 'appointments']);
    Route::patch('/admin/appointments/{id}/status', [AdminController::class, 'updateStatus']);

});