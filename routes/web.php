<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VehiculeController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminClientController;

/* =========================
   HOME
========================= */
Route::get('/', fn() => view('accueil'))->name('accueil');

/* =========================
   PUBLIC VEHICULES (cards)
========================= */
Route::get('/vehicules', [VehiculeController::class, 'index'])->name('vehicules.index');
Route::get('/vehicules/{id}', [VehiculeController::class, 'show'])->name('vehicules.show');

/* =========================
   RESERVATIONS (USER)
========================= */
Route::get('/reservation/create/{id}', [ReservationController::class, 'create'])->name('reservation.create');
Route::post('/reservation/store', [ReservationController::class, 'store'])->name('reservation.store');

Route::get('/reservation/payment/{id}', [ReservationController::class, 'payment'])->name('reservation.payment');

Route::post('/reservation/valider', [ReservationController::class, 'valider'])->name('reservation.valider');
Route::post('/reservation/annuler', [ReservationController::class, 'annuler'])->name('reservation.annuler');

/* =========================
   FACTURE
========================= */
Route::get('/facture/{id}', [ReservationController::class, 'facture'])->name('facture.show');

/* =========================
   ADMIN AUTH
========================= */
Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.post');
Route::get('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');


/* =========================
   ADMIN AREA (PROTECTED)
========================= */
Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {

    /* DASHBOARD */
    Route::get('/dashboard', [AdminAuthController::class, 'dashboard'])
        ->name('dashboard');

    /* =========================
       VEHICULE CRUD
    ========================= */

    Route::get('/vehicules', [VehiculeController::class, 'adminIndex'])
        ->name('vehicules.index');

    Route::get('/vehicules/create', [VehiculeController::class, 'create'])
        ->name('vehicules.create');

    Route::post('/vehicules', [VehiculeController::class, 'store'])
        ->name('vehicules.store');

    Route::get('/vehicules/{id}/edit', [VehiculeController::class, 'edit'])
        ->name('vehicules.edit');

    Route::put('/vehicules/{id}', [VehiculeController::class, 'update'])
        ->name('vehicules.update');

    Route::delete('/vehicules/{id}', [VehiculeController::class, 'destroy'])
        ->name('vehicules.destroy');


    






Route::get('/clients',      [AdminClientController::class, 'index'])->name('clients.index');
Route::get('/clients/{id}', [AdminClientController::class, 'show'])->name('clients.show');
});

 