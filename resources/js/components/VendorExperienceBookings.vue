<template>
  <VendorLayout pageTitle="Experience Bookings" pageDescription="Track bookings for your experiences">
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
      <div class="px-4 py-3 border-b text-xs font-semibold text-gray-600">Bookings</div>
      <div v-if="loading" class="p-4 text-sm text-gray-500">Loading bookings...</div>
      <div v-else class="overflow-x-auto">
        <table class="min-w-full text-xs">
          <thead class="text-gray-500 border-b bg-gray-50">
            <tr class="text-left">
              <th class="py-3 px-4">Booking Ref</th>
              <th class="py-3 px-4">Experience</th>
              <th class="py-3 px-4">Guest</th>
              <th class="py-3 px-4">Guests</th>
              <th class="py-3 px-4">Status</th>
              <th class="py-3 px-4 text-right">Total</th>
              <th class="py-3 px-4">Date</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="b in bookings" :key="b.id" class="border-b last:border-b-0">
              <td class="py-3 px-4 text-gray-700">{{ b.booking_ref }}</td>
              <td class="py-3 px-4 text-gray-700">{{ b.experience_title }}</td>
              <td class="py-3 px-4 text-gray-600">{{ b.user_name }}</td>
              <td class="py-3 px-4 text-gray-600">{{ b.guests_count }}</td>
              <td class="py-3 px-4">
                <span class="inline-flex rounded-full px-2 py-0.5 text-[10px] font-semibold" :class="statusClass(b.status)">{{ b.status }}</span>
              </td>
              <td class="py-3 px-4 text-right">{{ formatCurrency(b.total, b.currency || 'RWF') }}</td>
              <td class="py-3 px-4 text-gray-600">{{ b.created_at }}</td>
            </tr>
            <tr v-if="!bookings.length">
              <td colspan="7" class="py-6 px-4 text-center text-gray-500">No bookings yet.</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </VendorLayout>
</template>

<script>
import VendorLayout from './VendorLayout.vue'

export default {
  name: 'VendorExperienceBookings',
  components: { VendorLayout },
  data() {
    return {
      loading: false,
      bookings: [],
    }
  },
  mounted() {
    this.fetchBookings()
  },
  methods: {
    statusClass(status) {
      switch (status) {
        case 'paid':
          return 'bg-emerald-100 text-emerald-700'
        case 'pending':
          return 'bg-amber-100 text-amber-700'
        case 'cancelled':
          return 'bg-red-100 text-red-700'
        default:
          return 'bg-gray-100 text-gray-600'
      }
    },
    formatCurrency(amount, currency) {
      if (amount === null || amount === undefined) return '—'
      return `${currency || 'RWF'} ${Number(amount).toLocaleString()}`
    },
    async fetchBookings() {
      this.loading = true
      try {
        const res = await fetch('/api/vendor/experience/bookings', { headers: { Accept: 'application/json' }, credentials: 'same-origin' })
        if (!res.ok) throw new Error('Failed')
        const data = await res.json()
        this.bookings = data.bookings || []
      } catch (e) {
        // ignore
      } finally {
        this.loading = false
      }
    }
  }
}
</script>
