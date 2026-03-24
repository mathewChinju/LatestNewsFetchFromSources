<?php

use App\Http\Controllers\NewsApiController;
use App\Http\Controllers\SourceManagementController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| News Integration API Routes
|--------------------------------------------------------------------------
|
| These routes provide the news integration functionality for external
| applications and websites.
|
*/

// API Routes (for external consumption)
Route::prefix('news')->name('news.')->group(function () {
    
    // Get latest news articles
    Route::get('/latest', [NewsApiController::class, 'latestNews']);
    
    // Get news statistics
    Route::get('/stats', [NewsApiController::class, 'stats']);
    
    // Get all sources
    Route::get('/sources', [NewsApiController::class, 'sources']);
    
    // Add new source
    Route::post('/sources', [NewsApiController::class, 'addSource']);
    
    // Sync specific source
    Route::post('/sources/{source}/sync', [NewsApiController::class, 'syncSource']);
    
    // Get embeddable widget
    Route::get('/widget', [NewsApiController::class, 'widget']);
    
    // Cleanup old articles
    Route::delete('/cleanup', [NewsApiController::class, 'cleanup']);
});

// Alternative simple routes for easier integration
Route::get('/api/news', [NewsApiController::class, 'latestNews']);
Route::get('/api/stats', [NewsApiController::class, 'stats']);
Route::get('/api/sources', [NewsApiController::class, 'sources']);

/*
|--------------------------------------------------------------------------
| Source Management Web Routes
|--------------------------------------------------------------------------
|
| These routes provide the web interface for managing news sources.
|
*/

Route::prefix('news/sources')->name('news.sources.')->group(function () {
    
    // Sources index page
    Route::get('/', [SourceManagementController::class, 'index'])->name('index');
    
    // Create new source
    Route::get('/create', [SourceManagementController::class, 'create'])->name('create');
    Route::post('/', [SourceManagementController::class, 'store'])->name('store');
    
    // Edit source
    Route::get('/{source}/edit', [SourceManagementController::class, 'edit'])->name('edit');
    Route::put('/{source}', [SourceManagementController::class, 'update'])->name('update');
    
    // Delete source
    Route::delete('/{source}', [SourceManagementController::class, 'destroy'])->name('destroy');
    
    // Toggle source status
    Route::post('/{source}/toggle', [SourceManagementController::class, 'toggle'])->name('toggle');
    
    // Sync source
    Route::post('/{source}/sync', [SourceManagementController::class, 'sync'])->name('sync');
});

// Demo page route
Route::get('/news-demo', function() {
    return view('demo');
})->name('news.demo');
