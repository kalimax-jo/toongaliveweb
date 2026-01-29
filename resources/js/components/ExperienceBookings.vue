<template>
  <AdminLayout pageTitle="Bookings" pageDescription="Track experience bookings and statuses" activePage="Bookings">
    <div class="space-y-6">
      <div class="grid grid-cols-1 md:grid-cols-5 gap-3">
        <select v-model="filters.status" @change="fetchBookings" class="rounded border border-gray-200 px-3 py-2 text-sm">
          <option value="">All Status</option>
          <option value="pending">Pending</option>
          <option value="paid">Paid</option>
          <option value="cancelled">Cancelled</option>
          <option value="used">Used</option>
          <option value="expired">Expired</option>
          <option value="refunded">Refunded</option>
        </select>
        <select v-model="filters.experience_id" @change="fetchBookings" class="rounded border border-gray-200 px-3 py-2 text-sm">
          <option value="">All Experiences</option>
          <option v-for="exp in experiences" :key="exp.id" :value="exp.id">{{ exp.title }}</option>
        </select>
        <select v-model="filters.vendor_id" @change="fetchBookings" class="rounded border border-gray-200 px-3 py-2 text-sm">
          <option value="">All Vendors</option>
          <option v-for="v in vendors" :key="v.id" :value="v.id">{{ v.business_name }}</option>
        </select>
        <input v-model="filters.from" @change="fetchBookings" type="date" class="rounded border border-gray-200 px-3 py-2 text-sm" />
        <input v-model="filters.to" @change="fetchBookings" type="date" class="rounded border border-gray-200 px-3 py-2 text-sm" />
      </div>

      <div v-if="loading" class="text-sm text-gray-500">Loading bookings...</div>
      <div v-else-if="error" class="text-sm text-red-600">{{ error }}</div>

      <div v-else class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <table class="min-w-full text-xs">
          <thead class="text-gray-500 border-b bg-gray-50">
            <tr class="text-left">
              <th class="py-3 px-4">Booking Ref</th>
              <th class="py-3 px-4">Experience</th>
              <th class="py-3 px-4">Vendor</th>
              <th class="py-3 px-4">Customer</th>
              <th class="py-3 px-4 text-right">Guests</th>
              <th class="py-3 px-4 text-right">Total</th>
              <th class="py-3 px-4">Status</th>
              <th class="py-3 px-4">Created</th>
              <th class="py-3 px-4 text-right">PDF</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="b in bookings" :key="b.id" class="border-b last:border-b-0">
              <td class="py-3 px-4">
                <a :href="`/admin/experience/bookings/${b.id}`" class="text-admin-forest hover:underline">{{ b.booking_ref }}</a>
              </td>
              <td class="py-3 px-4">{{ b.experience_title }}</td>
              <td class="py-3 px-4">{{ b.vendor_name }}</td>
              <td class="py-3 px-4">{{ b.user_name }}</td>
              <td class="py-3 px-4 text-right">{{ b.guests_count }}</td>
              <td class="py-3 px-4 text-right">{{ formatCurrency(b.total) }}</td>
              <td class="py-3 px-4">{{ b.status }}</td>
              <td class="py-3 px-4">{{ formatDateTime(b.created_at) }}</td>
              <td class="py-3 px-4 text-right">
                <a :href="`/admin/experience/bookings/${b.id}/pdf`" class="text-admin-forest hover:underline">PDF</a>
              </td>
            </tr>
            <tr v-if="!bookings.length">
              <td colspan="8" class="py-6 text-center text-gray-400">No bookings found.</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </AdminLayout>
</template>

<script>
import AdminLayout from './AdminLayout.vue'

export default {
  name: 'ExperienceBookings',
  components: { AdminLayout },
  data() {
    return {
      loading: true,
      error: null,
      bookings: [],
      experiences: [],
      vendors: [],
      filters: { status: '', experience_id: '', vendor_id: '', from: '', to: '' }
    }
  },
  mounted() {
    this.fetchBookings()
  },
  methods: {
    async fetchBookings() {
      this.loading = true
      this.error = null
      try {
        const params = new URLSearchParams()
        Object.entries(this.filters).forEach(([k, v]) => { if (v) params.append(k, v) })
        const res = await fetch(`/api/admin/experience-bookings?${params.toString()}`, { headers: { Accept: 'application/json' }, credentials: 'same-origin' })
        const data = await res.json()
        this.bookings = data.bookings || []
        this.experiences = data.experiences || []
        this.vendors = data.vendors || []
      } catch (err) {
        this.error = 'Failed to load bookings'
      } finally {
        this.loading = false
      }
    },
    formatCurrency(value) {
      const num = Number(value || 0)
      try {
        return new Intl.NumberFormat('en-US', { style: 'currency', currency: 'RWF', maximumFractionDigits: 0 }).format(num)
      } catch (_) {
        return `RWF ${num.toLocaleString()}`
      }
    },
    formatDateTime(value) {
      if (!value) return ''
      return new Date(value).toLocaleString()
    }
  }
}
</script>
