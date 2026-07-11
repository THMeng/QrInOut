<?php

use App\Http\Controllers\Admin\AttendanceController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\StaffController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\OrgCheckInController;
use App\Http\Controllers\ScanController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

// ---- Auth (login + register a new organization) ----
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// ---- QR check-in / check-out kiosk (any logged-in user can open the scanner) ----
Route::middleware('auth')->group(function () {
    Route::get('/kiosk', [ScanController::class, 'kiosk'])->name('scan.kiosk');
});

// ---- Shared organization QR: one QR poster per company, staff scan with their
// own phone, log in (or already are), and tap Check In / Check Out. If a guest
// hits this while logged out, 'auth' middleware redirects to /login and Laravel
// automatically brings them back here afterwards (see AuthController::login). ----
Route::middleware('auth')->group(function () {
    Route::get('/c/{company}/checkin', [OrgCheckInController::class, 'show'])->name('org.checkin.show');
    Route::post('/c/{company}/checkin', [OrgCheckInController::class, 'toggle'])->name('org.checkin.toggle');
});

// ---- Admin area (per-organization, isolated by company_id automatically via auth()->user()->company_id) ----
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/staff', [StaffController::class, 'index'])->name('staff.index');
    Route::get('/staff/create', [StaffController::class, 'create'])->name('staff.create');
    Route::post('/staff', [StaffController::class, 'store'])->name('staff.store');
    Route::get('/staff/{staff}/qrcode', [StaffController::class, 'qrcode'])->name('staff.qrcode');
    Route::post('/staff/{staff}/regenerate-qr', [StaffController::class, 'regenerateQr'])->name('staff.regenerate-qr');
    Route::post('/staff/{staff}/toggle-active', [StaffController::class, 'toggleActive'])->name('staff.toggle-active');
    Route::delete('/staff/{staff}', [StaffController::class, 'destroy'])->name('staff.destroy');

    Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance.index');

    Route::get('/org-qr', [SettingController::class, 'orgQrCode'])->name('org-qr');
    Route::get('/settings', [SettingController::class, 'edit'])->name('settings.edit');
    Route::post('/settings', [SettingController::class, 'update'])->name('settings.update');
    Route::post('/settings/test-telegram', [SettingController::class, 'testTelegram'])->name('settings.test-telegram');
});
