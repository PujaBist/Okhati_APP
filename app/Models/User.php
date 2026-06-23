<?php

namespace App\Models;

use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

// Required for Filament Email MFA
use Filament\Auth\MultiFactor\Email\Contracts\HasEmailAuthentication;
use Filament\Auth\MultiFactor\Email\Concerns\InteractsWithEmailAuthentication;
class User extends Authenticatable implements FilamentUser, HasEmailAuthentication, MustVerifyEmail
{
    use HasFactory, Notifiable, HasRoles, HasApiTokens, InteractsWithEmailAuthentication;

    protected $fillable = [
        'username',
        'name',
        'email',
        'password',
            'status',
    'banned_until',
    
        'phone',
        'otp',                    // Add this (your existing OTP column)
        'otp_expires_at',         // Add this (your existing column)
        'pharmacy_id',            // Add this (new column)
        'token'
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'otp_expires_at' => 'datetime',
        
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
                'banned_until' => 'datetime',
        ];
    }


   // app/Models/User.php
// Add these methods:
public function pharmacyUserLinks(): \Illuminate\Database\Eloquent\Relations\HasMany
{
    return $this->hasMany(\App\Models\PharmacyUserLink::class, 'user_id');
}
public function pharmacy(): HasOne
{
    return $this->hasOne(Pharmacy::class);
}

public function doses(): HasMany
{
    return $this->hasMany(Dose::class);
}


/* public function dispatchedOrders(): HasMany
{
    return $this->hasMany(Dispatch::class, 'dispatched_by');
}
 */
public function isPharmacist(): bool
{
    return $this->hasRole('pharmacist');
}





public function isVerifiedPharmacy(): bool
{
    return $this->pharmacy?->verification_status === 'verified';
}

public function isPharmacyPending(): bool
{
return optional($this->pharmacy)->verification_status === 'pending';}

public function hasCompletedPharmacyProfile(): bool
{
    return $this->pharmacy !== null;
}

    // Helper method: Check if user is admin
    public function isAdmin(): bool
    {
        return $this->hasRole('admin');
    }

  
  
    // MFA required only for admin
    public function requiresTwoFactorAuthentication(): bool
    {
        return $this->isAdmin();
    }
    public function isUser(): bool
{
    return $this->hasRole('user'); // because your role is currently named "user"
}

    // Panel access based on role
    public function canAccessPanel(Panel $panel): bool
    {
        return match ($panel->getId()) {
            'admin' => $this->isAdmin(),
            'pharmacist' => $this->isPharmacist(),
            'user'=>$this->isuser(),
            default => false,
        };
    }
       public function isBanned(): bool
    {
        return $this->status === 'banned';
    }

    public function isCurrentlyBanned(): bool
    {
        return $this->status === 'banned'
            && $this->banned_until
            && now()->lt($this->banned_until);
    }
}