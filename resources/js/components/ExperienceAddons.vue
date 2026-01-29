<template>
  <AdminLayout pageTitle="Experience Add-ons" pageDescription="Manage upsells and extras" activePage="Add-ons">
    <div class="space-y-6">
      <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
        <select v-model="filters.experience_id" @change="fetchAddons" class="rounded border border-gray-200 px-3 py-2 text-sm">
          <option value="">All Experiences</option>
          <option v-for="exp in experiences" :key="exp.id" :value="exp.id">{{ exp.title }}</option>
        </select>
        <select v-model="filters.active" @change="fetchAddons" class="rounded border border-gray-200 px-3 py-2 text-sm">
          <option value="">All Status</option>
          <option value="true">Active</option>
          <option value="false">Inactive</option>
        </select>
      </div>

      <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4">
        <div class="grid grid-cols-1 md:grid-cols-6 gap-3">
          <select v-model="addonForm.experience_id" class="rounded border border-gray-200 px-3 py-2 text-xs">
            <option value="">Select experience</option>
            <option v-for="exp in experiences" :key="exp.id" :value="exp.id">{{ exp.title }}</option>
          </select>
          <input v-model="addonForm.name" type="text" placeholder="Add-on name" class="rounded border border-gray-200 px-3 py-2 text-xs" />
          <input v-model="addonForm.image_url" type="text" placeholder="Image URL" class="rounded border border-gray-200 px-3 py-2 text-xs" />
          <input v-model="addonForm.price" type="number" step="0.01" placeholder="Price" class="rounded border border-gray-200 px-3 py-2 text-xs" />
          <input v-model="addonForm.max_qty" type="number" placeholder="Max qty" class="rounded border border-gray-200 px-3 py-2 text-xs" />
          <button class="rounded bg-admin-forest text-white text-xs px-3 py-2" @click="createAddon">Add Add-on</button>
        </div>
      </div>

      <div v-if="loading" class="text-sm text-gray-500">Loading add-ons...</div>
      <div v-else-if="error" class="text-sm text-red-600">{{ error }}</div>

      <div v-else class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <table class="min-w-full text-xs">
          <thead class="text-gray-500 border-b bg-gray-50">
            <tr class="text-left">
              <th class="py-3 px-4">Experience</th>
              <th class="py-3 px-4">Name</th>
              <th class="py-3 px-4">Image</th>
              <th class="py-3 px-4">Price</th>
              <th class="py-3 px-4">Max Qty</th>
              <th class="py-3 px-4">Active</th>
              <th class="py-3 px-4 text-right">Actions</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="addon in addons" :key="addon.id" class="border-b last:border-b-0">
              <td class="py-3 px-4">{{ addon.experience_title }}</td>
              <td class="py-3 px-4">{{ addon.name }}</td>
              <td class="py-3 px-4">
                <div class="h-10 w-10 rounded-lg bg-gray-100 overflow-hidden">
                  <img v-if="addon.image_url" :src="addon.image_url" alt="" class="h-10 w-10 object-cover" />
                </div>
              </td>
              <td class="py-3 px-4">{{ formatCurrency(addon.price) }}</td>
              <td class="py-3 px-4">{{ addon.max_qty || '—' }}</td>
              <td class="py-3 px-4">
                <input type="checkbox" v-model="addon.active" @change="saveAddon(addon)" />
              </td>
              <td class="py-3 px-4 text-right">
                <button class="text-admin-forest hover:underline mr-2" @click="saveAddon(addon)">Save</button>
                <button class="text-red-600 hover:underline" @click="deleteAddon(addon)">Delete</button>
              </td>
            </tr>
            <tr v-if="!addons.length">
              <td colspan="7" class="py-6 text-center text-gray-400">No add-ons found.</td>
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
  name: 'ExperienceAddons',
  components: { AdminLayout },
  data() {
    return {
      loading: true,
      error: null,
      addons: [],
      experiences: [],
      filters: { experience_id: '', active: '' },
      addonForm: { experience_id: '', name: '', image_url: '', price: '', max_qty: '' }
    }
  },
  mounted() {
    this.fetchAddons()
  },
  methods: {
    async fetchAddons() {
      this.loading = true
      this.error = null
      try {
        const params = new URLSearchParams()
        Object.entries(this.filters).forEach(([k, v]) => { if (v !== '' && v !== null) params.append(k, v) })
        const res = await fetch(`/api/admin/experience-addons?${params.toString()}`, { headers: { Accept: 'application/json' }, credentials: 'same-origin' })
        const data = await res.json()
        this.addons = data.addons || []
        this.experiences = data.experiences || []
      } catch (err) {
        this.error = 'Failed to load add-ons'
      } finally {
        this.loading = false
      }
    },
    async createAddon() {
      if (!this.addonForm.experience_id || !this.addonForm.name || this.addonForm.price === '' || this.addonForm.price === null) return
      const payload = {
        ...this.addonForm,
        price: Number(this.addonForm.price),
        max_qty: this.addonForm.max_qty === '' ? null : Number(this.addonForm.max_qty),
        active: true
      }
      const res = await fetch(`/api/admin/experiences/${this.addonForm.experience_id}/addons`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        credentials: 'same-origin',
        body: JSON.stringify(payload)
      })
      if (!res.ok) {
        const err = await res.json().catch(() => ({}))
        window.AppToast?.(err?.error || err?.message || 'Failed to create add-on', 'error')
        return
      }
      this.addonForm = { experience_id: '', name: '', image_url: '', price: '', max_qty: '' }
      this.fetchAddons()
    },
    async saveAddon(addon) {
      await fetch(`/api/admin/experience-addons/${addon.id}`, {
        method: 'PUT',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        credentials: 'same-origin',
        body: JSON.stringify(addon)
      })
    },
    async deleteAddon(addon) {
      if (!window.confirm('Delete this add-on?')) return
      await fetch(`/api/admin/experience-addons/${addon.id}`, { method: 'DELETE', headers: { Accept: 'application/json' }, credentials: 'same-origin' })
      this.fetchAddons()
    },
    formatCurrency(value) {
      const num = Number(value || 0)
      try {
        return new Intl.NumberFormat('en-US', { style: 'currency', currency: 'RWF', maximumFractionDigits: 0 }).format(num)
      } catch (_) {
        return `RWF ${num.toLocaleString()}`
      }
    }
  }
}
</script>
