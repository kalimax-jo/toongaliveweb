<template>
  <div class="min-h-screen bg-gray-50/60">
    <div class="max-w-6xl mx-auto p-6 space-y-8">

      <!-- Greeting / headline -->
      <header class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
        <div>
          <h1 class="text-2xl font-semibold text-gray-900 tracking-tight">
            Welcome back, <span class="text-indigo-600">{{ user.name }}</span>
          </h1>
          <p class="text-sm text-gray-500">
            Here’s a quick summary of your activity on Toonga.
          </p>
        </div>

        <!-- small badge / member since -->
        <div class="flex items-center gap-2 text-xs text-gray-500">
          <span class="inline-flex items-center px-2 py-1 rounded-lg bg-white border text-gray-600 shadow-sm">
            <svg class="w-3.5 h-3.5 text-indigo-500 mr-1" viewBox="0 0 24 24" fill="none">
              <path stroke="currentColor" stroke-width="2"
                d="M8 7V3m8 4V3M7 11h10M5 21h14a2 2 0 0 0 2-2v-9a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2Z" />
            </svg>
            Joined {{ formatDate(user.created_at) }}
          </span>
        </div>
      </header>

      <!-- KPI cards -->
      <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">

        <!-- Total Orders -->
        <div class="bg-white border rounded-xl shadow-sm p-4 flex items-start gap-3">
          <div
            class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-50 text-indigo-600 ring-1 ring-indigo-100">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none">
              <path stroke="currentColor" stroke-width="2"
                d="M3 3h4l2 4h8l2-4h2M3 7h18v13a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V7Z" />
            </svg>
          </div>
          <div class="flex-1">
            <div class="text-[11px] uppercase font-medium text-gray-500 tracking-wide">Total Orders</div>
            <div class="text-2xl font-semibold text-gray-900 leading-tight">
              {{ stats.total_orders }}
            </div>
          </div>
        </div>

        <!-- Paid Orders -->
        <div class="bg-white border rounded-xl shadow-sm p-4 flex items-start gap-3">
          <div
            class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600 ring-1 ring-emerald-100">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none">
              <path stroke="currentColor" stroke-width="2"
                d="M4 12.5 9 17l11-11" />
            </svg>
          </div>
          <div class="flex-1">
            <div class="text-[11px] uppercase font-medium text-gray-500 tracking-wide">Paid Orders</div>
            <div class="text-2xl font-semibold text-gray-900 leading-tight">
              {{ stats.paid_orders }}
            </div>
          </div>
        </div>

        <!-- Miles -->
        <div
          class="relative overflow-hidden border rounded-xl shadow-sm bg-white p-4 flex items-start gap-3">
          <div class="relative">
            <!-- ring -->
            <div class="h-10 w-10 rounded-full bg-gradient-to-br from-indigo-600 to-fuchsia-500 text-white flex items-center justify-center text-sm font-semibold shadow-inner shadow-black/20 ring-2 ring-white">
              {{ shortNumber(miles.available_miles || 0) }}
            </div>
          </div>
          <div class="flex-1">
            <div class="text-[11px] uppercase font-medium text-gray-500 tracking-wide">Available Miles</div>
            <div class="text-2xl font-semibold text-gray-900 leading-tight">
              {{ formatNumber(miles.available_miles || 0) }}
            </div>
            <div class="text-[11px] text-gray-500 leading-tight">
              Total earned: {{ formatNumber(miles.total_miles || 0) }}
            </div>
          </div>
        </div>

        <!-- Cashback -->
        <div
          class="relative overflow-hidden border rounded-xl shadow-sm bg-gray-900 text-white p-4 flex items-start gap-3">
          <!-- subtle glow background blob -->
          <div class="absolute inset-0 opacity-30 pointer-events-none">
            <div
              class="absolute -top-10 -right-10 h-24 w-24 bg-gradient-to-tr from-indigo-500 via-fuchsia-500 to-transparent blur-2xl rounded-full">
            </div>
          </div>

          <div
            class="relative flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-white/10 text-white ring-1 ring-white/20">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none">
              <path stroke="currentColor" stroke-width="2"
                d="M12 8v8m-4-4h8M5 12a7 7 0 1 1 14 0 7 7 0 0 1-14 0Z"
                class="text-white" />
            </svg>
          </div>
          <div class="relative flex-1">
            <div class="text-[11px] uppercase font-medium text-gray-300 tracking-wide">Cashback Wallet</div>
            <div class="text-2xl font-semibold leading-tight text-white">
              {{ formatCurrency(stats.cashback || 0) }}
            </div>
            <div class="text-[11px] text-gray-400 leading-tight">
              Redeemable soon
            </div>
          </div>
        </div>
      </section>

      <!-- Profile + Recent orders -->
      <section class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Profile Card -->
        <div class="bg-white border rounded-xl shadow-sm p-5 flex flex-col">
          <div class="flex items-start gap-4">
            <div
              class="h-14 w-14 rounded-xl bg-gradient-to-br from-indigo-600 to-fuchsia-500 text-white flex items-center justify-center text-xl font-bold ring-2 ring-white shadow-md shadow-indigo-500/20">
              {{ initials(user.name) }}
            </div>

            <div class="flex-1 min-w-0">
              <div class="font-semibold text-gray-900 leading-tight truncate">
                {{ user.name }}
              </div>
              <div class="text-sm text-gray-600 truncate">
                {{ user.email }}
              </div>

              <div class="mt-2 flex flex-wrap items-center gap-2 text-[11px] font-medium">
                <span class="px-2 py-0.5 rounded-lg bg-indigo-50 text-indigo-600 ring-1 ring-indigo-100">
                  Toonga Member
                </span>
                <span class="px-2 py-0.5 rounded-lg bg-gray-100 text-gray-700 ring-1 ring-gray-200">
                  Miles: {{ formatNumber(miles.available_miles || 0) }}
                </span>
              </div>
            </div>
          </div>

          <dl class="mt-5 text-sm text-gray-700 space-y-2">
            <div class="flex justify-between">
              <dt class="text-gray-500">Phone</dt>
              <dd class="text-gray-900 font-medium">
                {{ user.phone || '—' }}
              </dd>
            </div>
            <div class="flex justify-between">
              <dt class="text-gray-500">Joined</dt>
              <dd class="text-gray-900 font-medium">
                {{ formatDate(user.created_at) }}
              </dd>
            </div>
          </dl>

          <button
            class="mt-6 inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 hover:text-gray-900 transition">
            Manage Profile
          </button>
        </div>

        <!-- Recent Orders -->
        <div class="bg-white border rounded-xl shadow-sm p-5 lg:col-span-2 flex flex-col">
          <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-900 tracking-tight">Recent Orders</h3>
            <a href="#" class="text-sm text-indigo-600 font-medium hover:text-indigo-500">View all</a>
          </div>

          <!-- Empty state -->
          <div
            v-if="!orders || orders.length === 0"
            class="flex flex-col items-center justify-center text-center text-gray-500 text-sm py-10"
          >
            <div
              class="h-12 w-12 flex items-center justify-center rounded-xl bg-gray-100 text-gray-400 mb-3">
              <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none">
                <path stroke="currentColor" stroke-width="2"
                  d="M3 3h4l2 4h8l2-4h2M3 7h18v13a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V7Z" />
              </svg>
            </div>
            <div class="font-medium text-gray-700">No orders yet</div>
            <div class="text-xs text-gray-500">When you order, they’ll show up here.</div>
          </div>

          <!-- Orders table -->
          <div v-else class="-mx-5 overflow-x-auto md:overflow-visible md:mx-0">
            <table class="min-w-[480px] w-full divide-y divide-gray-200 text-sm">
              <thead class="bg-gray-50 text-left text-gray-500 text-[11px] uppercase tracking-wide font-medium">
                <tr>
                  <th class="px-5 py-2.5 md:px-4">Order #</th>
                  <th class="px-5 py-2.5 md:px-4">Status</th>
                  <th class="px-5 py-2.5 md:px-4 text-right">Total</th>
                  <th class="px-5 py-2.5 md:px-4">Date</th>
                </tr>
              </thead>
              <tbody class="bg-white divide-y divide-gray-100 text-gray-700">
                <tr v-for="o in orders" :key="o.id" class="hover:bg-gray-50/60">
                  <td class="px-5 py-3 md:px-4 font-medium text-gray-900 whitespace-nowrap">
                    #{{ o.order_number }}
                  </td>
                  <td class="px-5 py-3 md:px-4 whitespace-nowrap">
                    <StatusPill :status="o.status" :payment="o.payment_status"/>
                  </td>
                  <td class="px-5 py-3 md:px-4 text-right font-semibold text-gray-900 whitespace-nowrap">
                    {{ formatCurrency(o.total_amount) }}
                  </td>
                  <td class="px-5 py-3 md:px-4 whitespace-nowrap">
                    {{ formatDate(o.created_at) }}
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

        </div>
      </section>

    </div>
  </div>
</template>

<script>
/**
 * Small subcomponent to keep status logic readable
 */
const StatusPill = {
  name: 'StatusPill',
  props: {
    status: String,
    payment: String,
  },
  computed: {
    pill() {
      const pay = (this.payment || '').toLowerCase()
      const st = (this.status || '').toLowerCase()

      if (pay === 'paid') {
        return {
          text: 'Paid',
          classes: 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200'
        }
      }

      if (st === 'pending' || st === 'processing') {
        return {
          text: this.cap(st),
          classes: 'bg-amber-50 text-amber-700 ring-1 ring-amber-200'
        }
      }

      if (st === 'cancelled' || st === 'canceled' || st === 'failed') {
        return {
          text: this.cap(st),
          classes: 'bg-red-50 text-red-700 ring-1 ring-red-200'
        }
      }

      return {
        text: this.cap(st || pay || '—'),
        classes: 'bg-gray-100 text-gray-700 ring-1 ring-gray-300'
      }
    }
  },
  methods: {
    cap(s){
      s = String(s || '')
      return s ? s.charAt(0).toUpperCase() + s.slice(1) : '—'
    }
  },
  template: `
    <span
      class="inline-flex items-center px-2 py-1 rounded-lg text-[11px] font-medium leading-none"
      :class="pill.classes"
    >
      {{ pill.text }}
    </span>
  `
}

export default {
  name: 'UserDashboard',
  components: { StatusPill },

  data() {
    const payload = window.__USER_DASHBOARD__ || {
      user:{}, miles:{}, stats:{}, orders:[]
    }

    return {
      user: payload.user || {},
      miles: payload.miles || {},
      stats: payload.stats || { total_orders: 0, paid_orders: 0, cashback: 0 },
      orders: payload.orders || [],
    }
  },

  methods:{
    formatCurrency(v){
      return 'RWF ' + Number(v || 0).toLocaleString()
    },
    formatNumber(v){
      return Number(v || 0).toLocaleString()
    },
    shortNumber(v){
      // ex: 12450 -> "12k"
      const n = Number(v || 0)
      if (n >= 1000000) return Math.round(n/100000)/10 + 'M'
      if (n >= 1000) return Math.round(n/100)/10 + 'k'
      return n.toString()
    },
    formatDate(d){
      if(!d) return '—'
      const dt = new Date(d)
      if (isNaN(dt)) return '—'
      // ex: "27 Oct 2025"
      return dt.toLocaleDateString(undefined, {
        day:'2-digit', month:'short', year:'numeric'
      })
    },
  }
}
</script>
