<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\BorrowingController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Redirect root to login
Route::get('/', function () {
    return redirect()->route('login');
})->name('home');

// Auth Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected Routes - untuk semua user yang login
Route::middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Profile Routes - untuk semua user
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    
    // Daftar Inventaris - bisa diakses SEMUA user yang login
    Route::get('/items', [ItemController::class, 'publicIndex'])->name('items.public');
    
    // Template Download - untuk semua user
    Route::get('/template/surat-peminjaman', function () {
        $filePath = storage_path('app/public/templates/template_surat_peminjaman.docx');
        
        if (file_exists($filePath)) {
            return response()->download($filePath, 'Template_Surat_Peminjaman_UKM_ESO.docx');
        }
        
        return redirect()->back()->with('error', 'Template surat peminjaman tidak ditemukan.');
    })->name('template.download');
    
    // Borrowings - bisa diakses SEMUA user yang login
    Route::get('/borrowings', [BorrowingController::class, 'index'])->name('borrowings.index');
    Route::get('/borrowings/create', [BorrowingController::class, 'create'])->name('borrowings.create');
    Route::post('/borrowings', [BorrowingController::class, 'store'])->name('borrowings.store');
    
    // Admin Only Routes - TANPA middleware, manual check di controller
    Route::prefix('admin')->group(function () {
        // Items Management - Hanya admin
        Route::get('/items', [ItemController::class, 'index'])->name('items.index');
        Route::get('/items/create', [ItemController::class, 'create'])->name('items.create');
        Route::post('/items', [ItemController::class, 'store'])->name('items.store');
        Route::get('/items/{item}/edit', [ItemController::class, 'edit'])->name('items.edit');
        Route::put('/items/{item}', [ItemController::class, 'update'])->name('items.update');
        Route::delete('/items/{item}', [ItemController::class, 'destroy'])->name('items.destroy');
        
        // Borrowings Management - Hanya admin
        Route::get('/borrowings', [BorrowingController::class, 'index'])->name('borrowings.index'); // Peminjaman menunggu
        Route::get('/borrowings/history', [BorrowingController::class, 'history'])->name('borrowings.history'); // TAMBAHKAN INI - Riwayat
        Route::post('/borrowings/{borrowing}/approve', [BorrowingController::class, 'approve'])->name('borrowings.approve');
        Route::post('/borrowings/{borrowing}/reject', [BorrowingController::class, 'reject'])->name('borrowings.reject');
        Route::post('/borrowings/{borrowing}/return', [BorrowingController::class, 'markAsReturned'])->name('borrowings.return');
    });
});

// Fallback route
Route::fallback(function () {
    return redirect()->route('login');
});