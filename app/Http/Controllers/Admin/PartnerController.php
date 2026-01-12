<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Partner;
use App\Models\PartnerOffer;
use App\Models\MilesTransaction;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PartnerController extends Controller
{
    public function index()
    {
        $siteSettings = Setting::getPublicSettings();
        return view('admin.partners', compact('siteSettings'));
    }

    public function getPartners(Request $request)
    {
        try {
            $query = Partner::with(['offers', 'approvedBy']);

            // Search functionality
            if ($request->has('search') && $request->search) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('company_name', 'like', "%{$search}%")
                      ->orWhere('contact_name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            }

            // Status filter
            if ($request->has('status') && $request->status !== 'all') {
                $query->where('status', $request->status);
            }

            // Sorting
            $sortBy = $request->get('sort_by', 'created_at');
            $sortDirection = $request->get('sort_direction', 'desc');
            $query->orderBy($sortBy, $sortDirection);

            $partners = $query->paginate($request->get('per_page', 15));

            // Add computed attributes
            $partners->getCollection()->transform(function ($partner) {
                $partner->total_offers = $partner->offers->count();
                $partner->active_offers = $partner->offers->where('status', 'active')->count();
                // TODO: Add redemption statistics when miles_transactions table is ready
                $partner->total_redemptions = 0;
                $partner->status_badge = $this->getStatusBadge($partner->status);
                $partner->approved_by_name = $partner->approvedBy?->name;
                return $partner;
            });

            return response()->json($partners);
        } catch (\Exception $e) {
            \Log::error('Error fetching partners: ' . $e->getMessage());
            return response()->json(['error' => 'Failed to load partners'], 500);
        }
    }

    public function getStatistics()
    {
        try {
            $stats = [
                'total_partners' => Partner::count(),
                'approved_partners' => Partner::where('status', 'approved')->count(),
                'pending_partners' => Partner::where('status', 'pending')->count(),
                'active_offers' => PartnerOffer::where('status', 'active')->count(),
                'total_redemptions' => MilesTransaction::where('type', 'redemption')->count(),
            ];

            return response()->json($stats);
        } catch (\Exception $e) {
            \Log::error('Error fetching partner statistics: ' . $e->getMessage());
            return response()->json(['error' => 'Failed to load statistics'], 500);
        }
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'company_name' => 'required|string|max:255',
            'contact_name' => 'required|string|max:255',
            'email' => 'required|email|unique:partners,email',
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
            'description' => 'nullable|string',
            'website' => 'nullable|url',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'in:pending,approved,rejected'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $data = $request->except(['logo']);
            
            // Handle logo upload
            if ($request->hasFile('logo')) {
                $logo = $request->file('logo');
                $logoPath = $logo->store('partners/logos', 'public');
                $data['logo'] = $logoPath;
            }

            $partner = Partner::create($data);

            return response()->json([
                'message' => 'Partner created successfully',
                'partner' => $partner->load(['offers', 'approvedBy'])
            ], 201);
        } catch (\Exception $e) {
            \Log::error('Error creating partner: ' . $e->getMessage());
            return response()->json(['error' => 'Failed to create partner'], 500);
        }
    }

    public function show($id)
    {
        try {
            $partner = Partner::with(['offers', 'approvedBy'])->findOrFail($id);
            $partner->total_offers = $partner->offers->count();
            $partner->active_offers = $partner->offers->where('status', 'active')->count();
            $partner->status_badge = $this->getStatusBadge($partner->status);
            
            return response()->json($partner);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Partner not found'], 404);
        }
    }

    public function update(Request $request, $id)
    {
        $partner = Partner::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'company_name' => 'required|string|max:255',
            'contact_name' => 'required|string|max:255',
            'email' => 'required|email|unique:partners,email,' . $id,
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
            'description' => 'nullable|string',
            'website' => 'nullable|url',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'in:pending,approved,rejected'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $data = $request->except(['logo']);
            
            // Handle logo upload
            if ($request->hasFile('logo')) {
                // Delete old logo if exists
                if ($partner->logo) {
                    Storage::disk('public')->delete($partner->logo);
                }
                
                $logo = $request->file('logo');
                $logoPath = $logo->store('partners/logos', 'public');
                $data['logo'] = $logoPath;
            }

            $partner->update($data);

            return response()->json([
                'message' => 'Partner updated successfully',
                'partner' => $partner->load(['offers', 'approvedBy'])
            ]);
        } catch (\Exception $e) {
            \Log::error('Error updating partner: ' . $e->getMessage());
            return response()->json(['error' => 'Failed to update partner'], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $partner = Partner::findOrFail($id);
            
            // Delete logo if exists
            if ($partner->logo) {
                Storage::disk('public')->delete($partner->logo);
            }
            
            // Delete related offers
            $partner->offers()->delete();
            
            $partner->delete();

            return response()->json(['message' => 'Partner deleted successfully']);
        } catch (\Exception $e) {
            \Log::error('Error deleting partner: ' . $e->getMessage());
            return response()->json(['error' => 'Failed to delete partner'], 500);
        }
    }

    public function approve($id)
    {
        try {
            $partner = Partner::findOrFail($id);
            $partner->update([
                'status' => 'approved',
                'approved_at' => now(),
                'approved_by' => auth()->id()
            ]);

            return response()->json([
                'message' => 'Partner approved successfully',
                'partner' => $partner->load(['offers', 'approvedBy'])
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to approve partner'], 500);
        }
    }

    public function reject($id)
    {
        try {
            $partner = Partner::findOrFail($id);
            $partner->update(['status' => 'rejected']);

            return response()->json([
                'message' => 'Partner rejected successfully',
                'partner' => $partner->load(['offers', 'approvedBy'])
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to reject partner'], 500);
        }
    }

    // Partner Offers Management
    public function getOffers($partnerId)
    {
        try {
            $partner = Partner::findOrFail($partnerId);
            $offers = $partner->offers()->with('partner')->get();
            
            return response()->json($offers);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to load offers'], 500);
        }
    }

    public function storeOffer(Request $request, $partnerId)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'miles_required' => 'required|numeric|min:1',
            'value' => 'required|numeric|min:0',
            'quantity_available' => 'nullable|integer|min:1',
            'expires_at' => 'nullable|date|after:today',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'in:active,inactive'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $partner = Partner::findOrFail($partnerId);
            $data = $request->except(['image']);
            $data['partner_id'] = $partnerId;
            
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

    public function updateOffer(Request $request, $partnerId, $offerId)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'miles_required' => 'required|numeric|min:1',
            'value' => 'required|numeric|min:0',
            'quantity_available' => 'nullable|integer|min:1',
            'expires_at' => 'nullable|date|after:today',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'in:active,inactive'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $offer = PartnerOffer::where('partner_id', $partnerId)->findOrFail($offerId);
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

    public function destroyOffer($partnerId, $offerId)
    {
        try {
            $offer = PartnerOffer::where('partner_id', $partnerId)->findOrFail($offerId);
            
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

    private function getStatusBadge($status)
    {
        switch ($status) {
            case 'approved':
                return ['text' => 'Approved', 'class' => 'bg-green-100 text-green-800'];
            case 'pending':
                return ['text' => 'Pending', 'class' => 'bg-yellow-100 text-yellow-800'];
            case 'rejected':
                return ['text' => 'Rejected', 'class' => 'bg-red-100 text-red-800'];
            default:
                return ['text' => 'Unknown', 'class' => 'bg-gray-100 text-gray-800'];
        }
    }
}
