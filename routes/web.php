<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\AdminController;

/*
|--------------------------------------------------------------------------
| FRONT-END ROUTES (WEB PUBLIK - LANDING PAGE)
|--------------------------------------------------------------------------
| Landing page diakses di root (/)
*/

Route::get('/', [FrontendController::class, 'home'])->name('home');
Route::get('/menu', [FrontendController::class, 'menu'])->name('menu');
Route::get('/tentang-kami', [FrontendController::class, 'about'])->name('about');
Route::get('/lokasi', [FrontendController::class, 'location'])->name('location');


/*
|--------------------------------------------------------------------------
| ADMIN PANEL AUTH ROUTES (BARU)
|--------------------------------------------------------------------------
*/

// Rute Publik (Login / Logout)
Route::get('/admin/login', [AdminController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'authenticate'])->name('admin.authenticate');
Route::post('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');


/*
|--------------------------------------------------------------------------
| ADMIN PANEL CRUD ROUTES (PROTECTED)
|--------------------------------------------------------------------------
| Admin diakses di /admin/
*/

Route::prefix('admin')->name('admin.')->group(function () {
    
    // Rute default /admin akan mengarahkan ke daftar Menu
    Route::redirect('/', '/admin/menu'); 
    
    // Menu Management
    Route::get('/menu', [AdminController::class, 'index'])->name('menu.index')->defaults('modelName', 'menu');
    Route::post('/menu', [AdminController::class, 'store'])->name('menu.store')->defaults('modelName', 'menu');
    Route::get('/menu/{id}/edit', [AdminController::class, 'edit'])->name('menu.edit')->defaults('modelName', 'menu');
    Route::put('/menu/{id}', [AdminController::class, 'update'])->name('menu.update')->defaults('modelName', 'menu');
    Route::delete('/menu/{id}', [AdminController::class, 'destroy'])->name('menu.destroy')->defaults('modelName', 'menu');
    
    // Location Management
    Route::get('/lokasi', [AdminController::class, 'index'])->name('lokasi.index')->defaults('modelName', 'lokasi');
    Route::post('/lokasi', [AdminController::class, 'store'])->name('lokasi.store')->defaults('modelName', 'lokasi');
    Route::get('/lokasi/{id}/edit', [AdminController::class, 'edit'])->name('lokasi.edit')->defaults('modelName', 'lokasi');
    Route::put('/lokasi/{id}', [AdminController::class, 'update'])->name('lokasi.update')->defaults('modelName', 'lokasi');
    Route::delete('/lokasi/{id}', [AdminController::class, 'destroy'])->name('lokasi.destroy')->defaults('modelName', 'lokasi');
    
    // Testimonial Management
    Route::get('/testimoni', [AdminController::class, 'index'])->name('testimoni.index')->defaults('modelName', 'testimoni');
    Route::post('/testimoni', [AdminController::class, 'store'])->name('testimoni.store')->defaults('modelName', 'testimoni');
    Route::get('/testimoni/{id}/edit', [AdminController::class, 'edit'])->name('testimoni.edit')->defaults('modelName', 'testimoni');
    Route::put('/testimoni/{id}', [AdminController::class, 'update'])->name('testimoni.update')->defaults('modelName', 'testimoni');
    Route::delete('/testimoni/{id}', [AdminController::class, 'destroy'])->name('testimoni.destroy')->defaults('modelName', 'testimoni');
});