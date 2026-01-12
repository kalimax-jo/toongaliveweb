<template>
  <VendorLayout pageTitle="Dashboard" pageDescription="Welcome back! Here's your business overview">
    <!-- KPI Cards (compact) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
      <div class="admin-card">
        <div class="admin-card-header">
          <div class="text-[10px] uppercase tracking-[0.25em] text-gray-500">Total products</div>
          <div class="mt-1 text-xl font-semibold text-gray-900">{{ overview.total_products }}</div>
          <div class="mt-0.5 text-xs text-gray-500">Active listings</div>
        </div>
      </div>
      <div class="admin-card">
        <div class="admin-card-header">
          <div class="text-[10px] uppercase tracking-[0.25em] text-gray-500">Total revenue</div>
          <div class="mt-1 text-xl font-semibold text-gray-900">{{ formatCurrency(overview.total_revenue) }}</div>
          <div class="mt-0.5 text-xs text-gray-500">From paid orders</div>
        </div>
      </div>
      <div class="admin-card">
        <div class="admin-card-header">
          <div class="text-[10px] uppercase tracking-[0.25em] text-gray-500">Total orders</div>
          <div class="mt-1 text-xl font-semibold text-gray-900">{{ overview.total_orders }}</div>
          <div class="mt-0.5 text-xs text-gray-500">All time</div>
        </div>
      </div>
      <div class="admin-card">
        <div class="admin-card-header">
          <div class="text-[10px] uppercase tracking-[0.25em] text-gray-500">Commission</div>
          <div class="mt-1 text-xl font-semibold text-gray-900">{{ formatCurrency(overview.total_commission) }}</div>
          <div class="mt-0.5 text-xs text-gray-500">Platform fees</div>
        </div>
      </div>
    </div>

    <!-- Quick Actions (no disabled/dummy buttons) -->
    <div class="admin-card mt-3">
      <div class="admin-card-header flex items-center justify-between gap-3">
        <div>
          <div class="text-xs font-semibold text-gray-900">Quick actions</div>
          <div class="text-[11px] text-gray-500">Common vendor tasks</div>
        </div>
        <div class="flex items-center gap-2">
          <a href="/vendor/products/create" class="inline-flex items-center rounded-md bg-blue-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-blue-700">Add product</a>
          <a href="/vendor/analytics" class="inline-flex items-center rounded-md border border-gray-200 bg-white px-3 py-1.5 text-xs font-semibold text-gray-700 hover:bg-gray-50">Analytics</a>
        </div>
      </div>
      <div class="admin-card-footer flex flex-wrap gap-2">
        <a href="/vendor/products" class="inline-flex items-center rounded-md border border-gray-200 bg-white px-3 py-1.5 text-xs font-semibold text-gray-700 hover:bg-gray-50">Products</a>
        <a href="/vendor/orders" class="inline-flex items-center rounded-md border border-gray-200 bg-white px-3 py-1.5 text-xs font-semibold text-gray-700 hover:bg-gray-50">Orders</a>
        <a href="/vendor/payments" class="inline-flex items-center rounded-md border border-gray-200 bg-white px-3 py-1.5 text-xs font-semibold text-gray-700 hover:bg-gray-50">Payments</a>
        <a href="/vendor/profile" class="inline-flex items-center rounded-md border border-gray-200 bg-white px-3 py-1.5 text-xs font-semibold text-gray-700 hover:bg-gray-50">Profile</a>
      </div>
    </div>

    <!-- Recent Orders -->
    <div class="admin-card mt-3">
      <div class="admin-card-header flex items-center justify-between">
        <div>
          <div class="text-xs font-semibold text-gray-900">Recent orders</div>
          <div class="text-[11px] text-gray-500">Latest customer orders</div>
        </div>
        <a href="/vendor/orders" class="text-xs font-semibold text-blue-600 hover:text-blue-700">View all</a>
      </div>

      <div v-if="loadingOrders" class="py-10 text-center text-gray-500 text-sm">Loading orders...</div>
      <div v-else class="admin-table-wrap">
        <table class="admin-table">
          <thead>
            <tr>
              <th>Order</th>
              <th>Customer</th>
              <th class="text-right">Amount</th>
              <th>Status</th>
              <th>Date</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="o in recentOrders" :key="o.id">
              <td>
                <div class="font-semibold text-gray-900">#{{ o.order_number }}</div>
                <div class="text-[11px] text-gray-500">ID: {{ o.id }}</div>
              </td>
              <td class="text-gray-900">{{ o.customer || '—' }}</td>
              <td class="text-right font-semibold text-gray-900">{{ formatCurrency(o.total_amount) }}</td>
              <td>
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold" :class="orderStatusClass(o.status, o.payment_status)">
                  <span class="w-1.5 h-1.5 rounded-full mr-1.5" :class="orderStatusDotClass(o.status, o.payment_status)"></span>
                  {{ orderStatusLabel(o.status, o.payment_status) }}
                </span>
              </td>
              <td class="text-gray-500">{{ formatDate(o.created_at) }}</td>
            </tr>
            <tr v-if="recentOrders.length === 0">
              <td colspan="5" class="text-center text-gray-500 py-10">No orders yet.</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Top products + payments -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-3 mt-3">
      <div class="admin-card">
        <div class="admin-card-header flex items-center justify-between">
          <div>
            <div class="text-xs font-semibold text-gray-900">Top selling products</div>
            <div class="text-[11px] text-gray-500">Best performers</div>
          </div>
          <a href="/vendor/products" class="text-xs font-semibold text-blue-600 hover:text-blue-700">View all</a>
        </div>
        <div v-if="loadingTop" class="py-10 text-center text-gray-500 text-sm">Loading products...</div>
        <div v-else class="admin-card-footer">
          <div v-if="topProducts.length" class="space-y-2">
            <div v-for="(t, index) in topProducts" :key="t.product_id" class="flex items-center justify-between gap-3 rounded-md border border-gray-100 bg-gray-50 px-3 py-2">
              <div class="min-w-0">
                <div class="text-xs font-semibold text-gray-900 truncate">{{ index + 1 }}. {{ t.name }}</div>
                <div class="text-[11px] text-gray-500">{{ t.qty_sold }} sold</div>
              </div>
              <div class="text-xs font-semibold text-gray-900">{{ formatCurrency(t.revenue) }}</div>
            </div>
          </div>
          <div v-else class="text-sm text-gray-500">No sales data yet.</div>
        </div>
      </div>

      <div class="admin-card">
        <div class="admin-card-header flex items-center justify-between">
          <div>
            <div class="text-xs font-semibold text-gray-900">Recent payments</div>
            <div class="text-[11px] text-gray-500">Payment history</div>
          </div>
          <a href="/vendor/payments" class="text-xs font-semibold text-blue-600 hover:text-blue-700">View all</a>
        </div>
        <div v-if="loadingPayments" class="py-10 text-center text-gray-500 text-sm">Loading payments...</div>
        <div v-else class="admin-table-wrap">
          <table class="admin-table">
            <thead>
              <tr>
                <th>Type</th>
                <th>Reference</th>
                <th>Status</th>
                <th class="text-right">Amount</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="pay in payments.slice(0, 5)" :key="pay.id">
                <td class="text-gray-900 font-semibold">{{ formatPaymentType(pay.type) }}</td>
                <td class="text-gray-500">{{ pay.reference || '—' }}</td>
                <td>
                  <span class="inline-flex items-center rounded-full px-2 py-0.5 text-[11px] font-semibold" :class="paymentStatusClass(pay.status)">
                    {{ capitalize(pay.status) }}
                  </span>
                </td>
                <td class="text-right font-semibold text-gray-900">{{ formatCurrency(pay.amount) }}</td>
              </tr>
              <tr v-if="payments.length === 0">
                <td colspan="4" class="text-center text-gray-500 py-10">No payments yet.</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- Your products -->
    <div class="admin-card mt-3">
      <div class="admin-card-header flex items-center justify-between">
        <div>
          <div class="text-xs font-semibold text-gray-900">Your products</div>
          <div class="text-[11px] text-gray-500">Recent listings</div>
        </div>
        <a href="/vendor/products/create" class="inline-flex items-center rounded-md bg-blue-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-blue-700">Add product</a>
      </div>

      <div v-if="loading" class="py-10 text-center text-gray-500 text-sm">Loading products...</div>
      <div v-else class="admin-table-wrap">
        <table class="admin-table">
          <thead>
            <tr>
              <th>Name</th>
              <th>Price</th>
              <th>Status</th>
              <th>Created</th>
              <th class="text-right">Actions</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="p in products.slice(0, 5)" :key="p.id">
              <td class="text-gray-900 font-semibold">{{ p.name }}</td>
              <td class="text-gray-900">{{ formatCurrency(p.price) }}</td>
              <td>
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold" :class="productStatusClass(p)">
                  <span class="w-1.5 h-1.5 rounded-full mr-1.5" :class="productStatusDotClass(p)"></span>
                  {{ productStatusLabel(p) }}
                </span>
              </td>
              <td class="text-gray-500">{{ formatDate(p.created_at) }}</td>
              <td class="text-right">
                <a :href="`/vendor/products/${p.id}/edit`" class="text-xs font-semibold text-blue-600 hover:text-blue-700">Edit</a>
              </td>
            </tr>
            <tr v-if="products.length === 0">
              <td colspan="5" class="text-center text-gray-500 py-10">
                No products yet.
                <a href="/vendor/products/create" class="ml-2 text-blue-600 hover:text-blue-700 font-semibold">Create your first product</a>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <div v-if="products.length > 5" class="admin-card-footer text-center">
        <a href="/vendor/products" class="text-xs font-semibold text-blue-600 hover:text-blue-700">View all {{ products.length }} products</a>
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
      const paymentPayload = pays.data?.payments
      if (paymentPayload && Array.isArray(paymentPayload.data)) {
        this.payments = paymentPayload.data
      } else if (Array.isArray(paymentPayload)) {
        this.payments = paymentPayload
      } else {
        this.payments = []
      }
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
