<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PresenceController;

Route::post('/presence/verify', [PresenceController::class, 'verifyApi']);

// Route de test
Route::post('/test', function() {
    return response()->json([
        'success' => true,
        'message' => 'API Laravel fonctionne!',
        'timestamp' => now()->toDateTimeString()
    ]);
});