<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contract Rejected - Toonga Marketplace</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-50 min-h-screen">
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-2xl mx-auto">
            <!-- Header -->
            <div class="text-center mb-8">
                <div class="flex justify-center mb-4">
                    <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-times text-2xl text-red-600"></i>
                    </div>
                </div>
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Contract Rejected</h1>
                <p class="text-gray-600">Unfortunately, your vendor application has been rejected.</p>
            </div>

            <!-- Contract Details Card -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Application Details</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Business Name</label>
                        <p class="text-gray-900">{{ $vendor->business_name }}</p>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Contact Person</label>
                        <p class="text-gray-900">{{ $vendor->contact_person }}</p>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                        <p class="text-gray-900">{{ $vendor->email }}</p>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                            <i class="fas fa-times mr-1"></i>
                            Rejected
                        </span>
                    </div>
                </div>

                @if($contract->rejection_reason)
                <div class="mt-4 pt-4 border-t border-gray-200">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Rejection Reason</label>
                    <div class="bg-red-50 border border-red-200 rounded-md p-3">
                        <p class="text-red-800">{{ $contract->rejection_reason }}</p>
                    </div>
                </div>
                @endif

                @if($contract->contract_approved_at)
                <div class="mt-4 pt-4 border-t border-gray-200">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Rejection Date</label>
                    <p class="text-gray-900">{{ $contract->contract_approved_at->format('F d, Y \a\t g:i A') }}</p>
                </div>
                @endif
            </div>

            <!-- Next Steps -->
            <div class="bg-orange-50 rounded-lg p-6 mb-6">
                <h3 class="text-lg font-semibold text-orange-900 mb-3">
                    <i class="fas fa-lightbulb mr-2"></i>
                    What You Can Do Next
                </h3>
                <ul class="text-orange-800 space-y-2">
                    <li class="flex items-start">
                        <i class="fas fa-edit mr-2 mt-1 text-sm"></i>
                        <span>Review the rejection reason and address any concerns</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-redo mr-2 mt-1 text-sm"></i>
                        <span>You may reapply once you've addressed the issues mentioned</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-phone mr-2 mt-1 text-sm"></i>
                        <span>Contact our support team if you need clarification</span>
                    </li>
                </ul>
            </div>

            <!-- Action Buttons -->
            <div class="text-center space-y-3">
                <a href="/" class="inline-flex items-center px-6 py-3 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700 transition-colors duration-200">
                    <i class="fas fa-home mr-2"></i>
                    Go to Homepage
                </a>
                
                <div class="text-sm text-gray-500">
                    <p>Questions? Contact our support team at <a href="mailto:support@toonga.com" class="text-blue-600 hover:text-blue-800">support@toonga.com</a></p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>