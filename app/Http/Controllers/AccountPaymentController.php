<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UserPaymentMethod;

class AccountPaymentController extends Controller
{
    public function save(Request $request)
    {
        $user = $request->user();
        \Log::info('AccountPaymentController@save called', ['user_id' => $user?->id, 'payload' => $request->except(['_token'])]);

        $data = $request->validate([
            'type' => 'required|in:mobile_money,card,bank',
            'provider' => 'nullable|string|max:50',
            'account_name' => 'nullable|string|max:120',
            'account_number' => 'nullable|string|max:60',
        ]);

        // Basic rule: require account_number for mobile money
        if ($data['type'] === 'mobile_money') {
            $request->validate(['account_number' => 'required|string|min:8']);
        }

        $last4 = null;
        if (!empty($data['account_number'])) {
            $digits = preg_replace('/\D+/', '', $data['account_number']);
            if (strlen($digits) >= 4) {
                $last4 = substr($digits, -4);
            }
        }

        $toUpdate = [
            'provider' => $data['provider'] ?? null,
            'account_name' => $data['account_name'] ?? null,
            'account_number' => $data['account_number'] ?? null,
            'last4' => $last4,
            'is_default' => true,
        ];
        // For cards, store brand into brand column too
        if ($data['type'] === 'card') {
            $toUpdate['brand'] = $data['provider'] ?? null;
        }

        $method = UserPaymentMethod::updateOrCreate(
            ['user_id' => $user->id, 'type' => $data['type']],
            $toUpdate
        );
        \Log::info('AccountPaymentController@save stored', ['id' => $method->id]);
        return back()->with('success', 'Payment method saved.');
    }

    public function setDefault(Request $request, int $id)
    {
        $user = $request->user();
        $method = UserPaymentMethod::where('user_id', $user->id)->where('id', $id)->firstOrFail();
        // Clear previous defaults and set this one
        UserPaymentMethod::where('user_id', $user->id)->update(['is_default' => false]);
        $method->is_default = true;
        $method->save();
        return back()->with('success', 'Default payment method updated.');
    }

    public function destroy(Request $request, int $id)
    {
        $user = $request->user();
        $method = UserPaymentMethod::where('user_id', $user->id)->where('id', $id)->firstOrFail();
        $method->delete();
        return back()->with('success', 'Payment method removed.');
    }
}
