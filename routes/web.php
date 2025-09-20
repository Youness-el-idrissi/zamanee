<?php
// routes/web.php
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SubserviceController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\AdminReviewController; // <-- AJOUT

Route::get('/', fn()=>redirect()->route('services.index'));

// Ouvrir sans connexion (démo)
Route::get('/dashboard', fn () => redirect()->route('services.index'))->name('dashboard');
Route::resource('services', ServiceController::class)->except(['show']);
Route::resource('subservices', SubserviceController::class)->except(['show']);

// ---- ADMIN REVIEWS (index public pour éviter l’erreur du menu) ----
Route::get('/admin/reviews', [AdminReviewController::class,'index'])
    ->name('admin.reviews.index');

// ---- Actions sensibles: garde-les protégées (recommandé) ----
    Route::post('/reviews', [ReviewController::class,'store'])->name('reviews.store');
    Route::put('/reviews/{review}', [ReviewController::class,'update'])->name('reviews.update');
    Route::delete('/reviews/{review}', [ReviewController::class,'destroy'])->name('reviews.destroy');

    // modération (admin)
    Route::post('/admin/reviews/{review}/approve', [AdminReviewController::class,'approve'])->name('admin.reviews.approve');
    Route::post('/admin/reviews/{review}/reject',  [AdminReviewController::class,'reject'])->name('admin.reviews.reject');
    Route::delete('/admin/reviews/{review}', [AdminReviewController::class,'destroy'])->name('admin.reviews.destroy');
