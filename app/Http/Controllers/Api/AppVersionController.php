<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AppVersion;
use Illuminate\Http\Request;

class AppVersionController extends Controller
{
    public function checkVersion(Request $request)
    {
        $validated = $request->validate([
            'platform' => 'required|string|in:android,ios',
            'version' => ['required', 'string', 'regex:/^\d+\.\d+\.\d+$/'],
        ]);

        $config = AppVersion::where('platform', $validated['platform'])->first();

        if (!$config) {
            return response()->json(['status' => 'allowed']);
        }

        $clientVersion = $validated['version'];

        if (version_compare($clientVersion, $config->min_supported_version, '<')) {
            return response()->json([
                'status' => 'force_update',
                'store_url' => $config->store_url,
                'message' => $config->update_message,
                'min_supported_version' => $config->min_supported_version,
                'latest_version' => $config->latest_version,
            ]);
        }

        if (version_compare($clientVersion, $config->latest_version, '<')) {
            return response()->json([
                'status' => 'optional_update',
                'store_url' => $config->store_url,
                'message' => 'A newer version is available',
                'latest_version' => $config->latest_version,
            ]);
        }

        return response()->json(['status' => 'allowed']);
    }
}
