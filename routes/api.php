<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/packages', [PackageController::class, 'index']);
Route::get('/packages/{package}', [PackageController::class, 'show']);
Route::get('/profiles', [ProfileController::class, 'index']);
Route::get('/profiles/{slug}', [ProfileController::class, 'show']);
Route::get('/contests', [ContestController::class, 'index']);
Route::get('/contests/{slug}', [ContestController::class, 'show']);
Route::post('/leads', [LeadController::class, 'store']); // Form contact

// Authentication routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    
    // User routes
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::put('/profile', [AuthController::class, 'updateProfile']);
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index']);
    
    // Profiles
    Route::post('/profiles', [ProfileController::class, 'store']);
    Route::put('/profiles/{profile}', [ProfileController::class, 'update']);
    Route::delete('/profiles/{profile}', [ProfileController::class, 'destroy']);
    
    // Orders
    Route::apiResource('orders', OrderController::class);
    Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus']);
    Route::patch('/orders/{order}/payment', [OrderController::class, 'updatePayment']);
    
    // Subscriptions
    Route::apiResource('subscriptions', SubscriptionController::class)->except(['update', 'destroy']);
    Route::post('/subscriptions/{subscription}/cancel', [SubscriptionController::class, 'cancel']);
    Route::post('/subscriptions/{subscription}/renew', [SubscriptionController::class, 'renew']);
    
    // Posts
    Route::apiResource('posts', PostController::class);
    Route::post('/posts/{post}/publish', [PostController::class, 'publish']);
    Route::patch('/posts/{post}/metrics', [PostController::class, 'updateMetrics']);
    
    // Campaigns
    Route::apiResource('campaigns', CampaignController::class);
    Route::post('/campaigns/{campaign}/start', [CampaignController::class, 'start']);
    Route::post('/campaigns/{campaign}/pause', [CampaignController::class, 'pause']);
    Route::post('/campaigns/{campaign}/complete', [CampaignController::class, 'complete']);
    Route::patch('/campaigns/{campaign}/metrics', [CampaignController::class, 'updateMetrics']);
    
    // Contests
    Route::post('/contests/{contest}/participate', [ContestController::class, 'participate']);
    Route::post('/contests/{contest}/participants/{participant}/vote', [ContestController::class, 'vote']);
    
    // Deliverables
    Route::get('/orders/{order}/deliverables', [DeliverableController::class, 'index']);
    Route::post('/orders/{order}/deliverables', [DeliverableController::class, 'store']);
    Route::post('/deliverables/{deliverable}/deliver', [DeliverableController::class, 'deliver']);
    Route::post('/deliverables/{deliverable}/approve', [DeliverableController::class, 'approve']);
    Route::post('/deliverables/{deliverable}/reject', [DeliverableController::class, 'reject']);
    
    // Reports
    Route::post('/orders/{order}/reports/generate', [ReportController::class, 'generate']);
    Route::get('/profiles/{profile}/reports', [ReportController::class, 'index']);
    
    // Admin & Staff routes
    Route::middleware('role:admin,cm,da,sales')->group(function () {
        
        // Admin Dashboard
        Route::get('/admin/dashboard', [DashboardController::class, 'adminStats']);
        
        // Package Management
        Route::post('/admin/packages', [PackageController::class, 'store']);
        Route::put('/admin/packages/{package}', [PackageController::class, 'update']);
        Route::delete('/admin/packages/{package}', [PackageController::class, 'destroy']);
        
        // Contest Management
        Route::post('/admin/contests', [ContestController::class, 'store']);
        Route::put('/admin/contests/{contest}', [ContestController::class, 'update']);
        Route::delete('/admin/contests/{contest}', [ContestController::class, 'destroy']);
        
        // Lead Management
        Route::get('/admin/leads', [LeadController::class, 'index']);
        Route::get('/admin/leads/stats', [LeadController::class, 'stats']);
        Route::get('/admin/leads/{lead}', [LeadController::class, 'show']);
        Route::put('/admin/leads/{lead}', [LeadController::class, 'update']);
        Route::post('/admin/leads/{lead}/assign', [LeadController::class, 'assign']);
        
        // All Orders Management
        Route::get('/admin/orders', [OrderController::class, 'adminIndex']);
        Route::get('/admin/users', [UserController::class, 'index']);
    });
});