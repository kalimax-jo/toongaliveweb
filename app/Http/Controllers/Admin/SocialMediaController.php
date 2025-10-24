<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SocialMedia;
use Illuminate\Support\Facades\Validator;

class SocialMediaController extends Controller
{
    public function index()
    {
        $items = SocialMedia::orderBy('name')->get();
        return response()->json(['data' => $items]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:191',
            'key' => 'required|string|max:50|unique:social_media,key',
            'url' => 'nullable|url',
            'is_active' => 'boolean'
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $item = SocialMedia::create([
            'name' => $request->input('name'),
            'key' => $request->input('key'),
            'url' => $request->input('url'),
            'is_active' => $request->boolean('is_active', true)
        ]);

        return response()->json(['success' => true, 'data' => $item], 201);
    }

    public function update(Request $request, $id)
    {
        $item = SocialMedia::find($id);
        if (!$item) return response()->json(['success' => false, 'message' => 'Not found'], 404);

        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|required|string|max:191',
            'url' => 'nullable|url',
            'is_active' => 'boolean'
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $item->fill($request->only(['name','url']));
        if ($request->has('is_active')) $item->is_active = $request->boolean('is_active');
        $item->save();

        return response()->json(['success' => true, 'data' => $item]);
    }

    public function destroy($id)
    {
        $item = SocialMedia::find($id);
        if (!$item) return response()->json(['success' => false, 'message' => 'Not found'], 404);
        $item->delete();
        return response()->json(['success' => true]);
    }
}
