<?php

namespace App\Http\Controllers;

use App\Models\Vendor;
use App\Models\User;
use App\Models\VendorContract;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf as PDF;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Cache;

class ContractController extends Controller
{
    /**
     * Show contract signing page
     */
    public function showContract($token)
    {
        $contract = VendorContract::with('vendor')->where('contract_token', $token)->firstOrFail();
        $vendor = $contract->vendor;
        
        // Check if contract is already approved - redirect to completion page
        if ($contract->status === 'approved') {
            return view('contract.completed', compact('contract', 'vendor'));
        }
        
        // Check if contract is rejected - show rejection page
        if ($contract->status === 'rejected') {
            return view('contract.rejected', compact('contract', 'vendor'));
        }
        
        // Get terms settings
        $termsSettings = \App\Models\TermsSetting::getAllSettings();
        
        // Mark as viewed if not already
        if (!$contract->viewed_at) {
            $contract->markAsViewed();
        }
        
        return view('contract.show', compact('contract', 'vendor', 'termsSettings'));
    }

    public function downloadPdf($token)
    {
        try {
            $contract = VendorContract::with('vendor')->where('contract_token', $token)->firstOrFail();
            
            // Check if terms have been accepted
            if (!$contract->terms_accepted_at) {
                return redirect()->route('contract.show', $token)
                               ->with('error', 'Please accept the terms first before downloading the contract.');
            }
            
            $vendor = $contract->vendor;
            
            // Get contract settings with error handling
            try {
                $contractSettings = \App\Models\ContractSetting::getAllSettings();
                $contractArticles = \App\Models\ContractArticle::getActiveArticles();
            } catch (\Exception $e) {
                $contractSettings = [
                    'contract_title' => 'Partnership Agreement',
                    'contract_introduction' => 'This agreement is entered into between Toonga and the vendor.',
                    'company_name' => 'Toonga',
                    'contact_email' => 'contracts@toonga.com'
                ];
                // Fallback articles if database is not available
                $contractArticles = collect([
                    (object) ['title' => 'Vendor Obligations', 'content' => 'Standard vendor obligations apply.', 'type' => 'obligations', 'order' => 1],
                    (object) ['title' => 'Payment Terms', 'content' => 'Payment will be made according to schedule.', 'type' => 'payment', 'order' => 2],
                    (object) ['title' => 'Termination Clause', 'content' => 'Either party may terminate with 30 days notice.', 'type' => 'termination', 'order' => 3]
                ]);
            }

            // Generate PDF with error handling
            $pdf = PDF::loadView('contract.pdf-template', compact('contract', 'vendor', 'contractSettings', 'contractArticles'));            // Store the PDF if not already stored
            if (!$contract->generated_contract_path) {
                $pdfPath = 'contracts/' . $contract->id . '_contract.pdf';
                Storage::disk('public')->put($pdfPath, $pdf->output());
                $contract->update(['generated_contract_path' => $pdfPath]);
            }
            
            return $pdf->download("Toonga_Partnership_Contract_{$vendor->business_name}.pdf");
            
        } catch (\Exception $e) {
            \Log::error('PDF Download Error: ' . $e->getMessage(), [
                'token' => $token,
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response('Error generating PDF: ' . $e->getMessage(), 500);
        }
    }

    public function adminIndex()
    {
        $contracts = VendorContract::with(['vendor', 'approvedBy'])
                                  ->orderBy('created_at', 'desc')
                                  ->get();

        return response()->json([
            'contracts' => $contracts
        ]);
    }

    /**
     * Accept terms and conditions
     */
    public function acceptTerms(Request $request, $token)
    {
        try {
            $contract = VendorContract::where('contract_token', $token)->first();

            if (!$contract || $contract->isExpired()) {
                return response()->json(['error' => 'Invalid or expired contract'], 400);
            }

            $contract->markTermsAccepted();

            // Generate PDF contract (comment out temporarily to test)
            // $pdfPath = $this->generateContractPDF($contract);
            // $contract->update(['generated_pdf_path' => $pdfPath]);

            return response()->json([
                'success' => true,
                'message' => 'Terms accepted successfully'
            ]);
        } catch (\Exception $e) {
            \Log::error('Accept terms error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error accepting terms: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Generate contract PDF
     */
    private function generateContractPDF(VendorContract $contract)
    {
        $vendor = $contract->vendor;
        
        // Get contract settings and articles
        try {
            $contractSettings = \App\Models\ContractSetting::getAllSettings();
            $contractArticles = \App\Models\ContractArticle::getActiveArticles();
        } catch (\Exception $e) {
            $contractSettings = [
                'contract_title' => 'Partnership Agreement',
                'contract_introduction' => 'This agreement is entered into between Toonga and the vendor.',
                'company_name' => 'Toonga',
                'contact_email' => 'contracts@toonga.com'
            ];
            // Fallback articles if database is not available
            $contractArticles = collect([
                (object) ['title' => 'Vendor Obligations', 'content' => 'Standard vendor obligations apply.', 'type' => 'obligations', 'order' => 1],
                (object) ['title' => 'Payment Terms', 'content' => 'Payment will be made according to schedule.', 'type' => 'payment', 'order' => 2],
                (object) ['title' => 'Termination Clause', 'content' => 'Either party may terminate with 30 days notice.', 'type' => 'termination', 'order' => 3]
            ]);
        }

        $pdf = PDF::loadView('contract.pdf-template', compact('contract', 'vendor', 'contractSettings', 'contractArticles'));
        
        $filename = "contract_vendor_{$vendor->id}_" . now()->format('Y_m_d_His') . ".pdf";
        $path = "contracts/generated/" . $filename;
        
        Storage::put($path, $pdf->output());
        
        return $path;
    }

    /**
     * Handle signed contract upload
     */
    public function uploadSignedContract(Request $request, $token)
    {
        $request->validate([
            'signed_contract' => 'required|file|mimes:pdf|max:10240' // 10MB max
        ]);

        $contract = VendorContract::where('contract_token', $token)->first();

        if (!$contract || $contract->isExpired()) {
            return response()->json(['error' => 'Invalid or expired contract'], 400);
        }

        if ($contract->status !== 'terms_accepted') {
            return response()->json(['error' => 'Terms must be accepted first'], 400);
        }

        // Store the uploaded signed contract
        $file = $request->file('signed_contract');
        $filename = "signed_contract_vendor_{$contract->vendor_id}_" . now()->format('Y_m_d_His') . ".pdf";
        $path = $file->storeAs('contracts/signed', $filename);

        $contract->update([
            'signed_pdf_path' => $path,
            'status' => 'uploaded',
            'contract_uploaded_at' => now()
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Contract uploaded successfully! You will receive login credentials once approved.'
        ]);
    }

    /**
     * Admin: Approve contract
     */
    public function approveContract(VendorContract $contract)
    {
        $contract->approve(auth()->id());
        
        // Update vendor status to approved
        $contract->vendor->update([
            'status' => 'approved',
            'approved_by' => auth()->id(),
            'approved_at' => now()
        ]);

        // Generate vendor credentials and send email
        $this->generateVendorCredentials($contract->vendor);

        return response()->json([
            'success' => true,
            'message' => 'Contract approved and vendor credentials sent'
        ]);
    }

    /**
     * Admin: Reject contract
     */
    public function rejectContract(Request $request, VendorContract $contract)
    {
        $request->validate([
            'reason' => 'required|string|max:1000'
        ]);

        $contract->reject($request->reason, auth()->id());

        return response()->json([
            'success' => true,
            'message' => 'Contract rejected'
        ]);
    }

    /**
     * Generate vendor login credentials
     */
    private function generateVendorCredentials(Vendor $vendor)
    {
        // Ensure vendor has a linked user; create or reset password
        if (!$vendor->email) {
            logger('Vendor email missing; cannot send credentials', ['vendor_id' => $vendor->id]);
            return;
        }

        $user = $vendor->user ?: User::where('email', $vendor->email)->first();
        if (!$user) {
            $user = User::create([
                'name' => $vendor->contact_name ?: $vendor->business_name,
                'email' => $vendor->email,
                'password' => Hash::make(Str::random(16)), // placeholder until set via link
                'role' => 'vendor',
                'is_active' => true,
            ]);
            $vendor->user()->associate($user);
            $vendor->save();
        } else {
            // Ensure role and activation
            if ($user->role !== 'vendor') { $user->role = 'vendor'; }
            $user->is_active = true;
            if (!$user->name) { $user->name = $vendor->contact_name ?: $vendor->business_name; }
            $user->save();
        }

        // Build a one-time password setup link using cache-backed token
        $token = Str::random(64);
        Cache::put('password_setup:' . $token, ['user_id' => $user->id], now()->addDay());
        $setupUrl = url('/vendor/password/setup/' . $token);
        $loginUrl = url('/vendor/login');

        // Build optional logo URL from settings or env
        $logoUrl = env('MAIL_LOGO_URL');
        try {
            if (!$logoUrl) {
                $logoSet = \App\Models\Setting::get('site_logo');
                if ($logoSet) {
                    $appUrl = rtrim((string) config('app.url', url('/')), '/');
                    $logoUrl = str_starts_with($logoSet, 'http') ? $logoSet : ($appUrl . '/storage/' . ltrim($logoSet, '/'));
                }
            }
        } catch (\Throwable $e) {}

        try {
            Mail::to($user->email)->send(new \App\Mail\VendorCredentialsMail($vendor, $user, null, $loginUrl, $logoUrl, $setupUrl));
            logger('Vendor credentials email sent', ['vendor_id' => $vendor->id, 'user_id' => $user->id]);
        } catch (\Throwable $e) {
            logger('Failed to send vendor credentials email: '.$e->getMessage(), ['vendor_id' => $vendor->id, 'user_id' => $user->id]);
        }
    }

    /**
     * Submit contract for review
     */
    public function submitForReview($token)
    {
        try {
            $contract = VendorContract::with('vendor')->where('contract_token', $token)->firstOrFail();
            
            // Validate that contract is in the correct state for submission
            if ($contract->status !== 'uploaded') {
                return response()->json([
                    'success' => false,
                    'message' => 'Contract is not in the correct state for submission.'
                ], 400);
            }

            // Ensure required fields are completed
            if (!$contract->terms_accepted_at || !$contract->signed_pdf_path) {
                return response()->json([
                    'success' => false,
                    'message' => 'Contract must have terms accepted and signed contract uploaded before submission.'
                ], 400);
            }

            // Update contract status to under review
            $contract->update([
                'status' => 'under_review',
                'submitted_for_review_at' => now()
            ]);

            // TODO: Send notification email to admin team
            // TODO: Send confirmation email to vendor
            
            // Log the submission
            logger("Contract submitted for review: {$contract->contract_token} by vendor {$contract->vendor->business_name}");

            return response()->json([
                'success' => true,
                'message' => 'Contract submitted for review successfully.'
            ]);

        } catch (\Exception $e) {
            logger("Error submitting contract for review: " . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while submitting the contract. Please try again.'
            ], 500);
        }
    }

    /**
     * Download signed contract file for admin (alternative method)
     */
    public function downloadSignedContractById($id)
    {
        try {
            logger("downloadSignedContractById called with ID: {$id}");
            
            $contract = VendorContract::find($id);
            if (!$contract) {
                logger("Contract {$id} not found in database");
                abort(404, "Contract {$id} not found");
            }
            
            logger("Contract {$id} found - Status: {$contract->status}");
            logger("Signed PDF path: " . ($contract->signed_pdf_path ?? 'NULL'));
            
            // Check if signed contract exists
            if (!$contract->signed_pdf_path) {
                logger("No signed PDF path found for contract {$contract->id}");
                abort(404, 'Signed contract not found - no file path recorded');
            }

            // Try multiple possible file locations
            $possiblePaths = [
                storage_path('app/private/' . $contract->signed_pdf_path), // New location: private/contracts/signed/
                storage_path('app/' . $contract->signed_pdf_path), // Old location: contracts/signed/
                storage_path('app/private/contracts/signed/' . basename($contract->signed_pdf_path)), // Just filename in private
                storage_path('app/contracts/signed/' . basename($contract->signed_pdf_path)) // Just filename in old location
            ];
            
            $filePath = null;
            foreach ($possiblePaths as $path) {
                logger("Checking path: {$path}");
                if (file_exists($path)) {
                    $filePath = $path;
                    logger("File found at: {$filePath}");
                    break;
                }
            }
            
            // Check if file exists
            if (!$filePath) {
                logger("File not found in any of the checked locations");
                logger("Checked paths: " . implode(', ', $possiblePaths));
                abort(404, 'Signed contract file not found on disk');
            }

            // Generate a meaningful filename
            $filename = 'signed_contract_' . $contract->vendor->business_name . '_' . $contract->id . '.pdf';
            $filename = preg_replace('/[^A-Za-z0-9_\-\.]/', '_', $filename); // Sanitize filename

            logger("Serving file download: {$filename} from {$filePath}");
            return response()->download($filePath, $filename);
            
        } catch (\Exception $e) {
            logger("Error in downloadSignedContractById: " . $e->getMessage());
            logger("Stack trace: " . $e->getTraceAsString());
            throw $e;
        }
    }

    /**
     * Download signed contract file for admin
     */
    public function downloadSignedContract(VendorContract $contract)
    {
        // Debug logging
        logger("Download signed contract request for contract ID: {$contract->id}");
        logger("Contract status: {$contract->status}");
        logger("Signed PDF path: " . ($contract->signed_pdf_path ?? 'NULL'));
        
        // Check if signed contract exists
        if (!$contract->signed_pdf_path) {
            logger("No signed PDF path found for contract {$contract->id}");
            abort(404, 'Signed contract not found - no file path recorded');
        }

        $filePath = storage_path('app/' . $contract->signed_pdf_path);
        logger("Full file path: {$filePath}");
        
        // Check if file exists
        if (!file_exists($filePath)) {
            logger("File does not exist at path: {$filePath}");
            abort(404, 'Signed contract file not found on disk');
        }

        // Generate a meaningful filename
        $filename = 'signed_contract_' . $contract->vendor->business_name . '_' . $contract->id . '.pdf';
        $filename = preg_replace('/[^A-Za-z0-9_\-\.]/', '_', $filename); // Sanitize filename

        logger("Serving file download: {$filename}");
        return response()->download($filePath, $filename);
    }

    /**
     * Download signed contract for Sales users (approved only)
     */
    public function downloadSignedContractForSales($id)
    {
        // Ensure only approved contracts are downloadable by Sales
        $contract = VendorContract::with('vendor')->findOrFail($id);
        if (strtolower((string)$contract->status) !== 'approved') {
            abort(403, 'Only approved contracts can be downloaded.');
        }

        // Reuse the robust by-id downloader which resolves multiple paths
        return $this->downloadSignedContractById($id);
    }
}
