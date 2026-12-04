<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminCafeSaleController;
use App\Http\Controllers\AdminUnitRecordController;
use App\Http\Controllers\AdminReportController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminGalleryController;
use App\Models\Gallery; // <-- TAMBAHAN: Import Model Gallery

// =====================================
// AREA PUBLIK
// =====================================
Route::get('/', function () { return view('public.home'); })->name('home');
Route::get('/profile', function () { return view('public.profile'); })->name('profile');
Route::get('/layanan/cafe', function () { return view('public.cafe'); })->name('cafe');
Route::get('/layanan/steam', function () { return view('public.steam'); })->name('steam');

// PERBAIKAN: Route project mengambil data galeri dari database
Route::get('/project', function () { 
    $galleries = Gallery::latest()->get();
    return view('public.project', compact('galleries')); 
})->name('project');

Route::get('/about', function () { return view('public.about'); })->name('about');

// =====================================
// AREA AUTENTIKASI
// =====================================
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.action');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// =====================================
// AREA ADMIN
// =====================================
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    
    // CRUD Penjualan Cafe & Route Print Struk
    Route::resource('cafe-sales', AdminCafeSaleController::class);
    Route::get('/cafe-sales/{id}/print', [AdminCafeSaleController::class, 'printReceipt'])->name('cafe-sales.print');
    
    // CRUD Catatan Unit & Route Print Struk
    Route::resource('unit-records', AdminUnitRecordController::class);
    Route::get('/unit-records/{id}/print', [AdminUnitRecordController::class, 'printReceipt'])->name('unit-records.print');
    
    // CRUD Kelola User
    Route::resource('users', AdminUserController::class);

    // CRUD Galeri
    Route::resource('galleries', AdminGalleryController::class);

    // Laporan Cafe
    Route::get('/reports/cafe', [AdminReportController::class, 'cafeIndex'])->name('reports.cafe');
    Route::get('/reports/cafe/pdf', [AdminReportController::class, 'exportPdfCafe'])->name('reports.cafe.pdf');
    Route::get('/reports/cafe/excel', [AdminReportController::class, 'exportExcelCafe'])->name('reports.cafe.excel');
    
    // Laporan Steam
    Route::get('/reports/steam', [AdminReportController::class, 'steamIndex'])->name('reports.steam');
    Route::get('/reports/steam/pdf', [AdminReportController::class, 'exportPdfSteam'])->name('reports.steam.pdf');
    Route::get('/reports/steam/excel', [AdminReportController::class, 'exportExcelSteam'])->name('reports.steam.excel');
});