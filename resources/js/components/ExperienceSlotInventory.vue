<template>
  <AdminLayout pageTitle="Slot Inventory" pageDescription="Manage table availability per slot" activePage="Slot Inventory">
    <div class="space-y-6">
      <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
        <select v-model="filters.experience_id" @change="fetchInventory" class="rounded border border-gray-200 px-3 py-2 text-sm">
          <option value="">All Experiences</option>
          <option v-for="e in experiences" :key="e.id" :value="e.id">{{ e.title }}</option>
        </select>
        <select v-model="filters.slot_id" @change="fetchInventory" class="rounded border border-gray-200 px-3 py-2 text-sm">
          <option value="">All Slots</option>
          <option v-for="s in slots" :key="s.id" :value="s.id">{{ s.experience_title }} - {{ formatDateTime(s.start_at) }}</option>
        </select>
      </div>

      <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
          <select v-model="form.slot_id" class="rounded border border-gray-200 px-3 py-2 text-xs">
            <option value="">Select slot</option>
            <option v-for="s in slots" :key="s.id" :value="s.id">{{ s.experience_title }} - {{ formatDateTime(s.start_at) }}</option>
          </select>
          <select v-model="form.table_id" class="rounded border border-gray-200 px-3 py-2 text-xs">
            <option value="">Select table</option>
            <option v-for="t in tables" :key="t.id" :value="t.id">{{ t.table_code }}</option>
          </select>
          <button class="rounded bg-admin-forest text-white text-xs px-3 py-2" @click="addInventory">Add Table</button>
        </div>
      </div>

      <div v-if="loading" class="text-sm text-gray-500">Loading inventory...</div>
      <div v-else-if="error" class="text-sm text-red-600">{{ error }}</div>

      <div v-else class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <table class="min-w-full text-xs">
          <thead class="text-gray-500 border-b bg-gray-50">
            <tr class="text-left">
              <th class="py-3 px-4">Experience</th>
              <th class="py-3 px-4">Slot</th>
              <th class="py-3 px-4">Table</th>
              <th class="py-3 px-4">Capacity</th>
              <th class="py-3 px-4">Available</th>
              <th class="py-3 px-4 text-right">Actions</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="i in items" :key="i.id" class="border-b last:border-b-0">
              <td class="py-3 px-4">{{ i.experience_title }}</td>
              <td class="py-3 px-4">{{ formatDateTime(i.start_at) }}</td>
              <td class="py-3 px-4">{{ i.table_code }} - {{ i.table_name }}</td>
              <td class="py-3 px-4">{{ i.max_capacity }}</td>
              <td class="py-3 px-4">
                <input type="checkbox" v-model="i.available" @change="updateInventory(i)" />
              </td>
              <td class="py-3 px-4 text-right">
                <button class="text-red-600 hover:underline" @click="removeInventory(i)">Delete</button>
              </td>
            </tr>
            <tr v-if="!items.length">
              <td colspan="6" class="py-6 text-center text-gray-400">No inventory entries.</td>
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
  name: 'ExperienceSlotInventory',
  components: { AdminLayout },
  data() {
    return {
      loading: true,
      error: null,
      items: [],
      experiences: [],
      slots: [],
      tables: [],
      filters: { experience_id: '', slot_id: '' },
      form: { slot_id: '', table_id: '' }
    }
  },
  mounted() {
    this.fetchInventory()
  },
  methods: {
    async fetchInventory() {
      this.loading = true
      this.error = null
      try {
        const params = new URLSearchParams()
        Object.entries(this.filters).forEach(([k, v]) => { if (v) params.append(k, v) })
        const res = await fetch(`/api/admin/experience-slot-inventory?${params.toString()}`, { headers: { Accept: 'application/json' }, credentials: 'same-origin' })
        const data = await res.json()
        this.items = data.items || []
        this.experiences = data.experiences || []
        this.slots = data.slots || []
        this.tables = data.tables || []
      } catch (_) {
        this.error = 'Failed to load inventory'
      } finally {
        this.loading = false
      }
    },
    async addInventory() {
      if (!this.form.slot_id || !this.form.table_id) return
      await fetch('/api/admin/experience-slot-inventory', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        credentials: 'same-origin',
        body: JSON.stringify({ ...this.form, available: true })
      })
      this.form = { slot_id: '', table_id: '' }
      this.fetchInventory()
    },
    async updateInventory(item) {
      await fetch(`/api/admin/experience-slot-inventory/${item.id}`, {
        method: 'PUT',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        credentials: 'same-origin',
        body: JSON.stringify({ available: item.available })
      })
    },
    async removeInventory(item) {
      if (!window.confirm('Remove this table from slot?')) return
      await fetch(`/api/admin/experience-slot-inventory/${item.id}`, { method: 'DELETE', headers: { Accept: 'application/json' }, credentials: 'same-origin' })
      this.fetchInventory()
    },
    formatDateTime(value) {
      if (!value) return ''
      return new Date(value).toLocaleString()
    }
  }
}
</script>
