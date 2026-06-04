<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pharmacist extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        // Section 1: Pharmacy Information
        'pharmacy_name',
        'address',
        'phone',
        'email',
        'pan_vat_number',
        'dda_license_number',
        // Section 2: Owner Information
        'owner_name',
        'citizenship_number',
        // Section 3: Pharmacist Information
        'pharmacist_name',
        'pharmacy_council_number',
        'qualification',
        // Section 4: Document Uploads
        'dda_license_file',
        'pharmacist_certificate',
        'company_registration_file',
        // Verification
        'status',
        'is_verified',
        'verification_notes',
        'approved_at',
        'rejected_reason',
    ];

    protected $casts = [
        'is_verified' => 'boolean',
        'approved_at' => 'datetime',
    ];

    // Relationship: Pharmacist belongs to User
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Helper method: Check if verified
    public function isVerified(): bool
    {
        return $this->is_verified === true || $this->status === 'approved';
    }

    // NEW: Check if pending approval
    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    // NEW: Check if rejected
    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }

    // NEW: Mark as approved
    public function approve(): void
    {
        $this->update([
            'status' => 'approved',
            'is_verified' => true,
            'approved_at' => now(),
            'rejected_reason' => null,
            'verification_notes' => null,
        ]);
    }

    // NEW: Mark as rejected
    public function reject(string $reason): void
    {
        $this->update([
            'status' => 'rejected',
            'is_verified' => false,
            'rejected_reason' => $reason,
        ]);
    }

    // NEW: Add verification notes (without changing status)
    public function addNotes(string $notes): void
    {
        $currentNotes = $this->verification_notes 
            ? $this->verification_notes . "\n\n[" . now()->format('Y-m-d H:i') . "] " . $notes
            : "[" . now()->format('Y-m-d H:i') . "] " . $notes;
        
        $this->update([
            'verification_notes' => $currentNotes,
        ]);
    }
}