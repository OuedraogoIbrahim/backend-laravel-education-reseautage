<?php

use App\Http\Controllers\Api\Apprenant\ApprenantController;
use App\Http\Controllers\Api\InscriptionController;
use App\Http\Controllers\Api\FavoriController;
use App\Http\Controllers\Api\AvisController;
use App\Http\Controllers\Api\SignalementController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->prefix('apprenant')->group(function () {

    // Profil apprenant
    Route::get('/profile', [ApprenantController::class, 'profile']);
    Route::put('/profile', [ApprenantController::class, 'updateProfile']);
    Route::post('/profile/photo', [ApprenantController::class, 'uploadPhoto']);

    // Inscriptions
    Route::post('/inscriptions', [InscriptionController::class, 'store']);
    Route::get('/inscriptions', [ApprenantController::class, 'myInscriptions']);
    Route::get('/inscriptions/check', [InscriptionController::class, 'checkStatus']);
    Route::get('/inscriptions/{id}', [InscriptionController::class, 'show']);
    Route::delete('/inscriptions/{id}', [InscriptionController::class, 'cancel']);

    // Favoris
    Route::get('/favoris', [FavoriController::class, 'index']);
    Route::post('/favoris', [FavoriController::class, 'store']);
    Route::delete('/favoris/{id}', [FavoriController::class, 'destroy']);

    // Avis
    Route::post('/avis', [AvisController::class, 'store']);
    Route::get('/avis', [ApprenantController::class, 'myAvis']);
    Route::put('/avis/{id}', [AvisController::class, 'update']);
    Route::delete('/avis/{id}', [AvisController::class, 'destroy']);

    // Signalements
    Route::post('/signalements', [SignalementController::class, 'store']);
    Route::get('/signalements', [SignalementController::class, 'mySignalements']);
});
