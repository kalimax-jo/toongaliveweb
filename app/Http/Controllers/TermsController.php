<?php

namespace App\Http\Controllers;

use App\Models\TermsSetting;
use Illuminate\Http\Request;

class TermsController extends Controller
{
    /**
     * Get all terms settings
     */
    public function index()
    {
        $settings = TermsSetting::getAllSettings();
        
        return response()->json($settings);
    }

    /**
     * Update terms settings
     */
    public function update(Request $request)
    {
        $request->validate([
            'terms_title' => 'nullable|string|max:255',
            'terms_content' => 'nullable|string',
            'acceptance_text' => 'nullable|string|max:500',
            'terms_version' => 'nullable|string|max:20',
            'effective_date' => 'nullable|date',
        ]);

        try {
            TermsSetting::updateSettings($request->all());

            return response()->json([
                'success' => true,
                'message' => 'Terms updated successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update terms: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Show terms management page
     */
    public function show()
    {
        $siteSettings = \App\Models\Setting::getPublicSettings();
        return view('admin.terms', compact('siteSettings'));
    }
}
