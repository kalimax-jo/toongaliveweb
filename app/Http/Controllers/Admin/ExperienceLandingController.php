<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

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

    public function update(Request $request)
    {
        $validated = $request->validate([
            'cards' => ['required', 'array', 'min:1'],
            'cards.*.title' => ['required', 'string', 'max:120'],
            'cards.*.badge' => ['nullable', 'string', 'max:40'],
            'cards.*.items' => ['required', 'array', 'min:1'],
            'cards.*.items.*.image' => ['required', 'string', 'max:500'],
            'cards.*.items.*.caption' => ['required', 'string', 'max:140'],
        ]);

        Setting::set('experience_landing_cards', $validated['cards'], 'json');

        return response()->json(['status' => 'ok']);
    }
}
