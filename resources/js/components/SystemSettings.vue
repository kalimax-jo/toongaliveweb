<template>
  <AdminLayout 
    pageTitle="System Settings" 
    pageDescription="Configure your Toonga marketplace settings and preferences"
    activePage="Settings"
    @page-changed="handlePageChange"
  >
    <!-- Header Actions Slot -->
    <template #headerActions>
      <div class="flex space-x-3">
        <button 
          @click="resetSettings"
          class="px-6 py-2.5 bg-gray-600 text-white text-sm font-medium rounded-lg hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition-colors duration-200 flex items-center space-x-2"
          :disabled="loading"
        >
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
          </svg>
          <span>Reset to Default</span>
        </button>
        <button 
          @click="saveSettings"
          class="px-6 py-2.5 bg-green-600 text-white text-sm font-medium rounded-lg hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition-colors duration-200 flex items-center space-x-2"
          :disabled="loading || saving"
        >
          <svg v-if="saving" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
          </svg>
          <svg v-else class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
          </svg>
          <span v-if="saving">Saving...</span>
          <span v-else>Save Changes</span>
        </button>
      </div>
    </template>

    <!-- Main Content -->
    <div v-if="loading" class="flex items-center justify-center h-64">
      <div class="animate-spin rounded-full h-32 w-32 border-b-2 border-gray-900"></div>
    </div>

    <div v-else class="space-y-6">
      <!-- Success/Error Messages -->
      <div v-if="message" :class="[
        'p-4 rounded-lg border-l-4 flex items-center space-x-3',
        messageType === 'success' 
          ? 'bg-green-50 text-green-800 border-green-400' 
          : 'bg-red-50 text-red-800 border-red-400'
      ]">
        <div :class="[
          'flex-shrink-0',
          messageType === 'success' ? 'text-green-400' : 'text-red-400'
        ]">
          <svg v-if="messageType === 'success'" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
          </svg>
          <svg v-else class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
          </svg>
        </div>
        <p class="text-sm font-medium">{{ message }}</p>
      </div>

      <!-- Settings Tabs -->
      <div class="bg-white shadow-lg rounded-xl overflow-hidden">
        <div class="border-b border-gray-200 bg-gray-50">
          <nav class="-mb-px flex overflow-x-auto" aria-label="Tabs">
            <button
              v-for="(categoryName, categoryKey) in categories"
              :key="categoryKey"
              @click="activeTab = categoryKey"
              :class="[
                activeTab === categoryKey
                  ? 'border-blue-500 text-blue-600 bg-white'
                  : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 hover:bg-white/50',
                'whitespace-nowrap py-4 px-6 border-b-2 font-medium text-sm transition-all duration-200 min-w-max'
              ]"
            >
              <div class="flex items-center space-x-2">
                <!-- Add icons for each category -->
                <svg v-if="categoryKey === 'general'" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                <svg v-else-if="categoryKey === 'currency'" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <svg v-else-if="categoryKey === 'commission'" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
                <svg v-else-if="categoryKey === 'notifications'" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-5 5v-5zM4.686 9.636L9 12l-4.314 2.364A2 2 0 012 12.636V9.364a2 2 0 012.686-1.728zM19.314 9.636L15 12l4.314 2.364A2 2 0 0022 12.636V9.364a2 2 0 00-2.686-1.728z"/>
                </svg>
                <svg v-else-if="categoryKey === 'payments'" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                </svg>
                <svg v-else-if="categoryKey === 'shipping'" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                </svg>
                <svg v-else-if="categoryKey === 'social'" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
                <svg v-else-if="categoryKey === 'email'" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
                <svg v-else-if="categoryKey === 'security'" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                </svg>
                <svg v-else-if="categoryKey === 'features'" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
                </svg>
                <svg v-else-if="categoryKey === 'maintenance'" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                </svg>
                <span>{{ categoryName }}</span>
              </div>
            </button>
          </nav>
        </div>

        <!-- Settings Content -->
        <div class="p-4">
          <div v-if="filteredSettings.length === 0 && !hasSpecialContent" class="text-center py-8 text-gray-500">
            No settings found for this category.
          </div>

          <div v-else class="space-y-8">
            <!-- Payment Methods Overview (only for payments category) -->
            <div v-if="activeTab === 'payments'" class="bg-gradient-to-br from-admin-forest to-admin-black rounded-xl p-4 border border-admin-green">
              <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                <svg class="w-5 h-5 text-blue-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                </svg>
                Payment Methods Status
              </h3>
              <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <!-- MTN Mobile Money -->
                <div class="bg-white rounded-lg p-4 border border-gray-200">
                  <div class="flex items-center justify-between mb-2">
                    <span class="text-sm font-medium text-gray-900">MTN MoMo</span>
                    <span :class="formData.mtn_momo_enabled ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-600'" 
                          class="px-2 py-1 text-xs rounded-full">
                      {{ formData.mtn_momo_enabled ? 'Active' : 'Disabled' }}
                    </span>
                  </div>
                  <div class="text-xs text-gray-600">Mobile Money payments via MTN</div>
                </div>

                <!-- Airtel Money -->
                <div class="bg-white rounded-lg p-4 border border-gray-200">
                  <div class="flex items-center justify-between mb-2">
                    <span class="text-sm font-medium text-gray-900">Airtel Money</span>
                    <span :class="formData.airtel_money_enabled ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-600'" 
                          class="px-2 py-1 text-xs rounded-full">
                      {{ formData.airtel_money_enabled ? 'Active' : 'Disabled' }}
                    </span>
                  </div>
                  <div class="text-xs text-gray-600">Mobile Money via Airtel</div>
                </div>

                <!-- Card Payments -->
                <div class="bg-white rounded-lg p-4 border border-gray-200">
                  <div class="flex items-center justify-between mb-2">
                    <span class="text-sm font-medium text-gray-900">Card Payments</span>
                    <span :class="formData.card_payments_enabled ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-600'" 
                          class="px-2 py-1 text-xs rounded-full">
                      {{ formData.card_payments_enabled ? 'Active' : 'Disabled' }}
                    </span>
                  </div>
                  <div class="text-xs text-gray-600">Visa, MasterCard, etc.</div>
                </div>

                <!-- Cash on Delivery -->
                <div class="bg-white rounded-lg p-4 border border-gray-200">
                  <div class="flex items-center justify-between mb-2">
                    <span class="text-sm font-medium text-gray-900">Cash on Delivery</span>
                    <span :class="formData.cash_on_delivery_enabled ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-600'" 
                          class="px-2 py-1 text-xs rounded-full">
                      {{ formData.cash_on_delivery_enabled ? 'Active' : 'Disabled' }}
                    </span>
                  </div>
                  <div class="text-xs text-gray-600">Pay when item arrives</div>
                </div>
              </div>
            </div>

            <!-- Shipping & Delivery Overview (only for shipping category) -->
            <div v-if="activeTab === 'shipping'" class="bg-gradient-to-r from-green-50 to-emerald-50 rounded-xl p-6 border border-green-200">
              <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                <svg class="w-5 h-5 text-green-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                </svg>
                Shipping & Delivery Status
              </h3>
              <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <!-- Shipping Service -->
                <div class="bg-white rounded-lg p-4 border border-gray-200">
                  <div class="flex items-center justify-between mb-2">
                    <span class="text-sm font-medium text-gray-900">Shipping Service</span>
                    <span :class="formData.shipping_enabled ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-600'" 
                          class="px-2 py-1 text-xs rounded-full">
                      {{ formData.shipping_enabled ? 'Active' : 'Disabled' }}
                    </span>
                  </div>
                  <div class="text-xs text-gray-600">{{ formData.delivery_partner || 'Toonga Delivery' }}</div>
                </div>

                <!-- Free Shipping -->
                <div class="bg-white rounded-lg p-4 border border-gray-200">
                  <div class="flex items-center justify-between mb-2">
                    <span class="text-sm font-medium text-gray-900">Free Shipping</span>
                    <span class="bg-blue-100 text-blue-800 px-2 py-1 text-xs rounded-full">
                      {{ formData.free_shipping_threshold ? `${formData.free_shipping_threshold} RWF+` : 'Not Set' }}
                    </span>
                  </div>
                  <div class="text-xs text-gray-600">Minimum order for free delivery</div>
                </div>

                <!-- Pickup Locations -->
                <div class="bg-white rounded-lg p-4 border border-gray-200">
                  <div class="flex items-center justify-between mb-2">
                    <span class="text-sm font-medium text-gray-900">Pickup Locations</span>
                    <span :class="formData.pickup_locations_enabled ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-600'" 
                          class="px-2 py-1 text-xs rounded-full">
                      {{ formData.pickup_locations_enabled ? 'Available' : 'Disabled' }}
                    </span>
                  </div>
                  <div class="text-xs text-gray-600">Customer pickup option</div>
                </div>
              </div>
            </div>

            <!-- Social Media Overview (only for social category) -->
            <div v-if="activeTab === 'social'" class="bg-gradient-to-r from-purple-50 to-pink-50 rounded-xl p-6 border border-purple-200">
              <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                <svg class="w-5 h-5 text-purple-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
                Social Media Connections
              </h3>

              <div class="space-y-4 mb-4">
                <div class="flex items-center justify-between">
                  <div class="text-sm text-gray-600">Manage available social platforms and their links used across the site and ads.</div>
                  <button @click="createSocialPlatform({ name: 'New Platform', key: 'custom_' + Math.floor(Math.random()*10000), url: '', is_active: true })" class="px-3 py-1 bg-blue-600 text-white rounded-md text-sm">Add Platform</button>
                </div>
              </div>

              <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div v-for="(sp, idx) in socialPlatforms" :key="(sp.id || 'new') + '_' + idx" class="bg-white rounded-lg p-4 border border-gray-200">
                  <div class="flex items-start justify-between">
                    <div>
                      <input v-model="sp.name" class="text-base font-medium text-gray-900 mb-1 block w-48" />
                      <div class="text-xs text-gray-600 mb-3">
                        Key:
                        <span v-if="sp.id" class="font-mono text-xs text-gray-500">{{ sp.key }}</span>
                        <input v-else v-model="sp.key" class="font-mono text-xs text-gray-500 bg-gray-50 border border-gray-200 rounded px-2 py-1 ml-2" />
                      </div>
                    </div>
                    <div class="flex flex-col items-end space-y-2">
                      <label class="inline-flex items-center">
                        <input type="checkbox" v-model="sp.is_active" class="form-checkbox" />
                        <span class="ml-2 text-sm">Active</span>
                      </label>
                      <div class="flex space-x-2">
                        <button @click="updateSocialPlatform(sp)" class="px-3 py-1 bg-green-600 text-white rounded-md text-sm">Save</button>
                        <button v-if="sp.id" @click="deleteSocialPlatform(sp.id)" class="px-3 py-1 bg-red-500 text-white rounded-md text-sm">Delete</button>
                        <button v-else @click="socialPlatforms.splice(idx,1)" class="px-3 py-1 bg-gray-400 text-white rounded-md text-sm">Cancel</button>
                      </div>
                    </div>
                  </div>

                  <div class="mt-3">
                    <label class="block text-sm text-gray-700 mb-1">URL</label>
                    <input v-model="sp.url" type="url" class="block w-full px-3 py-2 border border-gray-300 rounded-md" :placeholder="getUrlPlaceholder(sp.key)" />
                  </div>
                </div>
              </div>
            </div>
            <!-- Setting Item -->
            <div 
              v-for="setting in filteredSettings" 
              :key="setting.key"
              class="bg-gray-50 rounded-xl p-6 border border-gray-200 hover:border-gray-300 transition-colors duration-200"
            >
              <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Label and Description -->
                <div class="lg:col-span-1">
                  <label :for="setting.key" class="block text-base font-semibold text-gray-900 mb-2">
                    {{ setting.label }}
                  </label>
                  <p v-if="setting.description" class="text-sm text-gray-600 leading-relaxed">
                    {{ setting.description }}
                  </p>
                </div>

                <!-- Input Field -->
                <div class="lg:col-span-2">
                  <!-- File Upload for Logo/Images -->
                  <div v-if="setting.type === 'file'" class="space-y-4">
                    <!-- Current Logo Preview -->
                    <div v-if="formData[setting.key + '_preview'] || formData[setting.key]" class="mb-4">
                      <label class="block text-sm font-medium text-gray-700 mb-2">Current {{ setting.label }}</label>
                      <div class="relative inline-block">
                        <img 
                          v-if="formData[setting.key + '_preview']" 
                          :src="formData[setting.key + '_preview']" 
                          :alt="setting.label"
                          class="h-20 w-auto object-contain border border-gray-300 rounded-lg bg-white p-2"
                        />
                        <img 
                          v-else-if="formData[setting.key] && !formData[setting.key + '_preview']" 
                          :src="`/storage/${formData[setting.key]}`" 
                          :alt="setting.label"
                          class="h-20 w-auto object-contain border border-gray-300 rounded-lg bg-white p-2"
                          @error="$event.target.style.display = 'none'"
                        />
                        <div v-else-if="formData[setting.key]" class="h-20 w-32 bg-gray-100 border border-gray-300 rounded-lg flex items-center justify-center">
                          <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                          </svg>
                        </div>
                        <!-- Remove button -->
                        <button 
                          @click="removeFile(setting.key)"
                          type="button"
                          class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center hover:bg-red-600 transition-colors"
                        >
                          <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                          </svg>
                        </button>
                      </div>
                    </div>

                    <!-- Upload Area -->
                    <div class="flex items-center justify-center w-full">
                      <label :for="setting.key" class="flex flex-col items-center justify-center w-full h-40 border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100 transition-colors duration-200 group">
                        <div class="flex flex-col items-center justify-center pt-5 pb-6">
                          <svg class="w-10 h-10 mb-3 text-gray-400 group-hover:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                          </svg>
                          <p class="mb-2 text-sm text-gray-500 group-hover:text-gray-600">
                            <span class="font-semibold">Click to upload</span> {{ setting.label.toLowerCase() }}
                          </p>
                          <p class="text-xs text-gray-500">PNG, JPG, SVG up to 2MB</p>
                          <p class="text-xs text-gray-400 mt-1">Recommended: 200x60px for logo</p>
                        </div>
                        <input :id="setting.key" type="file" class="hidden" accept="image/*" @change="handleFileUpload($event, setting.key)" />
                      </label>
                    </div>

                    <!-- File Info -->
                    <div v-if="formData[setting.key]" class="bg-blue-50 border border-blue-200 rounded-lg p-3">
                      <div class="flex items-center space-x-2">
                        <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <span class="text-sm text-blue-700 font-medium">{{ formData[setting.key] }}</span>
                      </div>
                    </div>
                  </div>

                  <!-- String Input -->
                  <div v-else-if="setting.type === 'string'" class="relative">
                    <input
                      :id="setting.key"
                      v-model="formData[setting.key]"
                      type="text"
                      class="block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 text-gray-900 placeholder-gray-500"
                      :placeholder="`Enter ${setting.label.toLowerCase()}`"
                    />
                  </div>

                  <!-- Boolean Toggle -->
                  <div v-else-if="setting.type === 'boolean'" class="flex items-center justify-between bg-white rounded-lg p-4 border border-gray-300">
                    <div class="flex items-center space-x-3">
                      <button
                        type="button"
                        @click="toggleBoolean(setting.key)"
                        :class="[
                          formData[setting.key] ? 'bg-green-500' : 'bg-gray-300',
                          'relative inline-flex h-7 w-12 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2'
                        ]"
                      >
                        <span
                          :class="[
                            formData[setting.key] ? 'translate-x-5' : 'translate-x-0',
                            'pointer-events-none inline-block h-6 w-6 transform rounded-full bg-white shadow-lg ring-0 transition duration-200 ease-in-out'
                          ]"
                        />
                      </button>
                      <span :class="[
                        'text-sm font-medium',
                        formData[setting.key] ? 'text-green-700' : 'text-gray-500'
                      ]">
                        {{ formData[setting.key] ? 'Enabled' : 'Disabled' }}
                      </span>
                    </div>
                    <div v-if="formData[setting.key]" class="flex items-center text-green-600">
                      <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                      </svg>
                    </div>
                  </div>

                  <!-- Integer Input -->
                  <div v-else-if="setting.type === 'integer'" class="relative">
                    <input
                      :id="setting.key"
                      v-model.number="formData[setting.key]"
                      type="number"
                      class="block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 text-gray-900"
                      :placeholder="`Enter ${setting.label.toLowerCase()}`"
                    />
                    <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                      <span class="text-gray-400 text-sm">#</span>
                    </div>
                  </div>

                  <!-- Float Input -->
                  <div v-else-if="setting.type === 'float'" class="relative">
                    <input
                      :id="setting.key"
                      v-model.number="formData[setting.key]"
                      type="number"
                      step="0.1"
                      class="block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 text-gray-900"
                      :placeholder="`Enter ${setting.label.toLowerCase()}`"
                    />
                    <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                      <span class="text-gray-400 text-sm">%</span>
                    </div>
                  </div>

                  <!-- Select for Currency -->
                  <div v-else-if="setting.key === 'default_currency'" class="relative">
                    <select
                      :id="setting.key"
                      v-model="formData[setting.key]"
                      @change="onCurrencyChange"
                      class="block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 text-gray-900 bg-white"
                    >
                      <option v-for="currency in currencies" :key="currency.id" :value="currency.id">
                        {{ currency.name }} ({{ currency.code }}) - {{ currency.symbol }}
                      </option>
                    </select>
                    <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                      <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                      </svg>
                    </div>
                    <div class="mt-2 text-sm text-gray-600">
                      <span class="font-medium">Selected Currency:</span>
                      <span v-if="selectedCurrency" class="ml-1">
                        {{ selectedCurrency.name }} ({{ selectedCurrency.code }}) - Symbol: {{ selectedCurrency.symbol }}
                      </span>
                    </div>
                  </div>

                  <!-- Select for Currency Position -->
                  <div v-else-if="setting.key === 'currency_position'" class="relative">
                    <select
                      :id="setting.key"
                      v-model="formData[setting.key]"
                      class="block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 text-gray-900 bg-white"
                    >
                      <option value="before">Before amount (RWF 100)</option>
                      <option value="after">After amount (100 RWF)</option>
                    </select>
                    <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                      <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                      </svg>
                    </div>
                  </div>

                  <!-- Select for Currency Symbol -->
                  <div v-else-if="setting.key === 'currency_symbol'" class="relative">
                    <select
                      :id="setting.key"
                      v-model="formData[setting.key]"
                      class="block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 text-gray-900 bg-white"
                    >
                      <!-- Symbols from currencies table -->
                      <optgroup label="Available Currency Symbols">
                        <option v-for="currency in currencies" :key="'curr_' + currency.id" :value="currency.symbol">
                          {{ currency.symbol }} ({{ currency.name }})
                        </option>
                      </optgroup>
                      <!-- Additional symbols -->
                      <optgroup label="Additional Symbols">
                        <option value="RWF">RWF (Rwanda Franc)</option>
                        <option value="FRw">FRw (Franc Rwandais)</option>
                        <option value="₹">₹ (Rupee Symbol)</option>
                        <option value="$">$ (Dollar)</option>
                        <option value="€">€ (Euro)</option>
                        <option value="£">£ (Pound)</option>
                      </optgroup>
                    </select>
                    <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                      <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                      </svg>
                    </div>
                    <div class="mt-2 p-3 bg-gray-50 rounded-lg border">
                      <div class="text-sm text-gray-700">
                        <span class="font-medium">Preview:</span>
                        <span class="ml-2 text-lg">
                          <span v-if="formData.currency_position === 'before'">{{ formData[setting.key] }} 1,000</span>
                          <span v-else>1,000 {{ formData[setting.key] }}</span>
                        </span>
                      </div>
                    </div>
                  </div>

                  <!-- Select for Thousands Separator -->
                  <div v-else-if="setting.key === 'currency_thousands_separator'" class="relative">
                    <select
                      :id="setting.key"
                      v-model="formData[setting.key]"
                      class="block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 text-gray-900 bg-white"
                    >
                      <option value=",">, (Comma) - 1,000</option>
                      <option value=" ">  (Space) - 1 000</option>
                      <option value=".">. (Period) - 1.000</option>
                      <option value="">None - 1000</option>
                    </select>
                    <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                      <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                      </svg>
                    </div>
                  </div>

                  <!-- Textarea for longer text -->
                  <div v-else-if="setting.key.includes('message') || setting.key.includes('description')" class="relative">
                    <textarea
                      :id="setting.key"
                      v-model="formData[setting.key]"
                      rows="4"
                      class="block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 text-gray-900 placeholder-gray-500 resize-vertical"
                      :placeholder="`Enter ${setting.label.toLowerCase()}`"
                    ></textarea>
                    <div class="absolute bottom-3 right-3 text-xs text-gray-400">
                      {{ formData[setting.key] ? formData[setting.key].length : 0 }} characters
                    </div>
                  </div>

                  <!-- Special Payment Method Fields -->
                  <div v-else-if="setting.key.includes('api_key') || setting.key.includes('secret_key')" class="relative">
                    <input
                      :id="setting.key"
                      type="password"
                      v-model="formData[setting.key]"
                      class="block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 text-gray-900 placeholder-gray-500"
                      :placeholder="`Enter ${setting.label.toLowerCase()}`"
                    />
                    <div class="absolute inset-y-0 right-0 flex items-center pr-3">
                      <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                      </svg>
                    </div>
                  </div>

                  <!-- Bank Name Selection -->
                  <div v-else-if="setting.key === 'bank_name'" class="relative">
                    <select
                      :id="setting.key"
                      v-model="formData[setting.key]"
                      class="block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 text-gray-900 bg-white"
                    >
                      <option value="Bank of Kigali">Bank of Kigali (BK)</option>
                      <option value="Equity Bank Rwanda">Equity Bank Rwanda</option>
                      <option value="KCB Bank Rwanda">KCB Bank Rwanda</option>
                      <option value="Banque Populaire du Rwanda">Banque Populaire du Rwanda (BPR)</option>
                      <option value="Cogebanque">Cogebanque</option>
                      <option value="Access Bank Rwanda">Access Bank Rwanda</option>
                      <option value="Crane Bank Rwanda">Crane Bank Rwanda</option>
                      <option value="GT Bank Rwanda">GT Bank Rwanda</option>
                      <option value="I&M Bank Rwanda">I&M Bank Rwanda</option>
                      <option value="Other">Other</option>
                    </select>
                    <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                      <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                      </svg>
                    </div>
                  </div>

                  <!-- WhatsApp Number with Validation -->
                  <div v-else-if="setting.key === 'whatsapp_number'" class="relative">
                    <input
                      :id="setting.key"
                      v-model="formData[setting.key]"
                      type="tel"
                      class="block w-full px-4 py-3 pl-12 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 text-gray-900 placeholder-gray-500"
                      placeholder="+250788123456"
                    />
                    <div class="absolute inset-y-0 left-0 flex items-center pl-3">
                      <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.488"/>
                      </svg>
                    </div>
                    <div class="mt-1 text-xs text-gray-500">
                      Include country code (e.g., +250 for Rwanda)
                    </div>
                  </div>

                  <!-- (Removed legacy Social Media URL fields; social platforms are managed via the Social tab above) -->

                  <!-- Social Media Username Fields -->
                  <div v-else-if="setting.key.includes('_username')" class="relative">
                    <input
                      :id="setting.key"
                      v-model="formData[setting.key]"
                      type="text"
                      class="block w-full px-4 py-3 pl-12 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 text-gray-900 placeholder-gray-500"
                      :placeholder="getUsernamePlaceholder(setting.key)"
                    />
                    <div class="absolute inset-y-0 left-0 flex items-center pl-3">
                      <span class="text-gray-500 font-medium">@</span>
                    </div>
                  </div>

                  <!-- Delivery Partner Selection -->
                  <div v-else-if="setting.key === 'delivery_partner'" class="relative">
                    <select
                      :id="setting.key"
                      v-model="formData[setting.key]"
                      class="block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 text-gray-900 bg-white"
                    >
                      <option value="Toonga Delivery">Toonga Delivery (In-house)</option>
                      <option value="Rwanda Post">Rwanda Post</option>
                      <option value="DHL Rwanda">DHL Rwanda</option>
                      <option value="FedEx Rwanda">FedEx Rwanda</option>
                      <option value="Gokada Rwanda">Gokada Rwanda</option>
                      <option value="SafeBoda">SafeBoda</option>
                      <option value="Move Delivery">Move Delivery</option>
                      <option value="Custom Partner">Custom Partner</option>
                    </select>
                    <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                      <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                      </svg>
                    </div>
                  </div>

                  <!-- Amount fields with RWF indication -->
                  <div v-else-if="setting.key.includes('_cost') || setting.key.includes('_threshold') || setting.key.includes('_amount')" class="relative">
                    <input
                      :id="setting.key"
                      v-model="formData[setting.key]"
                      type="number"
                      min="0"
                      step="100"
                      class="block w-full px-4 py-3 pr-16 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 text-gray-900 placeholder-gray-500"
                      :placeholder="`Enter amount`"
                    />
                    <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                      <span class="text-gray-500 font-medium">RWF</span>
                    </div>
                  </div>

                  <!-- Default string input for any other type -->
                  <div v-else class="relative">
                    <input
                      :id="setting.key"
                      v-model="formData[setting.key]"
                      type="text"
                      class="block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 text-gray-900 placeholder-gray-500"
                      :placeholder="`Enter ${setting.label.toLowerCase()}`"
                    />
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script>
import { ref, computed, onMounted } from 'vue'
import AdminLayout from './AdminLayout.vue'

export default {
  name: 'SystemSettings',
  components: {
    AdminLayout
  },
  setup() {
    const handlePageChange = (pageName) => {
      console.log('Page changed to:', pageName)
    }

    const loading = ref(true)
    const saving = ref(false)
    const message = ref('')
    const messageType = ref('success')
    const activeTab = ref('general')
    
    const settings = ref([])
    const currencies = ref([])
    const categories = ref({})
    const formData = ref({})
  const socialPlatforms = ref([])

    // Computed property for filtered settings
    const filteredSettings = computed(() => {
      const base = settings.value.filter(setting => setting.category === activeTab.value)

      // When showing the Social tab, we manage platforms above (DB-driven).
      // Exclude legacy individual URL/username/whatsapp settings to avoid duplication.
      if (activeTab.value === 'social') {
        const legacyRegex = /(_url$|page_url$|channel_url$|_username$|whatsapp_number$|facebook_page_url$|twitter_url$|instagram_url$)/i
        return base.filter(s => !legacyRegex.test(s.key))
      }

      return base
    })

    // Whether this tab has its own special overview content (so we shouldn't show "No settings" when empty)
    const hasSpecialContent = computed(() => {
      return ['payments', 'shipping', 'social'].includes(activeTab.value)
    })

    // Fetch settings data
    const fetchSettings = async () => {
      try {
        loading.value = true
        const response = await fetch('/api/admin/settings')
        const data = await response.json()
        
        settings.value = Object.values(data.settings).flat()
        currencies.value = data.currencies
        categories.value = data.categories
        // Load social platforms provided by API (DB-driven)
        socialPlatforms.value = data.social_media || []
        
        // Initialize form data
        settings.value.forEach(setting => {
          let value = setting.value
          
          // Cast values to appropriate types for form inputs
          if (setting.type === 'boolean') {
            value = setting.value === '1' || setting.value === true
          } else if (setting.type === 'integer') {
            value = parseInt(setting.value) || 0
          } else if (setting.type === 'float') {
            value = parseFloat(setting.value) || 0.0
          }
          
          formData.value[setting.key] = value
        })

        // Map social platforms into local editable structure
        socialPlatforms.value = (socialPlatforms.value || []).map(sp => ({
          id: sp.id,
          name: sp.name,
          key: sp.key,
          url: sp.url || '',
          is_active: sp.is_active === true || sp.is_active === '1' || sp.is_active === 1
        }))

        // Debug logging to help diagnose visibility issues in the admin UI
        // debug logging removed

      } catch (error) {
        console.error('Error fetching settings:', error)
        showMessage('Error loading settings', 'error')
      } finally {
        loading.value = false
      }
    }

    // Save settings
    const saveSettings = async () => {
      try {
        saving.value = true
        
        // Create FormData to handle file uploads
        const formDataToSend = new FormData()
        
        // Create settings object without file objects
        const settingsData = {}
        
        for (const [key, value] of Object.entries(formData.value)) {
          if (key.endsWith('_file')) {
            // Add file to FormData
            formDataToSend.append(key, value)
          } else if (key.endsWith('_preview')) {
            // Skip preview URLs
            continue
          } else {
            // Add regular setting to data
            settingsData[key] = value
          }
        }
        
        // Add settings as JSON string
        formDataToSend.append('settings', JSON.stringify(settingsData))
        
        // Add CSRF token
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
        if (csrfToken) {
          formDataToSend.append('_token', csrfToken)
        }

        const response = await fetch('/api/admin/settings', {
          method: 'POST',
          headers: {
            'X-CSRF-TOKEN': csrfToken || ''
          },
          body: formDataToSend
        })

        const data = await response.json()

        if (data.success) {
          showMessage('Settings saved successfully!', 'success')
          // Refresh data to get updated file paths
          await fetchSettings()
        } else {
          showMessage(data.message || 'Error saving settings', 'error')
        }

      } catch (error) {
        console.error('Error saving settings:', error)
        showMessage('Error saving settings', 'error')
      } finally {
        saving.value = false
      }
    }

    // Reset settings to default
    const resetSettings = async () => {
      const ok = await window.AppConfirm?.(`Reset all ${categories.value[activeTab.value]} settings to default? This action cannot be undone.`)
      if (!ok) return

      try {
        loading.value = true
        
        const response = await fetch('/api/admin/settings/reset', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
          },
          body: JSON.stringify({
            category: activeTab.value
          })
        })

        const data = await response.json()

        if (data.success) {
          showMessage('Settings reset to default successfully!', 'success')
          await fetchSettings() // Reload settings
        } else {
          showMessage(data.message || 'Error resetting settings', 'error')
        }

      } catch (error) {
        console.error('Error resetting settings:', error)
        showMessage('Error resetting settings', 'error')
      } finally {
        loading.value = false
      }
    }

    // Toggle boolean values
    const toggleBoolean = (key) => {
      formData.value[key] = !formData.value[key]
    }

    // Handle file upload
    const handleFileUpload = (event, key) => {
      const file = event.target.files[0]
      if (file) {
        // Validate file type
        const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/svg+xml']
        if (!allowedTypes.includes(file.type)) {
          showMessage('Please select a valid image file (JPG, PNG, SVG)', 'error')
          return
        }

        // Validate file size (2MB)
        if (file.size > 2 * 1024 * 1024) {
          showMessage('File size must be less than 2MB', 'error')
          return
        }

        // Store file object for upload
        formData.value[key + '_file'] = file
        formData.value[key] = file.name
        
        // Create preview URL for images
        if (file.type.startsWith('image/')) {
          const reader = new FileReader()
          reader.onload = (e) => {
            formData.value[key + '_preview'] = e.target.result
          }
          reader.readAsDataURL(file)
        }
        
        showMessage('File selected successfully', 'success')
      }
    }

    // Remove file
    const removeFile = (key) => {
      delete formData.value[key + '_file']
      delete formData.value[key + '_preview']
      formData.value[key] = ''
      showMessage('File removed', 'success')
    }

    // Handle currency change
    const onCurrencyChange = () => {
      const selectedCurrencyId = formData.value.default_currency
      const currency = currencies.value.find(c => c.id == selectedCurrencyId)
      
      if (currency) {
        // Auto-update currency symbol based on selected currency
        formData.value.currency_symbol = currency.symbol
        showMessage(`Currency updated to ${currency.name} (${currency.code})`, 'success')
      }
    }

    // Computed property for selected currency details
    const selectedCurrency = computed(() => {
      const selectedId = formData.value.default_currency
      return currencies.value.find(c => c.id == selectedId) || null
    })

    // Helper methods for social media fields
    const getUrlPlaceholder = (key) => {
      const placeholders = {
        'facebook_page_url': 'https://facebook.com/toongamarketplace',
        'instagram_url': 'https://instagram.com/toongamarketplace',
        'twitter_url': 'https://twitter.com/toongamarketplace',
        'youtube_channel_url': 'https://youtube.com/c/toongamarketplace',
        'linkedin_page_url': 'https://linkedin.com/company/toonga'
      }
      return placeholders[key] || 'https://example.com'
    }

    const getUsernamePlaceholder = (key) => {
      const placeholders = {
        'instagram_username': 'toongamarketplace',
        'twitter_username': 'toongamarketplace'
      }
      return placeholders[key] || 'username'
    }

    // Show message helper
    const showMessage = (msg, type = 'success') => {
      message.value = msg
      messageType.value = type
      setTimeout(() => {
        message.value = ''
      }, 5000)
    }

    // Load data on component mount
    onMounted(() => {
      fetchSettings()
    })

    

    // Prepare a new local social platform (editable) — don't create on server yet
    const createSocialPlatform = (payload = null) => {
      const base = payload || { name: 'New Platform', key: 'custom_' + Math.floor(Math.random()*10000), url: '', is_active: true }
      socialPlatforms.value.unshift(Object.assign({}, base, { id: null }))
    }

    const updateSocialPlatform = async (sp) => {
      try {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
        if (!sp.id) {
          // Create on server
          const res = await fetch(`/api/admin/social-media`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
            body: JSON.stringify({ name: sp.name, key: sp.key, url: sp.url, is_active: sp.is_active })
          })
          const body = await res.json()
          if (res.ok && body.success) {
            showMessage('Social platform created', 'success')
            await fetchSettings()
          } else {
            showMessage(body.message || 'Failed to create social platform', 'error')
          }
        } else {
          const res = await fetch(`/api/admin/social-media/${sp.id}`, {
            method: 'PUT',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
            body: JSON.stringify({ url: sp.url, is_active: sp.is_active, name: sp.name })
          })
          const body = await res.json()
          if (res.ok && body.success) {
            showMessage('Social platform updated', 'success')
            await fetchSettings()
          } else {
            showMessage(body.message || 'Failed to update social platform', 'error')
          }
        }
      } catch (e) {
        console.error(e)
        showMessage('Failed to update social platform', 'error')
      }
    }

    // Delete a social platform by id
    const deleteSocialPlatform = async (id) => {
      const ok = await window.AppConfirm?.('Delete this social platform? This action cannot be undone.')
      if (!ok) return

      try {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
        const res = await fetch(`/api/admin/social-media/${id}`, {
          method: 'DELETE',
          headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken }
        })

        const body = await res.json()
        if (res.ok && body.success) {
          showMessage('Social platform deleted', 'success')
          await fetchSettings()
        } else {
          showMessage(body.message || 'Failed to delete social platform', 'error')
        }
      } catch (e) {
        console.error(e)
        showMessage('Failed to delete social platform', 'error')
      }
    }
    return {
      // state
      loading,
      saving,
      message,
      messageType,
      activeTab,
      settings,
      currencies,
      categories,
      formData,
      socialPlatforms,

      // computed / helpers
      filteredSettings,
      selectedCurrency,

      // actions
      fetchSettings,
      saveSettings,
      resetSettings,
      toggleBoolean,
      handleFileUpload,
      removeFile,
      onCurrencyChange,
      getUrlPlaceholder,
      getUsernamePlaceholder,
      updateSocialPlatform,
      createSocialPlatform,
      deleteSocialPlatform
      ,
      // exposed helpers
      handlePageChange,
      hasSpecialContent
    }
  }
}
</script>
