<template>
  <AdminLayout pageTitle="Tickets (QR)" pageDescription="Track tickets and validations" activePage="Tickets (QR)">
    <div class="space-y-6">
      <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
        <select v-model="filters.status" @change="fetchTickets" class="rounded border border-gray-200 px-3 py-2 text-sm">
          <option value="">All Status</option>
          <option value="valid">Valid</option>
          <option value="used">Used</option>
          <option value="void">Void</option>
        </select>
        <select v-model="filters.experience_id" @change="fetchTickets" class="rounded border border-gray-200 px-3 py-2 text-sm">
          <option value="">All Experiences</option>
          <option v-for="exp in experiences" :key="exp.id" :value="exp.id">{{ exp.title }}</option>
        </select>
        <select v-model="filters.vendor_id" @change="fetchTickets" class="rounded border border-gray-200 px-3 py-2 text-sm">
          <option value="">All Vendors</option>
          <option v-for="v in vendors" :key="v.id" :value="v.id">{{ v.business_name }}</option>
        </select>
      </div>

      <div v-if="loading" class="text-sm text-gray-500">Loading tickets...</div>
      <div v-else-if="error" class="text-sm text-red-600">{{ error }}</div>

      <div v-else class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <table class="min-w-full text-xs">
          <thead class="text-gray-500 border-b bg-gray-50">
            <tr class="text-left">
              <th class="py-3 px-4">Booking Ref</th>
              <th class="py-3 px-4">Experience</th>
              <th class="py-3 px-4">Vendor</th>
              <th class="py-3 px-4">Guests</th>
              <th class="py-3 px-4">Table</th>
              <th class="py-3 px-4">Status</th>
              <th class="py-3 px-4">Validated By</th>
              <th class="py-3 px-4">Validated At</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="t in tickets" :key="t.id" class="border-b last:border-b-0">
              <td class="py-3 px-4">{{ t.booking_ref }}</td>
              <td class="py-3 px-4">{{ t.experience_title }}</td>
              <td class="py-3 px-4">{{ t.vendor_name }}</td>
              <td class="py-3 px-4">{{ t.guests_count || '—' }}</td>
              <td class="py-3 px-4">{{ t.table_code || '—' }}</td>
              <td class="py-3 px-4">{{ t.status }}</td>
              <td class="py-3 px-4">{{ t.validated_by || '—' }}</td>
              <td class="py-3 px-4">{{ formatDateTime(t.validated_at) }}</td>
            </tr>
            <tr v-if="!tickets.length">
              <td colspan="6" class="py-6 text-center text-gray-400">No tickets found.</td>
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
  name: 'ExperienceTickets',
  components: { AdminLayout },
  data() {
    return {
      loading: true,
      error: null,
      tickets: [],
      experiences: [],
      vendors: [],
      filters: { status: '', experience_id: '', vendor_id: '' }
    }
  },
  mounted() {
    this.fetchTickets()
  },
  methods: {
    async fetchTickets() {
      this.loading = true
      this.error = null
      try {
        const params = new URLSearchParams()
        Object.entries(this.filters).forEach(([k, v]) => { if (v) params.append(k, v) })
        const res = await fetch(`/api/admin/experience-tickets?${params.toString()}`, { headers: { Accept: 'application/json' }, credentials: 'same-origin' })
        const data = await res.json()
        this.tickets = data.tickets || []
        this.experiences = data.experiences || []
        this.vendors = data.vendors || []
      } catch (err) {
        this.error = 'Failed to load tickets'
      } finally {
        this.loading = false
      }
    },
    formatDateTime(value) {
      if (!value) return '—'
      return new Date(value).toLocaleString()
    }
  }
}
</script>
