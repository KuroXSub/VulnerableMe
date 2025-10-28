<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [GuestController::class, 'index'])->name('welcome');

Route::get('/notes/show/{id}', [NoteController::class, 'show_note'])
     ->name('notes.show');

Route::get('/search/note', [NoteController::class, 'search_note'])
     ->name('notes.search');

Route::get('/notes/{id}', [GuestController::class, 'showNote'])
     ->name('guest.notes.show');

Route::post('/notes/{id}/comment', [GuestController::class, 'storeComment'])
     ->name('guest.notes.comment');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
     Route::post('/notes/store', [NoteController::class, 'store_note'])
          ->name('notes.store');
          
     Route::get('/notes/delete/{id}', [NoteController::class, 'destroy_note'])
          ->name('notes.destroy');
});

require __DIR__.'/auth.php';

Route::middleware(['auth', 'is_admin'])->prefix('admin')->group(function () {

    Route::get('/dashboard', [AdminController::class, 'dashboard'])
         ->name('admin.dashboard');

    Route::post('/users/store', [AdminController::class, 'storeUser'])
         ->name('admin.store_user');

    Route::get('/debug-config', [AdminController::class, 'showConfig'])
         ->name('admin.show_config');

    Route::get('/fetch-note', [AdminController::class, 'fetchNote'])
         ->name('admin.fetch_note');
    
    Route::post('/upload', [AdminController::class, 'handleUpload'])
         ->name('admin.handle_upload');

});
