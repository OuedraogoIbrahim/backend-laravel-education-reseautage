<?php

use App\Http\Controllers\Api\Admin\AdminController;
use App\Http\Controllers\Api\Admin\ValidationController;
use App\Http\Controllers\Api\Admin\MiseEnAvantController;
use App\Http\Controllers\Api\SignalementController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->prefix('admin')->group(function () {

    // Dashboard & Statistics
    Route::get('/dashboard', [AdminController::class, 'dashboard']);
    Route::get('/statistics', [AdminController::class, 'statistics']);

    // User Management
    Route::get('/users', [AdminController::class, 'listUsers']);
    Route::get('/users/{id}', [AdminController::class, 'showUser']);
    Route::patch('/users/{id}/toggle-active', [AdminController::class, 'toggleActiveUser']);
    Route::patch('/users/{id}/toggle-verified', [AdminController::class, 'toggleVerifiedUser']);
    Route::delete('/users/{id}', [AdminController::class, 'deleteUser']);

    // Validation des publications (cours d'appui & formations)
    Route::get('/validations/cours-appuis', [ValidationController::class, 'pendingCoursAppuis']);
    Route::get('/validations/cours-appuis/{id}', [ValidationController::class, 'showCoursAppui']);
    Route::get('/validations/formations', [ValidationController::class, 'pendingFormations']);
    Route::get('/validations/formations/{id}', [ValidationController::class, 'showFormation']);
    Route::post('/validations/cours-appui/{id}/validate', [ValidationController::class, 'validateCoursAppui']);
    Route::post('/validations/cours-appui/{id}/reject', [ValidationController::class, 'rejectCoursAppui']);
    Route::post('/validations/formation/{id}/validate', [ValidationController::class, 'validateFormation']);
    Route::post('/validations/formation/{id}/reject', [ValidationController::class, 'rejectFormation']);

    // Gestion des demandes de mise en avant
    Route::get('/mises-en-avant', [MiseEnAvantController::class, 'index']);
    Route::get('/mises-en-avant/{id}', [MiseEnAvantController::class, 'show']);
    Route::post('/mises-en-avant/{id}/approve', [MiseEnAvantController::class, 'approve']);
    Route::post('/mises-en-avant/{id}/reject', [MiseEnAvantController::class, 'reject']);
    Route::get('/mises-en-avant/actives/list', [MiseEnAvantController::class, 'activeList']);
    Route::patch('/mises-en-avant/{id}/deactivate', [MiseEnAvantController::class, 'deactivate']);

    // Modération des avis
    Route::get('/avis/pending', [AdminController::class, 'pendingAvis']);
    Route::post('/avis/{id}/validate', [AdminController::class, 'validateAvis']);
    Route::post('/avis/{id}/reject', [AdminController::class, 'rejectAvis']);

    // Gestion des signalements
    Route::get('/signalements', [SignalementController::class, 'adminIndex']);
    Route::get('/signalements/{id}', [SignalementController::class, 'adminShow']);
    Route::post('/signalements/{id}/treat', [SignalementController::class, 'treat']);
    Route::post('/signalements/{id}/reject', [SignalementController::class, 'rejectSignalement']);
});
