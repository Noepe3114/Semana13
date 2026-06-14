<?php

use App\Http\Controllers\AlbumController; // 🚨 ¡ESTA LÍNEA SE HABÍA BORRADO O NO ESTABA!
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Ruta de emergencia que creamos para testear
Route::get('/guardar-test', [AlbumController::class, 'storeTest']);

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    // Perfil de usuario
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::match(['put', 'patch'], '/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Rutas manuales de Álbumes
    Route::get('/albums', [AlbumController::class, 'index'])->name('albums.index');
    Route::post('/albums', [AlbumController::class, 'store'])->name('albums.store');
    Route::get('/albums/{id}', [AlbumController::class, 'show'])->name('albums.show');
    Route::delete('/albums/{id}', [AlbumController::class, 'destroy'])->name('albums.destroy');

    Route::post('/photos', [\App\Http\Controllers\PhotoController::class, 'store'])->name('photos.store');
    Route::delete('/photos/{id}', [\App\Http\Controllers\PhotoController::class, 'destroy'])->name('photos.destroy');
});

require __DIR__.'/auth.php';