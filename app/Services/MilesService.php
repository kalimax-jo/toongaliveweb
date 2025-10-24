<?php

namespace App\Services;

use App\Models\UserMiles;
use App\Models\MilesTransaction;
use App\Models\Setting;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class MilesService
{
    /**
     * Add miles to user account with expiration tracking
     */
    public function addMiles(int $userId, float $amount, string $description = null, string $referenceType = 'manual', int $referenceId = null): bool
    {
        try {
            DB::transaction(function () use ($userId, $amount, $description, $referenceType, $referenceId) {
                // Generate unique batch ID for this mile earning
                $batchId = 'batch_' . date('Ymd') . '_' . Str::random(8);
                
                // Calculate expiration date
                $expiryDays = (int) Setting::get('reward_expiry_days', 365);
                $expiresAt = now()->addDays($expiryDays);
                
                // Update user miles summary
                $userMiles = UserMiles::firstOrCreate(
                    ['user_id' => $userId],
                    ['total_miles' => 0, 'available_miles' => 0, 'used_miles' => 0, 'expired_miles' => 0]
                );
                
                $userMiles->total_miles += $amount;
                $userMiles->available_miles += $amount;
                $userMiles->save();
                
                // Create transaction record with batch tracking
                MilesTransaction::create([
                    'user_id' => $userId,
                    'batch_id' => $batchId,
                    'type' => 'earned',
                    'amount' => $amount,
                    'remaining_amount' => $amount, // Initially, all miles are available
                    'balance_after' => $userMiles->available_miles,
                    'reference_type' => $referenceType,
                    'reference_id' => $referenceId,
                    'description' => $description ?? 'Miles earned',
                    'expires_at' => $expiresAt,
                    'is_expired' => false
                ]);
            });
            
            return true;
        } catch (\Exception $e) {
            \Log::error('Failed to add miles: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Redeem miles using FIFO (First-In-First-Out) logic
     * Uses oldest miles first to prevent unnecessary expiration
     */
    public function redeemMiles(int $userId, float $amount, string $description = null, string $referenceType = 'manual', int $referenceId = null): bool
    {
        try {
            return DB::transaction(function () use ($userId, $amount, $description, $referenceType, $referenceId) {
                $userMiles = UserMiles::where('user_id', $userId)->first();
                
                if (!$userMiles || $userMiles->available_miles < $amount) {
                    throw new \Exception('Insufficient miles balance');
                }
                
                $remainingToRedeem = $amount;
                $redemptionBatchId = 'redeem_' . date('Ymd') . '_' . Str::random(8);
                
                // Get available mile batches ordered by expiration date (FIFO)
                $availableBatches = MilesTransaction::where('user_id', $userId)
                    ->where('type', 'earned')
                    ->where('remaining_amount', '>', 0)
                    ->where('is_expired', false)
                    ->orderBy('expires_at', 'asc') // Oldest expiration first
                    ->orderBy('created_at', 'asc') // Then by creation date
                    ->get();
                
                foreach ($availableBatches as $batch) {
                    if ($remainingToRedeem <= 0) break;
                    
                    $toDeductFromBatch = min($remainingToRedeem, $batch->remaining_amount);
                    
                    // Update the batch's remaining amount
                    $batch->remaining_amount -= $toDeductFromBatch;
                    $batch->save();
                    
                    // Create redemption transaction record
                    MilesTransaction::create([
                        'user_id' => $userId,
                        'batch_id' => $redemptionBatchId,
                        'type' => 'redeemed',
                        'amount' => -$toDeductFromBatch,
                        'remaining_amount' => 0, // Redemptions don't have remaining amounts
                        'balance_after' => $userMiles->available_miles - ($amount - $remainingToRedeem + $toDeductFromBatch),
                        'reference_type' => $referenceType,
                        'reference_id' => $referenceId,
                        'description' => $description ?? 'Miles redeemed',
                        'expires_at' => null,
                        'is_expired' => false
                    ]);
                    
                    $remainingToRedeem -= $toDeductFromBatch;
                }
                
                if ($remainingToRedeem > 0) {
                    throw new \Exception('Unable to complete redemption - insufficient available miles');
                }
                
                // Update user miles summary
                $userMiles->available_miles -= $amount;
                $userMiles->used_miles += $amount;
                $userMiles->save();
                
                return true;
            });
        } catch (\Exception $e) {
            \Log::error('Failed to redeem miles: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Expire miles that have reached their expiration date
     */
    public function expireMiles(int $userId = null): array
    {
        $query = MilesTransaction::where('type', 'earned')
            ->where('remaining_amount', '>', 0)
            ->where('is_expired', false)
            ->where('expires_at', '<=', now());
            
        if ($userId) {
            $query->where('user_id', $userId);
        }
        
        $expiredBatches = $query->get();
        $expiredCount = 0;
        $totalExpiredMiles = 0;
        
        foreach ($expiredBatches as $batch) {
            DB::transaction(function () use ($batch, &$expiredCount, &$totalExpiredMiles) {
                $expiredAmount = $batch->remaining_amount;
                
                // Mark batch as expired
                $batch->is_expired = true;
                $batch->remaining_amount = 0;
                $batch->save();
                
                // Create expiration transaction
                MilesTransaction::create([
                    'user_id' => $batch->user_id,
                    'batch_id' => 'expire_' . date('Ymd') . '_' . Str::random(8),
                    'type' => 'expired',
                    'amount' => -$expiredAmount,
                    'remaining_amount' => 0,
                    'balance_after' => 0, // Will be updated below
                    'reference_type' => 'expiration',
                    'reference_id' => $batch->id,
                    'description' => 'Miles expired on ' . now()->format('Y-m-d'),
                    'expires_at' => null,
                    'is_expired' => false
                ]);
                
                // Update user miles summary
                $userMiles = UserMiles::where('user_id', $batch->user_id)->first();
                if ($userMiles) {
                    $userMiles->available_miles -= $expiredAmount;
                    $userMiles->expired_miles += $expiredAmount;
                    $userMiles->save();
                    
                    // Update balance_after in expiration transaction
                    $expirationTransaction = MilesTransaction::where('user_id', $batch->user_id)
                        ->where('type', 'expired')
                        ->where('reference_id', $batch->id)
                        ->latest()
                        ->first();
                    if ($expirationTransaction) {
                        $expirationTransaction->balance_after = $userMiles->available_miles;
                        $expirationTransaction->save();
                    }
                }
                
                $expiredCount++;
                $totalExpiredMiles += $expiredAmount;
            });
        }
        
        return [
            'expired_batches' => $expiredCount,
            'total_expired_miles' => $totalExpiredMiles,
            'users_affected' => $expiredBatches->pluck('user_id')->unique()->count()
        ];
    }
    
    /**
     * Get user's mile batches with expiration info
     */
    public function getUserMileBatches(int $userId): array
    {
        $batches = MilesTransaction::where('user_id', $userId)
            ->where('type', 'earned')
            ->where('remaining_amount', '>', 0)
            ->where('is_expired', false)
            ->orderBy('expires_at', 'asc')
            ->get()
            ->map(function ($batch) {
                return [
                    'id' => $batch->id,
                    'batch_id' => $batch->batch_id,
                    'amount' => $batch->amount,
                    'remaining_amount' => $batch->remaining_amount,
                    'used_amount' => $batch->amount - $batch->remaining_amount,
                    'earned_date' => $batch->created_at->format('Y-m-d'),
                    'expires_at' => $batch->expires_at->format('Y-m-d'),
                    'days_until_expiry' => now()->diffInDays($batch->expires_at, false),
                    'is_expiring_soon' => $batch->expires_at <= now()->addDays(30),
                    'description' => $batch->description
                ];
            });
            
        return $batches->toArray();
    }
    
    /**
     * Get miles expiration summary for a user
     */
    public function getMilesExpirationSummary(int $userId): array
    {
        $thirtyDays = MilesTransaction::where('user_id', $userId)
            ->where('type', 'earned')
            ->where('remaining_amount', '>', 0)
            ->where('is_expired', false)
            ->where('expires_at', '<=', now()->addDays(30))
            ->sum('remaining_amount');
            
        $sixtyDays = MilesTransaction::where('user_id', $userId)
            ->where('type', 'earned')
            ->where('remaining_amount', '>', 0)
            ->where('is_expired', false)
            ->where('expires_at', '<=', now()->addDays(60))
            ->sum('remaining_amount');
            
        $ninetyDays = MilesTransaction::where('user_id', $userId)
            ->where('type', 'earned')
            ->where('remaining_amount', '>', 0)
            ->where('is_expired', false)
            ->where('expires_at', '<=', now()->addDays(90))
            ->sum('remaining_amount');
        
        return [
            'expiring_in_30_days' => $thirtyDays,
            'expiring_in_60_days' => $sixtyDays,
            'expiring_in_90_days' => $ninetyDays,
        ];
    }
}