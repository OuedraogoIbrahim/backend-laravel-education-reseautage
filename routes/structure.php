<?php

use App\Http\Controllers\Api\Structure\StructureController;
use App\Http\Controllers\Api\FormationController;
use App\Http\Controllers\Api\InscriptionController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->prefix('structure')->group(function () {

    // Profil structure
    Route::get('/profile', [StructureController::class, 'profile']);
    Route::put('/profile', [StructureController::class, 'updateProfile']);
    Route::post('/profile/photo', [StructureController::class, 'uploadPhoto']);

    // Gestion formations
    Route::get('/formations', [StructureController::class, 'myFormations']);
    Route::post('/formations', [FormationController::class, 'store']);
    Route::put('/formations/{id}', [FormationController::class, 'update']);
    Route::delete('/formations/{id}', [FormationController::class, 'destroy']);
    Route::patch('/formations/{id}/archive', [FormationController::class, 'archive']);

    // Gestion des inscriptions
    Route::get('/inscriptions', [StructureController::class, 'myInscriptions']);
    Route::get('/inscriptions/{id}', [InscriptionController::class, 'show']);
    Route::post('/inscriptions/{id}/accept', [InscriptionController::class, 'accept']);
    Route::post('/inscriptions/{id}/refuse', [InscriptionController::class, 'refuse']);
    Route::patch('/inscriptions/{id}/terminate', [InscriptionController::class, 'terminate']);

    // Demandes de mise en avant
    Route::post('/mise-en-avant', [StructureController::class, 'requestMiseEnAvant']);
    Route::get('/mise-en-avant/requests', [StructureController::class, 'myMiseEnAvantRequests']);

    // Statistiques
    Route::get('/statistics', [StructureController::class, 'statistics']);
    Route::get('/avis', [StructureController::class, 'myAvis']);
});
