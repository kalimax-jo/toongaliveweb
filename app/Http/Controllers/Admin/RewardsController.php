<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\UserMiles;
use App\Models\MilesTransaction;
use App\Models\User;
use App\Helpers\CurrencyHelper;
use App\Services\MilesService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RewardsController extends Controller
{
    /**
     * Display the rewards management dashboard
     */
    public function index()
    {
        return view('admin.rewards');
    }

    /**
     * Get all reward settings
     */
    public function getSettings()
    {
        $settings = Setting::where('category', 'rewards')->get();
        
        // Default settings if none exist (updated for correct RWF to miles conversion)
        $defaultSettings = [
            'miles_conversion_rate' => '1000.00', // RWF 1000 = 1 mile
            'cashback_percentage' => '2.0', // Default cashback percentage
            'miles_to_currency_rate' => '10.00', // 1 mile = RWF 10
            'minimum_redemption_miles' => '100', // Minimum 100 miles to redeem
            'maximum_cashback_percentage' => '10.0',
            'partner_commission_rate' => '5.0',
            'vendor_commission_rate' => '3.0',
            'reward_expiry_days' => '365'
        ];

        $settingsArray = [];
        foreach ($settings as $setting) {
            $settingsArray[$setting->key] = $setting->value;
        }

        // Merge with defaults for missing settings
        $settingsArray = array_merge($defaultSettings, $settingsArray);

        return response()->json($settingsArray);
    }

    /**
     * Update reward settings
     */
    public function updateSettings(Request $request)
    {
        $request->validate([
            'miles_conversion_rate' => 'required|numeric|min:0',
            'cashback_percentage' => 'required|numeric|min:0|max:100',
            'miles_to_currency_rate' => 'required|numeric|min:0',
            'minimum_redemption_miles' => 'required|integer|min:0',
            'maximum_cashback_percentage' => 'required|numeric|min:0|max:100',
            'partner_commission_rate' => 'required|numeric|min:0|max:100',
            'vendor_commission_rate' => 'required|numeric|min:0|max:100',
            'reward_expiry_days' => 'required|integer|min:0'
        ]);

        foreach ($request->all() as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                [
                    'value' => $value,
                    'category' => 'rewards',
                    'type' => is_numeric($value) ? 'number' : 'string',
                    'label' => ucwords(str_replace('_', ' ', $key)),
                    'description' => $this->getSettingDescription($key),
                    'is_public' => false
                ]
            );
        }

        return response()->json(['message' => 'Settings updated successfully']);
    }

    /**
     * Get reward analytics
     */
    public function getAnalytics()
    {
        $totalUsers = User::count();
        $usersWithMiles = UserMiles::where('total_miles', '>', 0)->count();
        $totalMilesIssued = MilesTransaction::where('type', 'earned')->sum('amount');
        $totalMilesRedeemed = MilesTransaction::where('type', 'redeemed')->sum('amount');
        $totalMilesBalance = UserMiles::sum('available_miles');

        // Monthly analytics
        $monthlyEarned = MilesTransaction::where('type', 'earned')
            ->where('created_at', '>=', now()->subMonths(12))
            ->selectRaw('DATE_FORMAT(created_at, "%Y-%m") as month, SUM(amount) as total')
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $monthlyRedeemed = MilesTransaction::where('type', 'redeemed')
            ->where('created_at', '>=', now()->subMonths(12))
            ->selectRaw('DATE_FORMAT(created_at, "%Y-%m") as month, ABS(SUM(amount)) as total')
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // Top users by miles
        $topUsers = UserMiles::with('user')
            ->orderBy('total_miles', 'desc')
            ->limit(10)
            ->get()
            ->map(function ($userMiles) {
                return [
                    'name' => $userMiles->user->name,
                    'email' => $userMiles->user->email,
                    'total_miles' => $userMiles->total_miles,
                    'available_miles' => $userMiles->available_miles,
                    'used_miles' => $userMiles->used_miles
                ];
            });

        return response()->json([
            'overview' => [
                'total_users' => $totalUsers,
                'users_with_miles' => $usersWithMiles,
                'total_miles_issued' => $totalMilesIssued,
                'total_miles_redeemed' => abs($totalMilesRedeemed),
                'total_miles_balance' => $totalMilesBalance,
                'average_miles_per_user' => $usersWithMiles > 0 ? round($totalMilesBalance / $usersWithMiles, 2) : 0
            ],
            'monthly_earned' => $monthlyEarned,
            'monthly_redeemed' => $monthlyRedeemed,
            'top_users' => $topUsers
        ]);
    }

    /**
     * Get users with miles
     */
    public function getUsersWithMiles(Request $request)
    {
        $query = UserMiles::with('user');

        if ($request->search) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->sort_by) {
            $direction = $request->sort_direction === 'desc' ? 'desc' : 'asc';
            $query->orderBy($request->sort_by, $direction);
        } else {
            $query->orderBy('total_miles', 'desc');
        }

        $users = $query->paginate($request->per_page ?? 20);

        return response()->json($users);
    }
    
    /**
     * Get all users for dropdowns
     */
    public function getAllUsers()
    {
        $users = User::select('id', 'name', 'email')
            ->orderBy('name')
            ->get();
            
        return response()->json($users);
    }

    /**
     * Add miles to a user using the new batch system
     */
    public function addMiles(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'miles_amount' => 'required|numeric|min:0',
            'description' => 'required|string|max:255'
        ]);

        $milesService = new MilesService();
        $success = $milesService->addMiles(
            $request->user_id,
            $request->miles_amount,
            $request->description,
            'manual'
        );

        if ($success) {
            return response()->json(['message' => 'Miles added successfully']);
        } else {
            return response()->json(['error' => 'Failed to add miles'], 500);
        }
    }

    /**
     * Deduct miles from a user using FIFO logic
     */
    public function deductMiles(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'miles_amount' => 'required|numeric|min:0',
            'description' => 'required|string|max:255'
        ]);

        $milesService = new MilesService();
        $success = $milesService->redeemMiles(
            $request->user_id,
            $request->miles_amount,
            $request->description,
            'manual'
        );

        if ($success) {
            return response()->json(['message' => 'Miles deducted successfully']);
        } else {
            return response()->json(['error' => 'Insufficient miles balance or redemption failed'], 400);
        }
    }

    /**
     * Get miles transactions
     */
    public function getTransactions(Request $request)
    {
        $query = MilesTransaction::with('user');

        if ($request->user_id) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->type) {
            $query->where('type', $request->type);
        }

        if ($request->date_from) {
            $query->where('created_at', '>=', $request->date_from);
        }

        if ($request->date_to) {
            $query->where('created_at', '<=', $request->date_to);
        }

        $transactions = $query->orderBy('created_at', 'desc')
            ->paginate($request->per_page ?? 20);

        return response()->json($transactions);
    }
    
    /**
     * Get mile batches for a user with expiration info
     */
    public function getUserMileBatches(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id'
        ]);
        
        $milesService = new MilesService();
        $batches = $milesService->getUserMileBatches($request->user_id);
        $summary = $milesService->getMilesExpirationSummary($request->user_id);
        
        return response()->json([
            'batches' => $batches,
            'expiration_summary' => $summary
        ]);
    }
    
    /**
     * Get all users with miles summary including expiring miles for current month
     */
    public function getUsersMilesSummary()
    {
        try {
            // Get users with miles records
            $users = User::with('userMiles')
                ->whereHas('userMiles', function($query) {
                    $query->where('available_miles', '>', 0);
                })->get();

            $currentMonthStart = now()->startOfMonth();
            $currentMonthEnd = now()->endOfMonth();

            $usersData = $users->map(function ($user) use ($currentMonthStart, $currentMonthEnd) {
                $userMiles = $user->userMiles;
                
                // Get expiring transactions for this month
                $expiringThisMonth = MilesTransaction::where('user_id', $user->id)
                    ->where('type', 'earned')
                    ->where('is_expired', false)
                    ->where('remaining_amount', '>', 0)
                    ->whereBetween('expires_at', [$currentMonthStart, $currentMonthEnd])
                    ->sum('remaining_amount');

                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'total_miles' => $userMiles ? $userMiles->total_miles : 0,
                    'available_miles' => $userMiles ? $userMiles->available_miles : 0,
                    'used_miles' => $userMiles ? $userMiles->used_miles : 0,
                    'expiring_this_month' => (int) $expiringThisMonth,
                    'expiring_percentage' => $userMiles && $userMiles->available_miles > 0 ? 
                        round(($expiringThisMonth / $userMiles->available_miles) * 100, 1) : 0
                ];
            })->sortByDesc('total_miles')->values();

            return response()->json([
                'users' => $usersData,
                'summary' => [
                    'total_users_with_miles' => $usersData->count(),
                    'total_miles_across_users' => $usersData->sum('available_miles'),
                    'total_expiring_this_month' => $usersData->sum('expiring_this_month'),
                    'current_month' => now()->format('F Y')
                ]
            ]);
        } catch (\Exception $e) {
            \Log::error('Error in getUsersMilesSummary: ' . $e->getMessage());
            return response()->json([
                'users' => [],
                'summary' => [
                    'total_users_with_miles' => 0,
                    'total_miles_across_users' => 0,
                    'total_expiring_this_month' => 0,
                    'current_month' => now()->format('F Y')
                ],
                'error' => 'Failed to load data: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Manually expire miles (for testing/admin purposes)
     */
    public function expireMiles(Request $request)
    {
        $userId = $request->user_id;
        
        $milesService = new MilesService();
        $result = $milesService->expireMiles($userId);
        
        return response()->json([
            'message' => 'Miles expiration completed',
            'result' => $result
        ]);
    }

    /**
     * Get setting description
     */
    private function getSettingDescription($key)
    {
        $descriptions = [
            'miles_conversion_rate' => 'Amount in RWF required to earn 1 mile (e.g., RWF 1000 = 1 mile)',
            'cashback_percentage' => 'Default cashback percentage for purchases',
            'miles_to_currency_rate' => 'Value of 1 mile in RWF (e.g., RWF 10)',
            'minimum_redemption_miles' => 'Minimum miles required for redemption',
            'maximum_cashback_percentage' => 'Maximum allowed cashback percentage',
            'partner_commission_rate' => 'Commission rate for partners (%)',
            'vendor_commission_rate' => 'Commission rate for vendors (%)',
            'reward_expiry_days' => 'Number of days before earned miles expire'
        ];

        return $descriptions[$key] ?? '';
    }
}
