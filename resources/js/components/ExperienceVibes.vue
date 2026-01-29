<template>
  <AdminLayout pageTitle="Experience Vibes" pageDescription="Manage emotional vibes" activePage="Experience Vibes">
    <div class="space-y-6">
      <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4">
        <div class="grid grid-cols-1 md:grid-cols-6 gap-3">
          <input v-model="form.name" type="text" placeholder="Name" class="rounded border border-gray-200 px-3 py-2 text-xs" />
          <input v-model="form.code" type="text" placeholder="Code" class="rounded border border-gray-200 px-3 py-2 text-xs" />
          <input v-model="form.icon" type="text" placeholder="Icon" class="rounded border border-gray-200 px-3 py-2 text-xs" />
          <input v-model="form.cover_image" type="text" placeholder="Cover image URL" class="rounded border border-gray-200 px-3 py-2 text-xs" />
          <input v-model.number="form.sort_order" type="number" placeholder="Sort" class="rounded border border-gray-200 px-3 py-2 text-xs" />
          <button class="rounded bg-admin-forest text-white text-xs px-3 py-2" @click="saveVibe">{{ form.id ? 'Update' : 'Add' }}</button>
        </div>
        <textarea v-model="form.description" placeholder="Description (optional)" class="mt-3 w-full rounded border border-gray-200 px-3 py-2 text-xs"></textarea>
        <div class="mt-2">
          <label class="text-xs text-gray-600">
            <input type="checkbox" v-model="form.is_active" /> Active
          </label>
        </div>
      </div>

      <div v-if="loading" class="text-sm text-gray-500">Loading vibes...</div>
      <div v-else-if="error" class="text-sm text-red-600">{{ error }}</div>

      <div v-else class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <table class="min-w-full text-xs">
          <thead class="text-gray-500 border-b bg-gray-50">
            <tr class="text-left">
              <th class="py-3 px-4">Name</th>
              <th class="py-3 px-4">Code</th>
              <th class="py-3 px-4">Sort</th>
              <th class="py-3 px-4">Active</th>
              <th class="py-3 px-4 text-right">Actions</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="v in vibes" :key="v.id" class="border-b last:border-b-0">
              <td class="py-3 px-4">{{ v.name }}</td>
              <td class="py-3 px-4">{{ v.code }}</td>
              <td class="py-3 px-4">
                <input v-model.number="v.sort_order" type="number" class="w-16 border border-gray-200 rounded px-2 py-1 text-xs" @change="updateInline(v)" />
              </td>
              <td class="py-3 px-4">
                <input type="checkbox" v-model="v.is_active" @change="updateInline(v)" />
              </td>
              <td class="py-3 px-4 text-right">
                <button class="text-admin-forest hover:underline mr-2" @click="edit(v)">Edit</button>
                <button class="text-red-600 hover:underline" @click="remove(v)">Delete</button>
              </td>
            </tr>
            <tr v-if="!vibes.length">
              <td colspan="5" class="py-6 text-center text-gray-400">No vibes found.</td>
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
  name: 'ExperienceVibes',
  components: { AdminLayout },
  data() {
    return {
      loading: true,
      error: null,
      vibes: [],
      form: { id: null, code: '', name: '', description: '', icon: '', cover_image: '', sort_order: 0, is_active: true }
    }
  },
  mounted() {
    this.fetchVibes()
  },
  methods: {
    async fetchVibes() {
      this.loading = true
      this.error = null
      try {
        const res = await fetch('/api/admin/experience-vibes', { headers: { Accept: 'application/json' }, credentials: 'same-origin' })
        const data = await res.json()
        this.vibes = data.vibes || []
      } catch (_) {
        this.error = 'Failed to load vibes'
      } finally {
        this.loading = false
      }
    },
    async saveVibe() {
      const payload = { ...this.form }
      const url = this.form.id ? `/api/admin/experience-vibes/${this.form.id}` : '/api/admin/experience-vibes'
      const method = this.form.id ? 'PUT' : 'POST'
      const res = await fetch(url, {
        method,
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        credentials: 'same-origin',
        body: JSON.stringify(payload)
      })
      if (!res.ok) {
        const err = await res.json().catch(() => ({}))
        window.AppToast?.(err?.error || err?.message || 'Failed to save vibe', 'error')
        return
      }
      this.resetForm()
      this.fetchVibes()
    },
    edit(v) {
      this.form = { ...v }
    },
    resetForm() {
      this.form = { id: null, code: '', name: '', description: '', icon: '', cover_image: '', sort_order: 0, is_active: true }
    },
    async updateInline(v) {
      const res = await fetch(`/api/admin/experience-vibes/${v.id}`, {
        method: 'PUT',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        credentials: 'same-origin',
        body: JSON.stringify(v)
      })
      if (!res.ok) {
        const err = await res.json().catch(() => ({}))
        window.AppToast?.(err?.error || err?.message || 'Failed to update vibe', 'error')
      }
    },
    async remove(v) {
      if (!window.confirm('Delete this vibe?')) return
      const res = await fetch(`/api/admin/experience-vibes/${v.id}`, { method: 'DELETE', headers: { Accept: 'application/json' }, credentials: 'same-origin' })
      if (!res.ok) {
        const err = await res.json().catch(() => ({}))
        window.AppToast?.(err?.error || err?.message || 'Failed to delete vibe', 'error')
        return
      }
      this.fetchVibes()
    }
  }
}
</script>
