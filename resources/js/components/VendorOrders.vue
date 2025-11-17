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
        <div class="flex items-start justify-between mb-4">
          <div>
            <h3 class="text-lg font-semibold text-gray-900">Sales Overview</h3>
            <p class="text-sm text-gray-500" v-if="hasSalesData">Aggregated monthly revenue from paid orders.</p>
            <p class="text-sm text-gray-500" v-else>We need paid orders before we can chart your revenue.</p>
          </div>
        </div>
        <div class="h-64">
          <canvas v-if="hasSalesData" ref="salesChart"></canvas>
          <div v-else class="h-full flex items-center justify-center text-gray-400 text-sm">
            <div class="text-center">
              <svg class="w-12 h-12 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 19h16M7 10l4 4 6-6" />
              </svg>
              <p>Sales chart will appear once you receive paid orders.</p>
            </div>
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
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fulfillment</th>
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
              <td class="px-6 py-4">
                <div class="flex flex-col gap-1">
                  <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium" :class="pickupStatusClass(order.pickup_status)">
                    <span class="w-1.5 h-1.5 rounded-full mr-1.5" :class="pickupStatusDotClass(order.pickup_status)"></span>
                    {{ pickupStatusLabel(order.pickup_status) }}
                  </span>
                  <p class="text-xs text-gray-500">
                    Driver:
                    <span class="font-semibold text-gray-900">{{ order.driver_name || 'Not assigned' }}</span>
                  </p>
                  <p v-if="order.driver_email" class="text-xs text-gray-400">Email: {{ order.driver_email }}</p>
                </div>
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
              <td colspan="8" class="px-6 py-16 text-center">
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
    <div v-if="selectedOrder" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4" @click.self="closeOrderModal">
      <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
        <div class="p-6 border-b border-gray-200 flex items-center justify-between">
          <div>
            <h3 class="text-xl font-semibold text-gray-900">Order #{{ selectedOrder.order_number }}</h3>
            <p class="text-sm text-gray-500 mt-1">Order ID: {{ selectedOrder.id }}</p>
          </div>
          <button @click="closeOrderModal" class="text-gray-400 hover:text-gray-600">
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
          <div class="mt-6 border-t pt-6">
            <h4 class="text-sm font-semibold text-gray-900 mb-4">Driver & Delivery</h4>
            <div class="grid sm:grid-cols-3 gap-4 mb-4">
              <div>
                <div class="text-xs text-gray-500 mb-1">Fulfillment status</div>
                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium" :class="pickupStatusClass(selectedOrder.pickup_status)">
                  <span class="w-1.5 h-1.5 rounded-full mr-1.5" :class="pickupStatusDotClass(selectedOrder.pickup_status)"></span>
                  {{ pickupStatusLabel(selectedOrder.pickup_status) }}
                </span>
              </div>
              <div>
                <div class="text-xs text-gray-500 mb-1">Picked up</div>
                <div class="font-medium text-gray-900">
                  {{ selectedOrder.picked_up_at ? formatDate(selectedOrder.picked_up_at) : 'Waiting for driver' }}
                </div>
              </div>
              <div>
                <div class="text-xs text-gray-500 mb-1">Completed</div>
                <div class="font-medium text-gray-900">
                  {{ selectedOrder.delivery_confirmed_at ? formatDate(selectedOrder.delivery_confirmed_at) : 'Not delivered yet' }}
                </div>
              </div>
            </div>
            <div class="grid sm:grid-cols-2 gap-4">
              <div>
                <label class="text-xs font-medium text-gray-500 mb-1 block">Driver name</label>
                <input
                  v-model="logisticsForm.driver_name"
                  type="text"
                  class="w-full rounded-lg border border-gray-200 px-3 py-2 text-sm focus:ring-amber-500 focus:border-amber-500"
                  placeholder="Assign driver name"
                />
              </div>
              <div>
                <label class="text-xs font-medium text-gray-500 mb-1 block">Driver phone</label>
                <input
                  v-model="logisticsForm.driver_phone"
                  type="text"
                  class="w-full rounded-lg border border-gray-200 px-3 py-2 text-sm focus:ring-amber-500 focus:border-amber-500"
                  placeholder="+250 780 000 000"
                />
              </div>
              <div class="sm:col-span-2">
                <label class="text-xs font-medium text-gray-500 mb-1 block">Driver email</label>
                <input
                  v-model="logisticsForm.driver_email"
                  type="email"
                  class="w-full rounded-lg border border-gray-200 px-3 py-2 text-sm focus:ring-amber-500 focus:border-amber-500"
                  placeholder="driver@example.com"
                />
                <p class="text-xs text-gray-500 mt-1">The email must belong to a driver portal account so they can see their deliveries.</p>
              </div>
            </div>
            <div class="mt-5 rounded-lg border border-gray-200 bg-gray-50 p-4">
              <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                  <p class="text-sm font-semibold text-gray-900">Choose from registered drivers</p>
                  <p class="text-xs text-gray-500">Selecting a driver fills in their contact details automatically.</p>
                </div>
                <button
                  type="button"
                  class="text-xs font-semibold text-amber-600 hover:text-amber-700"
                  @click="refreshDrivers"
                >
                  Refresh list
                </button>
              </div>
              <div class="mt-3 grid gap-3 sm:grid-cols-2">
                <div>
                  <input
                    v-model="driverSearch"
                    @input="handleDriverSearch"
                    type="text"
                    class="w-full rounded-lg border border-gray-200 px-3 py-2 text-sm focus:ring-amber-500 focus:border-amber-500"
                    placeholder="Search driver name, email or phone"
                  />
                </div>
                <div>
                  <select
                    v-model="selectedDriverId"
                    @change="applySelectedDriver"
                    :disabled="driversLoading || !drivers.length"
                    class="w-full rounded-lg border border-gray-200 px-3 py-2 text-sm focus:ring-amber-500 focus:border-amber-500"
                  >
                    <option value="">Select driver</option>
                    <option
                      v-for="driver in drivers"
                      :key="driver.id"
                      :value="driver.id"
                    >
                      {{ driver.name || 'Unnamed driver' }} — {{ driver.email }}{{ driver.phone ? ' · ' + driver.phone : '' }}
                    </option>
                  </select>
                </div>
              </div>
              <div class="mt-2 flex justify-end">
                <button
                  type="button"
                  class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-amber-500 text-white text-sm font-semibold hover:bg-amber-600 disabled:opacity-50"
                  :disabled="!selectedDriverId || logisticsSaving"
                  @click="assignSelectedDriver"
                >
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M5 13l4 4L19 7" />
                  </svg>
                  Assign selected driver
                </button>
              </div>
              <p v-if="driversLoading" class="text-xs text-gray-500 mt-2">Loading drivers...</p>
              <p v-else-if="driversLoaded && !drivers.length" class="text-xs text-gray-500 mt-2">No drivers found. Invite drivers from the admin portal.</p>
              <p v-if="driversError" class="text-xs text-red-600 mt-2">{{ driversError }}</p>
            </div>
            <div class="mt-5">
              <div
                v-if="selectedOrder.driver_email"
                class="rounded-lg border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900 space-y-1"
              >
                <div class="flex items-center justify-between">
                  <p class="font-semibold">Driver assigned</p>
                  <span class="text-xs uppercase tracking-wide text-amber-600">Portal active</span>
                </div>
                <p><span class="font-semibold">Name:</span> {{ selectedOrder.driver_name || 'Pending sync' }}</p>
                <p><span class="font-semibold">Email:</span> {{ selectedOrder.driver_email }}</p>
                <p v-if="selectedOrder.driver_phone"><span class="font-semibold">Phone:</span> {{ selectedOrder.driver_phone }}</p>
                <div v-if="selectedOrder.delivery_qr_url" class="pt-2 flex flex-wrap gap-2">
                  <button
                    class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-white text-amber-700 text-xs font-semibold hover:bg-amber-100 transition-colors"
                    @click="copyDriverLink(selectedOrder.delivery_qr_url)"
                  >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M8 17H6a2 2 0 01-2-2V7a2 2 0 012-2h6a2 2 0 012 2v2M8 17h8a2 2 0 002-2v-6a2 2 0 00-2-2h-2" />
                    </svg>
                    Copy confirmation link
                  </button>
                </div>
              </div>
              <div
                v-else
                class="rounded-lg border border-dashed border-gray-300 p-4 text-sm text-gray-500"
              >
                No driver is assigned to this order yet. Enter a driver email and save to invite them to the driver portal.
              </div>
            </div>
            <div class="flex flex-wrap gap-3 mt-4">
              <button
                class="px-4 py-2 bg-white border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50"
                :disabled="logisticsSaving"
                @click="saveDriverDetails"
              >
                Save driver info
              </button>
              <button
                class="px-4 py-2 bg-amber-100 text-amber-700 rounded-lg text-sm font-semibold hover:bg-amber-200 disabled:opacity-50"
                :disabled="logisticsSaving || selectedOrder.pickup_status === 'picked_up' || selectedOrder.pickup_status === 'delivered'"
                @click="markOrderPickedUp"
              >
                Mark picked up
              </button>
              <button
                class="px-4 py-2 bg-green-600 text-white rounded-lg text-sm font-semibold hover:bg-green-700 disabled:opacity-50"
                :disabled="logisticsSaving || selectedOrder.pickup_status === 'awaiting_pickup' || selectedOrder.pickup_status === 'delivered'"
                @click="markOrderDelivered"
              >
                Mark completed
              </button>
            </div>
            <p v-if="logisticsMessage" class="mt-3 text-sm text-green-600">{{ logisticsMessage }}</p>
            <p v-if="logisticsError" class="mt-3 text-sm text-red-600">{{ logisticsError }}</p>
          </div>
          <div class="mt-6 text-sm text-gray-500">
            For detailed order information, please contact support or check the full order management system.
          </div>
        </div>
        <div class="p-6 bg-gray-50 border-t flex justify-end gap-3">
          <button @click="closeOrderModal" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-white transition-colors">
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
import { Chart, registerables } from 'chart.js'

Chart.register(...registerables)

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
      searchTimer: null,
      logisticsForm: {
        driver_name: '',
        driver_phone: '',
        driver_email: ''
      },
      logisticsSaving: false,
      logisticsMessage: '',
      logisticsError: '',
      chartInstance: null,
      drivers: [],
      driversLoaded: false,
      driversLoading: false,
      driversError: '',
      driverSearch: '',
      driverSearchTimer: null,
      selectedDriverId: '',
      pendingDriverEmail: '',
      lastDriverQuery: ''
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
    },
    salesSeries() {
      const buckets = new Map()
      this.allOrders
        .filter((order) => String(order.payment_status || '').toLowerCase() === 'paid')
        .forEach((order) => {
          const dateCandidate =
            order.completed_at || order.delivery_confirmed_at || order.delivered_at || order.created_at
          const parsed = dateCandidate ? new Date(dateCandidate) : null
          if (!parsed || Number.isNaN(parsed.getTime())) return
          const key = `${parsed.getFullYear()}-${String(parsed.getMonth() + 1).padStart(2, '0')}`
          const label = parsed.toLocaleDateString('en-US', { month: 'short', year: 'numeric' })
          const existing = buckets.get(key) || { label, value: 0 }
          existing.value += Number(order.total_amount || 0)
          buckets.set(key, existing)
        })
      return Array.from(buckets.entries())
        .sort((a, b) => a[0].localeCompare(b[0]))
        .map((entry) => entry[1])
    },
    hasSalesData() {
      return this.salesSeries.length > 0
    }
  },
  async mounted() {
    await Promise.all([
      this.loadOrders(),
      this.loadTopProducts()
    ])
    this.renderSalesChart()
    this.fetchDrivers()
  },
  watch: {
    salesSeries() {
      this.renderSalesChart()
    }
  },
  beforeUnmount() {
    if (this.searchTimer) clearTimeout(this.searchTimer)
    if (this.driverSearchTimer) clearTimeout(this.driverSearchTimer)
    this.destroySalesChart()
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
        this.$nextTick(() => this.renderSalesChart())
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
          (order.customer || '').toLowerCase().includes(s) ||
          (order.driver_name || '').toLowerCase().includes(s) ||
          (order.driver_phone || '').toLowerCase().includes(s) ||
          (order.driver_email || '').toLowerCase().includes(s)
        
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
      this.selectedOrder = { ...order }
      this.logisticsForm = {
        driver_name: order.driver_name || '',
        driver_phone: order.driver_phone || '',
        driver_email: order.driver_email || ''
      }
      this.pendingDriverEmail = order.driver_email || ''
      this.selectedDriverId = ''
      this.alignSelectedDriver()
      this.ensureDriversLoaded()
      this.logisticsMessage = ''
      this.logisticsError = ''
    },
    closeOrderModal() {
      this.selectedOrder = null
      this.logisticsMessage = ''
      this.logisticsError = ''
      this.logisticsForm = {
        driver_name: '',
        driver_phone: '',
        driver_email: ''
      }
      this.selectedDriverId = ''
      this.pendingDriverEmail = ''
      this.driverSearch = ''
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
    },
    renderSalesChart() {
      if (!this.hasSalesData) {
        this.destroySalesChart()
        return
      }
      this.$nextTick(() => {
        const canvas = this.$refs.salesChart
        if (!canvas) return
        const ctx = canvas.getContext('2d')
        this.destroySalesChart()
        const labels = this.salesSeries.map((item) => item.label)
        const values = this.salesSeries.map((item) => item.value)
        this.chartInstance = new Chart(ctx, {
          type: 'bar',
          data: {
            labels,
            datasets: [
              {
                label: 'Monthly revenue',
                data: values,
                backgroundColor: 'rgba(245, 158, 11, 0.8)',
                borderColor: 'rgba(251, 191, 36, 1)',
                borderWidth: 1,
                borderRadius: 10,
                borderSkipped: false,
              },
            ],
          },
          options: {
            maintainAspectRatio: false,
            responsive: true,
            scales: {
              x: {
                grid: { display: false },
                ticks: { color: '#475569' },
              },
              y: {
                grid: { color: 'rgba(148,163,184,0.2)' },
                ticks: {
                  color: '#475569',
                  callback: (value) => `RWF ${Number(value).toLocaleString()}`,
                },
              },
            },
            plugins: {
              legend: { display: false },
              tooltip: {
                backgroundColor: '#0f172a',
                callbacks: {
                  label: (context) => `Revenue: ${this.formatCurrency(context.parsed.y)}`,
                },
              },
            },
          },
        })
      })
    },
    destroySalesChart() {
      if (this.chartInstance) {
        this.chartInstance.destroy()
        this.chartInstance = null
      }
    },
    pickupStatusLabel(status) {
      const s = (status || '').toLowerCase() || 'awaiting_pickup'
      const labels = {
        'awaiting_pickup': 'Awaiting pickup',
        'picked_up': 'Picked up',
        'in_transit': 'In transit',
        'delivered': 'Completed'
      }
      return labels[s] || 'Awaiting pickup'
    },
    pickupStatusClass(status) {
      const s = (status || '').toLowerCase()
      return {
        'bg-gray-100 text-gray-800': !s || s === 'awaiting_pickup',
        'bg-amber-100 text-amber-700': s === 'picked_up',
        'bg-blue-100 text-blue-700': s === 'in_transit',
        'bg-green-100 text-green-800': s === 'delivered'
      }
    },
    pickupStatusDotClass(status) {
      const s = (status || '').toLowerCase()
      return {
        'bg-gray-600': !s || s === 'awaiting_pickup',
        'bg-amber-500': s === 'picked_up',
        'bg-blue-500': s === 'in_transit',
        'bg-green-500': s === 'delivered'
      }
    },
    applyOrderUpdate(updated) {
      const mergeInto = list => {
        const index = list.findIndex(item => item.id === updated.id)
        if (index !== -1) {
          list.splice(index, 1, { ...list[index], ...updated })
        }
      }
      mergeInto(this.allOrders)
      mergeInto(this.filteredOrders)

      if (this.selectedOrder && this.selectedOrder.id === updated.id) {
        this.selectedOrder = { ...this.selectedOrder, ...updated }
        this.logisticsForm.driver_name = this.selectedOrder.driver_name || ''
        this.logisticsForm.driver_phone = this.selectedOrder.driver_phone || ''
        this.logisticsForm.driver_email = this.selectedOrder.driver_email || ''
      }
    },
    async sendLogisticsUpdate(payload) {
      if (!this.selectedOrder) return
      this.logisticsSaving = true
      this.logisticsMessage = ''
      this.logisticsError = ''
      try {
        const { data } = await axios.patch(`/api/vendor/orders/${this.selectedOrder.id}/logistics`, payload)
        if (data?.order) {
          this.applyOrderUpdate(data.order)
        }
        this.logisticsMessage = data?.message || 'Order updated'
      } catch (error) {
        console.error('Failed to update logistics', error)
        this.logisticsError = error.response?.data?.message || 'Failed to update order'
      } finally {
        this.logisticsSaving = false
      }
    },
    saveDriverDetails() {
      this.sendLogisticsUpdate({
        driver_name: this.logisticsForm.driver_name || null,
        driver_phone: this.logisticsForm.driver_phone || null,
        driver_email: this.logisticsForm.driver_email || null
      })
    },
    markOrderPickedUp() {
      if (!this.selectedOrder) return
      this.sendLogisticsUpdate({ mark_picked_up: true })
    },
    markOrderDelivered() {
      if (!this.selectedOrder) return
      this.sendLogisticsUpdate({ mark_delivered: true })
    },
    ensureDriversLoaded() {
      if (this.driversLoaded || this.driversLoading) {
        this.alignSelectedDriver()
        return
      }
      this.fetchDrivers()
    },
    async fetchDrivers(query = '') {
      const term = query || ''
      this.driversLoading = true
      this.driversError = ''
      try {
        const { data } = await axios.get('/api/vendor/drivers', {
          params: { search: term }
        })
        this.drivers = Array.isArray(data?.drivers) ? data.drivers : []
        this.driversLoaded = true
        this.lastDriverQuery = term
        this.alignSelectedDriver()
      } catch (error) {
        console.error('Failed to load drivers', error)
        this.driversError = error.response?.data?.message || 'Failed to load drivers'
      } finally {
        this.driversLoading = false
      }
    },
    handleDriverSearch() {
      if (this.driverSearchTimer) {
        clearTimeout(this.driverSearchTimer)
      }
      this.driverSearchTimer = setTimeout(() => {
        this.fetchDrivers(this.driverSearch)
      }, 300)
    },
    refreshDrivers() {
      this.fetchDrivers(this.driverSearch)
    },
    alignSelectedDriver() {
      if (!this.pendingDriverEmail) {
        this.selectedDriverId = ''
        return
      }
      const match = this.drivers.find(driver => (driver.email || '').toLowerCase() === this.pendingDriverEmail.toLowerCase())
      if (match) {
        this.selectedDriverId = match.id
      } else if (!this.driversLoading && this.pendingDriverEmail && this.lastDriverQuery !== this.pendingDriverEmail) {
        this.fetchDrivers(this.pendingDriverEmail)
      }
    },
    applySelectedDriver() {
      const driver = this.drivers.find(d => String(d.id) === String(this.selectedDriverId))
      if (!driver) return
      this.logisticsForm.driver_name = driver.name || ''
      this.logisticsForm.driver_email = driver.email || ''
      this.logisticsForm.driver_phone = driver.phone || ''
      this.pendingDriverEmail = driver.email || ''
    },
    assignSelectedDriver() {
      if (!this.selectedDriverId) return
      this.applySelectedDriver()
      this.saveDriverDetails()
    },
    copyDriverLink(url) {
      if (!url) return
      if (navigator?.clipboard?.writeText) {
        navigator.clipboard.writeText(url)
          .then(() => {
            this.logisticsMessage = 'Driver confirmation link copied to clipboard'
          })
          .catch(() => {
            alert(url)
          })
      } else {
        alert(url)
      }
    }
  }
}
</script>
