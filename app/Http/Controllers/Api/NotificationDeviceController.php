<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\NotificationDevice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class NotificationDeviceController extends Controller
{
    public function store(Request $request)
    {
        Log::info('NotificationDeviceController::store request', [
            'authorization' => $request->header('Authorization'),
            'payload' => $request->only(['token', 'platform', 'app_version']),
        ]);

        $user = $request->user('sanctum') ?? $request->user() ?? auth()->user();
        if (!$user) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }

        $data = $request->validate([
            'token' => 'required|string',
            'platform' => 'nullable|string|max:50',
            'app_version' => 'nullable|string|max:50',
        ]);

        // Upsert by token to avoid duplicates
        $device = NotificationDevice::updateOrCreate(
            ['token' => $data['token']],
            [
                'user_id' => $user->id,
                'platform' => $data['platform'] ?? null,
                'app_version' => $data['app_version'] ?? null,
                'last_seen_at' => now(),
            ]
        );

        return response()->json([
            'success' => true,
            'device_id' => $device->id,
        ]);
    }

    public function storeGuest(Request $request)
    {
        Log::info('NotificationDeviceController::storeGuest request', [
            'payload' => $request->only(['token', 'platform', 'app_version', 'user_id']),
        ]);

        $data = $request->validate([
            'token' => 'required|string',
            'platform' => 'nullable|string|max:50',
            'app_version' => 'nullable|string|max:50',
            'user_id' => 'nullable|exists:users,id',
        ]);

        $device = NotificationDevice::updateOrCreate(
            ['token' => $data['token']],
            [
                'user_id' => $data['user_id'] ?? null,
                'platform' => $data['platform'] ?? null,
                'app_version' => $data['app_version'] ?? null,
                'last_seen_at' => now(),
            ]
        );

        return response()->json([
            'success' => true,
            'device_id' => $device->id,
            'user_id' => $device->user_id,
        ]);
    }
}
