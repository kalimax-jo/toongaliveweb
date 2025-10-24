<template>
  <div class="min-h-screen bg-gray-50">
    <div class="max-w-6xl mx-auto p-6">
      <h1 class="text-2xl font-bold text-gray-900 mb-4">Welcome back, {{ user.name }}</h1>

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-lg border border-gray-200 p-4">
          <div class="text-xs text-gray-500">Orders</div>
          <div class="text-2xl font-semibold">{{ stats.total_orders }}</div>
        </div>
        <div class="bg-white rounded-lg border border-gray-200 p-4">
          <div class="text-xs text-gray-500">Paid Orders</div>
          <div class="text-2xl font-semibold text-green-600">{{ stats.paid_orders }}</div>
        </div>
        <div class="bg-white rounded-lg border border-gray-200 p-4">
          <div class="text-xs text-gray-500">Miles</div>
          <div class="text-2xl font-semibold">{{ miles.available_miles || 0 }}</div>
        </div>
        <div class="bg-white rounded-lg border border-gray-200 p-4">
          <div class="text-xs text-gray-500">Cashback Wallet</div>
          <div class="text-2xl font-semibold">{{ formatCurrency(stats.cashback || 0) }}</div>
        </div>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="bg-white rounded-lg border border-gray-200 p-4 lg:col-span-1">
          <div class="flex items-center gap-4">
            <div class="h-14 w-14 rounded-full bg-blue-600 text-white flex items-center justify-center text-xl font-bold">
              {{ initials(user.name) }}
            </div>
            <div>
              <div class="font-semibold">{{ user.name }}</div>
              <div class="text-sm text-gray-600">{{ user.email }}</div>
            </div>
          </div>
          <div class="mt-4 text-sm text-gray-600">
            <div><span class="text-gray-500">Phone:</span> {{ user.phone || '—' }}</div>
            <div class="mt-1"><span class="text-gray-500">Joined:</span> {{ formatDate(user.created_at) }}</div>
          </div>
        </div>

        <div class="bg-white rounded-lg border border-gray-200 p-4 lg:col-span-2">
          <div class="flex items-center justify-between mb-3">
            <h3 class="text-lg font-medium">Recent Orders</h3>
            <a href="#" class="text-sm text-blue-600">View all</a>
          </div>
          <div v-if="!orders || orders.length === 0" class="text-gray-500 text-sm py-6 text-center">No orders yet.</div>
          <div v-else class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
              <thead class="bg-gray-50">
                <tr>
                  <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Order #</th>
                  <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Status</th>
                  <th class="px-4 py-2 text-right text-xs font-medium text-gray-500">Total</th>
                  <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Date</th>
                </tr>
              </thead>
              <tbody class="bg-white divide-y divide-gray-200">
                <tr v-for="o in orders" :key="o.id">
                  <td class="px-4 py-2">#{{ o.order_number }}</td>
                  <td class="px-4 py-2">
                    <span class="text-xs px-2 py-1 rounded"
                      :class="{
                        'bg-green-100 text-green-700': (o.payment_status||'').toLowerCase()==='paid',
                        'bg-yellow-100 text-yellow-700': (o.status||'').toLowerCase()==='pending',
                        'bg-gray-100 text-gray-700': true
                      }"
                    >
                      {{ (o.payment_status && o.payment_status.toLowerCase()==='paid') ? 'Paid' : cap(o.status) }}
                    </span>
                  </td>
                  <td class="px-4 py-2 text-right">{{ formatCurrency(o.total_amount) }}</td>
                  <td class="px-4 py-2">{{ formatDate(o.created_at) }}</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'UserDashboard',
  data(){
    const payload = window.__USER_DASHBOARD__ || { user:{}, miles:{}, stats:{}, orders:[] }
    return {
      user: payload.user || {},
      miles: payload.miles || {},
      stats: payload.stats || { total_orders: 0, paid_orders: 0, cashback: 0 },
      orders: payload.orders || [],
    }
  },
  methods:{
    formatCurrency(v){ return 'RWF ' + Number(v||0).toLocaleString() },
    formatDate(d){ if(!d) return '—'; const dt = new Date(d); return isNaN(dt) ? '—' : dt.toLocaleDateString() },
    cap(s){ s = String(s||''); return s? s.charAt(0).toUpperCase()+s.slice(1): '—' },
    initials(name){ if(!name) return 'U'; const parts = String(name).trim().split(/\s+/); return (parts[0][0]||'U').toUpperCase() + ((parts[1]&&parts[1][0])||'') }
  }
}
</script>

