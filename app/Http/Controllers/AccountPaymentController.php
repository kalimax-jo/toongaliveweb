<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UserPaymentMethod;
use Illuminate\Support\Facades\Log;

class AccountPaymentController extends Controller
{
    /**
     * Save or update a user's payment method
     */
    public function save(Request $request)
    {
        $user = $request->user();

        Log::info('AccountPaymentController@save called', [
            'user_id' => $user?->id,
            'payload' => $request->except(['_token'])
        ]);

        // Step 1: validate type first
        $base = $request->validate([
            'type' => 'required|in:mobile_money,card,bank',
        ]);

        // Step 2: conditional validation rules
        $rules = [];

        switch ($base['type']) {
            case 'mobile_money':
                $rules = [
                    'provider' => 'required|string|in:mtn,airtel',
                    'account_number' => [
                        'required',
                        'regex:/^(07|2507)\d{7,8}$/'
                    ],
                ];
                break;

            case 'card':
                $rules = [
                    'provider' => 'required|string|in:visa,mastercard',
                    'account_number' => 'required|digits:4',
                ];
                break;

            case 'bank':
                $rules = [
                    'provider' => 'required|string|max:100',
                    'account_number' => 'required|string|min:6|max:30',
                ];
                break;
        }

        // Step 3: validate according to type
        $data = $request->validate($rules);

        // Step 4: process and save
        $digits = preg_replace('/\D+/', '', $data['account_number'] ?? '');
        $last4 = strlen($digits) >= 4 ? substr($digits, -4) : null;

        $toUpdate = [
            'user_id'        => $user->id,
            'type'           => $base['type'],
            'provider'       => $data['provider'] ?? null,
            'account_number' => $data['account_number'] ?? null,
            'last4'          => $last4,
            'is_default'     => true,
        ];

        if ($base['type'] === 'card') {
            $toUpdate['brand'] = $data['provider'] ?? null;
        }

        $method = UserPaymentMethod::updateOrCreate(
            ['user_id' => $user->id, 'type' => $base['type']],
            $toUpdate
        );

        Log::info('AccountPaymentController@save stored', ['method_id' => $method->id]);

        return back()->with('success', 'Payment method saved successfully.');
    }

    /**
     * Set a default payment method
     */
    public function setDefault(Request $request, int $id)
    {
        $user = $request->user();
        $method = UserPaymentMethod::where('user_id', $user->id)->findOrFail($id);

        UserPaymentMethod::where('user_id', $user->id)->update(['is_default' => false]);
        $method->is_default = true;
        $method->save();

        return back()->with('success', 'Default payment method updated.');
    }

    /**
     * Delete a payment method
     */
    public function destroy(Request $request, int $id)
    {
        $user = $request->user();
        $method = UserPaymentMethod::where('user_id', $user->id)->findOrFail($id);
        $method->delete();

        return back()->with('success', 'Payment method removed.');
    }
}
