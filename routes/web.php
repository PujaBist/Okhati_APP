<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Http\Controllers\PharmacyRegistrationController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\OtpGenerationController;

// 1. PUBLIC ROUTES
Route::get('/', fn() => view('home'))->name('home');

// Authentication (Using RegisterController for logic)
Route::get('/login', fn() => view('auth.login'))->name('login');
Route::post('/login', [RegisterController::class, 'login'])->name('login.store');
Route::post('/logout', [RegisterController::class, 'logout'])->name('logout');

Route::get('/register', fn() => view('pharmacy.register'))->name('register');
Route::post('/register', [RegisterController::class, 'register'])->name('register.submit');

// 2. PHARMACY REGISTRATION (Step 2)
// This is protected: Users must be logged in to complete their profile
Route::middleware(['auth'])->group(function () {
    Route::get('/pharmacy/register', [PharmacyRegistrationController::class, 'create'])
        ->name('pharmacy.register');
    
    Route::post('/pharmacy/register', [PharmacyRegistrationController::class, 'store'])
        ->name('pharmacy.register.store');
});

// 3. AUTHENTICATED USER ROUTES
Route::middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/dashboard', fn() => view('dashboard'))->name('dashboard');

    // OTP Generation
    Route::prefix('otp')->name('otp.')->group(function () {
        Route::get('/generate', [OtpGenerationController::class, 'showGenerationPage'])->name('generate.page');
        Route::post('/generate', [OtpGenerationController::class, 'generate'])->name('generate');
        Route::post('/resend', [OtpGenerationController::class, 'resend'])->name('resend');
    });

    // Pharmacist specific dashboard redirection
    Route::middleware(['pharmacist.profile'])->group(function () {
        Route::get('/pharmacist/dashboard', function () {
            return redirect()->route('filament.pharmacist.pages.dashboard');
        })->name('pharmacist.dashboard');
    });
});