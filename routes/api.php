<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PublicController;

// Health check
Route::get('/health', function () {
    return response()->json(['status' => 'ok', 'timestamp' => now()]);
});

// Public routes (accessible sans authentification)
Route::get('/cours-appuis/search', [PublicController::class, 'searchCoursAppuis']);
Route::get('/cours-appuis/featured', [PublicController::class, 'featuredCoursAppuis']);
Route::get('/cours-appuis/{id}', [PublicController::class, 'showCoursAppui']);

Route::get('/formations/search', [PublicController::class, 'searchFormations']);
Route::get('/formations/featured', [PublicController::class, 'featuredFormations']);
Route::get('/formations/{id}', [PublicController::class, 'showFormation']);

Route::get('/formateurs/{id}', [PublicController::class, 'showFormateur']);
Route::get('/structures/{id}', [PublicController::class, 'showStructure']);

// Authentication routes
require __DIR__ . '/auth.php';

// Common routes (notifications, etc.)
require __DIR__ . '/common.php';

// Admin routes
require __DIR__ . '/admin.php';

// Formateur routes
require __DIR__ . '/formateur.php';

// Structure routes
require __DIR__ . '/structure.php';

// Apprenant routes
require __DIR__ . '/apprenant.php';
