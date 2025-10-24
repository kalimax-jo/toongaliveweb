<?php

namespace App\Http\Controllers;

use App\Models\ContractSetting;
use App\Models\ContractArticle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ContractSettingsController extends Controller
{
    public function index()
    {
        // If the user is not authenticated and the request expects JSON (API), return 401 JSON
        if (!auth()->check() && request()->expectsJson()) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        $settings = ContractSetting::getAllWithDescriptions();
        $articles = ContractArticle::getAllArticles();

        return response()->json([
            'settings' => $settings,
            'articles' => $articles
        ]);
    }

    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'settings' => 'required|array',
            'settings.*.key' => 'required|string',
            'settings.*.value' => 'required|string',
            'settings.*.description' => 'nullable|string',
            'articles' => 'sometimes|array',
            'articles.*.title' => 'required|string',
            'articles.*.content' => 'required|string',
            'articles.*.type' => 'required|string',
            'articles.*.active' => 'required|boolean',
            'articles.*.order' => 'required|integer'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Update settings
            foreach ($request->settings as $setting) {
                ContractSetting::setValue(
                    $setting['key'], 
                    $setting['value'], 
                    $setting['description'] ?? null
                );
            }

            // Update articles if provided
            if ($request->has('articles')) {
                ContractArticle::updateAllArticles($request->articles);
            }

            return response()->json([
                'message' => 'Contract settings updated successfully',
                'settings' => ContractSetting::getAllWithDescriptions(),
                'articles' => ContractArticle::getAllArticles()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to update contract settings: ' . $e->getMessage(),
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
