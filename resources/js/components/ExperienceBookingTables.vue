<template>
  <AdminLayout pageTitle="Booking Tables" pageDescription="View final table assignments" activePage="Booking Tables">
    <div class="space-y-6">
      <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
        <select v-model="filters.status" @change="fetchRows" class="rounded border border-gray-200 px-3 py-2 text-sm">
          <option value="">All Status</option>
          <option value="paid">Paid</option>
          <option value="used">Used</option>
          <option value="cancelled">Cancelled</option>
        </select>
        <select v-model="filters.slot_id" @change="fetchRows" class="rounded border border-gray-200 px-3 py-2 text-sm">
          <option value="">All Slots</option>
          <option v-for="s in slots" :key="s.id" :value="s.id">{{ s.experience_title }} - {{ formatDateTime(s.start_at) }}</option>
        </select>
        <select v-model="reassignTableId" class="rounded border border-gray-200 px-3 py-2 text-sm">
          <option value="">Reassign to table</option>
          <option v-for="t in tables" :key="t.id" :value="t.id">{{ t.table_code }}</option>
        </select>
      </div>

      <div v-if="loading" class="text-sm text-gray-500">Loading booking tables...</div>
      <div v-else-if="error" class="text-sm text-red-600">{{ error }}</div>

      <div v-else class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <table class="min-w-full text-xs">
          <thead class="text-gray-500 border-b bg-gray-50">
            <tr class="text-left">
              <th class="py-3 px-4">Booking Ref</th>
              <th class="py-3 px-4">Experience</th>
              <th class="py-3 px-4">Slot</th>
              <th class="py-3 px-4">Table</th>
              <th class="py-3 px-4">Guests</th>
              <th class="py-3 px-4">Status</th>
              <th class="py-3 px-4 text-right">Actions</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="r in rows" :key="r.id" class="border-b last:border-b-0">
              <td class="py-3 px-4">{{ r.booking_ref }}</td>
              <td class="py-3 px-4">{{ r.experience_title }}</td>
              <td class="py-3 px-4">{{ formatDateTime(r.start_at) }}</td>
              <td class="py-3 px-4">{{ r.table_code }}</td>
              <td class="py-3 px-4">{{ r.guests_count }}</td>
              <td class="py-3 px-4">{{ r.status }}</td>
              <td class="py-3 px-4 text-right">
                <button class="text-admin-forest hover:underline mr-2" @click="reassign(r)">Reassign</button>
                <button class="text-red-600 hover:underline" @click="voidAssignment(r)">Void</button>
              </td>
            </tr>
            <tr v-if="!rows.length">
              <td colspan="7" class="py-6 text-center text-gray-400">No booking tables found.</td>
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
  name: 'ExperienceBookingTables',
  components: { AdminLayout },
  data() {
    return {
      loading: true,
      error: null,
      rows: [],
      slots: [],
      tables: [],
      filters: { status: '', slot_id: '' },
      reassignTableId: ''
    }
  },
  mounted() {
    this.fetchRows()
  },
  methods: {
    async fetchRows() {
      this.loading = true
      this.error = null
      try {
        const params = new URLSearchParams()
        Object.entries(this.filters).forEach(([k, v]) => { if (v) params.append(k, v) })
        const res = await fetch(`/api/admin/experience-booking-tables?${params.toString()}`, { headers: { Accept: 'application/json' }, credentials: 'same-origin' })
        const data = await res.json()
        this.rows = data.rows || []
        this.slots = data.slots || []
        this.tables = data.tables || []
      } catch (_) {
        this.error = 'Failed to load booking tables'
      } finally {
        this.loading = false
      }
    },
    async reassign(row) {
      if (!this.reassignTableId) return
      await fetch(`/api/admin/experience-booking-tables/${row.id}/reassign`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        credentials: 'same-origin',
        body: JSON.stringify({ table_id: this.reassignTableId })
      })
      this.fetchRows()
    },
    async voidAssignment(row) {
      if (!window.confirm('Void this table assignment?')) return
      await fetch(`/api/admin/experience-booking-tables/${row.id}/void`, { method: 'POST', headers: { Accept: 'application/json' }, credentials: 'same-origin' })
      this.fetchRows()
    },
    formatDateTime(value) {
      if (!value) return ''
      return new Date(value).toLocaleString()
    }
  }
}
</script>
