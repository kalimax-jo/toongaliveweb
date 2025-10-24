<template>
  <VendorLayout pageTitle="Orders & Sales" pageDescription="Manage your orders and track sales performance">
    <!-- Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
      <div class="bg-white p-5 rounded-lg shadow-sm ring-1 ring-gray-200 hover:shadow-md transition-shadow duration-200">
        <div class="flex items-center justify-between">
          <div>
            <div class="text-xs font-medium text-gray-500 uppercase tracking-wide">Total Orders</div>
            <div class="mt-2 text-3xl font-bold text-gray-900">{{ stats.totalOrders }}</div>
            <div class="mt-1 text-xs text-gray-500">All time</div>
          </div>
          <div class="bg-blue-100 p-3 rounded-full">
            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
          </div>
        </div>
      </div>
      
      <div class="bg-white p-5 rounded-lg shadow-sm ring-1 ring-gray-200 hover:shadow-md transition-shadow duration-200">
        <div class="flex items-center justify-between">
          <div>
            <div class="text-xs font-medium text-gray-500 uppercase tracking-wide">Total Revenue</div>
            <div class="mt-2 text-3xl font-bold text-green-600">{{ formatCurrency(stats.totalRevenue) }}</div>
            <div class="mt-1 text-xs text-gray-500">From paid orders</div>
          </div>
          <div class="bg-green-100 p-3 rounded-full">
            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
          </div>
        </div>
      </div>
      
      <div class="bg-white p-5 rounded-lg shadow-sm ring-1 ring-gray-200 hover:shadow-md transition-shadow duration-200">
        <div class="flex items-center justify-between">
          <div>
            <div class="text-xs font-medium text-gray-500 uppercase tracking-wide">Pending Orders</div>
            <div class="mt-2 text-3xl font-bold text-yellow-600">{{ stats.pendingOrders }}</div>
            <div class="mt-1 text-xs text-gray-500">Awaiting processing</div>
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
            <div class="text-xs font-medium text-gray-500 uppercase tracking-wide">Completed</div>
            <div class="mt-2 text-3xl font-bold text-blue-600">{{ stats.completedOrders }}</div>
            <div class="mt-1 text-xs text-gray-500">Successfully delivered</div>
          </div>
          <div class="bg-blue-100 p-3 rounded-full">
            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
          </div>
        </div>
      </div>
    </div>

    <!-- Sales Chart -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
      <div class="lg:col-span-2 bg-white rounded-lg shadow-sm ring-1 ring-gray-200 p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Sales Overview</h3>
        <div class="h-64 flex items-center justify-center text-gray-400">
          <div class="text-center">
            <svg class="w-16 h-16 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
            </svg>
            <p class="text-sm">Sales chart coming soon</p>
          </div>
        </div>
      </div>
      
      <div class="bg-white rounded-lg shadow-sm ring-1 ring-gray-200 p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Top Products</h3>
        <div v-if="loadingTopProducts" class="text-center py-8 text-gray-400">Loading...</div>
        <div v-else-if="topProducts.length === 0" class="text-center py-8 text-gray-400 text-sm">No sales data yet</div>
        <div v-else class="space-y-4">
          <div v-for="(product, index) in topProducts" :key="product.product_id" class="flex items-center gap-3">
            <div class="flex-shrink-0 w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center text-sm font-semibold text-blue-600">
              {{ index + 1 }}
            </div>
            <div class="flex-1 min-w-0">
              <div class="text-sm font-medium text-gray-900 truncate">{{ product.name }}</div>
              <div class="text-xs text-gray-500">{{ product.qty_sold }} sold</div>
            </div>
            <div class="text-sm font-semibold text-gray-900">
              {{ formatCurrency(product.revenue) }}
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Orders Table -->
    <div class="bg-white rounded-lg shadow-sm ring-1 ring-gray-200">
      <!-- Toolbar -->
      <div class="p-5 border-b border-gray-200">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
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
                placeholder="Search by order number or customer..." 
                class="pl-10 pr-4 py-2.5 w-full border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm"
              />
            </div>
            <select 
              v-model="statusFilter" 
              @change="filterOrders" 
              class="px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm font-medium"
            >
              <option value="all">All Status</option>
              <option value="pending">Pending</option>
              <option value="processing">Processing</option>
              <option value="shipped">Shipped</option>
              <option value="delivered">Delivered</option>
              <option value="completed">Completed</option>
              <option value="cancelled">Cancelled</option>
            </select>
            <select 
              v-model="paymentFilter" 
              @change="filterOrders" 
              class="px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm font-medium"
            >
              <option value="all">All Payment Status</option>
              <option value="paid">Paid</option>
              <option value="pending">Payment Pending</option>
              <option value="failed">Payment Failed</option>
            </select>
          </div>
          <div class="flex gap-2">
            <button 
              @click="exportOrders"
              class="px-4 py-2.5 border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors text-sm font-medium flex items-center gap-2"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
              </svg>
              Export
            </button>
          </div>
        </div>
        
        <div class="mt-4 flex items-center justify-between text-sm">
          <div class="text-gray-600" v-if="!loading && !error">
            Showing <span class="font-semibold text-gray-900">{{ filteredOrders.length }}</span> of <span class="font-semibold text-gray-900">{{ allOrders.length }}</span> orders
          </div>
          <button 
            v-if="search || statusFilter !== 'all' || paymentFilter !== 'all'" 
            @click="clearFilters"
            class="text-blue-600 hover:text-blue-700 font-medium"
          >
            Clear filters
          </button>
        </div>
      </div>

      <!-- Loading State -->
      <div v-if="loading" class="py-16 text-center">
        <div class="inline-block animate-spin rounded-full h-12 w-12 border-4 border-gray-200 border-t-blue-600"></div>
        <p class="mt-4 text-gray-500">Loading orders...</p>
      </div>

      <!-- Error State -->
      <div v-else-if="error" class="py-16 text-center">
        <div class="inline-flex items-center justify-center w-16 h-16 bg-red-100 rounded-full mb-4">
          <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
          </svg>
        </div>
        <p class="text-red-600 font-medium">{{ error }}</p>
        <button @click="loadOrders" class="mt-4 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
          Retry
        </button>
      </div>

      <!-- Orders Table -->
      <div v-else class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Order</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Customer</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Payment</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
              <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-gray-200">
            <tr v-for="order in filteredOrders" :key="order.id" class="hover:bg-gray-50 transition-colors">
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="text-sm font-medium text-gray-900">#{{ order.order_number }}</div>
                <div class="text-xs text-gray-500">ID: {{ order.id }}</div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="text-sm text-gray-900">{{ order.customer || '—' }}</div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="text-sm font-semibold text-gray-900">{{ formatCurrency(order.total_amount) }}</div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium" :class="orderStatusClass(order.status)">
                  <span class="w-1.5 h-1.5 rounded-full mr-1.5" :class="orderStatusDotClass(order.status)"></span>
                  {{ orderStatusLabel(order.status) }}
                </span>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium" :class="paymentStatusClass(order.payment_status)">
                  <span class="w-1.5 h-1.5 rounded-full mr-1.5" :class="paymentStatusDotClass(order.payment_status)"></span>
                  {{ paymentStatusLabel(order.payment_status) }}
                </span>
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                {{ formatDate(order.created_at) }}
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-right text-sm">
                <button 
                  @click="viewOrder(order)" 
                  class="inline-flex items-center gap-1 text-blue-600 hover:text-blue-800 font-medium"
                >
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                  </svg>
                  View
                </button>
              </td>
            </tr>
            <tr v-if="filteredOrders.length === 0">
              <td colspan="7" class="px-6 py-16 text-center">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-gray-100 rounded-full mb-4">
                  <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                  </svg>
                </div>
                <p class="text-gray-900 font-medium mb-1">No orders found</p>
                <p class="text-gray-500 text-sm">{{ search || statusFilter !== 'all' || paymentFilter !== 'all' ? 'Try adjusting your filters' : 'Orders will appear here once customers make purchases' }}</p>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Order Detail Modal (Simple) -->
    <div v-if="selectedOrder" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4" @click.self="selectedOrder = null">
      <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
        <div class="p-6 border-b border-gray-200 flex items-center justify-between">
          <div>
            <h3 class="text-xl font-semibold text-gray-900">Order #{{ selectedOrder.order_number }}</h3>
            <p class="text-sm text-gray-500 mt-1">Order ID: {{ selectedOrder.id }}</p>
          </div>
          <button @click="selectedOrder = null" class="text-gray-400 hover:text-gray-600">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
          </button>
        </div>
        <div class="p-6">
          <div class="grid grid-cols-2 gap-4 mb-6">
            <div>
              <div class="text-xs text-gray-500 mb-1">Customer</div>
              <div class="font-medium">{{ selectedOrder.customer || '—' }}</div>
            </div>
            <div>
              <div class="text-xs text-gray-500 mb-1">Order Date</div>
              <div class="font-medium">{{ formatDate(selectedOrder.created_at) }}</div>
            </div>
            <div>
              <div class="text-xs text-gray-500 mb-1">Order Status</div>
              <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium" :class="orderStatusClass(selectedOrder.status)">
                {{ orderStatusLabel(selectedOrder.status) }}
              </span>
            </div>
            <div>
              <div class="text-xs text-gray-500 mb-1">Payment Status</div>
              <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium" :class="paymentStatusClass(selectedOrder.payment_status)">
                {{ paymentStatusLabel(selectedOrder.payment_status) }}
              </span>
            </div>
          </div>
          <div class="border-t pt-4">
            <div class="text-xs text-gray-500 mb-2">Total Amount</div>
            <div class="text-2xl font-bold text-gray-900">{{ formatCurrency(selectedOrder.total_amount) }}</div>
          </div>
          <div class="mt-6 text-sm text-gray-500">
            For detailed order information, please contact support or check the full order management system.
          </div>
        </div>
        <div class="p-6 bg-gray-50 border-t flex justify-end gap-3">
          <button @click="selectedOrder = null" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-white transition-colors">
            Close
          </button>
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
      loadingTopProducts: true,
      error: '',
      search: '',
      statusFilter: 'all',
      paymentFilter: 'all',
      allOrders: [],
      filteredOrders: [],
      topProducts: [],
      selectedOrder: null,
      searchTimer: null
    }
  },
  computed: {
    stats() {
      const list = this.allOrders
      let totalRevenue = 0
      let pendingOrders = 0
      let completedOrders = 0
      
      for (const order of list) {
        if (order.payment_status === 'paid') {
          totalRevenue += parseFloat(order.total_amount || 0)
        }
        
        const status = (order.status || '').toLowerCase()
        if (status === 'pending' || status === 'processing') {
          pendingOrders++
        } else if (status === 'completed' || status === 'delivered') {
          completedOrders++
        }
      }
      
      return {
        totalOrders: list.length,
        totalRevenue,
        pendingOrders,
        completedOrders
      }
    }
  },
  async mounted() {
    await Promise.all([
      this.loadOrders(),
      this.loadTopProducts()
    ])
  },
  methods: {
    async loadOrders() {
      this.loading = true
      this.error = ''
      try {
        const r = await axios.get('/api/vendor/orders')
        this.allOrders = Array.isArray(r.data.orders) ? r.data.orders : []
        this.filteredOrders = this.allOrders
      } catch(e) {
        console.error(e)
        this.error = 'Failed to load orders.'
      } finally {
        this.loading = false
      }
    },
    async loadTopProducts() {
      this.loadingTopProducts = true
      try {
        const r = await axios.get('/api/vendor/top-products')
        this.topProducts = Array.isArray(r.data.top_products) ? r.data.top_products : []
      } catch(e) {
        console.error('Failed to load top products', e)
      } finally {
        this.loadingTopProducts = false
      }
    },
    onSearch() {
      clearTimeout(this.searchTimer)
      this.searchTimer = setTimeout(() => this.filterOrders(), 300)
    },
    filterOrders() {
      const s = this.search.trim().toLowerCase()
      const status = this.statusFilter.toLowerCase()
      const payment = this.paymentFilter.toLowerCase()
      
      this.filteredOrders = this.allOrders.filter(order => {
        const searchOk = !s || 
          (order.order_number || '').toLowerCase().includes(s) ||
          (order.customer || '').toLowerCase().includes(s)
        
        const statusOk = status === 'all' || (order.status || '').toLowerCase() === status
        const paymentOk = payment === 'all' || (order.payment_status || '').toLowerCase() === payment
        
        return searchOk && statusOk && paymentOk
      })
    },
    clearFilters() {
      this.search = ''
      this.statusFilter = 'all'
      this.paymentFilter = 'all'
      this.filterOrders()
    },
    viewOrder(order) {
      this.selectedOrder = order
    },
    exportOrders() {
      alert('Export functionality coming soon!')
    },
    formatCurrency(v) {
      return 'RWF ' + Number(v || 0).toLocaleString()
    },
    formatDate(date) {
      if (!date) return '—'
      const d = new Date(date)
      const options = { year: 'numeric', month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit' }
      return d.toLocaleDateString('en-US', options)
    },
    orderStatusLabel(status) {
      const s = (status || '').toLowerCase()
      const labels = {
        'pending': 'Pending',
        'processing': 'Processing',
        'shipped': 'Shipped',
        'delivered': 'Delivered',
        'completed': 'Completed',
        'cancelled': 'Cancelled'
      }
      return labels[s] || (s ? s.charAt(0).toUpperCase() + s.slice(1) : 'Unknown')
    },
    orderStatusClass(status) {
      const s = (status || '').toLowerCase()
      return {
        'bg-yellow-100 text-yellow-800': s === 'pending',
        'bg-blue-100 text-blue-800': s === 'processing',
        'bg-purple-100 text-purple-800': s === 'shipped',
        'bg-green-100 text-green-800': s === 'delivered' || s === 'completed',
        'bg-red-100 text-red-800': s === 'cancelled',
        'bg-gray-100 text-gray-800': !s
      }
    },
    orderStatusDotClass(status) {
      const s = (status || '').toLowerCase()
      return {
        'bg-yellow-600': s === 'pending',
        'bg-blue-600': s === 'processing',
        'bg-purple-600': s === 'shipped',
        'bg-green-600': s === 'delivered' || s === 'completed',
        'bg-red-600': s === 'cancelled',
        'bg-gray-600': !s
      }
    },
    paymentStatusLabel(status) {
      const s = (status || '').toLowerCase()
      const labels = {
        'paid': 'Paid',
        'pending': 'Pending',
        'failed': 'Failed',
        'refunded': 'Refunded'
      }
      return labels[s] || (s ? s.charAt(0).toUpperCase() + s.slice(1) : 'Unknown')
    },
    paymentStatusClass(status) {
      const s = (status || '').toLowerCase()
      return {
        'bg-green-100 text-green-800': s === 'paid',
        'bg-yellow-100 text-yellow-800': s === 'pending',
        'bg-red-100 text-red-800': s === 'failed',
        'bg-gray-100 text-gray-800': s === 'refunded' || !s
      }
    },
    paymentStatusDotClass(status) {
      const s = (status || '').toLowerCase()
      return {
        'bg-green-600': s === 'paid',
        'bg-yellow-600': s === 'pending',
        'bg-red-600': s === 'failed',
        'bg-gray-600': s === 'refunded' || !s
      }
    }
  }
}
</script>
