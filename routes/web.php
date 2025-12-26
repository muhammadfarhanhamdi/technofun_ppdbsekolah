<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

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

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('user-dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    // Profile update via modal (tidak ada halaman /profile terpisah)
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    
    // Pendaftaran siswa (harus login dulu)
    Route::get('/daftar-pendaftaran', [App\Http\Controllers\RegistrationController::class, 'index'])->name('registration.index');
    Route::get('/pendaftaran', [App\Http\Controllers\RegistrationController::class, 'create'])->name('registration.create');
    Route::post('/pendaftaran', [App\Http\Controllers\RegistrationController::class, 'store'])->name('registration.store');
    Route::get('/pendaftaran/{id}', [App\Http\Controllers\RegistrationController::class, 'show'])->name('registration.show');
    Route::patch('/pendaftaran/{id}', [App\Http\Controllers\RegistrationController::class, 'update'])->name('registration.update');
    Route::delete('/pendaftaran/{id}', [App\Http\Controllers\RegistrationController::class, 'destroy'])->name('registration.destroy');
    
    // Admin routes untuk download berkas
    Route::middleware('is_admin')->group(function () {
        Route::get('/admin/registration/{registration}/download-files', [App\Http\Controllers\AdminRegistrationController::class, 'downloadFiles'])->name('admin.registration.download-files');
    });
});

Route::view('/about', 'about')->name('about');
Route::view('/fasilitas', 'facilities')->name('facilities');
Route::view('/contact', 'contact')->name('contact');

// News routes
Route::get('/news', [App\Http\Controllers\NewsController::class, 'index'])->name('news.index');
Route::get('/news/{slug}', [App\Http\Controllers\NewsController::class, 'show'])->name('news.show');

require __DIR__.'/auth.php';
