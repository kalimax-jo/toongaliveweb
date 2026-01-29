<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Vendor;
use App\Models\User;
use App\Models\VendorMomoAccount;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;

class VendorController extends Controller
{
    public function show($id)
    {
        $vendor = Vendor::with(['category','categories','contract'])->findOrFail($id);
        return response()->json(['vendor' => $vendor]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'business_name' => 'required|string|max:255',
            'contact_name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:vendors',
            'phone' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'category_ids' => 'nullable|array',
            'category_ids.*' => 'exists:categories,id',
            'primary_category_id' => 'nullable|exists:categories,id',
            'address' => 'required|string',
            'description' => 'required|string',
            'website' => 'nullable|string',
            'commission_rate' => 'nullable|numeric|min:0|max:100',
            'status' => 'nullable|in:pending,approved,rejected,suspended',
            'logo' => 'nullable|image|max:4096',
            'logo_url' => 'nullable|url',
            // assignment
            'user_id' => 'nullable|exists:users,id',
            // inline user fields
            'new_user_name' => 'nullable|string|max:255',
            'new_user_email' => 'nullable|email|max:255|unique:users,email,' . ($vendor->user_id ?? 'NULL'),
            'new_user_password' => 'nullable|string|min:8',
        ]);

        $userId = $validated['user_id'] ?? null;
        if (!$userId) {
            // Require inline user creation when user_id not provided
            $request->validate([
                'new_user_name' => 'required|string|max:255',
                'new_user_email' => 'required|email|max:255|unique:users,email',
                'new_user_password' => 'required|string|min:8',
            ]);
            $user = User::create([
                'name' => $request->input('new_user_name'),
                'email' => $request->input('new_user_email'),
                'password' => Hash::make($request->input('new_user_password')),
                'role' => 'vendor',
                'is_active' => true,
            ]);
            $userId = $user->id;
        }

        // Ensure user has vendor role
        if ($userId) {
            $user = User::find($userId);
            if ($user && $user->role !== 'vendor') {
                $user->role = 'vendor';
                $user->save();
            }
        }

        // Handle logo upload if provided
        if ($request->hasFile('logo')) {
            try {
                $path = $request->file('logo')->store('vendors/logos', 'public');
                $validated['logo'] = $path;
            } catch (\Throwable $e) {
                \Log::warning('vendor.logo_upload_failed', ['error' => $e->getMessage()]);
            }
        } elseif ($request->filled('logo_url')) {
            // Accept external URL for logo when file not provided
            $validated['logo'] = $request->input('logo_url');
        }

        $vendor = Vendor::create([
            'business_name' => $validated['business_name'],
            'contact_name' => $validated['contact_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'category_id' => $validated['category_id'],
            'address' => $validated['address'] ?? null,
            'description' => $validated['description'] ?? null,
            'website' => $validated['website'] ?? null,
            'logo' => $validated['logo'] ?? null,
            'commission_rate' => $validated['commission_rate'] ?? null,
            'status' => $validated['status'] ?? 'pending',
            'user_id' => $userId,
        ]);

        // Create initial vendor contract so it appears in admin/contracts
        try {
            $contract = $vendor->contracts()->create([
                'contract_token' => Str::random(64),
                'status' => 'pending',
                'contract_data' => [
                    'vendor_name' => $vendor->business_name,
                    'contact_name' => $vendor->contact_name,
                    'email' => $vendor->email,
                    'commission_rate' => $vendor->commission_rate,
                ],
                'expires_at' => now()->addDays(7),
            ]);
            \Log::info('Vendor contract created', [
                'vendor_id' => $vendor->id,
                'contract_url' => url('/contract/' . $contract->contract_token),
            ]);

            // Send welcome/contract email to vendor
            try {
                Mail::to($vendor->email)->send(new \App\Mail\VendorContractMail($vendor, $contract));
            } catch (\Throwable $e) {
                \Log::error('Failed sending vendor contract email', ['error' => $e->getMessage()]);
            }
        } catch (\Throwable $e) {
            \Log::warning('Failed to create initial vendor contract', [
                'vendor_id' => $vendor->id,
                'error' => $e->getMessage(),
            ]);
        }

        // Handle many-to-many categories if pivot exists
        if (method_exists($vendor, 'categories') && !empty($validated['category_ids'])) {
            $attach = [];
            foreach ($validated['category_ids'] as $cid) {
                $attach[$cid] = [ 'is_primary' => ($validated['primary_category_id'] ?? null) == $cid ];
            }
            try { $vendor->categories()->sync($attach); } catch (\Throwable $e) {}
        }

        return response()->json(['message' => 'Vendor created', 'vendor' => $vendor], 201);
    }

    public function update(Request $request, $id)
    {
        $vendor = Vendor::findOrFail($id);

        $incomingEmail = $request->has('email') ? trim((string)$request->input('email')) : null;
        if ($incomingEmail !== null) {
            $request->merge(['email' => $incomingEmail]);
        }
        $currentEmail = trim((string) ($vendor->email ?? ''));
        $emailChanged = $incomingEmail !== null && strcasecmp($incomingEmail, $currentEmail) !== 0;

        $emailRules = ['sometimes','required','email','max:255'];

        $validated = $request->validate([
            'business_name' => 'sometimes|required|string|max:255',
            'contact_name' => 'sometimes|required|string|max:255',
            'email' => $emailRules,
            'phone' => 'nullable|string|max:255',
            'category_id' => 'sometimes|required|exists:categories,id',
            'category_ids' => 'nullable|array',
            'category_ids.*' => 'exists:categories,id',
            'primary_category_id' => 'nullable|exists:categories,id',
            'address' => 'nullable|string',
            'description' => 'nullable|string',
            'website' => 'nullable|string',
            'commission_rate' => 'nullable|numeric|min:0|max:100',
            'status' => 'nullable|in:pending,approved,rejected,suspended',
            'user_id' => 'nullable|exists:users,id',
            'logo' => 'nullable|image|max:4096',
            'logo_url' => 'nullable|url',
        ]);

        $userId = $validated['user_id'] ?? $vendor->user_id;
        if (!$userId && $request->filled('new_user_email')) {
            $request->merge(['new_user_email' => trim((string)$request->input('new_user_email'))]);
            $request->validate([
                'new_user_name' => 'required|string|max:255',
                'new_user_email' => ['required','email','max:255', Rule::unique('users','email')],
                'new_user_password' => 'required|string|min:8',
            ]);
            $user = User::create([
                'name' => $request->input('new_user_name'),
                'email' => $request->input('new_user_email'),
                'password' => Hash::make($request->input('new_user_password')),
                'role' => 'vendor',
                'is_active' => true,
            ]);
            $userId = $user->id;
        }

        if (!$userId) {
            return response()->json(['message' => 'user_id is required (or provide new_user_* fields)'], 422);
        }

        // Ensure user role vendor
        $user = User::find($userId);
        if ($user && $user->role !== 'vendor') { $user->role = 'vendor'; $user->save(); }

        if ($emailChanged && $incomingEmail) {
            $duplicateVendor = Vendor::where('email', $incomingEmail)
                ->where('id', '!=', $vendor->id)
                ->exists();
            if ($duplicateVendor) {
                return response()->json([
                    'errors' => ['email' => ['Another vendor already uses this email.']]
                ], 422);
            }
            $exists = User::where('email', $incomingEmail)
                ->where('id', '!=', $userId)
                ->exists();
            if ($exists) {
                return response()->json([
                    'errors' => ['email' => ['Email is already associated with another user account.']]
                ], 422);
            }
            if ($user) {
                $user->email = $incomingEmail;
                if ($request->filled('contact_name')) {
                    $user->name = $request->input('contact_name');
                }
                $user->save();
            }
        }

        // Handle logo upload if provided
        if ($request->hasFile('logo')) {
            try { $validated['logo'] = $request->file('logo')->store('vendors/logos', 'public'); } catch (\Throwable $e) {}
        } elseif ($request->filled('logo_url')) {
            $validated['logo'] = $request->input('logo_url');
        }

        $vendor->update(array_merge($validated, ['user_id' => $userId]));

        if (method_exists($vendor, 'categories') && isset($validated['category_ids'])) {
            $attach = [];
            foreach ($validated['category_ids'] as $cid) {
                $attach[$cid] = [ 'is_primary' => ($validated['primary_category_id'] ?? null) == $cid ];
            }
            try { $vendor->categories()->sync($attach); } catch (\Throwable $e) {}
        }

        return response()->json(['message' => 'Vendor updated', 'vendor' => $vendor->fresh(['category','categories'])]);
    }

    public function updatePassword(Request $request, $id)
    {
        $vendor = Vendor::findOrFail($id);
        $userId = $vendor->user_id;

        if (!$userId) {
            return response()->json([
                'message' => 'Vendor has no assigned user account.'
            ], 422);
        }

        $validated = $request->validate([
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::find($userId);
        if (!$user) {
            return response()->json([
                'message' => 'Assigned user account not found.'
            ], 404);
        }

        $user->password = Hash::make($validated['password']);
        $user->save();

        return response()->json(['message' => 'Vendor password updated.']);
    }

    /**
     * Get the current default payout mobile wallet for a vendor's user.
     */
    public function getPayoutAccount($id)
    {
        $vendor = Vendor::findOrFail($id);
        if (!$vendor->user_id) {
            return response()->json([
                'error' => 'Vendor has no assigned user to attach a payout wallet.'
            ], 422);
        }

        $account = $vendor->momoAccounts()
            ->orderByDesc('is_default')
            ->orderByDesc('id')
            ->first();

        return response()->json([
            'vendor_id' => $vendor->id,
            'has_account' => (bool) $account,
            'preferred_msisdn' => $vendor->preferredMomoMsisdn(),
            'account' => $account ? [
                'id' => $account->id,
                'name' => $account->name,
                'provider' => $account->provider,
                'phone' => $account->phone,
                'last4' => $account->last4,
                'is_default' => (bool) $account->is_default,
            ] : null,
        ]);
    }

    /**
     * Create or update the vendor payout mobile wallet (default) for their user.
     */
    public function setPayoutAccount(Request $request, $id)
    {
        $vendor = Vendor::findOrFail($id);
        if (!$vendor->user_id) {
            return response()->json([
                'error' => 'Vendor must be linked to a user before setting a payout wallet.'
            ], 422);
        }

        $base = $request->validate([
            'provider' => 'sometimes|string|max:100',
            'phone' => [
                'required',
                'regex:/^(?:\+?2507|07)\d{7,8}$/'
            ],
            'name' => 'sometimes|string|max:255',
            'is_default' => 'sometimes|boolean',
        ]);

        // Normalize and compute last4
        $digits = preg_replace('/\D+/', '', $base['phone'] ?? '');
        $last4 = strlen($digits) >= 4 ? substr($digits, -4) : null;
        $isDefault = (bool) ($base['is_default'] ?? true);

        if ($isDefault) {
            $vendor->momoAccounts()->update(['is_default' => false]);
        }

        // Update existing default account if present, else create new
        $account = $vendor->momoAccounts()
            ->orderByDesc('is_default')
            ->orderByDesc('id')
            ->first();

        if ($account) {
            $account->name = $base['name'] ?? ($account->name ?: 'Payout Wallet');
            $account->provider = $base['provider'] ?? $account->provider;
            $account->phone = $base['phone'];
            $account->last4 = $last4;
            $account->is_default = $isDefault;
            $account->save();
        } else {
            $account = VendorMomoAccount::create([
                'vendor_id' => $vendor->id,
                'name' => $base['name'] ?? 'Payout Wallet',
                'provider' => $base['provider'] ?? null,
                'phone' => $base['phone'],
                'last4' => $last4,
                'is_default' => $isDefault,
                'meta' => null,
            ]);
        }

        return response()->json([
            'message' => 'Payout wallet saved',
            'preferred_msisdn' => $vendor->fresh()->preferredMomoMsisdn(),
            'account' => $account,
        ], 201);
    }
}
