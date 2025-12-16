<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// ============================================================================
// IMPORTATIONS OBLIGATOIRES DES CONTROLLERS
// ============================================================================
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ContestController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CampaignController;
use App\Http\Controllers\DeliverableController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Test user route
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// --- Routes Publiques (Accessibles sans connexion) ---

Route::get('/packages', [PackageController::class, 'index']);
Route::get('/packages/{package}', [PackageController::class, 'show']);

// Note : Assurez-vous que ProfileController existe pour ces routes
// Route::get('/profiles', [ProfileController::class, 'index']);
// Route::get('/profiles/{slug}', [ProfileController::class, 'show']);

Route::get('/contests', [ContestController::class, 'index']);
Route::get('/contests/{slug}', [ContestController::class, 'show']);
Route::post('/leads', [LeadController::class, 'store']); // Formulaire contact

// --- Authentication routes ---
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);


// --- Routes Protégées (Nécessitent un token) ---
Route::middleware('auth:sanctum')->group(function () {
    
    // User routes
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::put('/profile', [AuthController::class, 'updateProfile']);
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index']);
    
    // Profiles (Gestion)
    // Assurez-vous que ProfileController existe avant de décommenter
    // Route::post('/profiles', [ProfileController::class, 'store']);
    // Route::put('/profiles/{profile}', [ProfileController::class, 'update']);
    // Route::delete('/profiles/{profile}', [ProfileController::class, 'destroy']);
    
    // Orders
    Route::apiResource('orders', OrderController::class);
    // Si updateStatus n'existe pas dans OrderController, cela créera une erreur
    Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus']);
    
    // Contests Participation
    Route::post('/contests/{contest}/participate', [ContestController::class, 'participate']);
    Route::post('/contests/{contest}/participants/{participant}/vote', [ContestController::class, 'vote']);
    

    // --- Admin & Staff routes ---
    // Note : Si vous n'avez pas installé de middleware 'role', changez ceci par 'auth:sanctum' simplement pour tester
    Route::prefix('admin')->group(function () {
        
        // Admin Dashboard
        Route::get('/dashboard', [DashboardController::class, 'adminStats']);
        
        // Package Management
        Route::get('/packages', [PackageController::class, 'index']); // Pour lister dans l'admin
        Route::post('/packages', [PackageController::class, 'store']);
        Route::put('/packages/{package}', [PackageController::class, 'update']);
        Route::delete('/packages/{package}', [PackageController::class, 'destroy']);
        
        // Contest Management
        Route::post('/contests', [ContestController::class, 'store']);
        Route::put('/contests/{contest}', [ContestController::class, 'update']);
        Route::delete('/contests/{contest}', [ContestController::class, 'destroy']);
        
        // Lead Management
        Route::get('/leads', [LeadController::class, 'index']);
        Route::get('/leads/stats', [LeadController::class, 'stats']);
        Route::get('/leads/{lead}', [LeadController::class, 'show']);
        Route::put('/leads/{lead}', [LeadController::class, 'update']);
        Route::post('/leads/{lead}/assign', [LeadController::class, 'assign']);
        
        // All Orders Management (Utilise index avec filtre coté controller)
        Route::get('/orders', [OrderController::class, 'index']); 
    });
});