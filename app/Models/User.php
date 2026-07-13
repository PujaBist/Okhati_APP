<?php

namespace App\Models;
use App\Enums\AccountStatus;
use App\Models\Concerns\HasAccountStatus;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\HasDatabaseNotifications;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

// Required for Filament Email MFA
use Filament\Auth\MultiFactor\Email\Contracts\HasEmailAuthentication;
use Filament\Auth\MultiFactor\Email\Concerns\InteractsWithEmailAuthentication;

class User extends Authenticatable implements FilamentUser, HasEmailAuthentication, MustVerifyEmail
{
    use HasFactory, Notifiable, HasRoles, HasApiTokens, InteractsWithEmailAuthentication, HasAccountStatus, HasDatabaseNotifications;

    protected $fillable = [
        'username',
        'name',
        'email',
        'password',
        'status',
        'banned_until',
        'phone',
        'otp',
        'otp_expires_at',
        'pharmacy_id',
        'token',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'status' => \App\Enums\AccountStatus::class,
        'banned_until' => 'datetime',
        'otp_expires_at' => 'datetime',
    ];
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'status' => AccountStatus::class,
            'banned_until' => 'datetime',
            'otp_expires_at' => 'datetime',
        ];
    }


    // People THIS user manages (their dependents).
    public function dependents(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'user_dependents',   // join table
            'guardian_id',       // this user's column in the join table
            'dependent_id'       // the related user's column
        )->withPivot('relationship')->withTimestamps();
    }

    // People who manage THIS user (their guardians) — the reverse direction.
    public function guardians(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'user_dependents',
            'dependent_id',      // flipped: this user is the dependent here
            'guardian_id'
        )->withPivot('relationship')->withTimestamps();
    }
    public function pharmacyUserLinks(): HasMany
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
        return optional($this->pharmacy)->verification_status === 'pending';
    }

    public function hasCompletedPharmacyProfile(): bool
    {
        return $this->pharmacy !== null;
    }
    public function profile()
    {
        return $this->hasOne(UserProfile::class);
    }
    public function isAdmin(): bool
    {
        return $this->hasRole('admin');
    }

    public function isUser(): bool
    {
        return $this->hasRole('user');
    }

    public function requiresTwoFactorAuthentication(): bool
    {
        return $this->isAdmin();
    }

    public function canAccessPanel(Panel $panel): bool
    {
        // Deactivated or banned users can't reach any panel.
        if (!$this->isActive()) {
            return false;
        }

        return match ($panel->getId()) {
            'admin' => $this->isAdmin(),
            'pharmacist' => $this->isPharmacist(),
            'user' => $this->isUser(),
            default => false,
        };
    }

    public function userMedicines(): \Illuminate\Database\Eloquent\Relations\HasMany
{
    return $this->hasMany(\App\Models\UserMedicine::class);
}

public function patientInventories(): \Illuminate\Database\Eloquent\Relations\HasMany
{
    return $this->hasMany(\App\Models\PatientInventory::class, 'user_id');
}
}