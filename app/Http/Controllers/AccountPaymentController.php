<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UserPaymentMethod;
use App\Models\UserMomoAccount;
use App\Models\UserCard;
use Illuminate\Support\Facades\Log;
use App\Support\Msisdn;
class AccountPaymentController extends Controller
{
    /**
     * Return JSON list of payment methods for current user
     */
    public function index(Request $request)
    {
        $user = $request->user();
        // Return grouped payment methods (mobile money and card) for the current user
        $momo = UserMomoAccount::where('user_id', $user->id)->orderByDesc('is_default')->get();
        $cards = UserCard::where('user_id', $user->id)->orderByDesc('is_default')->get();

        return response()->json([
            'mobile_money' => $momo,
            'card' => $cards,
        ]);
    }

    /**
     * Save a new payment method or update existing one
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function save(Request $request)
    {
        $user = $request->user();

        Log::info('AccountPaymentController@save called', [
            'user_id' => $user?->id,
            'payload' => $request->except(['_token'])
        ]);

        // Step 1: validate type and optional account name
        $base = $request->validate([
            'type' => 'required|in:mobile_money,card',
            'account_name' => 'sometimes|string|max:255',
            'name' => 'sometimes|string|max:255',
            'is_default' => 'sometimes|boolean',
        ]);

        // Step 2: conditional validation rules
        $rules = [];

        if ($base['type'] === 'mobile_money') {
            $rules = [
                'provider' => 'sometimes|string|max:100',
                'account_number' => [
                    'required_without:phone',
                    'nullable',
                    'regex:/^(?:\+?2507\d{8}|07\d{8}|7\d{8})$/'
                ],
                'phone' => 'sometimes|required_without:account_number|nullable|regex:/^(?:\+?2507\d{8}|07\d{8}|7\d{8})$/',
            ];
        } else { // card
            $rules = [
                'provider' => 'sometimes|string|max:100',
                'account_number' => 'sometimes|digits:4',
                'token' => 'sometimes|string',
                'masked' => 'sometimes|string',
                'expiry_month' => 'sometimes|digits_between:1,2',
                'expiry_year' => 'sometimes|digits:4',
            ];
        }

        // Step 3: validate according to rules
        $data = $request->validate($rules);

        // Step 4: process and save into the specific table for the type
        $accountName = $request->input('account_name', $request->input('name'));
        $isDefault = (bool) $request->input('is_default', false);
        $cashbackDefault = (bool) $request->input('cashback_default', false);

        if ($base['type'] === 'mobile_money') {
            // accept account_number or phone field from the request
            $phone = $data['account_number'] ?? $request->input('phone') ?? null;
            $phone = Msisdn::normalizeRwanda($phone) ?? $phone;
            $digits = preg_replace('/\D+/', '', $phone ?? '');
            $last4 = strlen($digits) >= 4 ? substr($digits, -4) : null;
            if (!$accountName) {
                $labelProvider = $data['provider'] ?? 'Mobile Money';
                $accountName = trim(($labelProvider ? strtoupper($labelProvider) : 'MOMO') . ' ' . ($phone ?? ''));
            }

            if ($isDefault) {
                UserMomoAccount::where('user_id', $user->id)->update(['is_default' => false]);
            }
            if ($cashbackDefault) {
                $accounts = UserMomoAccount::where('user_id', $user->id)->get();
                foreach ($accounts as $acct) {
                    $meta = is_array($acct->meta) ? $acct->meta : [];
                    $meta['cashback_default'] = false;
                    $acct->meta = $meta;
                    $acct->save();
                }
            }

            $method = UserMomoAccount::create([
                'user_id' => $user->id,
                'name' => $accountName,
                'provider' => $data['provider'] ?? null,
                'phone' => $phone,
                'last4' => $last4,
                'is_default' => $isDefault,
                'meta' => [
                    'cashback_default' => $cashbackDefault,
                ],
            ]);
        } else { // card
            // Card can be tokenized (token present) or supplied as last-4 digits
            $last4 = $data['account_number'] ?? null;
            $token = $request->input('token') ?? null;

            // If neither token nor last4 provided, validation fails
            if (empty($token) && empty($last4)) {
                return response()->json(['success' => false, 'message' => 'Card token or last 4 digits required.'], 422);
            }

            if ($isDefault) {
                UserCard::where('user_id', $user->id)->update(['is_default' => false]);
            }

            $method = UserCard::create([
                'user_id' => $user->id,
                'brand' => $data['provider'] ?? null,
                'token' => $token,
                'masked' => $request->input('masked') ?? null,
                'last4' => $last4,
                'expiry_month' => $request->input('expiry_month') ?? null,
                'expiry_year' => $request->input('expiry_year') ?? null,
                'is_default' => $isDefault,
                'meta' => $request->input('meta', null),
            ]);
        }

        Log::info('AccountPaymentController@save stored', ['method_id' => $method->id, 'type' => $base['type']]);

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'method' => $method], 201);
        }

        return back()->with('success', 'Payment method saved successfully.');
    }

    /**
     * Set a payment method as default
     *
     * @param Request $request
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function setDefault(Request $request, int $id)
    {
        $user = $request->user();
        // Search across the supported tables (momo, card) for the requested method id
        $method = UserMomoAccount::where('user_id', $user->id)->find($id)
            ?? UserCard::where('user_id', $user->id)->find($id);

        if (!$method) {
            abort(404);
        }

        // Clear defaults in the relevant table
        if ($method instanceof UserMomoAccount) {
            UserMomoAccount::where('user_id', $user->id)->update(['is_default' => false]);
        } else {
            UserCard::where('user_id', $user->id)->update(['is_default' => false]);
        }

        $method->is_default = true;
        $method->save();

        if ($request->expectsJson()) {
            return response()->json(['success' => true]);
        }

        return back()->with('success', 'Default payment method updated.');
    }

    /**
     * Set a mobile money account as the default cashback destination.
     */
    public function setCashbackDefault(Request $request, int $id)
    {
        $user = $request->user();
        $method = UserMomoAccount::where('user_id', $user->id)->find($id);

        if (!$method) {
            abort(404);
        }

        $accounts = UserMomoAccount::where('user_id', $user->id)->get();
        foreach ($accounts as $account) {
            $meta = is_array($account->meta) ? $account->meta : [];
            $meta['cashback_default'] = $account->id === $method->id;
            $account->meta = $meta;
            $account->save();
        }

        if ($request->expectsJson()) {
            return response()->json(['success' => true]);
        }

        return back()->with('success', 'Cashback default updated.');
    }

    /**
     * Delete a payment method
     *
     * @param Request $request
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException
     */
    public function destroy(Request $request, int $id)
    {
        $user = $request->user();
        $method = UserMomoAccount::where('user_id', $user->id)->find($id)
            ?? UserCard::where('user_id', $user->id)->find($id);

        if (!$method) {
            abort(404);
        }

        $method->delete();

        if ($request->expectsJson()) {
            return response()->json(['success' => true]);
        }

        return back()->with('success', 'Payment method removed.');
    }
}
