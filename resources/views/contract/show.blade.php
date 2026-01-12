<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vendor Contract - {{ $vendor->business_name }}</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body class="bg-gray-50">
    <div class="min-h-screen">
        <!-- Header -->
        <div class="bg-white shadow-sm border-b">
            <div class="max-w-4xl mx-auto px-6 py-4">
                <div class="flex items-center">
                    <img src="{{ asset('img/logo.png') }}" alt="Toonga" class="h-8 w-auto mr-3">
                    <h1 class="text-xl font-semibold text-gray-900">Vendor Partnership Contract</h1>
                </div>
            </div>
        </div>

        <div class="max-w-4xl mx-auto px-6 py-8">
            @if($contract->isExpired())
                <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-red-800">Contract Expired</h3>
                            <p class="text-sm text-red-700 mt-1">This contract link has expired. Please contact support for assistance.</p>
                        </div>
                    </div>
                </div>
            @else
                <!-- Contract Progress -->
                <div class="bg-white rounded-lg shadow-sm border mb-6">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h2 class="text-lg font-medium text-gray-900">Contract Progress</h2>
                    </div>
                    <div class="px-6 py-4">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-4">
                                <div class="flex items-center {{ $contract->status === 'pending' ? 'text-yellow-600' : 'text-green-600' }}">
                                    <div class="w-8 h-8 rounded-full {{ $contract->status === 'pending' ? 'bg-yellow-100 border-2 border-yellow-600' : 'bg-green-100' }} flex items-center justify-center">
                                        @if($contract->status === 'pending')
                                            <span class="text-sm font-semibold">1</span>
                                        @else
                                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                            </svg>
                                        @endif
                                    </div>
                                    <span class="ml-2 text-sm font-medium">Review Terms</span>
                                </div>
                                
                                <div class="flex items-center {{ $contract->terms_accepted_at ? 'text-green-600' : 'text-gray-400' }}">
                                    <div class="w-8 h-8 rounded-full {{ $contract->terms_accepted_at ? 'bg-green-100' : 'bg-gray-100' }} flex items-center justify-center">
                                        @if($contract->terms_accepted_at)
                                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                            </svg>
                                        @else
                                            <span class="text-sm font-semibold text-gray-500">2</span>
                                        @endif
                                    </div>
                                    <span class="ml-2 text-sm font-medium">Accept Terms</span>
                                </div>
                                
                                <div class="flex items-center {{ $contract->signed_pdf_path ? 'text-green-600' : 'text-gray-400' }}">
                                    <div class="w-8 h-8 rounded-full {{ $contract->signed_pdf_path ? 'bg-green-100' : 'bg-gray-100' }} flex items-center justify-center">
                                        @if($contract->signed_pdf_path)
                                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                            </svg>
                                        @else
                                            <span class="text-sm font-semibold text-gray-500">3</span>
                                        @endif
                                    </div>
                                    <span class="ml-2 text-sm font-medium">Upload Signed Contract</span>
                                </div>
                                
                                <div class="flex items-center {{ $contract->status === 'approved' ? 'text-green-600' : 'text-gray-400' }}">
                                    <div class="w-8 h-8 rounded-full {{ $contract->status === 'approved' ? 'bg-green-100' : 'bg-gray-100' }} flex items-center justify-center">
                                        @if($contract->status === 'approved')
                                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                            </svg>
                                        @else
                                            <span class="text-sm font-semibold text-gray-500">4</span>
                                        @endif
                                    </div>
                                    <span class="ml-2 text-sm font-medium">Final Approval</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Vendor Details -->
                <div class="bg-white rounded-lg shadow-sm border mb-6">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h2 class="text-lg font-medium text-gray-900">Vendor Information</h2>
                    </div>
                    <div class="px-6 py-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Business Name</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $vendor->business_name }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Contact Person</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $vendor->contact_name }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Email</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $vendor->email }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Phone</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $vendor->phone }}</dd>
                            </div>
                            @if($vendor->website)
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Website</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $vendor->website }}</dd>
                            </div>
                            @endif
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Commission Rate</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $vendor->commission_rate }}%</dd>
                            </div>
                        </div>
                    </div>
                </div>

                @if(!$contract->terms_accepted_at)
                    <!-- Contract Terms -->
                    <div class="bg-white rounded-lg shadow-sm border mb-6">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h2 class="text-lg font-medium text-gray-900">
                                {{ $termsSettings['terms_title'] ?? 'Partnership Terms & Conditions' }}
                            </h2>
                            @if(isset($termsSettings['terms_version']) || isset($termsSettings['effective_date']))
                                <div class="flex items-center space-x-4 mt-2 text-sm text-gray-500">
                                    @if(isset($termsSettings['terms_version']))
                                        <span>Version {{ $termsSettings['terms_version'] }}</span>
                                    @endif
                                    @if(isset($termsSettings['effective_date']))
                                        <span>Effective {{ \Carbon\Carbon::parse($termsSettings['effective_date'])->format('F j, Y') }}</span>
                                    @endif
                                </div>
                            @endif
                        </div>
                        <div class="px-6 py-4">
                            <div class="prose max-w-none">
                                @if(isset($termsSettings['terms_content']))
                                    {!! $termsSettings['terms_content'] !!}
                                @else
                                    <h3>1. Partnership Agreement</h3>
                                    <p>This agreement establishes a partnership between {{ $vendor->business_name }} and Toonga for the purpose of providing products/services to our customers.</p>
                                    
                                    <h3>2. Commission Structure</h3>
                                    <p>The vendor will receive a commission of {{ $vendor->commission_rate }}% on all sales generated through the Toonga platform.</p>
                                    
                                    <h3>3. Terms of Service</h3>
                                    <ul>
                                        <li>Vendor agrees to provide quality products/services as described</li>
                                        <li>Vendor will honor all bookings made through the platform</li>
                                        <li>Commission payments will be made monthly</li>
                                        <li>Either party may terminate this agreement with 30 days notice</li>
                                    </ul>
                                @endif
                            </div>
                            
                            <div class="mt-8 pt-6 border-t border-gray-200">
                                <form id="acceptTermsForm" action="{{ route('contract.accept-terms', $contract->contract_token) }}" method="POST">
                                    @csrf
                                    <div class="flex items-center">
                                        <input id="agreeTerms" name="agree_terms" type="checkbox" class="h-4 w-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500" required>
                                        <label for="agreeTerms" class="ml-2 block text-sm text-gray-900">
                                            {{ $termsSettings['acceptance_text'] ?? 'I have read, understood, and agree to the terms and conditions outlined above.' }}
                                        </label>
                                    </div>
                                    <div class="mt-4 flex items-center space-x-3">
                                        <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors duration-200">
                                            <i class="fas fa-check mr-2"></i>Accept Terms & Continue
                                        </button>
                                        <span class="text-sm text-gray-500">Step 2 of 4</span>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                @else
                    <!-- Contract Upload Section -->
                    @if(!$contract->signed_pdf_path)
                        <div class="bg-white rounded-lg shadow-sm border mb-6">
                            <div class="px-6 py-4 border-b border-gray-200">
                                <h2 class="text-lg font-medium text-gray-900">Download & Sign Contract</h2>
                            </div>
                            <div class="px-6 py-4">
                                <p class="text-gray-600 mb-4">Please download the contract, sign it, and upload the signed version.</p>
                                
                                <div class="mb-6">
                                    <a href="{{ route('contract.download-pdf', $contract->contract_token) }}" 
                                       class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                        <svg class="mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                        </svg>
                                        Download Contract PDF
                                    </a>
                                </div>
                                
                                <form id="uploadContractForm" action="{{ route('contract.upload-signed', $contract->contract_token) }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <div class="mb-4">
                                        <label for="signed_contract" class="block text-sm font-medium text-gray-700">Upload Signed Contract</label>
                                        <input type="file" 
                                               id="signed_contract" 
                                               name="signed_contract" 
                                               accept=".pdf"
                                               class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100"
                                               required>
                                        <p class="mt-1 text-xs text-gray-500">PDF files only, maximum 10MB</p>
                                    </div>
                                    
                                    <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 focus:ring-2 focus:ring-green-500 focus:ring-offset-2">
                                        Upload Signed Contract
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <!-- Review and Submit Stage -->
                        @if($contract->status === 'uploaded')
                            <div class="bg-white rounded-lg shadow-sm border mb-6">
                                <div class="px-6 py-4 border-b border-gray-200">
                                    <h2 class="text-lg font-medium text-gray-900">Review & Submit</h2>
                                    <p class="text-sm text-gray-500 mt-1">Review your information and submit for approval</p>
                                </div>
                                <div class="px-6 py-4 space-y-6">
                                    <!-- Progress Indicator -->
                                    <div class="flex items-center justify-center mb-6">
                                        <span class="text-sm text-blue-600 font-medium">Step 4 of 4 - Final Review</span>
                                    </div>

                                    <!-- Review Summary -->
                                    <div class="bg-gray-50 rounded-lg p-4">
                                        <h3 class="text-md font-medium text-gray-900 mb-4">Contract Summary</h3>
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                                            <div>
                                                <span class="font-medium text-gray-700">Business:</span>
                                                <span class="text-gray-900">{{ $vendor->business_name }}</span>
                                            </div>
                                            <div>
                                                <span class="font-medium text-gray-700">Contact:</span>
                                                <span class="text-gray-900">{{ $vendor->contact_name }}</span>
                                            </div>
                                            <div>
                                                <span class="font-medium text-gray-700">Email:</span>
                                                <span class="text-gray-900">{{ $vendor->email }}</span>
                                            </div>
                                            <div>
                                                <span class="font-medium text-gray-700">Commission Rate:</span>
                                                <span class="text-gray-900">{{ $vendor->commission_rate }}%</span>
                                            </div>
                                            <div>
                                                <span class="font-medium text-gray-700">Terms Accepted:</span>
                                                <span class="text-green-600">✓ {{ $contract->terms_accepted_at->format('M j, Y') }}</span>
                                            </div>
                                            <div>
                                                <span class="font-medium text-gray-700">Contract Uploaded:</span>
                                                <span class="text-green-600">✓ {{ $contract->contract_uploaded_at->format('M j, Y') }}</span>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Uploaded Contract Preview -->
                                    <div class="bg-blue-50 rounded-lg p-4">
                                        <h4 class="font-medium text-gray-900 mb-2">Uploaded Contract</h4>
                                        <div class="flex items-center justify-between">
                                            <div class="flex items-center">
                                                <svg class="h-8 w-8 text-red-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                                </svg>
                                                <div>
                                                    <p class="text-sm font-medium text-gray-900">Signed Contract.pdf</p>
                                                    <p class="text-xs text-gray-500">Uploaded {{ $contract->contract_uploaded_at->diffForHumans() }}</p>
                                                </div>
                                            </div>
                                            <a href="/storage/{{ $contract->signed_pdf_path }}" 
                                               target="_blank"
                                               class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                                View File
                                            </a>
                                        </div>
                                    </div>

                                    <!-- Final Confirmation -->
                                    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                                        <div class="flex">
                                            <div class="flex-shrink-0">
                                                <svg class="h-5 w-5 text-yellow-400" viewBox="0 0 20 20" fill="currentColor">
                                                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                                                </svg>
                                            </div>
                                            <div class="ml-3">
                                                <h3 class="text-sm font-medium text-yellow-800">
                                                    Ready to Submit?
                                                </h3>
                                                <div class="mt-2 text-sm text-yellow-700">
                                                    <p>Please review all information above. Once you submit, your contract will be sent to our team for final approval. You'll receive an email notification with the approval status.</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Submit Button -->
                                    <form id="submitForReviewForm" action="{{ route('contract.submit-for-review', $contract->contract_token) }}" method="POST">
                                        @csrf
                                        <div class="flex items-center space-x-4">
                                            <button type="submit" 
                                                    class="bg-blue-600 text-white px-8 py-3 rounded-lg hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors duration-200 font-medium">
                                                <i class="fas fa-paper-plane mr-2"></i>Submit for Review
                                            </button>
                                            <div class="text-sm text-gray-500">
                                                <p>This will send your contract to Toonga for approval</p>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        @else
                            <!-- Contract Submitted -->
                            <div class="bg-green-50 border border-green-200 rounded-lg p-6">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0">
                                        <svg class="h-5 w-5 text-green-400" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                    <div class="ml-3">
                                        <h3 class="text-sm font-medium text-green-800">Contract Submitted Successfully</h3>
                                        <div class="mt-2 text-sm text-green-700">
                                            <p>Your signed contract has been submitted and is now under review by our team. You will receive an email notification once the contract is approved.</p>
                                            @if($contract->status === 'approved')
                                                <p class="mt-2 font-medium">✅ Contract has been approved! Welcome to the Toonga partner network.</p>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endif
                @endif
            @endif
        </div>
    </div>

    <script>
        // Add form submission handling
        document.addEventListener('DOMContentLoaded', function() {
            const acceptForm = document.getElementById('acceptTermsForm');
            const uploadForm = document.getElementById('uploadContractForm');
            
            if (acceptForm) {
                acceptForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    
                    const formData = new FormData(this);
                    
                    fetch(this.action, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            window.location.reload();
                        } else {
                            window.Toast?.error('Error: ' + (data.message || 'Failed to accept terms'));
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        window.Toast?.error('An error occurred while processing your request.');
                    });
                });
            }
            
            if (uploadForm) {
                uploadForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    
                    const formData = new FormData(this);
                    
                    fetch(this.action, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            window.location.reload();
                        } else {
                            window.Toast?.error('Error: ' + (data.message || 'Failed to upload contract'));
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        window.Toast?.error('An error occurred while uploading the contract.');
                    });
                });
            }

            // Submit for review form
            const submitForReviewForm = document.getElementById('submitForReviewForm');
            if (submitForReviewForm) {
                submitForReviewForm.addEventListener('submit', async function(e) {
                    e.preventDefault();
                    
                    const submitBtn = this.querySelector('button[type="submit"]');
                    
                    // Show confirmation dialog
                    const ok = await window.AppConfirm?.('Submit your contract for review? This action cannot be undone.');
                    if (!ok) return;
                    
                    // Show loading state
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Submitting...';
                    
                    const formData = new FormData(this);
                    
                    fetch(this.action, {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            window.location.reload();
                        } else {
                            window.Toast?.error('Error submitting contract: ' + (data.message || 'Unknown error'));
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        window.Toast?.error('Error submitting contract. Please try again.');
                    })
                    .finally(() => {
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = '<i class="fas fa-paper-plane mr-2"></i>Submit for Review';
                    });
                });
            }
        });
    </script>
</body>
</html>
