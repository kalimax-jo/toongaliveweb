<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\SendPushNotificationJob;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PushNotificationController extends Controller
{
    public function send(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:180',
            'body' => 'required|string|max:1000',
            'platform' => ['nullable', Rule::in(['android', 'ios'])],
            'min_version' => 'nullable|string',
            'user_ids' => 'nullable|array',
            'user_ids.*' => 'integer|exists:users,id',
            'data' => 'nullable|array',
            'role' => ['nullable', Rule::in(['admin','sales','accountant','ads_manager','system','partner','vendor','client','driver'])],
            'image_url' => 'nullable|string|max:2048',
        ]);

        SendPushNotificationJob::dispatch(
            $validated['title'],
            $validated['body'],
            $validated['platform'] ?? null,
            $validated['min_version'] ?? null,
            $validated['user_ids'] ?? null,
            $validated['data'] ?? [],
            $validated['role'] ?? null,
            $validated['image_url'] ?? null
        );

        return response()->json(['status' => 'queued']);
    }
}
