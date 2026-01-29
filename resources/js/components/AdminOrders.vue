<template>
  <AdminLayout pageTitle="Orders & Sales Management" pageDescription="Manage and track customer orders" activePage="Orders">
    <!-- Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-4">
      <div class="rounded-xl border border-admin-forest/40 bg-gradient-to-br from-admin-forest to-admin-black text-white shadow-sm p-4 hover:shadow-md transition">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-white/70 text-xs font-semibold uppercase tracking-wider">Total Orders</p>
            <h3 class="text-2xl font-bold mt-1">{{ stats.total }}</h3>
          </div>
          <div class="bg-white/10 ring-1 ring-white/10 p-3 rounded-full">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
            </svg>
          </div>
        </div>
      </div>

      <div class="rounded-xl border border-admin-forest/40 bg-gradient-to-br from-admin-forest to-admin-black text-white shadow-sm p-4 hover:shadow-md transition">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-white/70 text-xs font-semibold uppercase tracking-wider">Total Revenue</p>
            <h3 class="text-2xl font-bold mt-1">{{ formatCurrency(stats.revenue) }}</h3>
          </div>
          <div class="bg-white/10 ring-1 ring-white/10 p-3 rounded-full">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
          </div>
        </div>
      </div>

      <div class="rounded-xl border border-admin-forest/40 bg-gradient-to-br from-admin-forest to-admin-black text-white shadow-sm p-4 hover:shadow-md transition">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-white/70 text-xs font-semibold uppercase tracking-wider">Pending Orders</p>
            <h3 class="text-2xl font-bold mt-1">{{ stats.pending }}</h3>
          </div>
          <div class="bg-white/10 ring-1 ring-white/10 p-3 rounded-full">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
          </div>
        </div>
      </div>

      <div class="rounded-xl border border-admin-forest/40 bg-gradient-to-br from-admin-forest to-admin-black text-white shadow-sm p-4 hover:shadow-md transition">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-white/70 text-xs font-semibold uppercase tracking-wider">Completed</p>
            <h3 class="text-2xl font-bold mt-1">{{ stats.completed }}</h3>
          </div>
          <div class="bg-white/10 ring-1 ring-white/10 p-3 rounded-full">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
          </div>
        </div>
      </div>
    </div>

    <!-- Filters and Search -->
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4 mb-4">
      <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Search</label>
          <input 
            v-model="search" 
            type="text" 
            placeholder="Order ID, customer name..."
            class="w-full rounded-xl border border-gray-200 bg-white px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-admin-green focus:border-transparent"
            @input="handleSearch"
          >
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
          <select 
            v-model="statusFilter" 
            @change="filter"
            class="w-full rounded-xl border border-gray-200 bg-white px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-admin-green focus:border-transparent"
          >
            <option value="all">All Statuses</option>
            <option value="pending">Pending</option>
            <option value="processing">Processing</option>
            <option value="shipped">Shipped</option>
            <option value="delivered">Delivered</option>
            <option value="completed">Completed</option>
            <option value="cancelled">Cancelled</option>
          </select>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Payment Status</label>
          <select 
            v-model="paymentFilter" 
            @change="filter"
            class="w-full rounded-xl border border-gray-200 bg-white px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-admin-green focus:border-transparent"
          >
            <option value="all">All Payments</option>
            <option value="paid">Paid</option>
            <option value="pending">Pending</option>
            <option value="failed">Failed</option>
          </select>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Date Range</label>
          <select 
            v-model="dateRange" 
            @change="filter"
            class="w-full rounded-xl border border-gray-200 bg-white px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-admin-green focus:border-transparent"
          >
            <option value="all">All Time</option>
            <option value="today">Today</option>
            <option value="week">This Week</option>
            <option value="month">This Month</option>
            <option value="year">This Year</option>
          </select>
        </div>
      </div>
    </div>

    <!-- Orders Table -->
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
      <div v-if="loading" class="flex justify-center items-center py-16">
        <div class="animate-spin rounded-full h-12 w-12 border-4 border-gray-200 border-t-admin-green"></div>
      </div>

      <div v-else-if="error" class="text-center py-16">
        <div class="text-red-600 mb-4">{{ error }}</div>
        <button @click="loadOrders" class="inline-flex items-center rounded-xl bg-gradient-to-r from-admin-green to-admin-forest px-4 py-2 text-sm font-semibold text-white shadow-sm hover:from-admin-forest hover:to-admin-black">
          Retry
        </button>
      </div>

      <div v-else>
        <div class="overflow-x-auto">
          <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
              <tr>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Order ID</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Customer</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Products</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Amount</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Payment</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Date</th>
                <th class="px-4 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Actions</th>
              </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
              <tr v-for="order in paginatedOrders" :key="order.order_key || order.id" class="hover:bg-gray-50 transition-colors">
                <td class="px-4 py-3 whitespace-nowrap">
                  <div class="text-sm font-medium text-gray-900">#{{ order.display_id || order.order_number || order.id }}</div>
                  <div v-if="order.order_type === 'experience'" class="mt-0.5 text-[10px] uppercase tracking-wide text-admin-forest">Experience</div>
                </td>
                <td class="px-4 py-3 whitespace-nowrap">
                  <div class="text-sm font-medium text-gray-900">{{ order.customer_name || 'N/A' }}</div>
                  <div class="text-sm text-gray-500">{{ order.customer_email || '' }}</div>
                </td>
                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-700">
                  <div v-if="order.item_names && order.item_names.length" class="flex flex-wrap gap-1 max-w-md">
                    <span 
                      v-for="(name, idx) in order.item_names" 
                      :key="idx" 
                      class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800 border border-gray-200"
                    >
                      {{ name }}
                    </span>
                    <span 
                      v-if="order.items_extra_count && order.items_extra_count > 0" 
                      class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-admin-forest/10 text-admin-forest border border-admin-forest/30"
                    >
                      +{{ order.items_extra_count }} more
                    </span>
                  </div>
                  <span v-else class="text-gray-500">{{ order.items_count || 0 }} item(s)</span>
                </td>
                <td class="px-4 py-3 whitespace-nowrap">
                  <div class="text-sm font-semibold text-gray-900">{{ formatCurrency(order.total) }}</div>
                </td>
                <td class="px-4 py-3 whitespace-nowrap">
                  <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium"
                    :class="paymentStatusClass(order.payment_status)">
                    {{ capitalize(order.payment_status || 'pending') }}
                  </span>
                </td>
                <td class="px-4 py-3 whitespace-nowrap">
                  <select 
                    v-model="order.status" 
                    @change="updateOrderStatus(order)"
                    class="text-xs px-2 py-1 rounded-lg border border-gray-200 bg-white focus:outline-none focus:ring-2 focus:ring-admin-green disabled:opacity-60"
                    :class="orderStatusClass(order.status)"
                    :disabled="order.order_type === 'experience'"
                  >
                    <option value="pending">Pending</option>
                    <option value="processing">Processing</option>
                    <option value="shipped">Shipped</option>
                    <option value="delivered">Delivered</option>
                    <option value="completed">Completed</option>
                    <option value="cancelled">Cancelled</option>
                  </select>
                </td>
                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">
                  {{ formatDate(order.created_at) }}
                </td>
                <td class="px-4 py-3 whitespace-nowrap text-right text-sm font-medium">
                  <div class="inline-flex items-center gap-3">
                    <button 
                      @click="viewOrder(order)" 
                      class="inline-flex items-center text-admin-green hover:text-admin-forest cursor-pointer"
                      title="View"
                      aria-label="View order"
                    >
                      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                      </svg>
                      <span class="ml-2 hidden sm:inline text-xs font-medium">View</span>
                    </button>
                    <a
                      :href="order.invoice_url || `/admin/orders/${order.id}/invoice`"
                      class="inline-flex items-center text-blue-600 hover:text-blue-700"
                      title="Download invoice"
                    >
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v8m0 0l3-3m-3 3l-3-3M4 17h16"/>
                      </svg>
                      <span class="ml-2 hidden sm:inline text-xs font-medium">Invoice</span>
                    </a>
                  </div>
                </td>
              </tr>

              <tr v-if="filteredOrders.length === 0">
                <td colspan="8" class="px-6 py-16 text-center">
                  <div class="inline-flex items-center justify-center w-16 h-16 bg-gray-100 rounded-full mb-4">
                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                  </div>
                  <p class="text-gray-500">No orders found</p>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Pagination Controls -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between px-4 py-3 border-t border-gray-100">
          <div class="flex items-center space-x-2 mb-3 sm:mb-0">
            <span class="text-sm text-gray-600">Rows per page</span>
            <select v-model.number="perPage" @change="currentPage = 1"
                    class="px-2 py-1 text-sm border border-gray-200 rounded-lg bg-white focus:outline-none focus:ring-2 focus:ring-admin-green">
              <option :value="10">10</option>
              <option :value="20">20</option>
              <option :value="50">50</option>
              <option :value="100">100</option>
            </select>
            <span class="text-sm text-gray-500">Showing {{ showingStart }}-{{ showingEnd }} of {{ filteredOrders.length }}</span>
          </div>
          <div class="flex items-center space-x-1">
            <button @click="currentPage = Math.max(1, currentPage - 1)" :disabled="currentPage <= 1"
                    class="px-3 py-1 text-sm rounded-lg border border-gray-200 bg-white disabled:opacity-50 hover:bg-gray-50">Prev</button>
            <button v-for="p in pagesToShow" :key="p" @click="currentPage = p"
                    :class="['px-3 py-1 text-sm rounded-lg border', p === currentPage ? 'bg-admin-forest text-white border-admin-forest' : 'border-gray-200 bg-white hover:bg-gray-50']">
              {{ p }}
            </button>
            <button @click="currentPage = Math.min(totalPages, currentPage + 1)" :disabled="currentPage >= totalPages"
                    class="px-3 py-1 text-sm rounded-lg border border-gray-200 bg-white disabled:opacity-50 hover:bg-gray-50">Next</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Order Detail Modal -->
    <div v-if="selectedOrder" class="fixed inset-0 z-50 overflow-y-auto" @click.self="selectedOrder = null" @keydown.esc="selectedOrder = null" tabindex="0">
      <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
        <div class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-75 z-40" @click="selectedOrder = null"></div>
        
        <div class="relative z-50 inline-block w-full max-w-5xl my-8 overflow-hidden text-left align-middle transition-all transform bg-white rounded-lg shadow-xl">
          <div class="flex items-center justify-between px-6 py-4 bg-gray-50 border-b">
            <div class="flex items-center gap-3">
              <h3 class="text-lg font-semibold text-gray-900">Order #{{ selectedOrder.display_id || selectedOrder.order_number || selectedOrder.id }}</h3>
              <span class="px-2 py-0.5 text-xs rounded-full border"
                    :class="orderStatusClass(selectedOrder.status)">
                {{ capitalize(selectedOrder.status) }}
              </span>
              <span class="px-2 py-0.5 text-xs rounded-full border"
                    :class="paymentStatusClass(selectedOrder.payment_status)">
                {{ capitalize(selectedOrder.payment_status) }}
              </span>
              <a
                v-if="selectedOrder.id"
                :href="selectedOrder.invoice_url || `/admin/orders/${selectedOrder.id}/invoice`"
                class="ml-2 inline-flex items-center text-xs font-medium text-blue-600 hover:text-blue-700"
              >
                Invoice PDF
              </a>
            </div>
            <button @click="selectedOrder = null" class="text-gray-400 hover:text-gray-600">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
              </svg>
            </button>
          </div>
          <div class="px-6 py-4 max-h-[70vh] overflow-y-auto space-y-6">
            <div v-if="modalLoading" class="w-full mb-2">
              <div class="h-1 bg-admin-forest/10">
                <div class="h-1 bg-admin-green animate-pulse w-2/3"></div>
              </div>
            </div>
            <!-- Summary cards -->
            <div class="grid gap-4 sm:grid-cols-3">
              <template v-if="modalLoading">
                <div v-for="n in 3" :key="'sumSk'+n" class="rounded-lg border border-gray-100 bg-white p-4 shadow-sm">
                  <div class="h-4 bg-gray-200 rounded w-1/3 mb-3 animate-pulse"></div>
                  <div class="space-y-2">
                    <div class="h-3 bg-gray-200 rounded w-2/3 animate-pulse"></div>
                    <div class="h-3 bg-gray-200 rounded w-1/2 animate-pulse"></div>
                    <div class="h-3 bg-gray-200 rounded w-3/4 animate-pulse"></div>
                    <div class="h-3 bg-gray-200 rounded w-1/3 animate-pulse"></div>
                  </div>
                </div>
              </template>
              <template v-else>
                <div class="rounded-lg border border-gray-100 bg-white p-4 shadow-sm">
                  <h4 class="mb-3 text-sm font-semibold text-gray-900">Order</h4>
                  <dl class="space-y-2 text-sm">
                    <div class="flex items-center justify-between"><dt class="text-gray-500">Status</dt><dd class="text-gray-900 font-medium">{{ capitalize(selectedOrder.status) }}</dd></div>
                    <div class="flex items-center justify-between"><dt class="text-gray-500">Payment</dt><dd class="text-gray-900 font-medium">{{ capitalize(selectedOrder.payment_status) }}</dd></div>
                    <div v-if="selectedOrder.source_status && selectedOrder.order_type === 'experience'" class="flex items-center justify-between"><dt class="text-gray-500">Experience Status</dt><dd class="text-gray-900 font-medium">{{ capitalize(selectedOrder.source_status) }}</dd></div>
                    <div class="flex items-center justify-between"><dt class="text-gray-500">Date</dt><dd class="text-gray-700">{{ formatDate(selectedOrder.created_at) }}</dd></div>
                    <div class="flex items-center justify-between"><dt class="text-gray-500">Total</dt><dd class="text-gray-900 font-bold">{{ formatCurrency(selectedOrder.total) }}</dd></div>
                  </dl>
                </div>
                <div class="rounded-lg border border-gray-100 bg-white p-4 shadow-sm">
                  <h4 class="mb-3 text-sm font-semibold text-gray-900">Commission Split</h4>
                  <dl class="space-y-2 text-sm">
                    <div v-if="selectedOrder.commission_amount != null" class="flex items-center justify-between"><dt class="text-gray-500">Commission</dt><dd class="text-gray-900 font-medium">{{ formatCurrency(selectedOrder.commission_amount) }}</dd></div>
                    <div v-if="selectedOrder.vendor_amount != null" class="flex items-center justify-between"><dt class="text-gray-500">Vendor Share</dt><dd class="text-admin-green font-semibold">{{ formatCurrency(selectedOrder.vendor_amount) }}</dd></div>
                    <div v-if="selectedOrder.toonga_amount != null" class="flex items-center justify-between"><dt class="text-gray-500">Toonga Net</dt><dd class="text-admin-forest font-semibold">{{ formatCurrency(selectedOrder.toonga_amount) }}</dd></div>
                  </dl>
                </div>
                <div class="rounded-lg border border-gray-100 bg-white p-4 shadow-sm">
                  <h4 class="mb-3 text-sm font-semibold text-gray-900">Rewards</h4>
                  <dl class="space-y-2 text-sm">
                    <div v-if="selectedOrder.cashback_amount != null" class="flex items-center justify-between"><dt class="text-gray-500">Cashback</dt><dd class="text-gray-900 font-medium">{{ formatCurrency(selectedOrder.cashback_amount) }}</dd></div>
                    <div v-if="(selectedOrder.miles_earned || selectedOrder.reward_amount) && (selectedOrder.miles_earned || selectedOrder.reward_amount) > 0" class="flex items-center justify-between"><dt class="text-gray-500">Miles</dt><dd class="text-admin-green font-semibold">{{ (selectedOrder.miles_earned || selectedOrder.reward_amount || 0).toLocaleString() }}</dd></div>
                    <div class="flex items-center justify-between"><dt class="text-gray-500">Reward Type</dt><dd class="text-gray-900 font-medium">{{ (selectedOrder.reward_type || 'none').toUpperCase() }}</dd></div>
                  </dl>
                </div>
              </template>
            </div>
            
            <!-- Customer and shipping -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <div class="rounded-lg border border-gray-100 bg-white p-4 shadow-sm">
                <h4 class="text-sm font-semibold text-gray-900 mb-2">Customer</h4>
                <p class="text-sm"><span class="text-gray-500">Name</span> <span class="font-medium text-gray-900">{{ selectedOrder.customer_name || 'N/A' }}</span></p>
                <p class="text-sm"><span class="text-gray-500">Email</span> <span class="font-medium text-gray-900">{{ selectedOrder.customer_email || 'N/A' }}</span></p>
                <p class="text-sm"><span class="text-gray-500">Phone</span> <span class="font-medium text-gray-900">{{ selectedOrder.customer_phone || 'N/A' }}</span></p>
              </div>
              <div v-if="selectedOrder.shipping_address" class="rounded-lg border border-gray-100 bg-white p-4 shadow-sm">
                <h4 class="text-sm font-semibold text-gray-900 mb-2">Shipping Address</h4>
                <p class="text-sm text-gray-700">{{ selectedOrder.shipping_address }}</p>
              </div>
            </div>

            <!-- Items table -->
            <div>
              <h4 class="text-sm font-semibold text-gray-900 mb-2">Items</h4>
              <div class="border rounded-lg overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                  <thead class="bg-gray-50">
                    <tr>
                      <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Product</th>
                      <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Quantity</th>
                      <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Price</th>
                      <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Subtotal</th>
                    </tr>
                  </thead>
                  <tbody class="divide-y divide-gray-200">
                    <template v-if="modalLoading">
                      <tr v-for="n in 3" :key="'sk'+n">
                        <td class="px-4 py-2"><div class="h-4 bg-gray-200 rounded w-3/4 animate-pulse"></div></td>
                        <td class="px-4 py-2"><div class="h-4 bg-gray-200 rounded w-12 animate-pulse"></div></td>
                        <td class="px-4 py-2"><div class="h-4 bg-gray-200 rounded w-20 animate-pulse"></div></td>
                        <td class="px-4 py-2"><div class="h-4 bg-gray-200 rounded w-24 animate-pulse"></div></td>
                      </tr>
                    </template>
                    <template v-else>
                      <tr v-for="item in selectedOrder.items" :key="item.id">
                        <td class="px-4 py-2 text-sm">{{ item.product_name }}</td>
                        <td class="px-4 py-2 text-sm">{{ item.quantity }}</td>
                        <td class="px-4 py-2 text-sm">{{ formatCurrency(item.price) }}</td>
                        <td class="px-4 py-2 text-sm font-medium">{{ formatCurrency(item.quantity * item.price) }}</td>
                      </tr>
                    </template>
                  </tbody>
                </table>
              </div>
              <div class="mt-4 flex justify-end">
                <div class="text-right">
                  <p class="text-sm text-gray-600">Subtotal: <span class="font-medium">{{ formatCurrency(selectedOrder.subtotal || selectedOrder.total) }}</span></p>
                  <p v-if="selectedOrder.tax" class="text-sm text-gray-600">Tax: <span class="font-medium">{{ formatCurrency(selectedOrder.tax) }}</span></p>
                  <p v-if="selectedOrder.shipping_cost" class="text-sm text-gray-600">Shipping: <span class="font-medium">{{ formatCurrency(selectedOrder.shipping_cost) }}</span></p>
                  <p class="text-lg font-bold text-gray-900 mt-2">Total: {{ formatCurrency(selectedOrder.total) }}</p>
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
import { ref, reactive, computed, onMounted } from 'vue';
import axios from 'axios';
import AdminLayout from './AdminLayout.vue';

export default {
  name: 'AdminOrders',
  components: {
    AdminLayout
  },
  setup() {
    const orders = ref([]);
    const loading = ref(false);
    const error = ref('');
    const search = ref('');
    const statusFilter = ref('all');
    const paymentFilter = ref('all');
    const dateRange = ref('all');
    const selectedOrder = ref(null);
    const modalLoading = ref(false);
    const perPage = ref(20);
    const currentPage = ref(1);
    let searchTimer = null;

    const stats = computed(() => {
      const total = orders.value.length;
      const revenue = orders.value.reduce((sum, o) => sum + (parseFloat(o.total) || 0), 0);
      const pending = orders.value.filter(o => o.status === 'pending').length;
      const completed = orders.value.filter(o => ['completed', 'delivered'].includes(o.status)).length;
      return { total, revenue, pending, completed };
    });

    const filteredOrders = computed(() => {
      let result = [...orders.value];

      // Search filter
      if (search.value) {
        const s = search.value.toLowerCase();
        result = result.filter(o => 
          String(o.display_id || o.order_number || o.id).toLowerCase().includes(s) ||
          (o.customer_name || '').toLowerCase().includes(s) ||
          (o.customer_email || '').toLowerCase().includes(s)
        );
      }

      // Status filter
      if (statusFilter.value !== 'all') {
        result = result.filter(o => o.status === statusFilter.value);
      }

      // Payment filter
      if (paymentFilter.value !== 'all') {
        result = result.filter(o => o.payment_status === paymentFilter.value);
      }

      // Date range filter
      if (dateRange.value !== 'all') {
        const now = new Date();
        result = result.filter(o => {
          const orderDate = new Date(o.created_at);
          switch (dateRange.value) {
            case 'today':
              return orderDate.toDateString() === now.toDateString();
            case 'week':
              const weekAgo = new Date(now.getTime() - 7 * 24 * 60 * 60 * 1000);
              return orderDate >= weekAgo;
            case 'month':
              return orderDate.getMonth() === now.getMonth() && orderDate.getFullYear() === now.getFullYear();
            case 'year':
              return orderDate.getFullYear() === now.getFullYear();
            default:
              return true;
          }
        });
      }

      return result.sort((a, b) => new Date(b.created_at) - new Date(a.created_at));
    });

    const totalPages = computed(() => {
      const total = filteredOrders.value.length;
      const size = parseInt(perPage.value) || 20;
      return Math.max(1, Math.ceil(total / size));
    });

    const paginatedOrders = computed(() => {
      const size = parseInt(perPage.value) || 20;
      const page = Math.min(Math.max(1, parseInt(currentPage.value) || 1), totalPages.value);
      const start = (page - 1) * size;
      return filteredOrders.value.slice(start, start + size);
    });

    const showingStart = computed(() => {
      if (filteredOrders.value.length === 0) return 0;
      const size = parseInt(perPage.value) || 20;
      return (Math.min(Math.max(1, parseInt(currentPage.value) || 1), totalPages.value) - 1) * size + 1;
    });

    const showingEnd = computed(() => {
      const size = parseInt(perPage.value) || 20;
      return Math.min(filteredOrders.value.length, showingStart.value + size - 1);
    });

    const pagesToShow = computed(() => {
      const total = totalPages.value;
      const page = Math.min(Math.max(1, parseInt(currentPage.value) || 1), total);
      const maxButtons = 7;
      const pages = [];
      let start = Math.max(1, page - 3);
      let end = Math.min(total, start + maxButtons - 1);
      start = Math.max(1, Math.min(start, end - maxButtons + 1));
      for (let i = start; i <= end; i++) pages.push(i);
      return pages;
    });

    // Create a local axios instance for admin session routes (no bearer)
    const http = axios.create({ withCredentials: true });
    try {
      const meta = document.head.querySelector('meta[name="csrf-token"]');
      if (meta && meta.content) {
        http.defaults.headers.common['X-CSRF-TOKEN'] = meta.content;
      }
    } catch (_) {}
    if (http.defaults.headers.common['Authorization']) {
      delete http.defaults.headers.common['Authorization'];
    }

    const loadOrders = async () => {
      loading.value = true;
      error.value = '';
      try {
        try { await http.get('/sanctum/csrf-cookie'); } catch (_) {}
        const response = await http.get('/admin/orders/data');
        orders.value = response.data.data || response.data || [];
      } catch (e) {
        console.error('Failed to load orders:', e);
        error.value = 'Failed to load orders. Please try again.';
      } finally {
        loading.value = false;
      }
    };

    const handleSearch = () => {
      clearTimeout(searchTimer);
      searchTimer = setTimeout(() => {
        currentPage.value = 1;
      }, 300);
    };

    const filter = () => {
      currentPage.value = 1;
    };

    const updateOrderStatus = async (order) => {
      if (order.order_type === 'experience') {
        alert('Experience booking status is managed in the Experience module.');
        await loadOrders();
        return;
      }
      try {
        await http.put(`/api/admin/orders/${order.id}`, { status: order.status });
      } catch (e) {
        console.error('Failed to update order status:', e);
        alert('Failed to update order status');
        await loadOrders(); // Reload to reset
      }
    };

    const viewOrder = async (order) => {
      const orderKey = order.order_key || order.id;
      // Open modal immediately with basic info; enrich after fetch
      modalLoading.value = true;
      selectedOrder.value = {
        id: order.id,
        order_number: order.order_number || `#${order.id}`,
        display_id: order.display_id || order.order_number || `#${order.id}`,
        order_key: orderKey,
        order_type: order.order_type || 'order',
        customer_name: order.customer_name,
        customer_email: order.customer_email,
        customer_phone: order.customer_phone,
        status: order.status,
        payment_status: order.payment_status,
        total: order.total,
        created_at: order.created_at,
        items: []
      };
      try {
        const response = await http.get(`/admin/orders/${orderKey}/data`);
        selectedOrder.value = response.data;
      } catch (e) {
        console.error('Failed to load order details:', e);
        // Keep the basic modal open even if details failed
      } finally {
        modalLoading.value = false;
      }
    };

    const formatCurrency = (amount) => {
      const num = parseFloat(amount) || 0;
      return `RWF ${num.toLocaleString('en-US', { minimumFractionDigits: 0, maximumFractionDigits: 0 })}`;
    };

    const formatDate = (date) => {
      if (!date) return 'N/A';
      return new Date(date).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
      });
    };

    const capitalize = (str) => {
      if (!str) return '';
      return str.charAt(0).toUpperCase() + str.slice(1);
    };

    const paymentStatusClass = (status) => {
      const s = (status || 'pending').toLowerCase();
      return {
        'bg-admin-green/10 text-admin-green ring-1 ring-admin-green/20': s === 'paid',
        'bg-admin-forest/10 text-admin-forest ring-1 ring-admin-forest/20': s === 'pending',
        'bg-red-100 text-red-800 ring-1 ring-red-200': s === 'failed'
      };
    };

    const orderStatusClass = (status) => {
      const s = (status || 'pending').toLowerCase();
      return {
        'bg-admin-forest/10 border-admin-forest/30 text-admin-forest': s === 'pending',
        'bg-admin-forest/10 border-admin-forest/30 text-admin-forest': s === 'processing',
        'bg-admin-forest/10 border-admin-forest/30 text-admin-forest': s === 'shipped',
        'bg-admin-green/10 border-admin-green/30 text-admin-green': ['delivered', 'completed'].includes(s),
        'bg-red-50 border-red-300 text-red-800': s === 'cancelled'
      };
    };

    onMounted(() => {
      loadOrders();
    });

    return {
      orders,
      loading,
      error,
      search,
      statusFilter,
      paymentFilter,
      dateRange,
      selectedOrder,
      modalLoading,
      perPage,
      currentPage,
      stats,
      filteredOrders,
      paginatedOrders,
      totalPages,
      showingStart,
      showingEnd,
      pagesToShow,
      loadOrders,
      handleSearch,
      filter,
      updateOrderStatus,
      viewOrder,
      formatCurrency,
      formatDate,
      capitalize,
      paymentStatusClass,
      orderStatusClass
    };
  }
};
</script>


