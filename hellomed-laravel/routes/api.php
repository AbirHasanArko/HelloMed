<?php

use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\DoctorScheduleController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Frontend\AiChatController;
use App\Http\Controllers\Public\DiseaseOutbreakController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| These routes are served under the /api prefix and go through the
| 'api' middleware group which applies ForceJsonResponse and rate-limiting.
| Session-based auth is explicitly re-enabled via the 'web' middleware so
| that cookie-authenticated users (the browser) can call these endpoints.
|
*/

Route::middleware('web')->group(function (): void {

    // ── Public Endpoints ───────────────────────────────────────────────────────
    
    /**
     * Doctor schedule — public so guests can check availability
     * before deciding to create an account.
     *
     * GET /api/doctors/{doctor}/schedule
     */
    Route::get('/doctors/{doctor}/schedule', [DoctorScheduleController::class, 'show'])
        ->name('doctors.schedule');
        
    /**
     * Public medicine search for typeaheads.
     * 
     * GET /api/medicines/search
     */
    Route::get('/medicines/search', [\App\Http\Controllers\Frontend\MedicineController::class, 'search'])
        ->name('api.medicines.search');

    /**
     * Disease outbreak heatmap data — public, cached.
     *
     * GET /api/disease-outbreak?disease=dengue
     */
    Route::get('/disease-outbreak', [DiseaseOutbreakController::class, 'apiData'])
        ->name('api.disease-outbreak');
    
    // ── AI Health Assistant ────────────────────────────────────────────────────
    
    /**
     * Guests can also chat with the AI, so no auth required here.
     * Rate-limited to 30 requests per minute to prevent abuse.
     *
     * POST /api/ai/chat
     * GET  /api/ai/chat/status
     * POST /api/ai/chat/feedback
     */
    Route::prefix('ai')
        ->name('ai.')
        ->middleware('throttle:30,1')
        ->group(function (): void {
            Route::post('/chat', [AiChatController::class, 'chat'])->name('chat');
            Route::get('/chat/status', [AiChatController::class, 'status'])->name('chat.status');
            Route::post('/chat/feedback', [AiChatController::class, 'feedback'])->name('chat.feedback');
        });
    
    // ── Authenticated Endpoints ────────────────────────────────────────────────
    
    Route::middleware('auth')->group(function (): void {
    
        // Notifications
        Route::prefix('notifications')
            ->name('notifications.')
            ->group(function (): void {
                Route::get('/', [NotificationController::class, 'index'])->name('index');
                Route::post('/read-all', [NotificationController::class, 'readAll'])->name('read-all');
                Route::post('/{id}/read', [NotificationController::class, 'read'])->name('read');
            });
    
        // Shopping Cart (AJAX)
        Route::prefix('cart')
            ->name('cart.')
            ->group(function (): void {
                Route::get('/', [CartController::class, 'index'])->name('index');
                Route::post('/{medicine}', [CartController::class, 'add'])->name('add');
                Route::patch('/{medicine}', [CartController::class, 'update'])->name('update');
                Route::delete('/{medicine}', [CartController::class, 'remove'])->name('remove');
            });
    });

});

