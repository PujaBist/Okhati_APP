<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Dispatch extends Model
{
    use HasFactory;

    protected $fillable = [
        'dose_id',
        'user_id',
        'quantity',
        'dispatch_datetime',
        'otp',
        'otp_verified_at',
        'dispatched_by',
        'pharmacy_id',
        'status',
        'notes',
    ];

    protected $casts = [
        'dispatch_datetime' => 'datetime',
        'otp_verified_at' => 'datetime',
    ];

    public function dose(): BelongsTo
    {
        return $this->belongsTo(Dose::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function dispatchedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dispatched_by');
    }

    public function pharmacy(): BelongsTo
    {
        return $this->belongsTo(Pharmacy::class);
    }

    public function logs()
    {
        return $this->hasMany(DispatchLog::class);
    }

    /**
     * Generate OTP for dispatch verification
     */
    public function generateOTP(): string
    {
        $otp = str_pad((string) random_int(100000, 999999), 6, '0', STR_PAD_LEFT);
        $this->update(['otp' => $otp]);
        
        // Log OTP generation
        $this->logs()->create([
            'performed_by' => $this->user_id,
            'action' => 'otp_generated',
            'description' => 'OTP generated for dispatch verification',
            'metadata' => [
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ],
        ]);
        
        return $otp;
    }

    /**
     * Verify OTP
     */
    public function verifyOTP(string $otp): bool
    {
        if ($this->otp === $otp) {
            $this->update([
                'otp_verified_at' => now(),
                'status' => 'verified',
            ]);
            
            // Log successful verification
            $this->logs()->create([
                'performed_by' => auth()->id(),
                'action' => 'otp_verified',
                'description' => 'OTP verified successfully',
                'metadata' => [
                    'ip_address' => request()->ip(),
                    'user_agent' => request()->userAgent(),
                ],
            ]);
            
            return true;
        }
        
        // Log failed verification
        $this->logs()->create([
            'performed_by' => auth()->id(),
            'action' => 'otp_failed',
            'description' => 'OTP verification failed',
            'metadata' => [
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'attempted_otp' => $otp,
            ],
        ]);
        
        return false;
    }
}