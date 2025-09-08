<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\FormDataController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
| These routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
*/

Route::middleware('auth:sanctum')->group(function () {
    // Get classes by niveau
    Route::get('/classes/by-niveau/{niveauId}', [FormDataController::class, 'getClassesByNiveau'])
        ->name('api.classes.by-niveau');
    
    // Get students by class
    Route::get('/eleves/by-classe/{classeId}', [FormDataController::class, 'getElevesByClasse'])
        ->name('api.eleves.by-classe');
    
    // Get matieres by class
    Route::get('/matieres/by-classe/{classeId}', [FormDataController::class, 'getMatieresByClasse'])
        ->name('api.matieres.by-classe');
});
