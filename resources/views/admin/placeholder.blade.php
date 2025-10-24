<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} - Toonga Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div id="app">
        <admin-layout 
            page-title="{{ $title }}"
            page-description="{{ $description }}"
            active-page="{{ $title }}"
        >
            <!-- Page Content -->
            <div class="max-w-7xl mx-auto">
                <!-- Coming Soon Card -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-8 text-center">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-900 mb-2">{{ $title }}</h2>
                    <p class="text-gray-600 mb-6">{{ $description }}</p>
                    <div class="inline-flex items-center px-4 py-2 bg-blue-50 text-blue-700 rounded-lg">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Coming Soon
                    </div>
                </div>

                <!-- Feature Preview -->
                <div class="mt-8 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @if($title === 'Vendor Management')
                        <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
                            <h3 class="font-semibold text-gray-900 mb-2">Vendor Registrations</h3>
                            <p class="text-gray-600 text-sm">Review and approve new vendor applications</p>
                        </div>
                        <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
                            <h3 class="font-semibold text-gray-900 mb-2">Performance Tracking</h3>
                            <p class="text-gray-600 text-sm">Monitor vendor sales and commission rates</p>
                        </div>
                        <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
                            <h3 class="font-semibold text-gray-900 mb-2">Payment Management</h3>
                            <p class="text-gray-600 text-sm">Handle vendor payouts and financial reporting</p>
                        </div>
                    @elseif($title === 'Product Listings')
                        <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
                            <h3 class="font-semibold text-gray-900 mb-2">Product Approvals</h3>
                            <p class="text-gray-600 text-sm">Review and approve new product listings</p>
                        </div>
                        <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
                            <h3 class="font-semibold text-gray-900 mb-2">Inventory Management</h3>
                            <p class="text-gray-600 text-sm">Track stock levels and availability</p>
                        </div>
                        <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
                            <h3 class="font-semibold text-gray-900 mb-2">Featured Products</h3>
                            <p class="text-gray-600 text-sm">Manage highlighted and promoted items</p>
                        </div>
                    @else
                        <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
                            <h3 class="font-semibold text-gray-900 mb-2">Feature 1</h3>
                            <p class="text-gray-600 text-sm">Advanced functionality coming soon</p>
                        </div>
                        <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
                            <h3 class="font-semibold text-gray-900 mb-2">Feature 2</h3>
                            <p class="text-gray-600 text-sm">Comprehensive management tools</p>
                        </div>
                        <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
                            <h3 class="font-semibold text-gray-900 mb-2">Feature 3</h3>
                            <p class="text-gray-600 text-sm">Real-time reporting and analytics</p>
                        </div>
                    @endif
                </div>
            </div>
        </admin-layout>
    </div>
</body>
</html>