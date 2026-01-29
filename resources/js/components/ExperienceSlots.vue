<template>
  <AdminLayout pageTitle="Experience Slots" pageDescription="Manage availability and capacity" activePage="Slots">
    <div class="space-y-6">
      <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
        <select v-model="filters.experience_id" @change="fetchSlots" class="rounded border border-gray-200 px-3 py-2 text-sm">
          <option value="">All Experiences</option>
          <option v-for="exp in experiences" :key="exp.id" :value="exp.id">{{ exp.title }}</option>
        </select>
        <select v-model="filters.status" @change="fetchSlots" class="rounded border border-gray-200 px-3 py-2 text-sm">
          <option value="">All Status</option>
          <option value="open">Open</option>
          <option value="closed">Closed</option>
        </select>
        <input v-model="filters.from" @change="fetchSlots" type="date" class="rounded border border-gray-200 px-3 py-2 text-sm" />
        <input v-model="filters.to" @change="fetchSlots" type="date" class="rounded border border-gray-200 px-3 py-2 text-sm" />
      </div>

      <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4">
        <div class="grid grid-cols-1 md:grid-cols-5 gap-3">
          <select v-model="slotForm.experience_id" class="rounded border border-gray-200 px-3 py-2 text-xs">
            <option value="">Select experience</option>
            <option v-for="exp in experiences" :key="exp.id" :value="exp.id">{{ exp.title }}</option>
          </select>
          <input v-model="slotForm.start_at" type="datetime-local" class="rounded border border-gray-200 px-3 py-2 text-xs" />
          <input v-model="slotForm.end_at" type="datetime-local" class="rounded border border-gray-200 px-3 py-2 text-xs" />
          <input v-model="slotForm.capacity_total" type="number" class="rounded border border-gray-200 px-3 py-2 text-xs" placeholder="Capacity" />
          <button class="rounded bg-admin-forest text-white text-xs px-3 py-2" @click="createSlot">Add Slot</button>
        </div>
      </div>

      <div v-if="loading" class="text-sm text-gray-500">Loading slots...</div>
      <div v-else-if="error" class="text-sm text-red-600">{{ error }}</div>

      <div v-else class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <table class="min-w-full text-xs">
          <thead class="text-gray-500 border-b bg-gray-50">
            <tr class="text-left">
              <th class="py-3 px-4">Experience</th>
              <th class="py-3 px-4">Start</th>
              <th class="py-3 px-4">End</th>
              <th class="py-3 px-4 text-right">Capacity</th>
              <th class="py-3 px-4 text-right">Booked</th>
              <th class="py-3 px-4 text-right">Remaining</th>
              <th class="py-3 px-4">Status</th>
              <th class="py-3 px-4 text-right">Actions</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="slot in slots" :key="slot.id" class="border-b last:border-b-0">
              <td class="py-3 px-4">{{ slot.experience_title }}</td>
              <td class="py-3 px-4">{{ formatDateTime(slot.start_at) }}</td>
              <td class="py-3 px-4">{{ formatDateTime(slot.end_at) }}</td>
              <td class="py-3 px-4 text-right">{{ slot.capacity_total }}</td>
              <td class="py-3 px-4 text-right">{{ slot.capacity_booked }}</td>
              <td class="py-3 px-4 text-right">{{ slot.capacity_total - slot.capacity_booked }}</td>
              <td class="py-3 px-4">
                <select v-model="slot.status" class="text-xs border border-gray-200 rounded px-2 py-1">
                  <option value="open">Open</option>
                  <option value="closed">Closed</option>
                </select>
              </td>
              <td class="py-3 px-4 text-right">
                <button class="text-admin-forest hover:underline mr-2" @click="saveSlot(slot)">Save</button>
                <button class="text-red-600 hover:underline" @click="deleteSlot(slot)">Delete</button>
              </td>
            </tr>
            <tr v-if="!slots.length">
              <td colspan="8" class="py-6 text-center text-gray-400">No slots found.</td>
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
  name: 'ExperienceSlots',
  components: { AdminLayout },
  data() {
    return {
      loading: true,
      error: null,
      slots: [],
      experiences: [],
      filters: { experience_id: '', status: '', from: '', to: '' },
      slotForm: { experience_id: '', start_at: '', end_at: '', capacity_total: 10 }
    }
  },
  mounted() {
    this.fetchSlots()
  },
  methods: {
    async fetchSlots() {
      this.loading = true
      this.error = null
      try {
        const params = new URLSearchParams()
        Object.entries(this.filters).forEach(([k, v]) => { if (v) params.append(k, v) })
        const res = await fetch(`/api/admin/experience-slots?${params.toString()}`, { headers: { Accept: 'application/json' }, credentials: 'same-origin' })
        const data = await res.json()
        this.slots = data.slots || []
        this.experiences = data.experiences || []
      } catch (err) {
        this.error = 'Failed to load slots'
      } finally {
        this.loading = false
      }
    },
    async createSlot() {
      if (!this.slotForm.experience_id || !this.slotForm.start_at || !this.slotForm.end_at) return
      await fetch(`/api/admin/experiences/${this.slotForm.experience_id}/slots`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        credentials: 'same-origin',
        body: JSON.stringify({ ...this.slotForm, status: 'open' })
      })
      this.slotForm = { experience_id: '', start_at: '', end_at: '', capacity_total: 10 }
      this.fetchSlots()
    },
    async saveSlot(slot) {
      await fetch(`/api/admin/experience-slots/${slot.id}`, {
        method: 'PUT',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        credentials: 'same-origin',
        body: JSON.stringify(slot)
      })
    },
    async deleteSlot(slot) {
      if (!window.confirm('Delete this slot?')) return
      await fetch(`/api/admin/experience-slots/${slot.id}`, { method: 'DELETE', headers: { Accept: 'application/json' }, credentials: 'same-origin' })
      this.fetchSlots()
    },
    formatDateTime(value) {
      if (!value) return ''
      return new Date(value).toLocaleString()
    }
  }
}
</script>
