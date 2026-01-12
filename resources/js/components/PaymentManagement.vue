<template>
  <AdminLayout 
    title="Payments & Commissions" 
    description="Manage client cashback, Toonga commissions, and vendor share payments"
    @page-changed="handlePageChange"
  >
    <!-- Analytics Overview -->
    <div v-if="hasAnyAnalytics" class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-4">
      <div class="group bg-gradient-to-br from-white to-gray-50 rounded-xl shadow-sm border border-gray-200 hover:shadow-md hover:scale-[1.02] transition-all duration-300 p-4">
        <div class="flex items-center">
          <div class="flex-1">
            <h3 v-if="hasAnalytics('total_cashback')" class="text-lg font-semibold text-purple-600">{{ formatCurrency(analytics.total_cashback, analyticsCurrency) }}</h3>
            <p class="text-sm text-gray-600">Total Cashback</p>
          </div>
          <div class="p-3 bg-purple-100 rounded-lg">
            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/>
            </svg>
          </div>
        </div>
        <div v-if="hasAnalytics('cashback_count')" class="mt-2 text-xs text-gray-500">{{ analytics.cashback_count }} payments</div>
      </div>

      <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="flex items-center">
          <div class="flex-1">
            <h3 v-if="hasAnalytics('total_commission')" class="text-lg font-semibold text-blue-600">{{ formatCurrency(analytics.total_commission, analyticsCurrency) }}</h3>
            <p class="text-sm text-gray-600">Toonga Commission</p>
          </div>
          <div class="p-3 bg-blue-100 rounded-lg">
            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
            </svg>
          </div>
        </div>
        <div v-if="hasAnalytics('commission_count')" class="mt-2 text-xs text-gray-500">{{ analytics.commission_count }} payments</div>
      </div>

      <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="flex items-center">
          <div class="flex-1">
            <h3 v-if="hasAnalytics('total_vendor_share')" class="text-lg font-semibold text-green-600">{{ formatCurrency(analytics.total_vendor_share, analyticsCurrency) }}</h3>
            <p class="text-sm text-gray-600">Vendor Shares</p>
          </div>
          <div class="p-3 bg-green-100 rounded-lg">
            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
            </svg>
          </div>
        </div>
        <div v-if="hasAnalytics('vendor_share_count')" class="mt-2 text-xs text-gray-500">{{ analytics.vendor_share_count }} payments</div>
      </div>

      <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="flex items-center">
          <div class="flex-1">
            <h3 v-if="hasAnalytics('total_order_amount')" class="text-lg font-semibold text-indigo-600">{{ formatCurrency(analytics.total_order_amount, analyticsCurrency) }}</h3>
            <p class="text-sm text-gray-600">Order Payments</p>
          </div>
          <div class="p-3 bg-indigo-100 rounded-lg">
            <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
            </svg>
          </div>
        </div>
        <div class="mt-2 text-xs text-gray-500 space-y-1">
          <div v-if="hasAnalytics('order_payment_count')">{{ analytics.order_payment_count }} payments completed</div>
          <div v-if="hasAnalytics('pending_count') || hasAnalytics('pending_amount')">
            Pending:
            <span v-if="hasAnalytics('pending_count')">{{ analytics.pending_count }}</span>
            <span v-if="hasAnalytics('pending_amount')"> ({{ formatCurrency(analytics.pending_amount, analyticsCurrency) }})</span>
          </div>
        </div>
      </div>
    </div>

    <!-- Quick Actions -->
    <div class="mb-4 flex flex-wrap gap-3">
      <button
        @click="switchTab('all')"
        :class="activeTab === 'all' ? 'bg-purple-600 text-white' : 'bg-white text-gray-700 border border-gray-300'"
        class="px-4 py-2 rounded-md hover:bg-purple-700 hover:text-white focus:outline-none focus:ring-2 focus:ring-purple-500 flex items-center"
      >
        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
        </svg>
        All Payments
      </button>

      <button
        @click="switchTab('cashback')"
        :class="activeTab === 'cashback' ? 'bg-purple-600 text-white' : 'bg-white text-gray-700 border border-gray-300'"
        class="px-4 py-2 rounded-md hover:bg-purple-700 hover:text-white focus:outline-none focus:ring-2 focus:ring-purple-500 flex items-center"
      >
        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/>
        </svg>
        Client Cashback
      </button>

      <button
        @click="switchTab('commission')"
        :class="activeTab === 'commission' ? 'bg-blue-600 text-white' : 'bg-white text-gray-700 border border-gray-300'"
        class="px-4 py-2 rounded-md hover:bg-blue-700 hover:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 flex items-center"
      >
        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
        </svg>
        Toonga Commission
      </button>

      <button
        @click="switchTab('vendor_share')"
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
            <option value="all">All Status</option>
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
            <option value="all">All Methods</option>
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
                <div class="text-sm font-medium text-gray-900">{{ formatCurrency(payment.amount, payment.currency) }}</div>
                <div v-if="payment.metadata?.commission_amount !== undefined" class="text-xs text-gray-500">
                  Commission: {{ formatCurrency(payment.metadata.commission_amount, payment.currency) }}
                </div>
                <div v-if="payment.metadata?.vendor_amount !== undefined" class="text-xs text-gray-500">
                  Vendor Share: {{ formatCurrency(payment.metadata.vendor_amount, payment.currency) }}
                </div>
                <div v-if="payment.metadata?.cashback_amount !== undefined" class="text-xs text-gray-500">
                  Cashback: {{ formatCurrency(payment.metadata.cashback_amount, payment.currency) }}
                </div>
                <div v-if="payment.metadata?.reward_miles !== undefined" class="text-xs text-gray-500">
                  Miles: {{ payment.metadata.reward_miles }}
                </div>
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
                    v-if="canProcess(payment)"
                    @click="processPayment(payment)"
                    :disabled="processing"
                    :class="processing ? 'text-blue-300 cursor-not-allowed text-sm font-medium' : 'text-blue-600 hover:text-blue-900 text-sm font-medium'"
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
                    v-if="canCancel(payment)"
                    @click="cancelPayment(payment)"
                    :disabled="processing"
                    :class="processing ? 'text-red-300 cursor-not-allowed text-sm font-medium' : 'text-red-600 hover:text-red-900 text-sm font-medium'"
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
          
          <div v-if="detailLoading" class="py-10 flex items-center justify-center text-gray-500">
            <div class="animate-spin rounded-full h-6 w-6 border-b-2 border-purple-600"></div>
            <span class="ml-2">Loading payment details...</span>
          </div>
          <div v-else class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <h4 class="font-medium text-gray-900">Payment Information</h4>
                <p class="text-sm text-gray-600">Reference: {{ selectedPayment.reference_number }}</p>
                <p class="text-sm text-gray-600">Type: {{ getPaymentTypeText(selectedPayment.payment_type) }}</p>
                <p class="text-sm text-gray-600">Amount: {{ formatCurrency(selectedPayment.amount, selectedPayment.currency) }}</p>
                <div v-if="selectedPayment.order" class="text-xs text-gray-500 mt-2">
                  Order: {{ selectedPayment.order.order_number || ('#' + selectedPayment.order.id) }}
                </div>
                <div v-if="selectedPayment.order && selectedPayment.order.total_amount !== undefined" class="text-xs text-gray-500">
                  Order Total: {{ formatCurrency(selectedPayment.order.total_amount, selectedPayment.currency) }}
                </div>
                <div v-if="selectedPayment.order && selectedPayment.order.payment_status" class="text-xs text-gray-500">
                  Payment Status: {{ selectedPayment.order.payment_status }}
                </div>
                <div v-if="selectedPayment.vendor" class="text-xs text-gray-500">
                  Vendor: {{ selectedPayment.vendor.business_name }}
                </div>
                <div v-if="selectedPayment.user" class="text-xs text-gray-500">
                  Customer: {{ selectedPayment.user.name }}
                </div>
              </div>
              <div class="text-right">
                <div class="text-lg font-semibold text-gray-900">{{ getStatusText(selectedPayment.status) }}</div>
                <div class="text-sm text-gray-500">{{ getPaymentMethodText(selectedPayment.payment_method) }}</div>
                <div v-if="selectedPayment.external_reference" class="text-xs text-gray-500 mt-1">
                  External Ref: {{ selectedPayment.external_reference }}
                </div>
                <div class="text-xs text-gray-500 mt-1">
                  Created: {{ formatDate(selectedPayment.created_at) }}
                </div>
                <div v-if="selectedPayment.completed_at" class="text-xs text-gray-500">
                  Completed: {{ formatDate(selectedPayment.completed_at) }}
                </div>
              </div>
            </div>

            <div class="pt-4 border-t">
              <h4 class="font-medium text-gray-900 mb-2">Recipient Details</h4>
              <p class="text-sm text-gray-600">{{ selectedPayment.recipient_name || 'N/A' }}</p>
              <p class="text-sm text-gray-500">{{ selectedPayment.description || 'No description provided' }}</p>
            </div>

            <div v-if="selectedPayment.metadata && Object.keys(selectedPayment.metadata).length" class="pt-4 border-t space-y-3">
              <h4 class="font-medium text-gray-900">Financial Breakdown</h4>
              <div class="grid grid-cols-1 md:grid-cols-3 gap-3 text-sm text-gray-700">
                <div v-if="selectedPayment.metadata.commission_amount !== undefined">
                  <p class="font-medium text-gray-900">Commission</p>
                  <p>{{ formatCurrency(selectedPayment.metadata.commission_amount, selectedPayment.currency) }}</p>
                  <p class="text-xs text-gray-500">Rate: {{ formatPercent(selectedPayment.metadata.commission_rate) }}</p>
                </div>
                <div v-if="selectedPayment.metadata.vendor_amount !== undefined">
                  <p class="font-medium text-gray-900">Vendor Share</p>
                  <p>{{ formatCurrency(selectedPayment.metadata.vendor_amount, selectedPayment.currency) }}</p>
                </div>
                <div v-if="selectedPayment.metadata.toonga_amount_net !== undefined">
                  <p class="font-medium text-gray-900">Toonga Share</p>
                  <p>{{ formatCurrency(selectedPayment.metadata.toonga_amount_net, selectedPayment.currency) }}</p>
                </div>
                <div v-if="selectedPayment.metadata.cashback_amount !== undefined">
                  <p class="font-medium text-gray-900">Cashback</p>
                  <p>{{ formatCurrency(selectedPayment.metadata.cashback_amount, selectedPayment.currency) }}</p>
                </div>
                <div v-if="selectedPayment.metadata.reward_miles !== undefined">
                  <p class="font-medium text-gray-900">Reward Miles</p>
                  <p>{{ selectedPayment.metadata.reward_miles }}</p>
                </div>
              </div>

              <div v-if="Array.isArray(selectedPayment.metadata.cashback_breakdown) && selectedPayment.metadata.cashback_breakdown.length" class="text-sm">
                <h5 class="font-medium text-gray-900 mb-2">Cashback Breakdown</h5>
                <div class="overflow-x-auto border border-gray-200 rounded">
                  <table class="min-w-full divide-y divide-gray-200 text-xs">
                    <thead class="bg-gray-50">
                      <tr>
                        <th class="px-3 py-2 text-left font-medium text-gray-600 uppercase tracking-wider">Product</th>
                        <th class="px-3 py-2 text-left font-medium text-gray-600 uppercase tracking-wider">Percentage</th>
                        <th class="px-3 py-2 text-left font-medium text-gray-600 uppercase tracking-wider">Amount</th>
                      </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                      <tr v-for="(entry, index) in selectedPayment.metadata.cashback_breakdown" :key="index">
                        <td class="px-3 py-2 text-gray-700">
                          <span v-if="entry.product_id">#{{ entry.product_id }}</span>
                          <span v-else>—</span>
                        </td>
                        <td class="px-3 py-2 text-gray-700">{{ formatPercent(entry.cashback_percentage) }}</td>
                        <td class="px-3 py-2 text-gray-700">{{ formatCurrency(entry.cashback_amount, selectedPayment.currency) }}</td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
              <div v-if="selectedPayment.metadata.source_payment_id" class="text-xs text-gray-500">
                Source Payment ID: {{ selectedPayment.metadata.source_payment_id }}
              </div>
            </div>

            <div v-if="selectedPayment.transactions && selectedPayment.transactions.length" class="pt-4 border-t">
              <h4 class="font-medium text-gray-900 mb-2">Transactions</h4>
              <ul class="divide-y divide-gray-200">
                <li v-for="txn in selectedPayment.transactions" :key="txn.id" class="py-2 text-sm text-gray-700">
                  <div class="flex justify-between">
                    <span>{{ getStatusText((txn.status || '').toLowerCase()) }} ({{ (txn.transaction_type || 'transaction').replace('_', ' ') }})</span>
                    <span>{{ formatCurrency(txn.amount, txn.currency || selectedPayment.currency) }}</span>
                  </div>
                  <div class="text-xs text-gray-500">
                    {{ formatDate(txn.created_at) }}
                    <span v-if="txn.reference_number">• Ref: {{ txn.reference_number }}</span>
                  </div>
                  <div v-if="txn.description" class="text-xs text-gray-400 mt-1">{{ txn.description }}</div>
                </li>
              </ul>
            </div>
          </div>
          
          <div class="mt-6 flex flex-wrap justify-end gap-3">
            <button @click="closeModal" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400">
              Close
            </button>
            <button 
              v-if="canCancel(selectedPayment)"
              @click="cancelPayment(selectedPayment); closeModal()"
              :disabled="processing"
              class="px-4 py-2 bg-red-100 text-red-700 rounded-md hover:bg-red-200 disabled:opacity-50"
            >
              Cancel Payment
            </button>
            <button 
              v-if="canProcess(selectedPayment)"
              @click="processPayment(selectedPayment); closeModal()"
              :disabled="processing"
              class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 disabled:opacity-50"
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
      status: 'all',
      date_range: 'all',
      payment_method: 'all',
      sort_by: 'created_desc'
    })
    
    const pagination = reactive({
      current_page: 1,
      per_page: 20,
      total: 0,
      last_page: 1
    })
    
    let searchTimeout = null

    const normalizeMetadata = (metadata) => {
      if (!metadata) return {}
      if (typeof metadata === 'string') {
        try {
          return JSON.parse(metadata)
        } catch (e) {
          return {}
        }
      }
      return metadata
    }

    const normalizePayment = (payment) => {
      if (!payment) return payment
      const metadata = normalizeMetadata(payment.metadata)
      const status = payment.status || ''
      const currency = payment.currency || 'RWF'
      return {
        ...payment,
        metadata,
        can_be_processed: payment.can_be_processed ?? status === 'pending',
        can_be_cancelled: payment.can_be_cancelled ?? ['pending', 'processing'].includes(status),
        currency,
      }
    }

    const canProcess = (payment) => !!payment && payment.can_be_processed
    const canCancel = (payment) => !!payment && payment.can_be_cancelled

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

    const analyticsCurrency = computed(() => analytics.value.currency || 'RWF')
    const hasAnalytics = (key) => Object.prototype.hasOwnProperty.call(analytics.value || {}, key)
    const hasAnyAnalytics = computed(() => {
      const keys = [
        'total_cashback',
        'cashback_count',
        'total_commission',
        'commission_count',
        'total_vendor_share',
        'vendor_share_count',
        'total_order_amount',
        'order_payment_count',
        'pending_count',
        'pending_amount'
      ]
      return keys.some(k => hasAnalytics(k))
    })
    const detailLoading = ref(false)

    // Methods
    const loadPayments = async (page = 1) => {
      try {
        const params = {
          page,
          per_page: pagination.per_page,
          sort_by: filters.sort_by,
        }

        if (filters.search) params.search = filters.search
        if (filters.status && filters.status !== 'all') params.status = filters.status
        if (filters.date_range && filters.date_range !== 'all') params.date_range = filters.date_range
        if (filters.payment_method && filters.payment_method !== 'all') params.payment_method = filters.payment_method
        if (activeTab.value !== 'all') params.payment_type = activeTab.value

        const response = await axios.get('/api/admin/payments', { params })
        const data = Array.isArray(response.data?.data) ? response.data.data : []
        payments.value = data.map(normalizePayment)

        pagination.current_page = response.data?.current_page || page
        pagination.per_page = response.data?.per_page || pagination.per_page
        pagination.total = response.data?.total || data.length
        pagination.last_page = response.data?.last_page || 1
      } catch (error) {
        console.error('Error loading payments:', error)
        payments.value = []
      }
    }

    const loadAnalytics = async () => {
      try {
        const response = await axios.get('/api/admin/payments/analytics')
        const data = response.data || {}
        const next = { currency: data.currency || 'RWF' }
        const keys = [
          'total_cashback',
          'cashback_count',
          'total_commission',
          'commission_count',
          'total_vendor_share',
          'vendor_share_count',
          'total_order_amount',
          'order_payment_count',
          'pending_count',
          'pending_amount'
        ]
        keys.forEach(k => {
          if (Object.prototype.hasOwnProperty.call(data, k)) next[k] = data[k]
        })
        analytics.value = next
      } catch (error) {
        console.error('Error loading analytics:', error)
        analytics.value = { currency: 'RWF' }
      }
    }

    const debouncedSearch = () => {
      if (searchTimeout) clearTimeout(searchTimeout)
      searchTimeout = setTimeout(() => {
        applyFilters()
      }, 500)
    }

    const applyFilters = async () => {
      pagination.current_page = 1
      selectedPayments.value = []
      loading.value = true
      await loadPayments(1)
      loading.value = false
    }

    const changePage = async (page) => {
      if (page >= 1 && page <= pagination.last_page) {
        loading.value = true
        pagination.current_page = page
        selectedPayments.value = []
        await loadPayments(page)
        loading.value = false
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
      if (selectedPayments.value.length === 0 || processing.value) return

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
      if (!canProcess(payment) || processing.value) return

      processing.value = true
      try {
        await axios.post(`/api/admin/payments/${payment.id}/process`)
        await refreshPayments()
        alert('Payment processed successfully!')
      } catch (error) {
        console.error('Error processing payment:', error)
        alert('Failed to process payment')
      } finally {
        processing.value = false
      }
    }

    const cancelPayment = async (payment) => {
      if (!canCancel(payment) || processing.value) return

      const confirmed = await (window.AppConfirm
        ? window.AppConfirm('Are you sure you want to cancel this payment?')
        : Promise.resolve(false))
      if (!confirmed) return

      processing.value = true
      try {
        await axios.post(`/api/admin/payments/${payment.id}/cancel`)
        await refreshPayments()
        alert('Payment cancelled successfully!')
      } catch (error) {
        console.error('Error cancelling payment:', error)
        alert('Failed to cancel payment')
      } finally {
        processing.value = false
      }
    }

    const viewPaymentDetails = async (payment) => {
      selectedPayment.value = normalizePayment(payment)
      detailLoading.value = true
      try {
        const response = await axios.get(`/api/admin/payments/${payment.id}`)
        selectedPayment.value = normalizePayment(response.data)
      } catch (error) {
        console.error('Error loading payment details:', error)
        alert('Failed to load payment details')
      } finally {
        detailLoading.value = false
      }
    }

    const closeModal = () => {
      detailLoading.value = false
      selectedPayment.value = null
    }

    // Utility functions
    const formatCurrency = (amount, currencyOverride = null) => {
      const currency = currencyOverride || analyticsCurrency.value || 'RWF'
      const numeric = Number(amount ?? 0)
      if (Number.isNaN(numeric)) {
        return currency + ' 0'
      }
      const formatted = numeric.toLocaleString(undefined, { minimumFractionDigits: 0, maximumFractionDigits: 2 })
      return currency + ' ' + formatted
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

    const formatPercent = (value) => {
      const numeric = Number(value ?? 0)
      if (Number.isNaN(numeric)) {
        return '0%'
      }
      const precision = Number.isInteger(numeric) ? 0 : 2
      return numeric.toFixed(precision) + '%'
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
        case 'order': return 'bg-indigo-100 text-indigo-800'
        default: return 'bg-gray-100 text-gray-800'
      }
    }

    const getPaymentTypeText = (type) => {
      switch (type) {
        case 'cashback': return 'Client Cashback'
        case 'commission': return 'Toonga Commission'
        case 'vendor_share': return 'Vendor Share'
        case 'order': return 'Order Payment'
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

    const handlePageChange = () => {}

    // Watch for tab changes
    const switchTab = async (newTab) => {
      activeTab.value = newTab
      selectedPayments.value = []
      await applyFilters()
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
      formatPercent,
      getTabTitle,
      getPaymentTypeBadge,
      getPaymentTypeText,
      getStatusBadge,
      getStatusText,
      getPaymentMethodText,
      handlePageChange,
      switchTab,
      analyticsCurrency,
      hasAnalytics,
      hasAnyAnalytics,
      detailLoading,
      canProcess,
      canCancel
    }
  }
}
</script>

<style scoped>
/* Component-specific styles */
</style>
