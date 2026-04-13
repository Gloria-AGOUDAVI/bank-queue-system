<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminWebController;
use App\Http\Controllers\Web\AppointmentController;
use App\Http\Controllers\Admin\AuthController;

require __DIR__.'/auth.php';

/*
|--------------------------------------------------------------------------
| PAGE ACCUEIL
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('user.home');
})->name('home');


/*
|--------------------------------------------------------------------------
| 🔐 AUTH ADMIN
|--------------------------------------------------------------------------
*/

// Login admin
Route::get('/admin/login', [AuthController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.submit');

// Logout admin
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');

Route::get('/admin/create-admin', [AuthController::class, 'create'])
    ->name('admin.create');

Route::post('/admin/create-admin', [AuthController::class, 'store'])
    ->name('admin.store');


/*
|--------------------------------------------------------------------------
| DASHBOARD ADMIN (PROTÉGÉ 🔐)
|--------------------------------------------------------------------------
*/
Route::middleware('auth:admin')->group(function () {

    Route::get('/admin/dashboard', [AdminWebController::class, 'index'])
        ->name('admin.dashboard');

    Route::patch('/admin/appointments/{id}', [AdminWebController::class, 'updateStatus'])
        ->name('admin.updateStatus');

    Route::get('/admin/statistiques', [AdminWebController::class, 'stats'])
        ->name('admin.stats');

    Route::get('/admin/parametres', function () {
        return view('admin.settings');
    })->name('admin.settings');

    Route::post('/admin/cleanup', [AdminWebController::class, 'cleanup'])
        ->name('admin.cleanup');
});


/*
|--------------------------------------------------------------------------
| UTILISATEUR (RENDEZ-VOUS)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    Route::get('/rendez-vous', [AppointmentController::class, 'create'])
        ->name('appointment.create');

    Route::post('/rendez-vous', [AppointmentController::class, 'store'])
        ->name('appointment.store');

    Route::get('/mes-tickets', [AppointmentController::class, 'history'])
        ->name('appointment.history');

    Route::get('/modifier/{id}', [AppointmentController::class, 'edit'])
        ->name('appointment.edit');

    Route::patch('/modifier/{id}', [AppointmentController::class, 'update'])
        ->name('appointment.update');

    Route::get('/annuler/{id}', [AppointmentController::class, 'cancel'])
        ->name('appointment.cancel');

    Route::get('/ticket/{id}', [AppointmentController::class, 'show'])
        ->name('appointment.show');
});