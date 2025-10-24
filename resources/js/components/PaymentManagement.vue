<template>
  <AdminLayout 
    title="Payments & Commissions" 
    description="Manage client cashback, Toonga commissions, and vendor share payments"
    @page-changed="handlePageChange"
  >
    <!-- Analytics Overview -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
      <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="flex items-center">
          <div class="flex-1">
            <h3 class="text-lg font-semibold text-purple-600">{{ formatCurrency(analytics.total_cashback || 0) }}</h3>
            <p class="text-sm text-gray-600">Total Cashback</p>
          </div>
          <div class="p-3 bg-purple-100 rounded-lg">
            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/>
            </svg>
          </div>
        </div>
        <div class="mt-2 text-xs text-gray-500">
          {{ analytics.cashback_count || 0 }} payments
        </div>
      </div>

      <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="flex items-center">
          <div class="flex-1">
            <h3 class="text-lg font-semibold text-blue-600">{{ formatCurrency(analytics.total_commission || 0) }}</h3>
            <p class="text-sm text-gray-600">Toonga Commission</p>
          </div>
          <div class="p-3 bg-blue-100 rounded-lg">
            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
            </svg>
          </div>
        </div>
        <div class="mt-2 text-xs text-gray-500">
          {{ analytics.commission_count || 0 }} payments
        </div>
      </div>

      <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="flex items-center">
          <div class="flex-1">
            <h3 class="text-lg font-semibold text-green-600">{{ formatCurrency(analytics.total_vendor_share || 0) }}</h3>
            <p class="text-sm text-gray-600">Vendor Shares</p>
          </div>
          <div class="p-3 bg-green-100 rounded-lg">
            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
            </svg>
          </div>
        </div>
        <div class="mt-2 text-xs text-gray-500">
          {{ analytics.vendor_share_count || 0 }} payments
        </div>
      </div>

      <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="flex items-center">
          <div class="flex-1">
            <h3 class="text-lg font-semibold text-yellow-600">{{ analytics.pending_count || 0 }}</h3>
            <p class="text-sm text-gray-600">Pending Payments</p>
          </div>
          <div class="p-3 bg-yellow-100 rounded-lg">
            <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
          </div>
        </div>
        <div class="mt-2 text-xs text-gray-500">
          {{ formatCurrency(analytics.pending_amount || 0) }} total
        </div>
      </div>
    </div>

    <!-- Quick Actions -->
    <div class="mb-6 flex flex-wrap gap-3">
      <button
        @click="activeTab = 'all'"
        :class="activeTab === 'all' ? 'bg-purple-600 text-white' : 'bg-white text-gray-700 border border-gray-300'"
        class="px-4 py-2 rounded-md hover:bg-purple-700 hover:text-white focus:outline-none focus:ring-2 focus:ring-purple-500 flex items-center"
      >
        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
        </svg>
        All Payments
      </button>

      <button
        @click="activeTab = 'cashback'"
        :class="activeTab === 'cashback' ? 'bg-purple-600 text-white' : 'bg-white text-gray-700 border border-gray-300'"
        class="px-4 py-2 rounded-md hover:bg-purple-700 hover:text-white focus:outline-none focus:ring-2 focus:ring-purple-500 flex items-center"
      >
        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/>
        </svg>
        Client Cashback
      </button>

      <button
        @click="activeTab = 'commission'"
        :class="activeTab === 'commission' ? 'bg-blue-600 text-white' : 'bg-white text-gray-700 border border-gray-300'"
        class="px-4 py-2 rounded-md hover:bg-blue-700 hover:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 flex items-center"
      >
        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
        </svg>
        Toonga Commission
      </button>

      <button
        @click="activeTab = 'vendor_share'"
        :class="activeTab === 'vendor_share' ? 'bg-green-600 text-white' : 'bg-white text-gray-700 border border-gray-300'"
        class="px-4 py-2 rounded-md hover:bg-green-700 hover:text-white focus:outline-none focus:ring-2 focus:ring-green-500 flex items-center"
      >
        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
        </svg>
        Vendor Shares
      </button>

      <button
        @click="processSelectedPayments"
        v-if="selectedPayments.length > 0"
        :disabled="processing"
        class="bg-yellow-600 text-white px-4 py-2 rounded-md hover:bg-yellow-700 focus:outline-none focus:ring-2 focus:ring-yellow-500 flex items-center disabled:opacity-50"
      >
        <svg v-if="!processing" class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
        </svg>
        <svg v-else class="animate-spin w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24">
          <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
          <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
        </svg>
        {{ processing ? 'Processing...' : `Process Selected (${selectedPayments.length})` }}
      </button>

      <button
        @click="refreshPayments"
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
            placeholder="Search payments, recipients..."
            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
            @input="debouncedSearch"
          />
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
          <select
            v-model="filters.status"
            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
            @change="applyFilters"
          >
            <option value="">All Status</option>
            <option value="pending">Pending</option>
            <option value="processing">Processing</option>
            <option value="completed">Completed</option>
            <option value="failed">Failed</option>
            <option value="cancelled">Cancelled</option>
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
          </select>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Payment Method</label>
          <select
            v-model="filters.payment_method"
            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
            @change="applyFilters"
          >
            <option value="">All Methods</option>
            <option value="mobile_money">Mobile Money</option>
            <option value="bank_transfer">Bank Transfer</option>
            <option value="cash">Cash</option>
          </select>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Sort By</label>
          <select
            v-model="filters.sort_by"
            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
            @change="applyFilters"
          >
            <option value="created_desc">Newest First</option>
            <option value="created_asc">Oldest First</option>
            <option value="amount_desc">Highest Amount</option>
            <option value="amount_asc">Lowest Amount</option>
            <option value="status_pending">Pending First</option>
          </select>
        </div>
      </div>
    </div>

    <!-- Loading State -->
    <div v-if="loading" class="flex justify-center items-center py-12">
      <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-purple-600"></div>
      <span class="ml-2 text-gray-600">Loading payments...</span>
    </div>

    <!-- Payments Table -->
    <div v-else class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
      <div class="px-6 py-4 border-b border-gray-200">
        <div class="flex items-center justify-between">
          <div>
            <h3 class="text-lg font-semibold text-gray-900">{{ getTabTitle() }}</h3>
            <p class="text-sm text-gray-600 mt-1">Manage and track all payment transactions</p>
          </div>
          <div class="flex items-center space-x-2">
            <span class="text-sm text-gray-500">{{ payments.length }} payments found</span>
          </div>
        </div>
      </div>

      <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-6 py-3 text-left">
                <input
                  type="checkbox"
                  @change="toggleSelectAll"
                  :checked="selectedPayments.length === payments.length && payments.length > 0"
                  class="rounded border-gray-300 text-purple-600 focus:ring-purple-500"
                />
              </th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                Payment Details
              </th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                Recipient
              </th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                Amount
              </th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                Status
              </th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                Method
              </th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                Date
              </th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                Actions
              </th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-gray-200">
            <tr v-for="payment in payments" :key="payment.id" class="hover:bg-gray-50">
              <td class="px-6 py-4">
                <input
                  type="checkbox"
                  :value="payment.id"
                  v-model="selectedPayments"
                  class="rounded border-gray-300 text-purple-600 focus:ring-purple-500"
                />
              </td>

              <!-- Payment Details -->
              <td class="px-6 py-4">
                <div>
                  <div class="text-sm font-medium text-gray-900">{{ payment.reference_number }}</div>
                  <div class="text-sm text-gray-500">{{ payment.description || 'No description' }}</div>
                  <div class="mt-1">
                    <span 
                      class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium"
                      :class="getPaymentTypeBadge(payment.payment_type)"
                    >
                      {{ getPaymentTypeText(payment.payment_type) }}
                    </span>
                  </div>
                </div>
              </td>

              <!-- Recipient -->
              <td class="px-6 py-4">
                <div class="text-sm font-medium text-gray-900">{{ payment.recipient_name || 'N/A' }}</div>
                <div class="text-sm text-gray-500">
                  {{ payment.payment_type === 'cashback' ? 'Client' : 
                     payment.payment_type === 'vendor_share' ? 'Vendor' : 'Platform' }}
                </div>
              </td>

              <!-- Amount -->
              <td class="px-6 py-4">
                <div class="text-sm font-medium text-gray-900">{{ formatCurrency(payment.amount) }}</div>
                <div class="text-sm text-gray-500">{{ payment.currency }}</div>
              </td>

              <!-- Status -->
              <td class="px-6 py-4">
                <span 
                  class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium"
                  :class="getStatusBadge(payment.status)"
                >
                  {{ getStatusText(payment.status) }}
                </span>
                <div v-if="payment.failure_reason" class="text-xs text-red-600 mt-1">
                  {{ payment.failure_reason }}
                </div>
              </td>

              <!-- Payment Method -->
              <td class="px-6 py-4">
                <div class="text-sm text-gray-900">{{ getPaymentMethodText(payment.payment_method) }}</div>
                <div v-if="payment.external_reference" class="text-xs text-gray-500">
                  Ref: {{ payment.external_reference }}
                </div>
              </td>

              <!-- Date -->
              <td class="px-6 py-4">
                <div class="text-sm text-gray-900">{{ formatDate(payment.created_at) }}</div>
                <div v-if="payment.completed_at" class="text-xs text-gray-500">
                  Completed: {{ formatDate(payment.completed_at) }}
                </div>
              </td>

              <!-- Actions -->
              <td class="px-6 py-4">
                <div class="flex items-center space-x-2">
                  <button
                    v-if="payment.status === 'pending'"
                    @click="processPayment(payment)"
                    class="text-blue-600 hover:text-blue-900 text-sm font-medium"
                  >
                    Process
                  </button>
                  <button
                    @click="viewPaymentDetails(payment)"
                    class="text-purple-600 hover:text-purple-900 text-sm font-medium"
                  >
                    Details
                  </button>
                  <button
                    v-if="payment.status === 'pending' || payment.status === 'processing'"
                    @click="cancelPayment(payment)"
                    class="text-red-600 hover:text-red-900 text-sm font-medium"
                  >
                    Cancel
                  </button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>

        <!-- Empty State -->
        <div v-if="payments.length === 0" class="text-center py-12">
          <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/>
          </svg>
          <h3 class="mt-2 text-sm font-medium text-gray-900">No payments found</h3>
          <p class="mt-1 text-sm text-gray-500">No payments match your current filters.</p>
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

    <!-- Payment Details Modal -->
    <div v-if="selectedPayment" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50" @click="closeModal">
      <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white" @click.stop>
        <div class="mt-3">
          <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-medium text-gray-900">Payment Details</h3>
            <button @click="closeModal" class="text-gray-400 hover:text-gray-600">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
              </svg>
            </button>
          </div>
          
          <div class="space-y-4">
            <div class="grid grid-cols-2 gap-4">
              <div>
                <h4 class="font-medium text-gray-900">Payment Information</h4>
                <p class="text-sm text-gray-600">Reference: {{ selectedPayment.reference_number }}</p>
                <p class="text-sm text-gray-600">Type: {{ getPaymentTypeText(selectedPayment.payment_type) }}</p>
                <p class="text-sm text-gray-600">Amount: {{ formatCurrency(selectedPayment.amount) }}</p>
              </div>
              <div class="text-right">
                <div class="text-lg font-semibold text-gray-900">{{ getStatusText(selectedPayment.status) }}</div>
                <div class="text-sm text-gray-500">{{ getPaymentMethodText(selectedPayment.payment_method) }}</div>
              </div>
            </div>
            
            <div class="pt-4 border-t">
              <h4 class="font-medium text-gray-900 mb-2">Recipient Details</h4>
              <p class="text-sm text-gray-600">{{ selectedPayment.recipient_name || 'N/A' }}</p>
              <p class="text-sm text-gray-500">{{ selectedPayment.description || 'No description provided' }}</p>
            </div>

            <div v-if="selectedPayment.metadata" class="pt-4 border-t">
              <h4 class="font-medium text-gray-900 mb-2">Additional Information</h4>
              <pre class="text-xs text-gray-600 bg-gray-50 p-2 rounded">{{ JSON.stringify(selectedPayment.metadata, null, 2) }}</pre>
            </div>
          </div>
          
          <div class="mt-6 flex justify-end space-x-3">
            <button @click="closeModal" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400">
              Close
            </button>
            <button 
              v-if="selectedPayment.status === 'pending'"
              @click="processPayment(selectedPayment); closeModal()"
              class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700"
            >
              Process Payment
            </button>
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
  name: 'PaymentManagement',
  components: {
    AdminLayout
  },
  setup() {
    const loading = ref(true)
    const processing = ref(false)
    const payments = ref([])
    const selectedPayments = ref([])
    const selectedPayment = ref(null)
    const analytics = ref({})
    const activeTab = ref('all')
    
    const filters = reactive({
      search: '',
      status: '',
      date_range: 'all',
      payment_method: '',
      sort_by: 'created_desc'
    })
    
    const pagination = reactive({
      current_page: 1,
      per_page: 20,
      total: 0,
      last_page: 1
    })
    
    let searchTimeout = null

    // Computed values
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
    const loadPayments = async (page = 1) => {
      try {
        const params = {
          page,
          per_page: pagination.per_page,
          payment_type: activeTab.value === 'all' ? '' : activeTab.value,
          ...filters
        }
        
        const response = await axios.get('/api/admin/payments', { params })
        payments.value = response.data.data || []
        
        // Update pagination
        pagination.current_page = response.data.current_page || 1
        pagination.per_page = response.data.per_page || 20
        pagination.total = response.data.total || 0
        pagination.last_page = response.data.last_page || 1
        
      } catch (error) {
        console.error('Error loading payments:', error)
        payments.value = []
      }
    }

    const loadAnalytics = async () => {
      try {
        const response = await axios.get('/api/admin/payments/analytics')
        analytics.value = response.data || {}
      } catch (error) {
        console.error('Error loading analytics:', error)
        analytics.value = {}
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
      loadPayments(1)
    }

    const changePage = (page) => {
      if (page >= 1 && page <= pagination.last_page) {
        loadPayments(page)
      }
    }

    const refreshPayments = async () => {
      loading.value = true
      selectedPayments.value = []
      await Promise.all([
        loadPayments(pagination.current_page),
        loadAnalytics()
      ])
      loading.value = false
    }

    const toggleSelectAll = () => {
      if (selectedPayments.value.length === payments.value.length) {
        selectedPayments.value = []
      } else {
        selectedPayments.value = payments.value.map(p => p.id)
      }
    }

    const processSelectedPayments = async () => {
      if (selectedPayments.value.length === 0) return
      
      processing.value = true
      try {
        await axios.post('/api/admin/payments/bulk-process', {
          payment_ids: selectedPayments.value
        })
        
        selectedPayments.value = []
        await refreshPayments()
        alert('Selected payments have been processed successfully!')
        
      } catch (error) {
        console.error('Error processing payments:', error)
        alert('Failed to process selected payments')
      } finally {
        processing.value = false
      }
    }

    const processPayment = async (payment) => {
      if (payment.status !== 'pending') return
      
      try {
        await axios.post(`/api/admin/payments/${payment.id}/process`)
        await refreshPayments()
        alert('Payment processed successfully!')
        
      } catch (error) {
        console.error('Error processing payment:', error)
        alert('Failed to process payment')
      }
    }

    const cancelPayment = async (payment) => {
      if (!payment.can_be_cancelled) return
      
      if (!confirm('Are you sure you want to cancel this payment?')) return
      
      try {
        await axios.post(`/api/admin/payments/${payment.id}/cancel`)
        await refreshPayments()
        alert('Payment cancelled successfully!')
        
      } catch (error) {
        console.error('Error cancelling payment:', error)
        alert('Failed to cancel payment')
      }
    }

    const viewPaymentDetails = (payment) => {
      selectedPayment.value = payment
    }

    const closeModal = () => {
      selectedPayment.value = null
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
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
      })
    }

    const getTabTitle = () => {
      switch (activeTab.value) {
        case 'cashback': return 'Client Cashback Payments'
        case 'commission': return 'Toonga Commission Payments'
        case 'vendor_share': return 'Vendor Share Payments'
        default: return 'All Payments'
      }
    }

    const getPaymentTypeBadge = (type) => {
      switch (type) {
        case 'cashback': return 'bg-purple-100 text-purple-800'
        case 'commission': return 'bg-blue-100 text-blue-800'
        case 'vendor_share': return 'bg-green-100 text-green-800'
        default: return 'bg-gray-100 text-gray-800'
      }
    }

    const getPaymentTypeText = (type) => {
      switch (type) {
        case 'cashback': return 'Client Cashback'
        case 'commission': return 'Toonga Commission'
        case 'vendor_share': return 'Vendor Share'
        default: return 'Unknown'
      }
    }

    const getStatusBadge = (status) => {
      switch (status) {
        case 'pending': return 'bg-yellow-100 text-yellow-800'
        case 'processing': return 'bg-blue-100 text-blue-800'
        case 'completed': return 'bg-green-100 text-green-800'
        case 'failed': return 'bg-red-100 text-red-800'
        case 'cancelled': return 'bg-gray-100 text-gray-800'
        default: return 'bg-gray-100 text-gray-800'
      }
    }

    const getStatusText = (status) => {
      return status.charAt(0).toUpperCase() + status.slice(1)
    }

    const getPaymentMethodText = (method) => {
      switch (method) {
        case 'mobile_money': return 'Mobile Money'
        case 'bank_transfer': return 'Bank Transfer'
        case 'cash': return 'Cash'
        default: return 'Not specified'
      }
    }

    const handlePageChange = (pageName) => {
      console.log('Page changed to:', pageName)
    }

    // Watch for tab changes
    const switchTab = (newTab) => {
      activeTab.value = newTab
      selectedPayments.value = []
      applyFilters()
    }

    // Initialize data
    onMounted(async () => {
      loading.value = true
      await Promise.all([
        loadPayments(),
        loadAnalytics()
      ])
      loading.value = false
    })

    return {
      loading,
      processing,
      payments,
      selectedPayments,
      selectedPayment,
      analytics,
      activeTab,
      filters,
      pagination,
      visiblePages,
      loadPayments,
      debouncedSearch,
      applyFilters,
      changePage,
      refreshPayments,
      toggleSelectAll,
      processSelectedPayments,
      processPayment,
      cancelPayment,
      viewPaymentDetails,
      closeModal,
      formatCurrency,
      formatDate,
      getTabTitle,
      getPaymentTypeBadge,
      getPaymentTypeText,
      getStatusBadge,
      getStatusText,
      getPaymentMethodText,
      handlePageChange,
      switchTab
    }
  }
}
</script>

<style scoped>
/* Component-specific styles */
</style>