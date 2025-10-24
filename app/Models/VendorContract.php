<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class VendorContract extends Model
{
    protected $fillable = [
        'vendor_id',
        'contract_token',
        'status',
        'contract_template',
        'generated_pdf_path',
        'signed_pdf_path',
        'terms_accepted_at',
        'contract_viewed_at',
        'contract_signed_at',
        'contract_uploaded_at',
        'submitted_for_review_at',
        'contract_approved_at',
        'approved_by',
        'rejection_reason',
        'contract_data',
        'expires_at',
    ];

    protected $casts = [
        'contract_data' => 'array',
        'terms_accepted_at' => 'datetime',
        'contract_viewed_at' => 'datetime',
        'contract_signed_at' => 'datetime',
        'contract_uploaded_at' => 'datetime',
        'submitted_for_review_at' => 'datetime',
        'contract_approved_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

    // Relationships
    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    // Helper methods
    public function generateToken(): string
    {
        $this->contract_token = Str::random(64);
        $this->save();
        return $this->contract_token;
    }

    public function isExpired(): bool
    {
        return $this->expires_at && $this->expires_at->isPast();
    }

    public function markAsViewed(): void
    {
        if (!$this->contract_viewed_at) {
            $this->update([
                'status' => 'viewed',
                'contract_viewed_at' => now(),
            ]);
        }
    }

    public function markTermsAccepted(): void
    {
        $this->update([
            'status' => 'terms_accepted',
            'terms_accepted_at' => now(),
        ]);
    }

    public function markAsSigned(): void
    {
        $this->update([
            'status' => 'signed',
            'contract_signed_at' => now(),
        ]);
    }

    public function markAsUploaded(): void
    {
        $this->update([
            'status' => 'uploaded',
            'contract_uploaded_at' => now(),
        ]);
    }

    public function approve($adminUserId = null)
    {
        $this->update([
            'status' => 'approved',
            'approved_by' => $adminUserId ?? auth()->id(),
            'contract_approved_at' => now()
        ]);
    }

    public function reject($reason = null, $adminUserId = null)
    {
        $this->update([
            'status' => 'rejected',
            'rejection_reason' => $reason,
            'approved_by' => $adminUserId ?? auth()->id(),
            'contract_approved_at' => now()
        ]);
    }

    public function getContractUrl()
    {
        return url("/contract/{$this->contract_token}");
    }
}
