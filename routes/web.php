<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Http\Controllers\PharmacyRegistrationController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\PharmacyStaffRegistrationController;
use App\Http\Controllers\OtpGenerationController;
// Home
Route::get('/', function () {
    return view('home');
})->name('home');

// Auth pages
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::get('/register', function () {
    return view('auth.register');
})->name('register');

// Registration (Step 1)
Route::post('/register', function (Request $request) {
    $request->validate([
        'name'     => 'required',
        'email'    => 'required|email|unique:users',
        'password' => 'required|min:6',
        'role'     => 'required',
    ]);

    $user = \App\Models\User::create([
        'name'  => $request->name,
        'email' => $request->email,
        'password' => bcrypt($request->password),
    ]);

    $user->assignRole($request->role);
    Auth::login($user);

    if ($user->hasRole('pharmacist')) {
        return redirect()->route('pharmacy.register')
            ->with('success', 'Account created. Please complete your pharmacy profile.');
    }

    return redirect('/')
        ->with('success', 'Account created successfully!');
});

// Pharmacy Registration (Step 2)
Route::middleware(['auth'])->group(function () {
    Route::get('/pharmacy/register', [PharmacyRegistrationController::class, 'create'])
        ->name('pharmacy.register');

    Route::post('/pharmacy/register', [PharmacyRegistrationController::class, 'store'])
        ->name('pharmacy.register.store');
});

// Pharmacist Dashboard (Filament)
Route::middleware(['auth', 'pharmacist.profile'])->group(function () {
    // Redirect to Filament pharmacist dashboard
    Route::get('/pharmacist/dashboard', function () {
        return redirect()->route('filament.pharmacist.pages.dashboard');
    })->name('pharmacist.dashboard');
});

Route::middleware(['web', 'auth', 'pharmacist.profile'])  // ← Check if this exists
    ->prefix('pharmacist')
    ->name('filament.pharmacist.')
    ->group(function () {
        // Filament routes
    });

// Admin Panel (Filament)
// No manual routes needed — Filament handles /admin








// ===== PHARMACY STAFF REGISTRATION (NEW) =====
Route::get('/register-pharmacy-staff', [PharmacyStaffRegistrationController::class, 'showRegistrationForm'])
    ->name('pharmacy-staff.register');

Route::post('/register-pharmacy-staff', [PharmacyStaffRegistrationController::class, 'register'])
    ->name('pharmacy-staff.register.submit');

// ===== EXISTING REGISTRATION (Keep as is) =====
Route::get('/register', function () {
    return view('auth.register');
})->name('register');

Route::post('/register', [RegisterController::class, 'register'])
    ->name('register.submit');

// ===== LOGIN & LOGOUT =====
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', function (Request $request) {
    $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    if (auth()->attempt($request->only('email', 'password'), $request->boolean('remember'))) {
        $request->session()->regenerate();
        return redirect()->intended(route('dashboard'));
    }

    return back()->withErrors([
        'email' => 'The provided credentials do not match our records.',
    ])->onlyInput('email');
})->name('login.store');

Route::post('/logout', function (Request $request) {
    auth()->logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/login');
})->name('logout');

// ===== DASHBOARD (Authenticated Users) =====
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
    
    // ===== OTP Generation Routes =====
    Route::get('/otp/generate', [OtpGenerationController::class, 'showGenerationPage'])
        ->name('otp.generate.page');
    
    Route::post('/otp/generate', [OtpGenerationController::class, 'generate'])
        ->name('otp.generate');
    
    Route::post('/otp/resend', [OtpGenerationController::class, 'resend'])
        ->name('otp.resend');
});