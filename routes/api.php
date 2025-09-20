<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CatalogController;
// routes/api.php  (pour connecter le front aux reviews)
use App\Http\Controllers\Api\ReviewApiController;
use App\Http\Controllers\Api\SubserviceApiController;

Route::get('/subservices/{slug}', [SubserviceApiController::class, 'show']);   // détail d’un sous-service

Route::get('/services/{slug}/reviews', [ReviewApiController::class,'list']);     // paginés, approved only
Route::post('/reviews', [ReviewApiController::class,'store'])->middleware('auth:sanctum'); // créer un avis

Route::get('ping', fn() => response()->json(['ok' => true])); // test => /api/ping

Route::prefix('v1')->group(function () {
    Route::get('services', [CatalogController::class, 'services']);              // GET /api/v1/services
    Route::get('services/{slug}', [CatalogController::class, 'serviceBySlug']);  // GET /api/v1/services/{slug}
    Route::get('subservices/{slug}', [CatalogController::class, 'subserviceBySlug']); // GET /api/v1/subservices/{slug}
    Route::post('feedback', [CatalogController::class, 'submitFeedback']);
});
