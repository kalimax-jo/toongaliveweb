<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Setting;

class ExperienceLandingController extends Controller
{
    public function show()
    {
        $cards = Setting::get('experience_landing_cards', []);

        if (!is_array($cards)) {
            $cards = [];
        }

        return response()->json(['cards' => $cards]);
    }
}
