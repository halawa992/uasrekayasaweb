<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SaranaPrasaranaController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AdminGalleryController;
use App\Models\SaranaPrasarana;
use App\Models\Gallery;

// Halaman Depan (Publik)
Route::get('/', function () {
    $sarana = SaranaPrasarana::latest()->get();
    return view('welcome', compact('sarana'));
})->name('home');

Route::get('/layanan', function () {
    return view('public.layanan');
})->name('layanan');

Route::get('/inventaris', function (Request $request) {
    $search = $request->input('search');
    $sarana = SaranaPrasarana::when($search, function ($query, $search) {
        return $query->where('nama_sarana', 'like', "%{$search}%")
                     ->orWhere('jenis', 'like', "%{$search}%")
                     ->orWhere('lokasi', 'like', "%{$search}%");
    })->latest()->paginate(6)->withQueryString();
    return view('public.inventaris', compact('sarana'));
})->name('inventaris');

Route::get('/gallery', function () {
    $galleries = Gallery::latest()->get();
    return view('public.gallery', compact('galleries'));
})->name('gallery');

Route::get('/tentang', function () {
    return view('public.tentang');
})->name('tentang');

// Autentikasi
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.action');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Area Admin (Wajib Login)
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    Route::resource('sarana', SaranaPrasaranaController::class);
    Route::get('/sarana/pdf/export', [SaranaPrasaranaController::class, 'exportPdf'])->name('sarana.pdf');
    
    Route::resource('users', AdminUserController::class); 
    Route::resource('gallery', AdminGalleryController::class);
});