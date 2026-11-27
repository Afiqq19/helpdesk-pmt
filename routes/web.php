<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session; // Tambahan untuk flush session

// --- IMPORT CONTROLLERS ---
use App\Http\Controllers\LoginController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\TechnicianController;
use App\Http\Controllers\SupervisorController;
use App\Http\Controllers\ManagerController;
use App\Http\Controllers\ProfileController;

// --- 1. FRONT PAGE & REDIRECT LOGIC (Guest) ---
Route::get('/', function () {
    if (Auth::check()) {
        $role = strtolower(Auth::user()->role); 
        
        if ($role == 'admin') return redirect()->route('admin.dashboard');
        if ($role == 'manager') return redirect()->route('manager.dashboard');
        if ($role == 'supervisor') return redirect()->route('supervisor.dashboard');
        if ($role == 'technician') return redirect()->route('technician.dashboard');
        
        return redirect()->route('user.dashboard');
    }
    return view('welcome');
});

// --- GUEST ROUTES (Login) ---
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'index'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.post');
});

// --- RUTE DARURAT (Jalankan ini sekali untuk logout paksa) ---
Route::get('/paksa-keluar', function() {
    Auth::logout();
    Session::flush();
    return redirect('/login');
});

// --- 2. AUTHENTICATED ROUTES (Must be Logged In) ---
Route::middleware(['auth'])->group(function () {

    // LOGOUT NORMAL
    Route::post('/logout', function() {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect('/login');
    })->name('logout');

    // PROFILE
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // ADMIN
    Route::prefix('admin')->middleware('can:isAdmin')->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('admin.dashboard');
        Route::post('/user', [AdminController::class, 'store'])->name('admin.user.store');
        Route::put('/user/{id}', [AdminController::class, 'update'])->name('admin.user.update'); 
        Route::delete('/user/{id}', [AdminController::class, 'destroy'])->name('admin.user.delete');
    });

    // MANAGER
    Route::middleware(['can:isManager'])->prefix('manager')->group(function () {
        Route::get('/', [ManagerController::class, 'index'])->name('manager.dashboard');
        Route::get('/report', [ManagerController::class, 'report'])->name('manager.report');
        Route::get('/report/pdf', [ManagerController::class, 'exportPdf'])->name('manager.report.pdf');
        Route::get('/report/ticket/{id}/pdf', [ManagerController::class, 'exportSinglePdf'])->name('manager.report.single.pdf');
    });

    // SUPERVISOR
    Route::middleware(['can:isSupervisor'])->prefix('supervisor')->group(function () {
        Route::get('/', [SupervisorController::class, 'index'])->name('supervisor.dashboard');
        Route::post('/validate/{id}', [SupervisorController::class, 'validateTicket'])->name('spv.validate');
        Route::post('/approve/{id}', [SupervisorController::class, 'approve'])->name('spv.approve');
        Route::post('/reject/{id}', [SupervisorController::class, 'reject'])->name('spv.reject');
        Route::get('/history', [SupervisorController::class, 'history'])->name('spv.history');
        Route::get('/export-pdf', [SupervisorController::class, 'exportPdf'])->name('spv.export_pdf');
    });

    // TECHNICIAN
    Route::prefix('technician')->middleware('can:isTechnician')->group(function () {
        Route::get('/', [TechnicianController::class, 'index'])->name('technician.dashboard');
        Route::post('/take/{id}', [TechnicianController::class, 'startWork'])->name('ticket.take');
        Route::post('/finish/{id}', [TechnicianController::class, 'finishWork'])->name('ticket.finish');
    });

    // USER
    Route::prefix('user')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('user.dashboard');
        Route::post('/ticket', [UserController::class, 'store'])->name('user.ticket.store');
    });

});