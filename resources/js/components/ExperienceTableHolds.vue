<template>
  <AdminLayout pageTitle="Table Holds" pageDescription="Monitor temporary locks during payment" activePage="Table Holds">
    <div class="space-y-6">
      <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
        <select v-model="filters.status" @change="fetchHolds" class="rounded border border-gray-200 px-3 py-2 text-sm">
          <option value="">All Status</option>
          <option value="held">Held</option>
          <option value="expired">Expired</option>
          <option value="converted">Converted</option>
          <option value="released">Released</option>
        </select>
      </div>

      <div v-if="loading" class="text-sm text-gray-500">Loading holds...</div>
      <div v-else-if="error" class="text-sm text-red-600">{{ error }}</div>

      <div v-else class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <table class="min-w-full text-xs">
          <thead class="text-gray-500 border-b bg-gray-50">
            <tr class="text-left">
              <th class="py-3 px-4">Slot</th>
              <th class="py-3 px-4">Table</th>
              <th class="py-3 px-4">User</th>
              <th class="py-3 px-4">Booking</th>
              <th class="py-3 px-4">Status</th>
              <th class="py-3 px-4">Expires</th>
              <th class="py-3 px-4 text-right">Actions</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="h in holds" :key="h.id" class="border-b last:border-b-0">
              <td class="py-3 px-4">{{ formatDateTime(h.start_at) }}</td>
              <td class="py-3 px-4">{{ h.table_code }}</td>
              <td class="py-3 px-4">{{ h.user_name }}</td>
              <td class="py-3 px-4">{{ h.booking_id || '—' }}</td>
              <td class="py-3 px-4">{{ h.status }}</td>
              <td class="py-3 px-4">{{ formatDateTime(h.expires_at) }}</td>
              <td class="py-3 px-4 text-right">
                <button v-if="h.status === 'held'" class="text-red-600 hover:underline" @click="release(h)">Release</button>
              </td>
            </tr>
            <tr v-if="!holds.length">
              <td colspan="7" class="py-6 text-center text-gray-400">No holds found.</td>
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
  name: 'ExperienceTableHolds',
  components: { AdminLayout },
  data() {
    return {
      loading: true,
      error: null,
      holds: [],
      filters: { status: '' }
    }
  },
  mounted() {
    this.fetchHolds()
  },
  methods: {
    async fetchHolds() {
      this.loading = true
      this.error = null
      try {
        const params = new URLSearchParams()
        if (this.filters.status) params.append('status', this.filters.status)
        const res = await fetch(`/api/admin/experience-table-holds?${params.toString()}`, { headers: { Accept: 'application/json' }, credentials: 'same-origin' })
        const data = await res.json()
        this.holds = data.holds || []
      } catch (_) {
        this.error = 'Failed to load holds'
      } finally {
        this.loading = false
      }
    },
    async release(h) {
      await fetch(`/api/admin/experience-table-holds/${h.id}/release`, { method: 'POST', headers: { Accept: 'application/json' }, credentials: 'same-origin' })
      this.fetchHolds()
    },
    formatDateTime(value) {
      if (!value) return ''
      return new Date(value).toLocaleString()
    }
  }
}
</script>
