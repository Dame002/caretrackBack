<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\PassageController;
use App\Http\Controllers\TriageController;
use App\Http\Controllers\ConsultationController;
use App\Http\Controllers\ConstanteController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;

// ─── Routes publiques ─────────────────────────────────────────────────────────
Route::post('/auth/login', [AuthController::class, 'login'])
    ->middleware('throttle:5,1');
Route::get('/auth/demo-accounts',  [AuthController::class, 'demoAccounts']);

// ─── Routes protégées ────────────────────────────────────────────────────────
Route::middleware('auth:sanctum')->group(function () {

    // Auth — tous les rôles
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/auth/me',      [AuthController::class, 'me']);

    // Dashboard — tous les rôles
    Route::get('/dashboard/stats', [DashboardController::class, 'stats']);

    // Patients — lecture pour tous, écriture réservée
    Route::get('/patients/search', [PatientController::class, 'search']);
    Route::get('/patients',        [PatientController::class, 'index']);
    Route::get('/patients/{id}',   [PatientController::class, 'show']);

    Route::middleware('role:infirmier,medecin,administrateur')->group(function () {
        Route::post('/patients',           [PatientController::class, 'store']);
        Route::put('/patients/{id}',       [PatientController::class, 'update']);
        Route::delete('/patients/{id}',    [PatientController::class, 'destroy']);
    });

    // Passages — infirmier, médecin, admin
    Route::middleware('role:infirmier,medecin,administrateur')->group(function () {
        Route::get('/passages',          [PassageController::class, 'index']);
        Route::post('/passages',         [PassageController::class, 'store']);
        Route::get('/passages/{id}',     [PassageController::class, 'show']);
        Route::put('/passages/{id}',     [PassageController::class, 'update']);
        Route::delete('/passages/{id}',  [PassageController::class, 'destroy']);
    });

    // Triage — lecture pour médecin aussi
    Route::middleware('role:infirmier,medecin,administrateur')->group(function () {
        Route::get('/triage/en-attente', [TriageController::class, 'enAttente']);
        Route::get('/triages',           [TriageController::class, 'index']);
        Route::get('/triages/{id}',      [TriageController::class, 'show']);
    });

    // Triage — écriture réservée infirmier, admin
    Route::middleware('role:infirmier,administrateur')->group(function () {
        Route::post('/triages',          [TriageController::class, 'store']);
        Route::put('/triages/{id}',      [TriageController::class, 'update']);
        Route::delete('/triages/{id}',   [TriageController::class, 'destroy']);
    });
    // Constantes — infirmier, médecin, admin
    Route::middleware('role:infirmier,medecin,administrateur')->group(function () {
        Route::get('/constantes',         [ConstanteController::class, 'index']);
        Route::post('/constantes',        [ConstanteController::class, 'store']);
        Route::get('/constantes/{id}',    [ConstanteController::class, 'show']);
        Route::put('/constantes/{id}',    [ConstanteController::class, 'update']);
        Route::delete('/constantes/{id}', [ConstanteController::class, 'destroy']);
    });

    // Consultations — médecin, admin
    Route::middleware('role:medecin,administrateur')->group(function () {
        Route::get('/consultations/file-attente',      [ConsultationController::class, 'fileAttente']);
        Route::post('/consultations/{id}/cloture',     [ConsultationController::class, 'cloture']);
        Route::get('/consultations',                   [ConsultationController::class, 'index']);
        Route::post('/consultations',                  [ConsultationController::class, 'store']);
        Route::get('/consultations/{id}',              [ConsultationController::class, 'show']);
        Route::put('/consultations/{id}',              [ConsultationController::class, 'update']);
        Route::delete('/consultations/{id}',           [ConsultationController::class, 'destroy']);
    });

    // Admin uniquement — services et users
    Route::middleware('role:administrateur')->group(function () {
        Route::apiResource('/services', ServiceController::class);

        Route::get('/users',                        [UserController::class, 'index']);
        Route::post('/users',                       [UserController::class, 'store']);
        Route::get('/users/{id}',                   [UserController::class, 'show']);
        Route::put('/users/{id}',                   [UserController::class, 'update']);
        Route::delete('/users/{id}',                [UserController::class, 'destroy']);
        Route::post('/users/{id}/toggle-actif',     [UserController::class, 'toggleActif']);
    });
});
