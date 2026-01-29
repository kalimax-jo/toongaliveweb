<template>
  <VendorLayout pageTitle="Product Listings" pageDescription="Manage your products">
    <!-- Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
      <div class="bg-white p-5 rounded-lg shadow-sm ring-1 ring-gray-200 hover:shadow-md transition-shadow duration-200">
        <div class="flex items-center justify-between">
          <div>
            <div class="text-xs font-medium text-gray-500 uppercase tracking-wide">Total Products</div>
            <div class="mt-2 text-3xl font-bold text-gray-900">{{ stats.total }}</div>
          </div>
          <div class="bg-blue-100 p-3 rounded-full">
            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
            </svg>
          </div>
        </div>
      </div>
      <div class="bg-white p-5 rounded-lg shadow-sm ring-1 ring-gray-200 hover:shadow-md transition-shadow duration-200">
        <div class="flex items-center justify-between">
          <div>
            <div class="text-xs font-medium text-gray-500 uppercase tracking-wide">Approved</div>
            <div class="mt-2 text-3xl font-bold text-green-600">{{ stats.approved }}</div>
          </div>
          <div class="bg-green-100 p-3 rounded-full">
            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
          </div>
        </div>
      </div>
      <div class="bg-white p-5 rounded-lg shadow-sm ring-1 ring-gray-200 hover:shadow-md transition-shadow duration-200">
        <div class="flex items-center justify-between">
          <div>
            <div class="text-xs font-medium text-gray-500 uppercase tracking-wide">Pending Review</div>
            <div class="mt-2 text-3xl font-bold text-yellow-600">{{ stats.pending }}</div>
          </div>
          <div class="bg-yellow-100 p-3 rounded-full">
            <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
          </div>
        </div>
      </div>
      <div class="bg-white p-5 rounded-lg shadow-sm ring-1 ring-gray-200 hover:shadow-md transition-shadow duration-200">
        <div class="flex items-center justify-between">
          <div>
            <div class="text-xs font-medium text-gray-500 uppercase tracking-wide">Out of Stock</div>
            <div class="mt-2 text-3xl font-bold text-red-600">{{ stats.outOfStock }}</div>
          </div>
          <div class="bg-red-100 p-3 rounded-full">
            <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
          </div>
        </div>
      </div>
    </div>

    <div class="admin-card">
      <!-- Toolbar -->
      <div class="admin-card-header">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
          <!-- Search and Filters -->
          <div class="flex flex-col sm:flex-row gap-3 flex-1">
            <div class="relative flex-1 max-w-md">
              <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
              </div>
              <input 
                v-model="search" 
                @input="onSearch" 
                placeholder="Search products by name or SKU..." 
                class="pl-10 pr-4 py-2.5 w-full border border-gray-300 rounded-lg focus:ring-2 focus:ring-admin-green focus:border-transparent text-sm"
              />
            </div>
            <select 
              v-model="status" 
              @change="filter" 
              class="px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-admin-green focus:border-transparent text-sm font-medium"
            >
              <option value="all">All Statuses</option>
              <option value="active">Active</option>
              <option value="inactive">Inactive</option>
              <option value="pending">Pending</option>
              <option value="approved">Approved</option>
              <option value="rejected">Rejected</option>
            </select>
            <select 
              v-model="stockFilter" 
              @change="filter" 
              class="px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-admin-green focus:border-transparent text-sm font-medium"
            >
              <option value="all">All Stock Levels</option>
              <option value="in-stock">In Stock</option>
              <option value="low-stock">Low Stock</option>
              <option value="out-of-stock">Out of Stock</option>
            </select>
          </div>
          <!-- Actions -->
          <div class="flex gap-2">
            <button 
              @click="toggleView" 
              class="px-4 py-2.5 border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors text-sm font-medium flex items-center gap-2"
            >
              <svg v-if="viewMode === 'table'" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
              </svg>
              <svg v-else class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/>
              </svg>
              <span class="hidden sm:inline">{{ viewMode === 'table' ? 'Grid' : 'List' }}</span>
            </button>
            <a 
              href="/vendor/products/create" 
              class="px-4 py-2.5 bg-admin-green text-white rounded-lg hover:bg-admin-forest transition-colors text-sm font-medium flex items-center gap-2"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
              </svg>
              <span>Add Product</span>
            </a>
          </div>
        </div>
        
        <!-- Results count -->
        <div class="mt-4 flex items-center justify-between text-sm">
          <div class="text-gray-600" v-if="!loading && !error">
            Showing <span class="font-semibold text-gray-900">{{ filteredSorted.length }}</span> of <span class="font-semibold text-gray-900">{{ all.length }}</span> products
          </div>
          <button 
            v-if="search || status !== 'all' || stockFilter !== 'all'" 
            @click="clearFilters"
            class="text-admin-green hover:text-admin-forest font-medium"
          >
            Clear filters
          </button>
        </div>
      </div>

      <!-- Loading State -->
      <div v-if="loading" class="py-16 text-center">
        <div class="inline-block animate-spin rounded-full h-12 w-12 border-4 border-gray-200 border-t-admin-green"></div>
        <p class="mt-4 text-gray-500">Loading products...</p>
      </div>

      <!-- Error State -->
      <div v-else-if="error" class="py-16 text-center">
        <div class="inline-flex items-center justify-center w-16 h-16 bg-red-100 rounded-full mb-4">
          <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
          </svg>
        </div>
        <p class="text-red-600 font-medium">{{ error }}</p>
        <button @click="loadProducts" class="mt-4 px-4 py-2 bg-admin-green text-white rounded-lg hover:bg-admin-forest">
          Retry
        </button>
      </div>

      <!-- Table View -->
      <div v-else-if="viewMode === 'table'" class="admin-table-wrap">
        <table class="admin-table">
          <thead>
            <tr>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Product</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Price</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Approval Status</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Rewards</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Inventory</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Created</th>
              <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-gray-200">
            <tr v-for="p in filteredSorted" :key="p.id" class="hover:bg-gray-50 transition-colors">
              <td class="px-6 py-4">
                <div class="flex items-center gap-4">
                  <div class="relative w-16 h-16 flex-shrink-0">
                    <img 
                      v-if="p.featured_image" 
                      :src="normalizeImg(p.featured_image)" 
                      alt="" 
                      class="w-full h-full rounded-lg object-cover ring-2 ring-gray-200"
                      @error="handleImageError"
                    />
                    <div v-else class="w-full h-full rounded-lg bg-gray-100 flex items-center justify-center">
                      <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                      </svg>
                    </div>
                  </div>
                  <div class="min-w-0 flex-1">
                    <div class="font-medium text-gray-900 truncate">{{ p.name }}</div>
                    <div class="text-sm text-gray-500 mt-1">SKU: {{ p.sku || '—' }}</div>
                  </div>
                </div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="text-sm font-semibold text-gray-900">{{ formatCurrency(p.price) }}</div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium"
                  :class="approvalStatusClass(p)">
                  <span class="w-1.5 h-1.5 rounded-full mr-1.5" :class="approvalStatusDotClass(p)"></span>
                  {{ approvalStatusLabel(p) }}
                </span>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium"
                  :class="productStatusClass(p)">
                  <span class="w-1.5 h-1.5 rounded-full mr-1.5" :class="productStatusDotClass(p)"></span>
                  {{ productStatusLabel(p) }}
                </span>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="flex flex-col gap-1">
                  <span v-if="p.can_have_cashback && p.cashback_percentage" class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800">
                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Cashback {{ p.cashback_percentage }}%
                  </span>
                  <span v-if="p.can_have_miles" class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-purple-100 text-purple-800">
                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                    </svg>
                    Miles Enabled
                  </span>
                  <span v-if="!p.can_have_cashback && !p.can_have_miles" class="text-xs text-gray-400">—</span>
                </div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <span v-if="(p.quantity ?? 0) <= 0" class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                  <span class="w-1.5 h-1.5 bg-red-600 rounded-full mr-1.5"></span>
                  Out of stock
                </span>
                <span v-else-if="(p.quantity ?? 0) <= 5" class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                  <span class="w-1.5 h-1.5 bg-yellow-600 rounded-full mr-1.5"></span>
                  Low: {{ p.quantity }}
                </span>
                <span v-else class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                  <span class="w-1.5 h-1.5 bg-green-600 rounded-full mr-1.5"></span>
                  In stock: {{ p.quantity }}
                </span>
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                {{ formatDate(p.created_at) }}
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-right text-sm">
                <a 
                  :href="`/vendor/products/${p.id}/edit`" 
                  class="inline-flex items-center gap-1 text-admin-green hover:text-admin-forest font-medium mr-4"
                >
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                  </svg>
                  Edit
                </a>
                <button 
                  @click="confirmDelete(p)" 
                  class="inline-flex items-center gap-1 text-red-600 hover:text-red-800 font-medium"
                >
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                  </svg>
                  Delete
                </button>
              </td>
            </tr>
            <tr v-if="filteredSorted.length === 0">
              <td colspan="6" class="px-6 py-16 text-center">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-gray-100 rounded-full mb-4">
                  <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                  </svg>
                </div>
                <p class="text-gray-900 font-medium mb-1">No products found</p>
                <p class="text-gray-500 text-sm">Try adjusting your filters or add your first product</p>
                <a href="/vendor/products/create" class="inline-block mt-4 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                  Add Product
                </a>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Grid View -->
      <div v-else class="p-5">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
          <div 
            v-for="p in filteredSorted" 
            :key="p.id" 
            class="bg-white rounded-lg border border-gray-200 hover:shadow-lg transition-shadow duration-200 overflow-hidden group"
          >
            <div class="relative aspect-square overflow-hidden bg-gray-100">
              <img 
                v-if="p.featured_image" 
                :src="normalizeImg(p.featured_image)" 
                alt="" 
                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                @error="handleImageError"
              />
              <div v-else class="w-full h-full flex items-center justify-center">
                <svg class="w-16 h-16 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
              </div>
              <div class="absolute top-2 right-2 flex gap-2">
                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium backdrop-blur-sm" :class="approvalStatusClass(p)">
                  {{ approvalStatusLabel(p) }}
                </span>
              </div>
              <div class="absolute top-2 left-2">
                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium backdrop-blur-sm" :class="productStatusClass(p)">
                  {{ productStatusLabel(p) }}
                </span>
              </div>
            </div>
            <div class="p-4">
              <h3 class="font-semibold text-gray-900 truncate mb-1">{{ p.name }}</h3>
              <p class="text-xs text-gray-500 mb-2">SKU: {{ p.sku || '—' }}</p>
              
              <!-- Rewards Badges -->
              <div v-if="p.can_have_cashback || p.can_have_miles" class="flex flex-wrap gap-1 mb-2">
                <span v-if="p.can_have_cashback && p.cashback_percentage" class="inline-flex items-center px-1.5 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800">
                  <svg class="w-3 h-3 mr-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                  </svg>
                  {{ p.cashback_percentage }}%
                </span>
                <span v-if="p.can_have_miles" class="inline-flex items-center px-1.5 py-0.5 rounded text-xs font-medium bg-purple-100 text-purple-800">
                  <svg class="w-3 h-3 mr-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                  </svg>
                  Miles
                </span>
              </div>
              
              <div class="flex items-center justify-between mb-3">
                <span class="text-lg font-bold text-gray-900">{{ formatCurrency(p.price) }}</span>
                <span class="text-xs px-2 py-1 rounded-full" 
                  :class="{
                    'bg-red-100 text-red-800': (p.quantity ?? 0) <= 0,
                    'bg-yellow-100 text-yellow-800': (p.quantity ?? 0) > 0 && (p.quantity ?? 0) <= 5,
                    'bg-green-100 text-green-800': (p.quantity ?? 0) > 5
                  }">
                  {{ (p.quantity ?? 0) <= 0 ? 'Out' : (p.quantity ?? 0) <= 5 ? `Low: ${p.quantity}` : `Stock: ${p.quantity}` }}
                </span>
              </div>
              <div class="flex gap-2">
                <a 
                  :href="`/vendor/products/${p.id}/edit`" 
                  class="flex-1 px-3 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors text-sm font-medium text-center"
                >
                  Edit
                </a>
                <button 
                  v-if="!isApproved(p)"
                  @click="confirmDelete(p)" 
                  class="px-3 py-2 border border-red-300 text-red-600 rounded-lg hover:bg-red-50 transition-colors text-sm font-medium"
                >
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                  </svg>
                </button>
                <span v-else class="px-3 py-2 text-xs text-gray-400">Deletion restricted (admin only)</span>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Empty state for grid -->
        <div v-if="filteredSorted.length === 0" class="py-16 text-center">
          <div class="inline-flex items-center justify-center w-16 h-16 bg-gray-100 rounded-full mb-4">
            <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
            </svg>
          </div>
          <p class="text-gray-900 font-medium mb-1">No products found</p>
          <p class="text-gray-500 text-sm">Try adjusting your filters or add your first product</p>
          <a href="/vendor/products/create" class="inline-block mt-4 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
            Add Product
          </a>
        </div>
      </div>
    </div>
  </VendorLayout>
</template>

<script>
import VendorLayout from './VendorLayout.vue'
import axios from 'axios'

export default {
  components: { VendorLayout },
  data() {
    return { 
      loading: true, 
      search: '', 
      status: 'all',
      stockFilter: 'all',
      viewMode: 'table', // 'table' or 'grid'
      all: [], 
      filtered: [], 
      error: '',
      searchTimer: null
    }
  },
  computed: {
    filteredSorted() {
      const arr = Array.isArray(this.filtered) ? this.filtered : []
      try {
        return [...arr].sort((a, b) => {
          const ad = a && a.created_at ? new Date(a.created_at).getTime() : 0
          const bd = b && b.created_at ? new Date(b.created_at).getTime() : 0
          return bd - ad
        })
      } catch (e) { return arr }
    },
    stats() {
      const list = Array.isArray(this.all) ? this.all : []
      const statusOf = (p) => (p.approval_status || '').toLowerCase()
      let approved=0,pending=0,rejected=0,draft=0,outOfStock=0
      for (const p of list) {
        const s = statusOf(p)
        if (s === 'approved' || s === 'active') approved++
        else if (s === 'pending') pending++
        else if (s === 'rejected' || s === 'inactive') rejected++
        else if (s === 'draft') draft++
        const qty = (p.quantity ?? 0)
        if (!qty || qty <= 0) outOfStock++
      }
      return { total: list.length, approved, pending, rejected, draft, outOfStock }
    }
  },
  async mounted() {
    await this.loadProducts()
    // Load view preference from localStorage
    const savedView = localStorage.getItem('vendorProductsView')
    if (savedView) {
      this.viewMode = savedView
    }
  },
  methods: {
    async loadProducts() {
      this.loading = true
      this.error = ''
      try {
        const r = await axios.get('/api/vendor/products');
        // Laravel pagination returns data in r.data.data
        this.all = Array.isArray(r.data.data) ? r.data.data : [];
        this.filtered = this.all;
      } catch(e) { 
        console.error(e); 
        this.error = 'Failed to load products.' 
      } finally { 
        this.loading = false 
      }
    },
    onSearch() {
      clearTimeout(this.searchTimer)
      this.searchTimer = setTimeout(() => this.filter(), 300)
    },
    filter() {
      const s = this.search.trim().toLowerCase()
      const st = (this.status || 'all').toLowerCase()
      const stock = (this.stockFilter || 'all').toLowerCase()
      const statusOf = (p) => (p.approval_status || '').toLowerCase()
      
      this.filtered = this.all.filter(p => {
        // Search filter (name or SKU)
        const nameOk = !s || (p.name || '').toLowerCase().includes(s) || (p.sku || '').toLowerCase().includes(s)
        
        // Status filter
        const statusOk = st === 'all' || statusOf(p) === st
        
        // Stock filter
        let stockOk = true
        if (stock !== 'all') {
          const qty = p.quantity ?? 0
          if (stock === 'out-of-stock') {
            stockOk = qty <= 0
          } else if (stock === 'low-stock') {
            stockOk = qty > 0 && qty <= 5
          } else if (stock === 'in-stock') {
            stockOk = qty > 5
          }
        }
        
        return nameOk && statusOk && stockOk
      })
    },
    clearFilters() {
      this.search = ''
      this.status = 'all'
      this.stockFilter = 'all'
      this.filter()
    },
    toggleView() {
      this.viewMode = this.viewMode === 'table' ? 'grid' : 'table'
      // Save preference
      localStorage.setItem('vendorProductsView', this.viewMode)
    },
    formatCurrency(v) { 
      return 'RWF ' + Number(v||0).toLocaleString() 
    },
    formatDate(date) {
      if (!date) return '—'
      const d = new Date(date)
      const options = { year: 'numeric', month: 'short', day: 'numeric' }
      return d.toLocaleDateString('en-US', options)
    },
    normalizeImg(path) {
      if (typeof path === 'string' && (path.startsWith('http://') || path.startsWith('https://'))) {
        return path;
      }
      const raw = String(path || '').replace(/^\/+/, '');
      if (!raw) return '';
      if (raw.startsWith('storage/')) {
        return '/' + raw;
      }
      if (raw.startsWith('public/')) {
        return '/storage/' + raw.replace(/^public\//, '');
      }
      return '/storage/' + raw;
    },
    handleImageError(e) {
      e.target.style.display = 'none'
    },
    rawStatus(p){ 
      return String(p.approval_status || '').toLowerCase() 
    },
    statusLabel(p){
      const s = this.rawStatus(p)
      if (s === 'approved' || s === 'active') return 'Approved'
      if (s === 'pending') return 'Pending'
      if (s === 'rejected' || s === 'inactive') return 'Rejected'
      if (s === 'draft') return 'Draft'
      return s ? (s.charAt(0).toUpperCase()+s.slice(1)) : 'Unknown'
    },
    statusClass(p){
      const s = this.rawStatus(p)
      return {
        'bg-green-100 text-green-800': (s === 'approved' || s === 'active'),
        'bg-yellow-100 text-yellow-800': s === 'pending',
        'bg-red-100 text-red-800': (s === 'rejected' || s === 'inactive'),
        'bg-gray-100 text-gray-800': (!s || s === 'draft'),
      }
    },
    // Approval Status methods
    approvalStatusLabel(p){
      const s = String(p.approval_status || '').toLowerCase()
      if (s === 'approved') return 'Approved'
      if (s === 'pending') return 'Pending'
      if (s === 'rejected') return 'Rejected'
      return s ? (s.charAt(0).toUpperCase()+s.slice(1)) : 'Unknown'
    },
    approvalStatusClass(p){
      const s = String(p.approval_status || '').toLowerCase()
      return {
        'bg-green-100 text-green-800': s === 'approved',
        'bg-yellow-100 text-yellow-800': s === 'pending',
        'bg-red-100 text-red-800': s === 'rejected',
        'bg-gray-100 text-gray-800': !s,
      }
    },
    approvalStatusDotClass(p){
      const s = String(p.approval_status || '').toLowerCase()
      return {
        'bg-green-600': s === 'approved',
        'bg-yellow-600': s === 'pending',
        'bg-red-600': s === 'rejected',
        'bg-gray-600': !s,
      }
    },
    // Product Status methods
    productStatusLabel(p){
      const s = String(p.product_status || '').toLowerCase()
      if (s === 'active') return 'Active'
      if (s === 'inactive') return 'Inactive'
      return s ? (s.charAt(0).toUpperCase()+s.slice(1)) : 'Unknown'
    },
    productStatusClass(p){
      const s = String(p.product_status || '').toLowerCase()
      return {
        'bg-blue-100 text-blue-800': s === 'active',
        'bg-gray-100 text-gray-800': s === 'inactive' || !s,
      }
    },
    productStatusDotClass(p){
      const s = String(p.product_status || '').toLowerCase()
      return {
        'bg-blue-600': s === 'active',
        'bg-gray-600': s === 'inactive' || !s,
      }
    },
    isApproved(p){
      const s = String(p.approval_status || '').toLowerCase()
      return s === 'approved'
    },
    statusDotClass(p){
      const s = this.rawStatus(p)
      return {
        'bg-green-600': (s === 'approved' || s === 'active'),
        'bg-yellow-600': s === 'pending',
        'bg-red-600': (s === 'rejected' || s === 'inactive'),
        'bg-gray-600': (!s || s === 'draft'),
      }
    },
    async confirmDelete(p) {
      const ok = await window.AppConfirm?.(`Delete product "${p.name}"? This cannot be undone.`)
      if (!ok) return
      try {
        await axios.delete(`/api/vendor/products/${p.id}`)
        this.all = this.all.filter(x => x.id !== p.id)
        this.filter()
      } catch (e) {
        console.error('Delete failed', e)
        alert('Failed to delete product. Please try again.')
      }
    }
  }
}
</script>

