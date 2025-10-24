<template>
  <AdminLayout 
    title="Offer History & Analytics" 
    description="Track offer redemptions, view usage analytics and performance reports"
    @page-changed="handlePageChange"
  >
    <!-- Breadcrumb -->
    <nav class="flex mb-6" aria-label="Breadcrumb">
      <ol class="inline-flex items-center space-x-1 md:space-x-3">
        <li class="inline-flex items-center">
          <a href="/admin" class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-blue-600">
            <svg class="w-3 h-3 mr-2.5" fill="currentColor" viewBox="0 0 20 20">
              <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
            </svg>
            Dashboard
          </a>
        </li>
        <li>
          <div class="flex items-center">
            <svg class="w-3 h-3 text-gray-400 mx-1" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
            </svg>
            <a href="/admin/offers" class="ml-1 text-sm font-medium text-gray-700 hover:text-blue-600 md:ml-2">Offers</a>
          </div>
        </li>
        <li aria-current="page">
          <div class="flex items-center">
            <svg class="w-3 h-3 text-gray-400 mx-1" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
            </svg>
            <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2">History & Analytics</span>
          </div>
        </li>
      </ol>
    </nav>

    <!-- Loading State -->
    <div v-if="loading" class="flex justify-center items-center py-12">
      <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-purple-600"></div>
      <span class="ml-2 text-gray-600">Loading offer history...</span>
    </div>

    <!-- Main Content -->
    <div v-else>
      <!-- Analytics Overview -->
      <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
          <div class="flex items-center">
            <div class="flex-1">
              <h3 class="text-lg font-semibold text-gray-900">{{ analytics.total_offers || 0 }}</h3>
              <p class="text-sm text-gray-600">Total Offers</p>
            </div>
            <div class="p-3 bg-blue-100 rounded-lg">
              <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
              </svg>
            </div>
          </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
          <div class="flex items-center">
            <div class="flex-1">
              <h3 class="text-lg font-semibold text-gray-900">{{ analytics.total_redemptions || 0 }}</h3>
              <p class="text-sm text-gray-600">Total Redemptions</p>
            </div>
            <div class="p-3 bg-green-100 rounded-lg">
              <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
              </svg>
            </div>
          </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
          <div class="flex items-center">
            <div class="flex-1">
              <h3 class="text-lg font-semibold text-gray-900">{{ analytics.active_offers || 0 }}</h3>
              <p class="text-sm text-gray-600">Active Offers</p>
            </div>
            <div class="p-3 bg-purple-100 rounded-lg">
              <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
              </svg>
            </div>
          </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
          <div class="flex items-center">
            <div class="flex-1">
              <h3 class="text-lg font-semibold text-gray-900">{{ redemptionRate }}%</h3>
              <p class="text-sm text-gray-600">Redemption Rate</p>
            </div>
            <div class="p-3 bg-yellow-100 rounded-lg">
              <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
              </svg>
            </div>
          </div>
        </div>
      </div>

      <!-- Quick Actions -->
      <div class="mb-6 flex flex-wrap gap-3">
        <a
          href="/admin/offers"
          class="bg-purple-600 text-white px-4 py-2 rounded-md hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-purple-500 flex items-center"
        >
          <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
          </svg>
          ← Back to Offers
        </a>
        
        <button
          @click="exportReport"
          :disabled="exporting"
          class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 flex items-center disabled:opacity-50"
        >
          <svg v-if="!exporting" class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
          </svg>
          <svg v-else class="animate-spin w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
          </svg>
          {{ exporting ? 'Exporting...' : 'Export Report' }}
        </button>
        
        <button
          @click="refreshData"
          class="bg-gray-600 text-white px-4 py-2 rounded-md hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 flex items-center"
        >
          <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
          </svg>
          Refresh
        </button>
      </div>

      <!-- Filters -->
      <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Search</label>
            <input
              v-model="filters.search"
              type="text"
              placeholder="Search offers, partners..."
              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
              @input="debouncedSearch"
            />
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Partner</label>
            <select
              v-model="filters.partner_id"
              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
              @change="applyFilters"
            >
              <option value="">All Partners</option>
              <option v-for="partner in partners" :key="partner.id" :value="partner.id">
                {{ partner.company_name }}
              </option>
            </select>
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Date Range</label>
            <select
              v-model="filters.date_range"
              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
              @change="applyFilters"
            >
              <option value="all">All Time</option>
              <option value="today">Today</option>
              <option value="week">This Week</option>
              <option value="month">This Month</option>
              <option value="quarter">This Quarter</option>
              <option value="year">This Year</option>
            </select>
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
            <select
              v-model="filters.status"
              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
              @change="applyFilters"
            >
              <option value="">All Status</option>
              <option value="active">Active</option>
              <option value="inactive">Inactive</option>
              <option value="expired">Expired</option>
            </select>
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Sort By</label>
            <select
              v-model="filters.sort_by"
              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
              @change="applyFilters"
            >
              <option value="redemptions_desc">Most Redeemed</option>
              <option value="redemptions_asc">Least Redeemed</option>
              <option value="created_desc">Newest First</option>
              <option value="created_asc">Oldest First</option>
              <option value="value_desc">Highest Value</option>
              <option value="value_asc">Lowest Value</option>
            </select>
          </div>
        </div>
      </div>

      <!-- Offer History Table -->
      <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
          <h3 class="text-lg font-semibold text-gray-900">Offer Performance History</h3>
          <p class="text-sm text-gray-600 mt-1">Detailed redemption tracking and analytics</p>
        </div>

        <div class="overflow-x-auto">
          <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
              <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Offer Details
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Partner
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Value & Miles
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Redemptions
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Performance
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Status
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Actions
                </th>
              </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
              <tr v-for="offer in offers" :key="offer.id" class="hover:bg-gray-50">
                <!-- Offer Details -->
                <td class="px-6 py-4">
                  <div class="flex items-center">
                    <div class="flex-shrink-0 h-12 w-12">
                      <img v-if="offer.image" 
                           :src="`/storage/${offer.image}`" 
                           :alt="offer.title"
                           class="h-12 w-12 rounded-lg object-cover border border-gray-200">
                      <div v-else class="h-12 w-12 rounded-lg bg-purple-100 flex items-center justify-center">
                        <svg class="h-6 w-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                        </svg>
                      </div>
                    </div>
                    <div class="ml-4">
                      <div class="text-sm font-medium text-gray-900">{{ offer.title }}</div>
                      <div class="text-sm text-gray-500">{{ truncateText(offer.description, 60) }}</div>
                      <div class="text-xs text-gray-400 mt-1">Created {{ formatDate(offer.created_at) }}</div>
                    </div>
                  </div>
                </td>

                <!-- Partner -->
                <td class="px-6 py-4">
                  <div class="text-sm font-medium text-gray-900">{{ offer.partner?.company_name || 'N/A' }}</div>
                  <div class="text-sm text-gray-500">{{ offer.partner?.industry || 'N/A' }}</div>
                </td>

                <!-- Value & Miles -->
                <td class="px-6 py-4">
                  <div class="text-sm font-medium text-gray-900">{{ formatCurrency(offer.value) }}</div>
                  <div class="text-sm text-gray-500">{{ offer.miles_required }} miles</div>
                  <div class="text-xs text-green-600 font-medium" v-if="offer.discount_percentage > 0">
                    {{ offer.discount_percentage }}% savings
                  </div>
                </td>

                <!-- Redemptions -->
                <td class="px-6 py-4">
                  <div class="text-sm font-medium text-gray-900">
                    {{ offer.quantity_redeemed || 0 }} used
                  </div>
                  <div class="text-sm text-gray-500">
                    {{ offer.quantity_available ? `${offer.quantity_available - (offer.quantity_redeemed || 0)} left` : 'Unlimited' }}
                  </div>
                  <div class="w-full bg-gray-200 rounded-full h-2 mt-2" v-if="offer.quantity_available">
                    <div 
                      class="bg-purple-600 h-2 rounded-full" 
                      :style="{ width: Math.min(((offer.quantity_redeemed || 0) / offer.quantity_available) * 100, 100) + '%' }"
                    ></div>
                  </div>
                </td>

                <!-- Performance -->
                <td class="px-6 py-4">
                  <div class="text-sm font-medium" :class="getPerformanceColor(offer.performance_score)">
                    {{ offer.performance_score || 'N/A' }}%
                  </div>
                  <div class="text-xs text-gray-500">Performance Score</div>
                  <div class="text-xs text-gray-400 mt-1">
                    {{ offer.last_redeemed ? `Last: ${formatDate(offer.last_redeemed)}` : 'Never used' }}
                  </div>
                </td>

                <!-- Status -->
                <td class="px-6 py-4">
                  <span 
                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium"
                    :class="getStatusBadge(offer.status, offer.expires_at)"
                  >
                    {{ getStatusText(offer.status, offer.expires_at) }}
                  </span>
                  <div v-if="offer.expires_at" class="text-xs text-gray-500 mt-1">
                    Expires {{ formatDate(offer.expires_at) }}
                  </div>
                </td>

                <!-- Actions -->
                <td class="px-6 py-4">
                  <div class="flex items-center space-x-2">
                    <a
                      :href="`/admin/offers/${offer.id}/edit`"
                      class="text-purple-600 hover:text-purple-900 text-sm font-medium"
                    >
                      Edit
                    </a>
                    <button
                      @click="viewOfferDetails(offer)"
                      class="text-blue-600 hover:text-blue-900 text-sm font-medium"
                    >
                      Details
                    </button>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>

          <!-- Empty State -->
          <div v-if="offers.length === 0" class="text-center py-12">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
            </svg>
            <h3 class="mt-2 text-sm font-medium text-gray-900">No history found</h3>
            <p class="mt-1 text-sm text-gray-500">No offers match your current filters.</p>
          </div>
        </div>

        <!-- Pagination -->
        <div v-if="pagination.total > pagination.per_page" class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6">
          <div class="flex items-center justify-between">
            <div class="flex-1 flex justify-between sm:hidden">
              <button
                @click="changePage(pagination.current_page - 1)"
                :disabled="pagination.current_page <= 1"
                class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 disabled:opacity-50"
              >
                Previous
              </button>
              <button
                @click="changePage(pagination.current_page + 1)"
                :disabled="pagination.current_page >= pagination.last_page"
                class="ml-3 relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 disabled:opacity-50"
              >
                Next
              </button>
            </div>
            <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
              <div>
                <p class="text-sm text-gray-700">
                  Showing {{ ((pagination.current_page - 1) * pagination.per_page) + 1 }} to 
                  {{ Math.min(pagination.current_page * pagination.per_page, pagination.total) }} of 
                  {{ pagination.total }} results
                </p>
              </div>
              <div>
                <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px" aria-label="Pagination">
                  <button
                    @click="changePage(pagination.current_page - 1)"
                    :disabled="pagination.current_page <= 1"
                    class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50 disabled:opacity-50"
                  >
                    Previous
                  </button>
                  <button
                    v-for="page in visiblePages"
                    :key="page"
                    @click="changePage(page)"
                    :class="page === pagination.current_page 
                      ? 'bg-purple-50 border-purple-500 text-purple-600' 
                      : 'bg-white border-gray-300 text-gray-500 hover:bg-gray-50'"
                    class="relative inline-flex items-center px-4 py-2 border text-sm font-medium"
                  >
                    {{ page }}
                  </button>
                  <button
                    @click="changePage(pagination.current_page + 1)"
                    :disabled="pagination.current_page >= pagination.last_page"
                    class="relative inline-flex items-center px-2 py-2 rounded-r-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50 disabled:opacity-50"
                  >
                    Next
                  </button>
                </nav>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Offer Details Modal -->
    <div v-if="selectedOffer" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50" @click="closeModal">
      <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white" @click.stop>
        <div class="mt-3">
          <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-medium text-gray-900">Offer Details & Analytics</h3>
            <button @click="closeModal" class="text-gray-400 hover:text-gray-600">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
              </svg>
            </button>
          </div>
          
          <div class="space-y-4">
            <div class="grid grid-cols-2 gap-4">
              <div>
                <h4 class="font-medium text-gray-900">{{ selectedOffer.title }}</h4>
                <p class="text-sm text-gray-600">{{ selectedOffer.description }}</p>
              </div>
              <div class="text-right">
                <div class="text-lg font-semibold text-gray-900">{{ formatCurrency(selectedOffer.value) }}</div>
                <div class="text-sm text-gray-500">{{ selectedOffer.miles_required }} miles required</div>
              </div>
            </div>
            
            <div class="grid grid-cols-3 gap-4 pt-4 border-t">
              <div class="text-center">
                <div class="text-xl font-bold text-purple-600">{{ selectedOffer.quantity_redeemed || 0 }}</div>
                <div class="text-sm text-gray-500">Times Redeemed</div>
              </div>
              <div class="text-center">
                <div class="text-xl font-bold text-green-600">
                  {{ selectedOffer.quantity_available ? (selectedOffer.quantity_available - (selectedOffer.quantity_redeemed || 0)) : '∞' }}
                </div>
                <div class="text-sm text-gray-500">Available</div>
              </div>
              <div class="text-center">
                <div class="text-xl font-bold text-blue-600">{{ selectedOffer.performance_score || 0 }}%</div>
                <div class="text-sm text-gray-500">Performance</div>
              </div>
            </div>
          </div>
          
          <div class="mt-6 flex justify-end space-x-3">
            <button @click="closeModal" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400">
              Close
            </button>
            <a 
              :href="`/admin/offers/${selectedOffer.id}/edit`"
              class="px-4 py-2 bg-purple-600 text-white rounded-md hover:bg-purple-700"
            >
              Edit Offer
            </a>
          </div>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script>
import { ref, reactive, computed, onMounted } from 'vue'
import AdminLayout from './AdminLayout.vue'
import axios from 'axios'

export default {
  name: 'OfferHistory',
  components: {
    AdminLayout
  },
  setup() {
    const loading = ref(true)
    const exporting = ref(false)
    const offers = ref([])
    const partners = ref([])
    const analytics = ref({})
    const selectedOffer = ref(null)
    
    const filters = reactive({
      search: '',
      partner_id: '',
      date_range: 'all',
      status: '',
      sort_by: 'redemptions_desc'
    })
    
    const pagination = reactive({
      current_page: 1,
      per_page: 20,
      total: 0,
      last_page: 1
    })
    
    let searchTimeout = null

    // Computed values
    const redemptionRate = computed(() => {
      if (!analytics.value.total_offers || !analytics.value.total_redemptions) return 0
      return Math.round((analytics.value.total_redemptions / analytics.value.total_offers) * 100)
    })

    const visiblePages = computed(() => {
      const pages = []
      const start = Math.max(1, pagination.current_page - 2)
      const end = Math.min(pagination.last_page, pagination.current_page + 2)
      
      for (let i = start; i <= end; i++) {
        pages.push(i)
      }
      return pages
    })

    // Methods
    const loadOfferHistory = async (page = 1) => {
      try {
        const params = {
          page,
          per_page: pagination.per_page,
          ...filters
        }
        
        const response = await axios.get('/api/admin/offers/history', { params })
        offers.value = response.data.data || []
        
        // Update pagination
        pagination.current_page = response.data.current_page || 1
        pagination.per_page = response.data.per_page || 20
        pagination.total = response.data.total || 0
        pagination.last_page = response.data.last_page || 1
        
      } catch (error) {
        console.error('Error loading offer history:', error)
        offers.value = []
      }
    }

    const loadAnalytics = async () => {
      try {
        const response = await axios.get('/api/admin/offers/analytics')
        analytics.value = response.data || {}
      } catch (error) {
        console.error('Error loading analytics:', error)
        analytics.value = {}
      }
    }

    const loadPartners = async () => {
      try {
        const response = await axios.get('/api/admin/partners', { 
          params: { status: 'approved', per_page: 100 } 
        })
        partners.value = response.data.data || []
      } catch (error) {
        console.error('Error loading partners:', error)
        partners.value = []
      }
    }

    const debouncedSearch = () => {
      if (searchTimeout) clearTimeout(searchTimeout)
      searchTimeout = setTimeout(() => {
        applyFilters()
      }, 500)
    }

    const applyFilters = () => {
      pagination.current_page = 1
      loadOfferHistory(1)
    }

    const changePage = (page) => {
      if (page >= 1 && page <= pagination.last_page) {
        loadOfferHistory(page)
      }
    }

    const refreshData = async () => {
      loading.value = true
      await Promise.all([
        loadOfferHistory(pagination.current_page),
        loadAnalytics(),
        loadPartners()
      ])
      loading.value = false
    }

    const exportReport = async () => {
      exporting.value = true
      try {
        const response = await axios.get('/api/admin/offers/export', {
          params: filters,
          responseType: 'blob'
        })
        
        // Create download link
        const blob = new Blob([response.data], { type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' })
        const url = window.URL.createObjectURL(blob)
        const link = document.createElement('a')
        link.href = url
        link.download = `offer-history-${new Date().toISOString().split('T')[0]}.xlsx`
        link.click()
        window.URL.revokeObjectURL(url)
        
      } catch (error) {
        console.error('Error exporting report:', error)
        alert('Failed to export report')
      } finally {
        exporting.value = false
      }
    }

    const viewOfferDetails = (offer) => {
      selectedOffer.value = offer
    }

    const closeModal = () => {
      selectedOffer.value = null
    }

    // Utility functions
    const formatCurrency = (amount) => {
      if (!amount) return 'RWF 0'
      return `RWF ${parseFloat(amount).toLocaleString()}`
    }

    const formatDate = (date) => {
      if (!date) return 'N/A'
      return new Date(date).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric'
      })
    }

    const truncateText = (text, length) => {
      if (!text) return ''
      return text.length > length ? text.substring(0, length) + '...' : text
    }

    const getStatusBadge = (status, expiresAt) => {
      if (expiresAt && new Date(expiresAt) < new Date()) {
        return 'bg-red-100 text-red-800'
      }
      switch (status) {
        case 'active': return 'bg-green-100 text-green-800'
        case 'inactive': return 'bg-gray-100 text-gray-800'
        default: return 'bg-gray-100 text-gray-800'
      }
    }

    const getStatusText = (status, expiresAt) => {
      if (expiresAt && new Date(expiresAt) < new Date()) {
        return 'Expired'
      }
      return status.charAt(0).toUpperCase() + status.slice(1)
    }

    const getPerformanceColor = (score) => {
      if (!score) return 'text-gray-500'
      if (score >= 80) return 'text-green-600'
      if (score >= 60) return 'text-yellow-600'
      if (score >= 40) return 'text-orange-600'
      return 'text-red-600'
    }

    const handlePageChange = (pageName) => {
      console.log('Page changed to:', pageName)
    }

    // Initialize data
    onMounted(async () => {
      loading.value = true
      await Promise.all([
        loadOfferHistory(),
        loadAnalytics(),
        loadPartners()
      ])
      loading.value = false
    })

    return {
      loading,
      exporting,
      offers,
      partners,
      analytics,
      selectedOffer,
      filters,
      pagination,
      redemptionRate,
      visiblePages,
      loadOfferHistory,
      loadAnalytics,
      debouncedSearch,
      applyFilters,
      changePage,
      refreshData,
      exportReport,
      viewOfferDetails,
      closeModal,
      formatCurrency,
      formatDate,
      truncateText,
      getStatusBadge,
      getStatusText,
      getPerformanceColor,
      handlePageChange
    }
  }
}
</script>

<style scoped>
/* Component-specific styles */
</style>