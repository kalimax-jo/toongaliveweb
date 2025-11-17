<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Vendor;
use App\Models\VendorFollow;
use Illuminate\Http\Request;

class VendorFollowController extends Controller
{
    public function follow(Request $request, int $vendorId)
    {
        $user = $this->resolveAuthenticatedUser($request);
        if (!$user) {
            return response()->json([
                'message' => 'Authentication required to follow vendors.',
            ], 401);
        }

        $vendorAccount = $this->findVendorAccount($vendorId);
        if (!$vendorAccount) {
            return response()->json([
                'message' => 'Vendor not found.',
            ], 404);
        }

        if ($vendorAccount->id === $user->id) {
            return response()->json([
                'message' => 'You cannot follow your own store.',
            ], 422);
        }

        VendorFollow::firstOrCreate([
            'user_id' => $user->id,
            'vendor_id' => $vendorAccount->id,
        ]);

        $followersCount = $this->followersCount($vendorAccount->id);

        return response()->json($this->formatPayload(
            $vendorAccount,
            true,
            $followersCount
        ));
    }

    public function unfollow(Request $request, int $vendorId)
    {
        $user = $this->resolveAuthenticatedUser($request);
        if (!$user) {
            return response()->json([
                'message' => 'Authentication required to unfollow vendors.',
            ], 401);
        }

        $vendorAccount = $this->findVendorAccount($vendorId);
        if (!$vendorAccount) {
            return response()->json([
                'message' => 'Vendor not found.',
            ], 404);
        }

        VendorFollow::where('user_id', $user->id)
            ->where('vendor_id', $vendorAccount->id)
            ->delete();

        $followersCount = $this->followersCount($vendorAccount->id);

        return response()->json($this->formatPayload(
            $vendorAccount,
            false,
            $followersCount
        ));
    }

    public function status(Request $request, int $vendorId)
    {
        $user = $this->resolveAuthenticatedUser($request);
        $vendorAccount = $this->findVendorAccount($vendorId);
        if (!$vendorAccount) {
            return response()->json([
                'message' => 'Vendor not found.',
            ], 404);
        }

        $isFollowing = $user
            ? VendorFollow::where('user_id', $user->id)
                ->where('vendor_id', $vendorAccount->id)
                ->exists()
            : false;

        $followersCount = $this->followersCount($vendorAccount->id);

        return response()->json($this->formatPayload(
            $vendorAccount,
            $isFollowing,
            $followersCount
        ));
    }

    private function resolveAuthenticatedUser(Request $request): ?User
    {
        return $request->user('sanctum') ?? $request->user() ?? auth()->user();
    }

    private function findVendorAccount(int $vendorId): ?User
    {
        return User::where('id', $vendorId)
            ->where('role', 'vendor')
            ->first();
    }

    private function followersCount(int $vendorUserId): int
    {
        return VendorFollow::where('vendor_id', $vendorUserId)->count();
    }

    private function formatPayload(User $vendorAccount, bool $isFollowing, int $followersCount): array
    {
        $vendorProfile = Vendor::where('user_id', $vendorAccount->id)->first();

        return [
            'success' => true,
            'vendor_id' => $vendorAccount->id,
            'is_following' => $isFollowing,
            'followers_count' => $followersCount,
            'vendor' => [
                'profile_id' => $vendorProfile?->id,
                'business_name' => $vendorProfile->business_name ?? $vendorAccount->name,
                'logo_url' => $vendorProfile?->logo_url,
            ],
        ];
    }
}

