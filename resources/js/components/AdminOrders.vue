<template>
  <AdminLayout pageTitle="Orders & Sales Management" pageDescription="Manage and track customer orders" activePage="Orders">
    <!-- Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
      <div class="bg-gradient-to-br from-blue-500 to-blue-600 text-white rounded-xl shadow-lg p-6 transform hover:scale-105 transition-transform duration-200">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-blue-100 text-sm font-medium uppercase tracking-wide">Total Orders</p>
            <h3 class="text-3xl font-bold mt-2">{{ stats.total }}</h3>
          </div>
          <div class="bg-white bg-opacity-20 p-3 rounded-full">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
            </svg>
          </div>
        </div>
      </div>

      <div class="bg-gradient-to-br from-green-500 to-green-600 text-white rounded-xl shadow-lg p-6 transform hover:scale-105 transition-transform duration-200">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-green-100 text-sm font-medium uppercase tracking-wide">Total Revenue</p>
            <h3 class="text-3xl font-bold mt-2">{{ formatCurrency(stats.revenue) }}</h3>
          </div>
          <div class="bg-white bg-opacity-20 p-3 rounded-full">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
          </div>
        </div>
      </div>

      <div class="bg-gradient-to-br from-yellow-500 to-yellow-600 text-white rounded-xl shadow-lg p-6 transform hover:scale-105 transition-transform duration-200">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-yellow-100 text-sm font-medium uppercase tracking-wide">Pending Orders</p>
            <h3 class="text-3xl font-bold mt-2">{{ stats.pending }}</h3>
          </div>
          <div class="bg-white bg-opacity-20 p-3 rounded-full">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
          </div>
        </div>
      </div>

      <div class="bg-gradient-to-br from-purple-500 to-purple-600 text-white rounded-xl shadow-lg p-6 transform hover:scale-105 transition-transform duration-200">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-purple-100 text-sm font-medium uppercase tracking-wide">Completed</p>
            <h3 class="text-3xl font-bold mt-2">{{ stats.completed }}</h3>
          </div>
          <div class="bg-white bg-opacity-20 p-3 rounded-full">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
          </div>
        </div>
      </div>
    </div>

    <!-- Filters and Search -->
    <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
      <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Search</label>
          <input 
            v-model="search" 
            type="text" 
            placeholder="Order ID, customer name..."
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
            @input="handleSearch"
          >
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
          <select 
            v-model="statusFilter" 
            @change="filter"
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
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
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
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
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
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
    <div class="bg-white rounded-lg shadow-sm overflow-hidden">
      <div v-if="loading" class="flex justify-center items-center py-16">
        <div class="animate-spin rounded-full h-12 w-12 border-4 border-gray-200 border-t-blue-600"></div>
      </div>

      <div v-else-if="error" class="text-center py-16">
        <div class="text-red-600 mb-4">{{ error }}</div>
        <button @click="loadOrders" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
          Retry
        </button>
      </div>

      <div v-else>
        <div class="overflow-x-auto">
          <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
              <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Order ID</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Customer</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Items</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Payment</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
              </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
              <tr v-for="order in filteredOrders" :key="order.id" class="hover:bg-gray-50 transition-colors">
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="text-sm font-medium text-gray-900">#{{ order.id }}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="text-sm font-medium text-gray-900">{{ order.customer_name || 'N/A' }}</div>
                  <div class="text-sm text-gray-500">{{ order.customer_email || '' }}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                  {{ order.items_count || 0 }} item(s)
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="text-sm font-semibold text-gray-900">{{ formatCurrency(order.total) }}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium"
                    :class="paymentStatusClass(order.payment_status)">
                    {{ capitalize(order.payment_status || 'pending') }}
                  </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <select 
                    v-model="order.status" 
                    @change="updateOrderStatus(order)"
                    class="text-xs px-2 py-1 rounded-md border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                    :class="orderStatusClass(order.status)"
                  >
                    <option value="pending">Pending</option>
                    <option value="processing">Processing</option>
                    <option value="shipped">Shipped</option>
                    <option value="delivered">Delivered</option>
                    <option value="completed">Completed</option>
                    <option value="cancelled">Cancelled</option>
                  </select>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                  {{ formatDate(order.created_at) }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                  <button 
                    @click="viewOrder(order)" 
                    class="text-blue-600 hover:text-blue-900 mr-3"
                  >
                    View
                  </button>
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
      </div>
    </div>

    <!-- Order Detail Modal -->
    <div v-if="selectedOrder" class="fixed inset-0 z-50 overflow-y-auto" @click.self="selectedOrder = null">
      <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
        <div class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-75" @click="selectedOrder = null"></div>
        
        <div class="inline-block w-full max-w-4xl my-8 overflow-hidden text-left align-middle transition-all transform bg-white rounded-lg shadow-xl">
          <div class="flex items-center justify-between px-6 py-4 bg-gray-50 border-b">
            <h3 class="text-lg font-semibold text-gray-900">Order #{{ selectedOrder.id }}</h3>
            <button @click="selectedOrder = null" class="text-gray-400 hover:text-gray-600">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
              </svg>
            </button>
          </div>

          <div class="px-6 py-4 max-h-[70vh] overflow-y-auto">
            <div class="grid grid-cols-2 gap-6 mb-6">
              <div>
                <h4 class="text-sm font-semibold text-gray-700 mb-2">Customer Information</h4>
                <p class="text-sm"><span class="font-medium">Name:</span> {{ selectedOrder.customer_name }}</p>
                <p class="text-sm"><span class="font-medium">Email:</span> {{ selectedOrder.customer_email }}</p>
                <p class="text-sm"><span class="font-medium">Phone:</span> {{ selectedOrder.customer_phone || 'N/A' }}</p>
              </div>
              <div>
                <h4 class="text-sm font-semibold text-gray-700 mb-2">Order Information</h4>
                <p class="text-sm"><span class="font-medium">Status:</span> {{ capitalize(selectedOrder.status) }}</p>
                <p class="text-sm"><span class="font-medium">Payment:</span> {{ capitalize(selectedOrder.payment_status) }}</p>
                <p class="text-sm"><span class="font-medium">Date:</span> {{ formatDate(selectedOrder.created_at) }}</p>
              </div>
            </div>

            <div v-if="selectedOrder.shipping_address" class="mb-6">
              <h4 class="text-sm font-semibold text-gray-700 mb-2">Shipping Address</h4>
              <p class="text-sm">{{ selectedOrder.shipping_address }}</p>
            </div>

            <div>
              <h4 class="text-sm font-semibold text-gray-700 mb-2">Order Items</h4>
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
                    <tr v-for="item in selectedOrder.items" :key="item.id">
                      <td class="px-4 py-2 text-sm">{{ item.product_name }}</td>
                      <td class="px-4 py-2 text-sm">{{ item.quantity }}</td>
                      <td class="px-4 py-2 text-sm">{{ formatCurrency(item.price) }}</td>
                      <td class="px-4 py-2 text-sm font-medium">{{ formatCurrency(item.quantity * item.price) }}</td>
                    </tr>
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
          String(o.id).includes(s) ||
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

    const loadOrders = async () => {
      loading.value = true;
      error.value = '';
      try {
        const response = await axios.get('/api/admin/orders');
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
        // Filter is reactive, no need to call explicitly
      }, 300);
    };

    const filter = () => {
      // Filters are reactive via computed
    };

    const updateOrderStatus = async (order) => {
      try {
        await axios.put(`/api/admin/orders/${order.id}`, {
          status: order.status
        });
      } catch (e) {
        console.error('Failed to update order status:', e);
        alert('Failed to update order status');
        await loadOrders(); // Reload to reset
      }
    };

    const viewOrder = async (order) => {
      try {
        const response = await axios.get(`/api/admin/orders/${order.id}`);
        selectedOrder.value = response.data;
      } catch (e) {
        console.error('Failed to load order details:', e);
        alert('Failed to load order details');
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
        'bg-green-100 text-green-800': s === 'paid',
        'bg-yellow-100 text-yellow-800': s === 'pending',
        'bg-red-100 text-red-800': s === 'failed'
      };
    };

    const orderStatusClass = (status) => {
      const s = (status || 'pending').toLowerCase();
      return {
        'bg-yellow-50 border-yellow-300 text-yellow-800': s === 'pending',
        'bg-blue-50 border-blue-300 text-blue-800': s === 'processing',
        'bg-purple-50 border-purple-300 text-purple-800': s === 'shipped',
        'bg-green-50 border-green-300 text-green-800': ['delivered', 'completed'].includes(s),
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
      stats,
      filteredOrders,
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
