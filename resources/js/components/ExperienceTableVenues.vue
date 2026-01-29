<template>
  <AdminLayout pageTitle="Table Venues" pageDescription="Manage venue locations" activePage="Table Venues">
    <div class="space-y-6">
      <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4">
        <div class="grid grid-cols-1 md:grid-cols-6 gap-3">
          <select v-model="form.vendor_id" class="rounded border border-gray-200 px-3 py-2 text-xs">
            <option value="">Vendor</option>
            <option v-for="v in vendors" :key="v.id" :value="v.id">{{ v.business_name }}</option>
          </select>
          <input v-model="form.name" type="text" placeholder="Venue name" class="rounded border border-gray-200 px-3 py-2 text-xs" />
          <input v-model="form.city" type="text" placeholder="City" class="rounded border border-gray-200 px-3 py-2 text-xs" />
          <input v-model="form.address" type="text" placeholder="Address" class="rounded border border-gray-200 px-3 py-2 text-xs" />
          <label class="flex items-center gap-2 text-xs text-gray-600">
            <input type="checkbox" v-model="form.active" /> Active
          </label>
          <button class="rounded bg-admin-forest text-white text-xs px-3 py-2" @click="saveVenue">{{ form.id ? 'Update' : 'Add' }}</button>
        </div>
      </div>

      <div v-if="loading" class="text-sm text-gray-500">Loading venues...</div>
      <div v-else-if="error" class="text-sm text-red-600">{{ error }}</div>

      <div v-else class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <table class="min-w-full text-xs">
          <thead class="text-gray-500 border-b bg-gray-50">
            <tr class="text-left">
              <th class="py-3 px-4">Venue</th>
              <th class="py-3 px-4">Vendor</th>
              <th class="py-3 px-4">Address</th>
              <th class="py-3 px-4">City</th>
              <th class="py-3 px-4">Active</th>
              <th class="py-3 px-4 text-right">Actions</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="v in venues" :key="v.id" class="border-b last:border-b-0">
              <td class="py-3 px-4">{{ v.name }}</td>
              <td class="py-3 px-4">{{ v.vendor_name }}</td>
              <td class="py-3 px-4">{{ v.address }}</td>
              <td class="py-3 px-4">{{ v.city }}</td>
              <td class="py-3 px-4">
                <input type="checkbox" v-model="v.active" @change="updateInline(v)" />
              </td>
              <td class="py-3 px-4 text-right">
                <button class="text-admin-forest hover:underline mr-2" @click="edit(v)">Edit</button>
                <button class="text-red-600 hover:underline" @click="remove(v)">Deactivate</button>
              </td>
            </tr>
            <tr v-if="!venues.length">
              <td colspan="6" class="py-6 text-center text-gray-400">No venues found.</td>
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
  name: 'ExperienceTableVenues',
  components: { AdminLayout },
  data() {
    return {
      loading: true,
      error: null,
      venues: [],
      vendors: [],
      form: { id: null, vendor_id: '', name: '', address: '', city: '', active: true }
    }
  },
  mounted() {
    this.fetchVenues()
  },
  methods: {
    async fetchVenues() {
      this.loading = true
      this.error = null
      try {
        const res = await fetch('/api/admin/experience-venues', { headers: { Accept: 'application/json' }, credentials: 'same-origin' })
        const data = await res.json()
        this.venues = data.venues || []
        this.vendors = data.vendors || []
      } catch (_) {
        this.error = 'Failed to load venues'
      } finally {
        this.loading = false
      }
    },
    async saveVenue() {
      const payload = { ...this.form }
      const url = this.form.id ? `/api/admin/experience-venues/${this.form.id}` : '/api/admin/experience-venues'
      const method = this.form.id ? 'PUT' : 'POST'
      await fetch(url, {
        method,
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        credentials: 'same-origin',
        body: JSON.stringify(payload)
      })
      this.resetForm()
      this.fetchVenues()
    },
    updateInline(v) {
      this.form = { ...v }
      this.saveVenue()
    },
    edit(v) {
      this.form = { ...v }
    },
    resetForm() {
      this.form = { id: null, vendor_id: '', name: '', address: '', city: '', active: true }
    },
    async remove(v) {
      if (!window.confirm('Deactivate this venue?')) return
      await fetch(`/api/admin/experience-venues/${v.id}`, { method: 'DELETE', headers: { Accept: 'application/json' }, credentials: 'same-origin' })
      this.fetchVenues()
    }
  }
}
</script>
