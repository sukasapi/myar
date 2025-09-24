<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\ViewerController;
use App\Http\Controllers\HomeController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Halaman utama
Route::get('/', [HomeController::class, 'index'])->name('home');

// Galeri model 3D
Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery');
Route::get('/gallery/search', [GalleryController::class, 'search'])->name('gallery.search');
Route::get('/gallery/filter/{category}', [GalleryController::class, 'filter'])->name('gallery.filter');

// Model viewer
Route::get('/viewer', [ViewerController::class, 'index'])->name('viewer');
Route::get('/viewer/{modelId}', [ViewerController::class, 'show'])->name('viewer.show');

// Three.js viewer
Route::get('/three-viewer', [ViewerController::class, 'threeViewer'])->name('three.viewer');
Route::get('/three-viewer/{modelId}', [ViewerController::class, 'threeViewerShow'])->name('three.viewer.show');
Route::get('/three-viewer-simple', [ViewerController::class, 'threeViewerSimple'])->name('three.viewer.simple');

// API untuk data model
Route::get('/api/models', [GalleryController::class, 'getModels'])->name('api.models');
Route::get('/api/models/{id}', [GalleryController::class, 'getModel'])->name('api.model');