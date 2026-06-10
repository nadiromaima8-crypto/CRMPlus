<?php

use App\Http\Controllers\ClientController;
use App\Http\Controllers\DealController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

/*
| Routes API — préfixe /api ajouté automatiquement par Laravel.
| Noms préfixés "api." pour éviter les conflits avec les routes web.
*/
Route::middleware('auth')->name('api.')->group(function () {
    Route::get('/search', SearchController::class)->name('search');
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::apiResource('clients', ClientController::class);
    Route::apiResource('leads', LeadController::class);
    Route::apiResource('deals', DealController::class);
    Route::apiResource('tasks', TaskController::class);
});
