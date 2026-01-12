<template>
    <AdminLayout>
        <div class="space-y-6">
            <!-- Header -->
            <div class="sm:flex sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Rewards Configuration</h1>
                    <p class="mt-2 text-sm text-gray-700">Manage miles conversion rates, cashback settings, and reward configurations</p>
                </div>
                <div class="mt-4 sm:mt-0">
                    <button @click="loadData" class="btn btn-primary">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                        </svg>
                        Refresh
                    </button>
                </div>
            </div>

            <!-- Tabs -->
            <div class="border-b border-gray-200">
                <nav class="-mb-px flex space-x-8">
                    <button 
                        v-for="tab in tabs" 
                        :key="tab.id"
                        @click="activeTab = tab.id"
                        :class="[
                            'py-2 px-1 border-b-2 font-medium text-sm',
                            activeTab === tab.id 
                                ? 'border-blue-500 text-blue-600' 
                                : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'
                        ]"
                    >
                        {{ tab.name }}
                    </button>
                </nav>
            </div>

            <!-- Settings Tab -->
            <div v-show="activeTab === 'settings'" class="space-y-6">
                <div class="bg-white shadow rounded-lg">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h2 class="text-lg font-medium text-gray-900">Reward Settings</h2>
                        <p class="text-sm text-gray-500">Configure rates and limits for the rewards system</p>
                    </div>
                    <form @submit.prevent="updateSettings" class="p-4 space-y-4">
                        <!-- Conversion Rate Overview Card -->
                        <div class="bg-gradient-to-r from-blue-50 to-indigo-50 border border-blue-200 rounded-lg p-6 mb-6">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h3 class="text-lg font-semibold text-blue-900">Current Conversion Rate</h3>
                                    <p class="text-sm text-blue-700 mt-1">How customers earn miles from their spending</p>
                                </div>
                                <div class="text-right">
                                    <div v-if="hasSetting('miles_conversion_rate')" class="text-3xl font-bold text-blue-900">
                                        RWF {{ formatNumber(settings.miles_conversion_rate) }} = 1 Mile
                                    </div>
                                    <p v-if="hasSetting('miles_conversion_rate')" class="text-sm text-blue-600 mt-1">
                                        Spend RWF {{ formatNumber(settings.miles_conversion_rate) }} to earn 1 mile
                                    </p>
                                    <p v-else class="text-sm text-blue-600 mt-1">
                                        Set a conversion rate to enable miles.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Currency to Miles Conversion -->
                            <div class="bg-white border border-gray-200 rounded-lg p-4">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    <span class="flex items-center">
                                        <svg class="w-4 h-4 mr-2 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                                        </svg>
                                        Currency to Miles Conversion
                                    </span>
                                </label>
                                <div class="mt-1 relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center">
                                        <span class="text-gray-500 text-sm font-medium">RWF</span>
                                    </div>
                                    <input 
                                        type="number" 
                                        step="1" 
                                        min="1"
                                        v-model="settings.miles_conversion_rate"
                                        class="input pl-12 pr-20 text-lg font-semibold"
                                        placeholder="1000"
                                    >
                                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
                                        <span class="text-gray-500 text-sm font-medium">= 1 Mile</span>
                                    </div>
                                </div>
                                <div class="mt-2 p-3 bg-green-50 rounded-md">
                                    <p v-if="hasSetting('miles_conversion_rate')" class="text-xs text-green-700">
                                        Customer spends RWF {{ formatNumber(settings.miles_conversion_rate) }} → earns 1 mile
                                    </p>
                                </div>
                            </div>

                            <!-- Default Cashback Percentage -->
                            <div class="bg-white border border-gray-200 rounded-lg p-4">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    <span class="flex items-center">
                                        <svg class="w-4 h-4 mr-2 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                                        </svg>
                                        Default Cashback Percentage
                                    </span>
                                </label>
                                <div class="mt-1 relative">
                                    <input 
                                        type="number" 
                                        step="0.1" 
                                        min="0"
                                        max="100"
                                        v-model="settings.cashback_percentage"
                                        class="input pr-12 text-lg font-semibold"
                                        placeholder="2.0"
                                    >
                                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
                                        <span class="text-gray-500 text-sm font-medium">%</span>
                                    </div>
                                </div>
                                <div class="mt-2 p-3 bg-purple-50 rounded-md">
                                    <p v-if="hasSetting('cashback_percentage')" class="text-xs text-purple-700">
                                        {{ settings.cashback_percentage }}% cashback on RWF 10,000 = RWF {{ formatNumber(Number(settings.cashback_percentage) * 100) }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">

                            <!-- Miles Redemption Value -->
                            <div class="bg-white border border-gray-200 rounded-lg p-4">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    <span class="flex items-center">
                                        <svg class="w-4 h-4 mr-2 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                                        </svg>
                                        Miles Redemption Value
                                    </span>
                                </label>
                                <div class="mt-1 relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center">
                                        <span class="text-gray-500 text-sm font-medium">1 Mile = RWF</span>
                                    </div>
                                    <input 
                                        type="number" 
                                        step="0.001" 
                                        min="0"
                                        v-model="settings.miles_to_currency_rate"
                                        class="input pl-24 text-lg font-semibold"
                                        placeholder="10"
                                    >
                                </div>
                                <div class="mt-2 p-3 bg-yellow-50 rounded-md">
                                    <p v-if="hasSetting('miles_to_currency_rate')" class="text-xs text-yellow-700">
                                        1 mile = RWF {{ settings.miles_to_currency_rate }}
                                    </p>
                                </div>
                            </div>

                            <!-- Minimum Redemption Miles -->
                            <div class="bg-white border border-gray-200 rounded-lg p-4">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    <span class="flex items-center">
                                        <svg class="w-4 h-4 mr-2 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                                        </svg>
                                        Minimum Redemption Miles
                                    </span>
                                </label>
                                <div class="mt-1 relative">
                                    <input 
                                        type="number" 
                                        min="1"
                                        v-model="settings.minimum_redemption_miles"
                                        class="input pr-16 text-lg font-semibold"
                                        placeholder="1000"
                                    >
                                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
                                        <span class="text-gray-500 text-sm font-medium">miles</span>
                                    </div>
                                </div>
                                <div class="mt-2 p-3 bg-red-50 rounded-md">
                                    <p v-if="hasSetting('minimum_redemption_miles') && hasSetting('miles_to_currency_rate')" class="text-xs text-red-700">
                                        Minimum to redeem: {{ formatNumber(settings.minimum_redemption_miles) }} miles = RWF {{ formatNumber(Number(settings.minimum_redemption_miles) * Number(settings.miles_to_currency_rate)) }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Advanced Settings Section -->
                        <div class="mt-8 border-t border-gray-200 pt-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Advanced Settings</h3>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <!-- Maximum Cashback Percentage -->
                            <div class="bg-white border border-gray-200 rounded-lg p-4">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Maximum Cashback %</label>
                                <div class="mt-1 relative">
                                    <input 
                                        type="number" 
                                        step="0.1" 
                                        min="0"
                                        max="100"
                                        v-model="settings.maximum_cashback_percentage"
                                        class="input pr-8"
                                        placeholder="10.0"
                                    >
                                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
                                        <span class="text-gray-500 text-sm">%</span>
                                    </div>
                                </div>
                                <p class="text-xs text-gray-500 mt-1">Maximum allowed cashback percentage</p>
                            </div>

                            <!-- Partner Commission Rate -->
                            <div class="bg-white border border-gray-200 rounded-lg p-4">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Partner Commission %</label>
                                <div class="mt-1 relative">
                                    <input 
                                        type="number" 
                                        step="0.1" 
                                        min="0"
                                        max="100"
                                        v-model="settings.partner_commission_rate"
                                        class="input pr-8"
                                        placeholder="5.0"
                                    >
                                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
                                        <span class="text-gray-500 text-sm">%</span>
                                    </div>
                                </div>
                                <p class="text-xs text-gray-500 mt-1">Commission rate for partners</p>
                            </div>

                            <!-- Vendor Commission Rate -->
                            <div class="bg-white border border-gray-200 rounded-lg p-4">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Vendor Commission %</label>
                                <div class="mt-1 relative">
                                    <input 
                                        type="number" 
                                        step="0.1" 
                                        min="0"
                                        max="100"
                                        v-model="settings.vendor_commission_rate"
                                        class="input pr-8"
                                        placeholder="3.0"
                                    >
                                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
                                        <span class="text-gray-500 text-sm">%</span>
                                    </div>
                                </div>
                                <p class="text-xs text-gray-500 mt-1">Commission rate for vendors</p>
                            </div>
                        </div>

                        <!-- Reward Expiry Section -->
                        <div class="mt-6">
                            <div class="bg-white border border-gray-200 rounded-lg p-4">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    <span class="flex items-center">
                                        <svg class="w-4 h-4 mr-2 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        Miles Expiry Period
                                    </span>
                                </label>
                                <div class="mt-1 relative">
                                    <input 
                                        type="number" 
                                        min="1"
                                        v-model="settings.reward_expiry_days"
                                        class="input pr-12 text-lg font-semibold"
                                        placeholder="365"
                                    >
                                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
                                        <span class="text-gray-500 text-sm font-medium">days</span>
                                    </div>
                                </div>
                                <div class="mt-2 p-3 bg-orange-50 rounded-md">
                                    <p v-if="hasSetting('reward_expiry_days')" class="text-xs text-orange-700">
                                        Miles will expire after {{ settings.reward_expiry_days }} days from earning date
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex justify-end">
                        <button type="submit" :disabled="savingSettings" class="btn btn-primary btn-lg">
                            <svg v-if="savingSettings" class="animate-spin w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            <svg v-else class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            {{ savingSettings ? 'Saving Settings...' : 'Save Reward Settings' }}
                        </button>
                    </div>
                </form>
                </div>
            </div>

            <!-- Analytics Tab -->
            <div v-show="activeTab === 'analytics'" class="space-y-6">
                <!-- Overview Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div v-if="hasKey(analytics.overview, 'users_with_miles')" class="bg-white overflow-hidden shadow rounded-lg">
                        <div class="p-5">
                            <div class="flex items-center">
                                <div class="flex-shrink-0">
                                    <svg class="h-6 w-6 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z" />
                                    </svg>
                                </div>
                                <div class="ml-5 w-0 flex-1">
                                    <dl>
                                        <dt class="text-sm font-medium text-gray-500 truncate">Users with Miles</dt>
                                        <dd class="text-lg font-medium text-gray-900">{{ analytics.overview.users_with_miles }}</dd>
                                    </dl>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div v-if="hasKey(analytics.overview, 'total_miles_issued')" class="bg-white overflow-hidden shadow rounded-lg">
                        <div class="p-5">
                            <div class="flex items-center">
                                <div class="flex-shrink-0">
                                    <svg class="h-6 w-6 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                                    </svg>
                                </div>
                                <div class="ml-5 w-0 flex-1">
                                    <dl>
                                        <dt class="text-sm font-medium text-gray-500 truncate">Total Miles Issued</dt>
                                        <dd class="text-lg font-medium text-gray-900">{{ formatNumber(analytics.overview.total_miles_issued) }}</dd>
                                    </dl>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div v-if="hasKey(analytics.overview, 'total_miles_balance')" class="bg-white overflow-hidden shadow rounded-lg">
                        <div class="p-5">
                            <div class="flex items-center">
                                <div class="flex-shrink-0">
                                    <svg class="h-6 w-6 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1" />
                                    </svg>
                                </div>
                                <div class="ml-5 w-0 flex-1">
                                    <dl>
                                        <dt class="text-sm font-medium text-gray-500 truncate">Total Miles Balance</dt>
                                        <dd class="text-lg font-medium text-gray-900">{{ formatNumber(analytics.overview.total_miles_balance) }}</dd>
                                    </dl>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Top Users -->
                <div class="bg-white shadow rounded-lg">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h2 class="text-lg font-medium text-gray-900">Top Users by Miles</h2>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Miles</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Available</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Used</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <tr v-for="user in analytics.top_users" :key="user.email">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div>
                                            <div class="text-sm font-medium text-gray-900">{{ user.name }}</div>
                                            <div class="text-sm text-gray-500">{{ user.email }}</div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ formatNumber(user.total_miles) }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ formatNumber(user.available_miles) }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ formatNumber(user.used_miles) }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Users Tab -->
            <div v-show="activeTab === 'users'" class="space-y-6">
                <!-- Users Management -->
                <div class="bg-white shadow rounded-lg">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <div class="flex justify-between items-center">
                            <h2 class="text-lg font-medium text-gray-900">Users with Miles</h2>
                            <button @click="showAddMilesModal = true" class="btn btn-primary">
                                Add Miles
                            </button>
                        </div>
                    </div>
                    
                    <!-- Search and Filters -->
                    <div class="p-6 border-b border-gray-200">
                        <div class="flex space-x-4">
                            <div class="flex-1">
                                <input 
                                    v-model="userSearch" 
                                    @input="searchUsers"
                                    type="text" 
                                    placeholder="Search users..."
                                    class="input"
                                >
                            </div>
                        </div>
                    </div>

                    <!-- Users Table -->
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Miles</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Available</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Used</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <tr v-for="userMiles in users.data" :key="userMiles.id">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div>
                                            <div class="text-sm font-medium text-gray-900">{{ userMiles.user.name }}</div>
                                            <div class="text-sm text-gray-500">{{ userMiles.user.email }}</div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ formatNumber(userMiles.total_miles) }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ formatNumber(userMiles.available_miles) }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ formatNumber(userMiles.used_miles) }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <button @click="selectUserForMiles(userMiles.user)" class="text-indigo-600 hover:text-indigo-900 mr-3">
                                            Manage
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div v-if="users.last_page > 1" class="px-6 py-4 border-t border-gray-200">
                        <div class="flex justify-between items-center">
                            <button 
                                @click="loadUsers(users.current_page - 1)"
                                :disabled="users.current_page === 1"
                                class="btn btn-secondary"
                            >
                                Previous
                            </button>
                            <span class="text-sm text-gray-700">
                                Page {{ users.current_page }} of {{ users.last_page }}
                            </span>
                            <button 
                                @click="loadUsers(users.current_page + 1)"
                                :disabled="users.current_page === users.last_page"
                                class="btn btn-secondary"
                            >
                                Next
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Mile Batches Tab -->
            <div v-show="activeTab === 'batches'" class="space-y-6">
                <!-- Header with Statistics -->
                <div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-lg shadow-lg p-6 text-white">
                    <div class="flex items-center justify-between">
                        <div>
                            <h2 class="text-2xl font-bold">Users with Miles Overview</h2>
                            <p class="text-blue-100 mt-1">View all users with miles and track expiring miles for {{ currentMonth }}</p>
                        </div>
                        <div v-if="hasKey(usersMilesSummary.summary, 'total_users_with_miles')" class="text-right">
                            <div class="text-3xl font-bold">{{ usersMilesSummary.summary.total_users_with_miles }}</div>
                            <div class="text-blue-100 text-sm">Users with Miles</div>
                        </div>
                    </div>
                </div>

                <!-- Summary Cards -->
                <div v-if="usersMilesSummary.summary" class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div v-if="hasKey(usersMilesSummary.summary, 'total_miles_across_users')" class="bg-gradient-to-br from-green-50 to-green-100 border-l-4 border-green-400 rounded-lg p-6 shadow-md">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="ml-4">
                                <h4 class="text-lg font-semibold text-green-800">Total Available Miles</h4>
                                <p class="text-2xl font-bold text-green-900">{{ formatNumber(usersMilesSummary.summary.total_miles_across_users) }}</p>
                                <p class="text-sm text-green-700">across all users</p>
                            </div>
                        </div>
                    </div>
                    
                    <div v-if="hasKey(usersMilesSummary.summary, 'total_expiring_this_month')" class="bg-gradient-to-br from-yellow-50 to-yellow-100 border-l-4 border-yellow-400 rounded-lg p-6 shadow-md">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center">
                                    <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="ml-4">
                                <h4 class="text-lg font-semibold text-yellow-800">Expiring This Month</h4>
                                <p class="text-2xl font-bold text-yellow-900">{{ formatNumber(usersMilesSummary.summary.total_expiring_this_month) }}</p>
                                <p class="text-sm text-yellow-700">miles at risk</p>
                            </div>
                        </div>
                    </div>
                    
                    <div v-if="hasKey(usersMilesSummary.summary, 'current_month')" class="bg-gradient-to-br from-blue-50 to-blue-100 border-l-4 border-blue-400 rounded-lg p-6 shadow-md">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3a4 4 0 118 0v4m-8 0h8m-8 0H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-1"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="ml-4">
                                <h4 class="text-lg font-semibold text-blue-800">Current Period</h4>
                                <p class="text-2xl font-bold text-blue-900">{{ usersMilesSummary.summary.current_month }}</p>
                                <p class="text-sm text-blue-700">tracking period</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Users Miles Table -->
                <div class="bg-white shadow-xl rounded-xl border border-gray-100 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                        <div class="flex justify-between items-center">
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                                    <svg class="w-5 h-5 mr-2 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                    All Users with Miles
                                </h3>
                                <p class="text-sm text-gray-600">Overview of miles balances and current month expiration risk</p>
                            </div>
                            <button @click="loadUsersMilesSummary" :disabled="loadingUsersMiles" class="btn btn-primary">
                                <svg v-if="loadingUsersMiles" class="animate-spin w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                <svg v-else class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                </svg>
                                {{ loadingUsersMiles ? 'Loading...' : 'Refresh' }}
                            </button>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        <div class="flex items-center">
                                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                            </svg>
                                            User Information
                                        </div>
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        <div class="flex items-center">
                                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                                            </svg>
                                            Miles Summary
                                        </div>
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        <div class="flex items-center">
                                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                                            </svg>
                                            Expiring This Month
                                        </div>
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        <div class="flex items-center">
                                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                            </svg>
                                            Risk Level
                                        </div>
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <tr v-if="loadingUsersMiles">
                                    <td colspan="4" class="px-6 py-12 text-center">
                                        <div class="flex flex-col items-center justify-center">
                                            <svg class="animate-spin w-8 h-8 text-blue-600 mb-3" fill="none" viewBox="0 0 24 24">
                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                            </svg>
                                            <div class="text-gray-500 font-medium">Loading users miles data...</div>
                                            <div class="text-gray-400 text-sm">Please wait while we fetch the information</div>
                                        </div>
                                    </td>
                                </tr>
                                <tr v-else-if="!usersMilesSummary.users || usersMilesSummary.users.length === 0">
                                    <td colspan="4" class="px-6 py-12 text-center">
                                        <div class="flex flex-col items-center justify-center">
                                            <svg class="w-12 h-12 text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                            </svg>
                                            <div class="text-gray-500 font-medium">No users with miles found</div>
                                            <div class="text-gray-400 text-sm">Users haven't earned any miles yet</div>
                                        </div>
                                    </td>
                                </tr>
                                <tr v-for="user in usersMilesSummary.users" :key="user.id" 
                                    :class="[
                                        'hover:bg-gray-50 transition-colors duration-150',
                                        user.expiring_percentage > 25 ? 'bg-yellow-50 border-l-4 border-yellow-400' : '',
                                        user.expiring_percentage > 50 ? 'bg-red-50 border-l-4 border-red-400' : ''
                                    ]">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center space-x-3">
                                            <div class="flex-shrink-0">
                                                <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                                                    <span class="text-sm font-semibold text-blue-600">{{ user.name.charAt(0).toUpperCase() }}</span>
                                                </div>
                                            </div>
                                            <div class="min-w-0 flex-1">
                                                <div class="text-sm font-medium text-gray-900 truncate">{{ user.name }}</div>
                                                <div class="text-sm text-gray-500 truncate">{{ user.email }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm">
                                            <div class="font-medium text-gray-900">
                                                Available: <span class="text-green-600 font-bold">{{ formatNumber(user.available_miles) }}</span>
                                            </div>
                                            <div class="text-gray-500 text-xs mt-1">
                                                Total: {{ formatNumber(user.total_miles) }} | Used: {{ formatNumber(user.used_miles) }}
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm">
                                            <div class="font-medium" :class="user.expiring_this_month > 0 ? 'text-yellow-700' : 'text-gray-500'">
                                                {{ formatNumber(user.expiring_this_month) }} miles
                                            </div>
                                            <div class="w-full bg-gray-200 rounded-full h-2 mt-2">
                                                <div 
                                                    class="h-2 rounded-full transition-all duration-300"
                                                    :class="user.expiring_percentage > 50 ? 'bg-red-500' : user.expiring_percentage > 25 ? 'bg-yellow-500' : 'bg-green-500'"
                                                    :style="{ width: Math.min(user.expiring_percentage, 100) + '%' }"
                                                ></div>
                                            </div>
                                            <div class="text-xs text-gray-500 mt-1">{{ user.expiring_percentage }}% of available</div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center">
                                            <span v-if="user.expiring_percentage === 0" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                                </svg>
                                                No Risk
                                            </span>
                                            <span v-else-if="user.expiring_percentage <= 25" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                                </svg>
                                                Low Risk
                                            </span>
                                            <span v-else-if="user.expiring_percentage <= 50" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                                <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                                </svg>
                                                Medium Risk
                                            </span>
                                            <span v-else class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                                <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                                </svg>
                                                High Risk
                                            </span>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Add/Deduct Miles Modal -->
            <div v-if="showAddMilesModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
                <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
                    <div class="mt-3">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Manage User Miles</h3>
                        <form @submit.prevent="submitMilesAction" class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">User</label>
                                <select v-model="milesForm.user_id" class="input mt-1" required>
                                    <option value="">Select User</option>
                                    <option v-for="user in allUsers" :key="user.id" :value="user.id">
                                        {{ user.name }} ({{ user.email }})
                                    </option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Action</label>
                                <select v-model="milesForm.action" class="input mt-1" required>
                                    <option value="add">Add Miles</option>
                                    <option value="deduct">Deduct Miles</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Miles Amount</label>
                                <input 
                                    type="number" 
                                    v-model="milesForm.miles_amount"
                                    class="input mt-1"
                                    min="0"
                                    required
                                >
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Description</label>
                                <textarea 
                                    v-model="milesForm.description"
                                    class="input mt-1"
                                    rows="3"
                                    required
                                ></textarea>
                            </div>
                            <div class="flex justify-end space-x-3">
                                <button type="button" @click="showAddMilesModal = false" class="btn btn-secondary">
                                    Cancel
                                </button>
                                <button type="submit" :disabled="processingMiles" class="btn btn-primary">
                                    {{ processingMiles ? 'Processing...' : milesForm.action === 'add' ? 'Add Miles' : 'Deduct Miles' }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>

<script>
import AdminLayout from './AdminLayout.vue';

export default {
    name: 'RewardsManagement',
    components: {
        AdminLayout
    },
    data() {
        return {
            activeTab: 'settings',
            tabs: [
                { id: 'settings', name: 'Settings' },
                { id: 'analytics', name: 'Analytics' },
                { id: 'users', name: 'Users' },
                { id: 'batches', name: 'Mile Batches' }
            ],
            settings: {},
            savingSettings: false,
            analytics: {},
            users: { data: [] },
            userSearch: '',
            searchTimeout: null,
            showAddMilesModal: false,
            allUsers: [],
            milesForm: {
                user_id: '',
                action: 'add',
                miles_amount: '',
                description: ''
            },
            processingMiles: false,
            mileBatches: [],
            selectedUserId: null,
            loadingBatches: false,
            expirationSummary: {},
            usersMilesSummary: { users: [], summary: {} },
            loadingUsersMiles: false,
            currentMonth: new Date().toLocaleDateString('en-US', { month: 'long', year: 'numeric' })
        };
    },
    mounted() {
        this.loadData();
        this.loadAllUsers();
        this.loadUsersMilesSummary();
    },
    methods: {
        hasValue(value) {
            return value !== null && value !== undefined && value !== '';
        },

        hasKey(obj, key) {
            return !!obj && Object.prototype.hasOwnProperty.call(obj, key) && this.hasValue(obj[key]);
        },

        hasSetting(key) {
            return this.hasKey(this.settings, key);
        },

        async loadData() {
            await Promise.all([
                this.loadSettings(),
                this.loadAnalytics(),
                this.loadUsers()
            ]);
        },

        async loadSettings() {
            try {
                const response = await fetch('/api/admin/rewards/settings');
                this.settings = await response.json();
            } catch (error) {
                console.error('Error loading settings:', error);
            }
        },

        async updateSettings() {
            this.savingSettings = true;
            try {
                const response = await fetch('/api/admin/rewards/settings', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify(this.settings)
                });

                if (response.ok) {
                    this.$toast.success('Settings updated successfully');
                } else {
                    throw new Error('Failed to update settings');
                }
            } catch (error) {
                console.error('Error updating settings:', error);
                this.$toast.error('Failed to update settings');
            } finally {
                this.savingSettings = false;
            }
        },

        async loadAnalytics() {
            try {
                const response = await fetch('/api/admin/rewards/analytics');
                this.analytics = await response.json();
            } catch (error) {
                console.error('Error loading analytics:', error);
            }
        },

        async loadUsers(page = 1) {
            try {
                const params = new URLSearchParams({
                    page: page,
                    search: this.userSearch
                });
                const response = await fetch(`/api/admin/rewards/users?${params}`);
                this.users = await response.json();
            } catch (error) {
                console.error('Error loading users:', error);
            }
        },

        async loadAllUsers() {
            try {
                const response = await fetch('/api/admin/users');
                const data = await response.json();
                this.allUsers = data.data || data;
            } catch (error) {
                console.error('Error loading all users:', error);
            }
        },

        searchUsers() {
            clearTimeout(this.searchTimeout);
            this.searchTimeout = setTimeout(() => {
                this.loadUsers();
            }, 300);
        },

        selectUserForMiles(user) {
            this.milesForm.user_id = user.id;
            this.showAddMilesModal = true;
        },

        async submitMilesAction() {
            this.processingMiles = true;
            try {
                const endpoint = this.milesForm.action === 'add' ? 'add-miles' : 'deduct-miles';
                const response = await fetch(`/api/admin/rewards/${endpoint}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify(this.milesForm)
                });

                if (response.ok) {
                    this.$toast.success(`Miles ${this.milesForm.action === 'add' ? 'added' : 'deducted'} successfully`);
                    this.showAddMilesModal = false;
                    this.milesForm = { user_id: '', action: 'add', miles_amount: '', description: '' };
                    await this.loadData();
                } else {
                    const error = await response.json();
                    throw new Error(error.error || 'Failed to process miles');
                }
            } catch (error) {
                console.error('Error processing miles:', error);
                this.$toast.error(error.message || 'Failed to process miles');
            } finally {
                this.processingMiles = false;
            }
        },

        formatNumber(value) {
            return new Intl.NumberFormat().format(value);
        },

        formatCurrency(value) {
            return 'RWF ' + new Intl.NumberFormat().format(value);
        },

        async loadMileBatches() {
            if (!this.selectedUserId) {
                this.mileBatches = [];
                this.expirationSummary = {};
                return;
            }

            this.loadingBatches = true;
            try {
                const response = await fetch(`/api/admin/rewards/mile-batches?user_id=${this.selectedUserId}`);
                const data = await response.json();
                
                if (response.ok) {
                    this.mileBatches = data.batches || [];
                    this.expirationSummary = data.expiration_summary || {};
                } else {
                    throw new Error(data.error || 'Failed to load mile batches');
                }
            } catch (error) {
                console.error('Error loading mile batches:', error);
                this.$toast.error('Failed to load mile batches');
                this.mileBatches = [];
                this.expirationSummary = {};
            } finally {
                this.loadingBatches = false;
            }
        },

        async loadUsersMilesSummary() {
            this.loadingUsersMiles = true;
            try {
                const response = await fetch('/api/admin/rewards/users-summary');
                const data = await response.json();
                
                if (response.ok) {
                    this.usersMilesSummary = data;
                } else {
                    throw new Error(data.error || 'Failed to load users miles summary');
                }
            } catch (error) {
                console.error('Error loading users miles summary:', error);
                this.$toast?.error('Failed to load users miles data');
                this.usersMilesSummary = { users: [], summary: {} };
            } finally {
                this.loadingUsersMiles = false;
            }
        },

        async loadUsersMilesSummary() {
            this.loadingUsersMiles = true;
            try {
                const response = await fetch('/api/admin/rewards/users-summary');
                const data = await response.json();
                
                if (response.ok) {
                    this.usersMilesSummary = data;
                } else {
                    throw new Error(data.error || 'Failed to load users miles summary');
                }
            } catch (error) {
                console.error('Error loading users miles summary:', error);
                this.$toast.error('Failed to load users miles summary');
                this.usersMilesSummary = { users: [], summary: {} };
            } finally {
                this.loadingUsersMiles = false;
            }
        }
    }
};
</script>
