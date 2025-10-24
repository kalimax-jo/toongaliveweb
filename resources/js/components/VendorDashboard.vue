<template>
  <VendorLayout pageTitle="Dashboard" pageDescription="Welcome back! Here's your business overview">
    <!-- KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
      <div class="bg-gradient-to-br from-blue-500 to-blue-600 p-6 rounded-xl shadow-lg text-white hover:shadow-xl transition-shadow duration-200">
        <div class="flex items-center justify-between">
          <div>
            <div class="text-blue-100 text-sm font-medium mb-2">Total Products</div>
            <div class="text-3xl font-bold">{{ overview.total_products }}</div>
            <div class="text-blue-100 text-xs mt-2">Active listings</div>
          </div>
          <div class="bg-blue-400 bg-opacity-30 p-3 rounded-full">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
            </svg>
          </div>
        </div>
      </div>

      <div class="bg-gradient-to-br from-green-500 to-green-600 p-6 rounded-xl shadow-lg text-white hover:shadow-xl transition-shadow duration-200">
        <div class="flex items-center justify-between">
          <div>
            <div class="text-green-100 text-sm font-medium mb-2">Total Revenue</div>
            <div class="text-3xl font-bold">{{ formatCurrency(overview.total_revenue) }}</div>
            <div class="text-green-100 text-xs mt-2">From paid orders</div>
          </div>
          <div class="bg-green-400 bg-opacity-30 p-3 rounded-full">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
          </div>
        </div>
      </div>

      <div class="bg-gradient-to-br from-purple-500 to-purple-600 p-6 rounded-xl shadow-lg text-white hover:shadow-xl transition-shadow duration-200">
        <div class="flex items-center justify-between">
          <div>
            <div class="text-purple-100 text-sm font-medium mb-2">Total Orders</div>
            <div class="text-3xl font-bold">{{ overview.total_orders }}</div>
            <div class="text-purple-100 text-xs mt-2">All time</div>
          </div>
          <div class="bg-purple-400 bg-opacity-30 p-3 rounded-full">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
          </div>
        </div>
      </div>

      <div class="bg-gradient-to-br from-orange-500 to-orange-600 p-6 rounded-xl shadow-lg text-white hover:shadow-xl transition-shadow duration-200">
        <div class="flex items-center justify-between">
          <div>
            <div class="text-orange-100 text-sm font-medium mb-2">Commission</div>
            <div class="text-3xl font-bold">{{ formatCurrency(overview.total_commission) }}</div>
            <div class="text-orange-100 text-xs mt-2">Platform fees</div>
          </div>
          <div class="bg-orange-400 bg-opacity-30 p-3 rounded-full">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z"/>
            </svg>
          </div>
        </div>
      </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-white rounded-xl shadow-sm ring-1 ring-gray-200 p-6 mb-6">
      <h3 class="text-lg font-semibold text-gray-900 mb-4">Quick Actions</h3>
      <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <a href="/vendor/products/create" class="flex flex-col items-center p-4 border-2 border-gray-200 rounded-lg hover:border-blue-500 hover:bg-blue-50 transition-all duration-200 group">
          <div class="bg-blue-100 p-3 rounded-full group-hover:bg-blue-200 transition-colors mb-3">
            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
          </div>
          <span class="text-sm font-medium text-gray-700 group-hover:text-blue-700">Add Product</span>
        </a>
        
        <a href="/vendor/products" class="flex flex-col items-center p-4 border-2 border-gray-200 rounded-lg hover:border-green-500 hover:bg-green-50 transition-all duration-200 group">
          <div class="bg-green-100 p-3 rounded-full group-hover:bg-green-200 transition-colors mb-3">
            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
            </svg>
          </div>
          <span class="text-sm font-medium text-gray-700 group-hover:text-green-700">Manage Products</span>
        </a>
        
        <a href="/vendor/orders" class="flex flex-col items-center p-4 border-2 border-gray-200 rounded-lg hover:border-purple-500 hover:bg-purple-50 transition-all duration-200 group">
          <div class="bg-purple-100 p-3 rounded-full group-hover:bg-purple-200 transition-colors mb-3">
            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
            </svg>
          </div>
          <span class="text-sm font-medium text-gray-700 group-hover:text-purple-700">View Orders</span>
        </a>
        
        <button disabled class="flex flex-col items-center p-4 border-2 border-gray-200 rounded-lg opacity-50 cursor-not-allowed">
          <div class="bg-gray-100 p-3 rounded-full mb-3">
            <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
            </svg>
          </div>
          <span class="text-sm font-medium text-gray-400">Analytics</span>
        </button>
      </div>
    </div>

    <!-- Recent Orders -->
    <div class="bg-white rounded-xl shadow-sm ring-1 ring-gray-200 mb-6">
      <div class="p-6 border-b border-gray-200 flex items-center justify-between">
        <div>
          <h3 class="text-lg font-semibold text-gray-900">Recent Orders</h3>
          <p class="text-sm text-gray-500 mt-1">Your latest customer orders</p>
        </div>
        <a href="/vendor/orders" class="inline-flex items-center gap-2 text-sm font-medium text-blue-600 hover:text-blue-700">
          View all
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
          </svg>
        </a>
      </div>
      
      <div v-if="loadingOrders" class="py-16 text-center">
        <div class="inline-block animate-spin rounded-full h-12 w-12 border-4 border-gray-200 border-t-blue-600"></div>
        <p class="mt-4 text-gray-500">Loading orders...</p>
      </div>
      
      <div v-else class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Order</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Customer</th>
              <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-gray-200">
            <tr v-for="o in recentOrders" :key="o.id" class="hover:bg-gray-50 transition-colors">
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="text-sm font-medium text-gray-900">#{{ o.order_number }}</div>
                <div class="text-xs text-gray-500">ID: {{ o.id }}</div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="text-sm text-gray-900">{{ o.customer || '—' }}</div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-right">
                <div class="text-sm font-semibold text-gray-900">{{ formatCurrency(o.total_amount) }}</div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium"
                  :class="orderStatusClass(o.status, o.payment_status)">
                  <span class="w-1.5 h-1.5 rounded-full mr-1.5" :class="orderStatusDotClass(o.status, o.payment_status)"></span>
                  {{ orderStatusLabel(o.status, o.payment_status) }}
                </span>
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                {{ formatDate(o.created_at) }}
              </td>
            </tr>
            <tr v-if="recentOrders.length === 0">
              <td colspan="5" class="px-6 py-12 text-center">
                <div class="inline-flex items-center justify-center w-12 h-12 bg-gray-100 rounded-full mb-3">
                  <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                  </svg>
                </div>
                <p class="text-gray-500 text-sm">No orders yet</p>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Two Column Layout: Top Products + Recent Payments -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
      <!-- Top Products -->
      <div class="bg-white rounded-xl shadow-sm ring-1 ring-gray-200">
        <div class="p-6 border-b border-gray-200 flex items-center justify-between">
          <div>
            <h3 class="text-lg font-semibold text-gray-900">Top Selling Products</h3>
            <p class="text-sm text-gray-500 mt-1">Your best performers</p>
          </div>
          <a href="/vendor/products" class="inline-flex items-center gap-2 text-sm font-medium text-blue-600 hover:text-blue-700">
            View all
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
          </a>
        </div>
        
        <div v-if="loadingTop" class="py-12 text-center">
          <div class="inline-block animate-spin rounded-full h-10 w-10 border-4 border-gray-200 border-t-blue-600"></div>
          <p class="mt-3 text-gray-500 text-sm">Loading products...</p>
        </div>
        
        <div v-else class="p-6">
          <div v-if="topProducts.length > 0" class="space-y-4">
            <div v-for="(t, index) in topProducts" :key="t.product_id" class="flex items-center gap-4 p-3 rounded-lg hover:bg-gray-50 transition-colors">
              <div class="flex-shrink-0 w-10 h-10 bg-gradient-to-br from-blue-500 to-purple-600 rounded-full flex items-center justify-center text-white font-bold text-sm">
                {{ index + 1 }}
              </div>
              <div class="flex-1 min-w-0">
                <div class="text-sm font-medium text-gray-900 truncate">{{ t.name }}</div>
                <div class="text-xs text-gray-500 mt-1">{{ t.qty_sold }} units sold</div>
              </div>
              <div class="text-right">
                <div class="text-sm font-semibold text-gray-900">{{ formatCurrency(t.revenue) }}</div>
                <div class="text-xs text-gray-500">revenue</div>
              </div>
            </div>
          </div>
          <div v-else class="py-8 text-center">
            <div class="inline-flex items-center justify-center w-12 h-12 bg-gray-100 rounded-full mb-3">
              <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
              </svg>
            </div>
            <p class="text-gray-500 text-sm">No sales data yet</p>
          </div>
        </div>
      </div>

      <!-- Recent Payments -->
      <div class="bg-white rounded-xl shadow-sm ring-1 ring-gray-200">
        <div class="p-6 border-b border-gray-200 flex items-center justify-between">
          <div>
            <h3 class="text-lg font-semibold text-gray-900">Recent Payments</h3>
            <p class="text-sm text-gray-500 mt-1">Your payment history</p>
          </div>
          <a href="/vendor/payments" class="inline-flex items-center gap-2 text-sm font-medium text-blue-600 hover:text-blue-700">
            View all
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
          </a>
        </div>
        
        <div v-if="loadingPayments" class="py-12 text-center">
          <div class="inline-block animate-spin rounded-full h-10 w-10 border-4 border-gray-200 border-t-blue-600"></div>
          <p class="mt-3 text-gray-500 text-sm">Loading payments...</p>
        </div>
        
        <div v-else class="p-6">
          <div v-if="payments.length > 0" class="space-y-4">
            <div v-for="pay in payments" :key="pay.id" class="flex items-start gap-4 p-3 rounded-lg hover:bg-gray-50 transition-colors">
              <div class="flex-shrink-0 w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
              </div>
              <div class="flex-1 min-w-0">
                <div class="text-sm font-medium text-gray-900">{{ formatPaymentType(pay.type) }}</div>
                <div class="text-xs text-gray-500 mt-1">{{ pay.reference || '—' }} • {{ pay.method || 'N/A' }}</div>
                <div class="text-xs text-gray-400 mt-1">{{ formatDate(pay.completed_at) }}</div>
              </div>
              <div class="text-right">
                <div class="text-sm font-semibold text-gray-900">{{ formatCurrency(pay.amount) }}</div>
                <span class="inline-block mt-1 text-xs px-2 py-0.5 rounded-full" :class="paymentStatusClass(pay.status)">
                  {{ capitalize(pay.status) }}
                </span>
              </div>
            </div>
          </div>
          <div v-else class="py-8 text-center">
            <div class="inline-flex items-center justify-center w-12 h-12 bg-gray-100 rounded-full mb-3">
              <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
              </svg>
            </div>
            <p class="text-gray-500 text-sm">No payments yet</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Your Products Section -->
    <div class="bg-white rounded-xl shadow-sm ring-1 ring-gray-200">
      <div class="p-6 border-b border-gray-200 flex items-center justify-between">
        <div>
          <h3 class="text-lg font-semibold text-gray-900">Your Products</h3>
          <p class="text-sm text-gray-500 mt-1">Recent product listings</p>
        </div>
        <a href="/vendor/products/create" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors text-sm font-medium">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
          </svg>
          Add Product
        </a>
      </div>
      
      <div v-if="loading" class="py-16 text-center">
        <div class="inline-block animate-spin rounded-full h-12 w-12 border-4 border-gray-200 border-t-blue-600"></div>
        <p class="mt-4 text-gray-500">Loading products...</p>
      </div>
      
      <div v-else class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Price</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Created</th>
              <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-gray-200">
            <tr v-for="p in products.slice(0, 5)" :key="p.id" class="hover:bg-gray-50 transition-colors">
              <td class="px-6 py-4">
                <div class="text-sm font-medium text-gray-900">{{ p.name }}</div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="text-sm font-semibold text-gray-900">{{ formatCurrency(p.price) }}</div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium" :class="productStatusClass(p)">
                  <span class="w-1.5 h-1.5 rounded-full mr-1.5" :class="productStatusDotClass(p)"></span>
                  {{ productStatusLabel(p) }}
                </span>
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                {{ formatDate(p.created_at) }}
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-right text-sm">
                <a :href="`/vendor/products/${p.id}/edit`" class="text-blue-600 hover:text-blue-700 font-medium">
                  Edit
                </a>
              </td>
            </tr>
            <tr v-if="products.length === 0">
              <td colspan="5" class="px-6 py-12 text-center">
                <div class="inline-flex items-center justify-center w-12 h-12 bg-gray-100 rounded-full mb-3">
                  <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                  </svg>
                </div>
                <p class="text-gray-500 text-sm">No products yet</p>
                <a href="/vendor/products/create" class="inline-block mt-3 text-sm text-blue-600 hover:text-blue-700 font-medium">
                  Create your first product →
                </a>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
      
      <div v-if="products.length > 5" class="p-4 bg-gray-50 border-t border-gray-200 text-center">
        <a href="/vendor/products" class="text-sm text-blue-600 hover:text-blue-700 font-medium">
          View all {{ products.length }} products →
        </a>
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
      overview: { total_products: 0, total_revenue: 0, total_orders: 0, total_commission: 0 },
      products: [],
      payments: [],
      topProducts: [],
      loading: true,
      loadingPayments: true,
      loadingTop: true,
      recentOrders: [],
      loadingOrders: true,
    }
  },
  async mounted() {
    try {
      const [ov, prods, pays, tops, orders] = await Promise.all([
        axios.get('/api/vendor/overview'),
        axios.get('/api/vendor/products'),
        axios.get('/api/vendor/payments'),
        axios.get('/api/vendor/top-products'),
        axios.get('/api/vendor/orders/recent'),
      ])
      this.overview = ov.data || this.overview
      this.products = prods.data.products || []
      this.payments = (pays.data && pays.data.payments) || []
      this.topProducts = (tops.data && tops.data.top_products) || []
      this.recentOrders = (orders.data && orders.data.orders) || []
    } catch (e) {
      console.error('Failed to load vendor data', e)
    } finally {
      this.loading = false
      this.loadingPayments = false
      this.loadingTop = false
      this.loadingOrders = false
    }
  },
  methods: {
    formatCurrency(v) {
      const n = Number(v || 0)
      return 'RWF ' + n.toLocaleString()
    },
    formatDate(d) {
      if (!d) return '—'
      const dt = new Date(d)
      if (isNaN(dt.getTime())) return '—'
      const options = { year: 'numeric', month: 'short', day: 'numeric' }
      return dt.toLocaleDateString('en-US', options)
    },
    formatPaymentType(t) {
      const m = String(t || '').toLowerCase()
      if (m === 'vendor_share') return 'Vendor Share'
      if (m === 'commission') return 'Commission'
      if (m === 'cashback') return 'Cashback'
      return 'Payment'
    },
    paymentStatusClass(s) {
      const m = String(s || '').toLowerCase()
      return {
        'bg-green-100 text-green-700': m === 'completed' || m === 'paid',
        'bg-yellow-100 text-yellow-700': m === 'pending' || m === 'processing',
        'bg-red-100 text-red-700': m === 'failed' || m === 'cancelled',
        'bg-gray-100 text-gray-700': !m,
      }
    },
    orderStatusLabel(status, paymentStatus) {
      if (paymentStatus && paymentStatus.toLowerCase() === 'paid') return 'Paid'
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
    orderStatusClass(status, paymentStatus) {
      if (paymentStatus && paymentStatus.toLowerCase() === 'paid') {
        return 'bg-green-100 text-green-800'
      }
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
    orderStatusDotClass(status, paymentStatus) {
      if (paymentStatus && paymentStatus.toLowerCase() === 'paid') {
        return 'bg-green-600'
      }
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
    productStatusLabel(p) {
      const s = String(p.approval_status || '').toLowerCase()
      if (s === 'approved' || s === 'active') return 'Approved'
      if (s === 'pending') return 'Pending'
      if (s === 'rejected' || s === 'inactive') return 'Rejected'
      if (s === 'draft') return 'Draft'
      return s ? (s.charAt(0).toUpperCase() + s.slice(1)) : 'Unknown'
    },
    productStatusClass(p) {
      const s = String(p.approval_status || '').toLowerCase()
      return {
        'bg-green-100 text-green-800': (s === 'approved' || s === 'active'),
        'bg-yellow-100 text-yellow-800': s === 'pending',
        'bg-red-100 text-red-800': (s === 'rejected' || s === 'inactive'),
        'bg-gray-100 text-gray-800': (!s || s === 'draft'),
      }
    },
    productStatusDotClass(p) {
      const s = String(p.approval_status || '').toLowerCase()
      return {
        'bg-green-600': (s === 'approved' || s === 'active'),
        'bg-yellow-600': s === 'pending',
        'bg-red-600': (s === 'rejected' || s === 'inactive'),
        'bg-gray-600': (!s || s === 'draft'),
      }
    },
    capitalize(s) { 
      s = String(s || '')
      return s.charAt(0).toUpperCase() + s.slice(1) 
    }
  }
}
</script>

