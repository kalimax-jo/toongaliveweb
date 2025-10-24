<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PartnerOffer;
use App\Models\Partner;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class OfferController extends Controller
{
    public function index()
    {
        $siteSettings = Setting::getPublicSettings();
        return view('admin.offers', compact('siteSettings'));
    }

    public function getOffers(Request $request)
    {
        try {
            $query = PartnerOffer::with(['partner']);

            // Search functionality
            if ($request->has('search') && $request->search) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%")
                      ->orWhereHas('partner', function($partnerQuery) use ($search) {
                          $partnerQuery->where('company_name', 'like', "%{$search}%");
                      });
                });
            }

            // Status filter
            if ($request->has('status') && $request->status !== 'all') {
                $query->where('status', $request->status);
            }

            // Partner filter
            if ($request->has('partner_id') && $request->partner_id !== 'all') {
                $query->where('partner_id', $request->partner_id);
            }

            // Expiry filter
            if ($request->has('expiry') && $request->expiry === 'expiring_soon') {
                $query->where('expires_at', '<=', now()->addDays(7))
                      ->where('expires_at', '>', now());
            }

            // Sorting
            $sortBy = $request->get('sort_by', 'created_at');
            $sortDirection = $request->get('sort_direction', 'desc');
            $query->orderBy($sortBy, $sortDirection);

            $offers = $query->paginate($request->get('per_page', 20));

            // Add computed attributes
            $offers->getCollection()->transform(function ($offer) {
                $offer->status_badge = $this->getStatusBadge($offer->status);
                $offer->expires_soon = $offer->expires_at && $offer->expires_at <= now()->addDays(7);
                $offer->discount_percentage = $this->calculateDiscountPercentage($offer->miles_required, $offer->value);
                return $offer;
            });

            return response()->json($offers);
        } catch (\Exception $e) {
            \Log::error('Error fetching offers: ' . $e->getMessage());
            return response()->json(['error' => 'Failed to load offers'], 500);
        }
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'partner_id' => 'required|exists:partners,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'miles_required' => 'required|numeric|min:1',
            'value' => 'required|numeric|min:0',
            'quantity_available' => 'nullable|integer|min:1',
            'starts_at' => 'nullable|date',
            'expires_at' => 'nullable|date|after:starts_at',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'in:active,inactive'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $data = $request->except(['image']);
            
            // Handle image upload
            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $imagePath = $image->store('partners/offers', 'public');
                $data['image'] = $imagePath;
            }

            $offer = PartnerOffer::create($data);

            return response()->json([
                'message' => 'Offer created successfully',
                'offer' => $offer->load('partner')
            ], 201);
        } catch (\Exception $e) {
            \Log::error('Error creating offer: ' . $e->getMessage());
            return response()->json(['error' => 'Failed to create offer'], 500);
        }
    }

    public function show($id)
    {
        try {
            $offer = PartnerOffer::with('partner')->findOrFail($id);
            $offer->status_badge = $this->getStatusBadge($offer->status);
            $offer->expires_soon = $offer->expires_at && $offer->expires_at <= now()->addDays(7);
            $offer->discount_percentage = $this->calculateDiscountPercentage($offer->miles_required, $offer->value);
            
            return response()->json($offer);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Offer not found'], 404);
        }
    }

    public function update(Request $request, $id)
    {
        $offer = PartnerOffer::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'partner_id' => 'required|exists:partners,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'miles_required' => 'required|numeric|min:1',
            'value' => 'required|numeric|min:0',
            'quantity_available' => 'nullable|integer|min:1',
            'starts_at' => 'nullable|date',
            'expires_at' => 'nullable|date|after:starts_at',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'in:active,inactive'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $data = $request->except(['image']);
            
            // Handle image upload
            if ($request->hasFile('image')) {
                // Delete old image if exists
                if ($offer->image) {
                    Storage::disk('public')->delete($offer->image);
                }
                
                $image = $request->file('image');
                $imagePath = $image->store('partners/offers', 'public');
                $data['image'] = $imagePath;
            }

            $offer->update($data);

            return response()->json([
                'message' => 'Offer updated successfully',
                'offer' => $offer->load('partner')
            ]);
        } catch (\Exception $e) {
            \Log::error('Error updating offer: ' . $e->getMessage());
            return response()->json(['error' => 'Failed to update offer'], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $offer = PartnerOffer::findOrFail($id);
            
            // Delete image if exists
            if ($offer->image) {
                Storage::disk('public')->delete($offer->image);
            }
            
            $offer->delete();

            return response()->json(['message' => 'Offer deleted successfully']);
        } catch (\Exception $e) {
            \Log::error('Error deleting offer: ' . $e->getMessage());
            return response()->json(['error' => 'Failed to delete offer'], 500);
        }
    }

    public function bulkActivate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'offer_ids' => 'required|array',
            'offer_ids.*' => 'exists:partner_offers,id'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $updatedCount = PartnerOffer::whereIn('id', $request->offer_ids)
                ->update(['status' => 'active']);

            return response()->json([
                'message' => "{$updatedCount} offers activated successfully"
            ]);
        } catch (\Exception $e) {
            \Log::error('Error bulk activating offers: ' . $e->getMessage());
            return response()->json(['error' => 'Failed to activate offers'], 500);
        }
    }

    public function getPopularOffers()
    {
        try {
            // This would require a redemptions table to track actual popularity
            // For now, return offers ordered by creation date as a placeholder
            $offers = PartnerOffer::with('partner')
                ->where('status', 'active')
                ->orderBy('created_at', 'desc')
                ->take(10)
                ->get();

            return response()->json($offers);
        } catch (\Exception $e) {
            \Log::error('Error fetching popular offers: ' . $e->getMessage());
            return response()->json(['error' => 'Failed to load popular offers'], 500);
        }
    }

    public function getExpiringOffers()
    {
        try {
            $offers = PartnerOffer::with('partner')
                ->where('status', 'active')
                ->where('expires_at', '<=', now()->addDays(7))
                ->where('expires_at', '>', now())
                ->orderBy('expires_at', 'asc')
                ->get();

            return response()->json($offers);
        } catch (\Exception $e) {
            \Log::error('Error fetching expiring offers: ' . $e->getMessage());
            return response()->json(['error' => 'Failed to load expiring offers'], 500);
        }
    }

    private function getStatusBadge($status)
    {
        switch ($status) {
            case 'active':
                return ['text' => 'Active', 'class' => 'bg-green-100 text-green-800'];
            case 'inactive':
                return ['text' => 'Inactive', 'class' => 'bg-gray-100 text-gray-800'];
            default:
                return ['text' => 'Unknown', 'class' => 'bg-gray-100 text-gray-800'];
        }
    }

    private function calculateDiscountPercentage($milesRequired, $actualValue)
    {
        if (!$milesRequired || !$actualValue) return 0;
        
        // Get the actual value of miles in RWF using current settings
        $milesValue = $milesRequired * \App\Models\Setting::get('miles_to_currency_rate', 10.00);
        if ($actualValue <= $milesValue) return 0;
        
        return round((($actualValue - $milesValue) / $actualValue) * 100);
    }

    public function getOfferHistory(Request $request)
    {
        try {
            $query = PartnerOffer::with(['partner']);

            // Search functionality
            if ($request->has('search') && $request->search) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%")
                      ->orWhereHas('partner', function($partnerQuery) use ($search) {
                          $partnerQuery->where('company_name', 'like', "%{$search}%");
                      });
                });
            }

            // Partner filter
            if ($request->has('partner_id') && $request->partner_id !== '' && $request->partner_id !== 'all') {
                $query->where('partner_id', $request->partner_id);
            }

            // Status filter
            if ($request->has('status') && $request->status !== '' && $request->status !== 'all') {
                if ($request->status === 'expired') {
                    $query->where('expires_at', '<=', now());
                } else {
                    $query->where('status', $request->status);
                }
            }

            // Date range filter
            if ($request->has('date_range') && $request->date_range !== 'all') {
                switch ($request->date_range) {
                    case 'today':
                        $query->whereDate('created_at', today());
                        break;
                    case 'week':
                        $query->where('created_at', '>=', now()->startOfWeek());
                        break;
                    case 'month':
                        $query->where('created_at', '>=', now()->startOfMonth());
                        break;
                    case 'quarter':
                        $query->where('created_at', '>=', now()->startOfQuarter());
                        break;
                    case 'year':
                        $query->where('created_at', '>=', now()->startOfYear());
                        break;
                }
            }

            // Sorting
            $sortBy = $request->get('sort_by', 'redemptions_desc');
            switch ($sortBy) {
                case 'redemptions_desc':
                    $query->orderByDesc('quantity_redeemed');
                    break;
                case 'redemptions_asc':
                    $query->orderBy('quantity_redeemed');
                    break;
                case 'created_desc':
                    $query->orderByDesc('created_at');
                    break;
                case 'created_asc':
                    $query->orderBy('created_at');
                    break;
                case 'value_desc':
                    $query->orderByDesc('value');
                    break;
                case 'value_asc':
                    $query->orderBy('value');
                    break;
                default:
                    $query->orderByDesc('quantity_redeemed');
            }

            $perPage = $request->get('per_page', 20);
            $offers = $query->paginate($perPage);

            // Add computed fields to each offer
            $offers->getCollection()->transform(function ($offer) {
                $offer->status_badge = $this->getStatusBadge($offer->status);
                $offer->expires_soon = $offer->expires_at && $offer->expires_at <= now()->addDays(7);
                $offer->discount_percentage = $this->calculateDiscountPercentage($offer->miles_required, $offer->value);
                
                // Calculate performance score (simplified)
                $totalPossible = $offer->quantity_available ?: 100; // Use 100 as default for unlimited
                $redeemed = $offer->quantity_redeemed ?: 0;
                $offer->performance_score = $totalPossible > 0 ? round(($redeemed / $totalPossible) * 100, 1) : 0;
                
                // Add last redeemed date (placeholder - would need transaction table in real app)
                $offer->last_redeemed = $offer->updated_at;
                
                return $offer;
            });

            return response()->json($offers);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to load offer history'], 500);
        }
    }

    public function getOfferAnalytics(Request $request)
    {
        try {
            $analytics = [
                'total_offers' => PartnerOffer::count(),
                'active_offers' => PartnerOffer::where('status', 'active')->count(),
                'total_redemptions' => PartnerOffer::sum('quantity_redeemed'),
                'total_value_redeemed' => PartnerOffer::selectRaw('SUM(quantity_redeemed * value)')->value('SUM(quantity_redeemed * value)') ?: 0,
                'average_redemption_rate' => 0,
                'top_performing_offers' => PartnerOffer::with('partner')
                    ->orderByDesc('quantity_redeemed')
                    ->limit(5)
                    ->get(),
                'recent_activity' => PartnerOffer::with('partner')
                    ->where('updated_at', '>=', now()->subDays(7))
                    ->orderByDesc('updated_at')
                    ->limit(10)
                    ->get()
            ];

            // Calculate average redemption rate
            $offersWithLimits = PartnerOffer::whereNotNull('quantity_available')->get();
            if ($offersWithLimits->count() > 0) {
                $totalRate = $offersWithLimits->sum(function ($offer) {
                    return $offer->quantity_available > 0 
                        ? (($offer->quantity_redeemed ?: 0) / $offer->quantity_available) * 100 
                        : 0;
                });
                $analytics['average_redemption_rate'] = round($totalRate / $offersWithLimits->count(), 1);
            }

            return response()->json($analytics);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to load analytics'], 500);
        }
    }

    public function exportOfferReport(Request $request)
    {
        try {
            // This is a placeholder for CSV export functionality
            // In a real application, you would use a package like maatwebsite/excel
            
            $query = PartnerOffer::with(['partner']);
            
            // Apply same filters as history
            if ($request->has('search') && $request->search) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%")
                      ->orWhereHas('partner', function($partnerQuery) use ($search) {
                          $partnerQuery->where('company_name', 'like', "%{$search}%");
                      });
                });
            }

            if ($request->has('partner_id') && $request->partner_id !== '') {
                $query->where('partner_id', $request->partner_id);
            }

            if ($request->has('status') && $request->status !== '') {
                $query->where('status', $request->status);
            }

            $offers = $query->get();
            
            // Prepare CSV data
            $csvData = [];
            $csvData[] = ['Offer Title', 'Partner', 'Value', 'Miles Required', 'Quantity Available', 'Quantity Redeemed', 'Status', 'Created Date'];
            
            foreach ($offers as $offer) {
                $csvData[] = [
                    $offer->title,
                    $offer->partner ? $offer->partner->company_name : 'N/A',
                    $offer->value,
                    $offer->miles_required,
                    $offer->quantity_available ?: 'Unlimited',
                    $offer->quantity_redeemed ?: 0,
                    $offer->status,
                    $offer->created_at ? $offer->created_at->format('Y-m-d H:i:s') : 'N/A'
                ];
            }

            // Generate CSV
            $filename = 'offer-history-' . date('Y-m-d') . '.csv';
            $handle = fopen('php://temp', 'r+');
            
            foreach ($csvData as $row) {
                fputcsv($handle, $row);
            }
            
            rewind($handle);
            $csvContent = stream_get_contents($handle);
            fclose($handle);

            return response($csvContent)
                ->header('Content-Type', 'text/csv')
                ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');

        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to export report'], 500);
        }
    }
}
