<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UserAddress;
use Illuminate\Support\Facades\Redirect;

class UserAddressController extends Controller
{
    public function store(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'label' => 'nullable|string|max:100',
            'address_line1' => 'required|string|max:255',
            'address_line2' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:40',
            'country' => 'nullable|string|max:100',
            'phone' => 'nullable|string|max:40',
            'is_default' => 'nullable|boolean',
        ]);

        $data['user_id'] = $user->id;
        $data['is_default'] = $request->has('is_default') && $request->input('is_default');

        // If setting default, clear others
        if ($data['is_default']) {
            UserAddress::where('user_id', $user->id)->update(['is_default' => false]);
        }

        UserAddress::create($data);

        return Redirect::to('/account?tab=address')->with('success', 'Address added');
    }

    public function update(Request $request, $id)
    {
        $user = $request->user();
        $addr = UserAddress::where('user_id', $user->id)->findOrFail($id);

        $data = $request->validate([
            'label' => 'nullable|string|max:100',
            'address_line1' => 'required|string|max:255',
            'address_line2' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:40',
            'country' => 'nullable|string|max:100',
            'phone' => 'nullable|string|max:40',
            'is_default' => 'nullable|boolean',
        ]);

        $data['is_default'] = $request->has('is_default') && $request->input('is_default');

        if ($data['is_default']) {
            UserAddress::where('user_id', $user->id)->update(['is_default' => false]);
        }

        $addr->update($data);

        return Redirect::to('/account?tab=address')->with('success', 'Address updated');
    }

    public function destroy(Request $request, $id)
    {
        $user = $request->user();
        $addr = UserAddress::where('user_id', $user->id)->findOrFail($id);
        $addr->delete();
        return Redirect::to('/account?tab=address')->with('success', 'Address removed');
    }

    public function setDefault(Request $request, $id)
    {
        $user = $request->user();
        $addr = UserAddress::where('user_id', $user->id)->findOrFail($id);
        UserAddress::where('user_id', $user->id)->update(['is_default' => false]);
        $addr->update(['is_default' => true]);
        return Redirect::to('/account?tab=address')->with('success', 'Default address set');
    }
}
