<?php

use App\Http\Controllers\Api\Formateur\FormateurController;
use App\Http\Controllers\Api\CoursAppuiController;
use App\Http\Controllers\Api\FormationController;
use App\Http\Controllers\Api\InscriptionController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->prefix('formateur')->group(function () {

    // Profil formateur
    Route::get('/profile', [FormateurController::class, 'profile']);
    Route::put('/profile', [FormateurController::class, 'updateProfile']);
    Route::post('/profile/photo', [FormateurController::class, 'uploadPhoto']);

    // Gestion cours d'appui
    Route::get('/cours-appuis', [FormateurController::class, 'myCoursAppuis']);
    Route::get('/cours-appuis/{id}', [CoursAppuiController::class, 'show']);
    Route::post('/cours-appuis', [CoursAppuiController::class, 'store']);
    Route::put('/cours-appuis/{id}', [CoursAppuiController::class, 'update']);
    Route::delete('/cours-appuis/{id}', [CoursAppuiController::class, 'destroy']);
    Route::patch('/cours-appuis/{id}/archive', [CoursAppuiController::class, 'archive']);

    // Gestion formations (formateur peut aussi proposer des formations)
    Route::get('/formations', [FormateurController::class, 'myFormations']);
    Route::get('/formations/{id}', [FormationController::class, 'show']);
    Route::post('/formations', [FormationController::class, 'store']);
    Route::put('/formations/{id}', [FormationController::class, 'update']);
    Route::delete('/formations/{id}', [FormationController::class, 'destroy']);
    Route::patch('/formations/{id}/archive', [FormationController::class, 'archive']);

    // Gestion des inscriptions
    Route::get('/inscriptions', [FormateurController::class, 'myInscriptions']);
    Route::get('/inscriptions/{id}', [InscriptionController::class, 'show']);
    Route::post('/inscriptions/{id}/accept', [InscriptionController::class, 'accept']);
    Route::post('/inscriptions/{id}/refuse', [InscriptionController::class, 'refuse']);
    Route::patch('/inscriptions/{id}/terminate', [InscriptionController::class, 'terminate']);

    // Demandes de mise en avant
    Route::post('/mise-en-avant', [FormateurController::class, 'requestMiseEnAvant']);
    Route::get('/mise-en-avant/requests', [FormateurController::class, 'myMiseEnAvantRequests']);

    // Statistiques
    Route::get('/statistics', [FormateurController::class, 'statistics']);
    Route::get('/avis', [FormateurController::class, 'myAvis']);
});
