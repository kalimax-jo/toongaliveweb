<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Mail;
use App\Mail\PasswordResetMail;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasApiTokens;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_active',
        'last_login_at',
        'google_id',
        'avatar',
        'phone',
        'bio',
        'email_verified_at',
        'provider',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'last_login_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Check if user has admin role
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Check if user has sales role
     */
    public function isSales(): bool
    {
        return $this->role === 'sales';
    }

    /**
     * Check if user can manage vendors (admin or sales)
     */
    public function canManageVendors(): bool
    {
        return in_array($this->role, ['admin', 'sales']);
    }

    /**
     * Check if user can approve contracts (admin only)
     */
    public function canApproveContracts(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Get user's miles record
     */
    public function userMiles()
    {
        return $this->hasOne(UserMiles::class);
    }

    /**
     * Get user's miles transactions
     */
    public function milesTransactions()
    {
        return $this->hasMany(MilesTransaction::class);
    }

    /**
     * Send the password reset notification with branded email.
     */
    public function sendPasswordResetNotification($token): void
    {
        // Build the reset URL the same as our route expects
        $resetUrl = url(route('password.reset', [
            'token' => $token,
            'email' => $this->getEmailForPasswordReset(),
        ], false));

        Mail::to($this->getEmailForPasswordReset())
            ->send(new PasswordResetMail($resetUrl));
    }
}
