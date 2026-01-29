<template>
  <AdminLayout pageTitle="Experience Types" pageDescription="Manage functional experience types" activePage="Experience Types">
    <div class="space-y-6">
      <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4">
        <div class="grid grid-cols-1 md:grid-cols-6 gap-3">
          <input v-model="form.name" type="text" placeholder="Name" class="rounded border border-gray-200 px-3 py-2 text-xs" @input="syncCodeFromName" />
          <input v-model="form.code" type="text" placeholder="Code" class="rounded border border-gray-200 px-3 py-2 text-xs" @input="markCodeEdited" />
          <div class="relative">
            <div class="flex items-center gap-2">
              <component v-if="selectedIconComponent" :is="selectedIconComponent" class="w-4 h-4 text-gray-500" />
              <input
                v-model="iconSearch"
                type="text"
                placeholder="Icon"
                class="w-full rounded border border-gray-200 px-3 py-2 text-xs"
                @focus="iconPickerOpen = true"
                @blur="closeIconPicker"
                @input="onIconInput"
              />
            </div>
            <div v-if="iconPickerOpen" class="absolute z-20 mt-1 w-full max-h-64 overflow-auto rounded border border-gray-200 bg-white shadow-lg">
              <div v-if="!filteredIcons.length" class="px-3 py-2 text-xs text-gray-400">No icons found.</div>
              <button
                v-for="name in filteredIcons"
                :key="name"
                type="button"
                class="flex w-full items-center gap-2 px-3 py-2 text-left text-xs hover:bg-gray-50"
                @mousedown.prevent="selectIcon(name)"
              >
                <component :is="iconsLibrary[name]" class="w-4 h-4 text-gray-600" />
                <span class="text-gray-700">{{ formatIconName(name) }}</span>
              </button>
            </div>
          </div>
          <input v-model.number="form.sort_order" type="number" placeholder="Sort" class="rounded border border-gray-200 px-3 py-2 text-xs" />
          <label class="flex items-center gap-2 text-xs text-gray-600">
            <input type="checkbox" v-model="form.is_active" /> Active
          </label>
          <button class="rounded bg-admin-forest text-white text-xs px-3 py-2" @click="saveType">{{ form.id ? 'Update' : 'Add' }}</button>
        </div>
        <textarea v-model="form.description" placeholder="Description (optional)" class="mt-3 w-full rounded border border-gray-200 px-3 py-2 text-xs"></textarea>
      </div>

      <div v-if="loading" class="text-sm text-gray-500">Loading types...</div>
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
            <tr v-for="t in types" :key="t.id" class="border-b last:border-b-0">
              <td class="py-3 px-4">{{ t.name }}</td>
              <td class="py-3 px-4">{{ t.code }}</td>
              <td class="py-3 px-4">
                <input v-model.number="t.sort_order" type="number" class="w-16 border border-gray-200 rounded px-2 py-1 text-xs" @change="updateInline(t)" />
              </td>
              <td class="py-3 px-4">
                <input type="checkbox" v-model="t.is_active" @change="updateInline(t)" />
              </td>
              <td class="py-3 px-4 text-right">
                <button class="text-admin-forest hover:underline mr-2" @click="edit(t)">Edit</button>
                <button class="text-red-600 hover:underline" @click="remove(t)">Delete</button>
              </td>
            </tr>
            <tr v-if="!types.length">
              <td colspan="5" class="py-6 text-center text-gray-400">No types found.</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </AdminLayout>
</template>

<script>
import AdminLayout from './AdminLayout.vue'
import * as LucideIcons from 'lucide-vue-next'

export default {
  name: 'ExperienceTypes',
  components: { AdminLayout },
  data() {
    return {
      loading: true,
      error: null,
      types: [],
      form: { id: null, code: '', name: '', description: '', icon: '', sort_order: 0, is_active: true },
      autoCode: true,
      iconSearch: '',
      iconPickerOpen: false,
      iconNames: [],
      iconsLibrary: LucideIcons
    }
  },
  computed: {
    filteredIcons() {
      const q = (this.iconSearch || '').trim().toLowerCase()
      const list = this.iconNames
      if (!q) return list.slice(0, 60)
      return list.filter((name) => name.toLowerCase().includes(q)).slice(0, 100)
    },
    selectedIconComponent() {
      return LucideIcons[this.form.icon] || LucideIcons[this.iconSearch] || null
    }
  },
  mounted() {
    this.iconNames = Object.keys(LucideIcons)
      .filter((name) => /^[A-Z]/.test(name))
      .filter((name) => name !== 'Icon')
    this.fetchTypes()
  },
  methods: {
    async fetchTypes() {
      this.loading = true
      this.error = null
      try {
        const res = await fetch('/api/admin/experience-types', { headers: { Accept: 'application/json' }, credentials: 'same-origin' })
        const data = await res.json()
        this.types = data.types || []
      } catch (_) {
        this.error = 'Failed to load types'
      } finally {
        this.loading = false
      }
    },
    async saveType() {
      const payload = { ...this.form }
      const url = this.form.id ? `/api/admin/experience-types/${this.form.id}` : '/api/admin/experience-types'
      const method = this.form.id ? 'PUT' : 'POST'
      const res = await fetch(url, {
        method,
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        credentials: 'same-origin',
        body: JSON.stringify(payload)
      })
      if (!res.ok) {
        const err = await res.json().catch(() => ({}))
        window.AppToast?.(err?.error || err?.message || 'Failed to save type', 'error')
        return
      }
      this.resetForm()
      this.fetchTypes()
    },
    edit(t) {
      this.form = { ...t }
      this.autoCode = false
      this.iconSearch = this.form.icon || ''
    },
    resetForm() {
      this.form = { id: null, code: '', name: '', description: '', icon: '', sort_order: 0, is_active: true }
      this.autoCode = true
      this.iconSearch = ''
    },
    markCodeEdited() {
      this.autoCode = false
    },
    onIconInput() {
      this.form.icon = this.iconSearch
    },
    selectIcon(name) {
      this.form.icon = name
      this.iconSearch = name
      this.iconPickerOpen = false
    },
    closeIconPicker() {
      setTimeout(() => {
        this.iconPickerOpen = false
      }, 120)
    },
    formatIconName(name) {
      return name.replace(/([a-z0-9])([A-Z])/g, '$1 $2')
    },
    syncCodeFromName() {
      if (!this.autoCode || this.form.id) return
      this.form.code = this.slugify(this.form.name || '')
    },
    slugify(value) {
      return value
        .toString()
        .trim()
        .toLowerCase()
        .replace(/['"]/g, '')
        .replace(/[^a-z0-9]+/g, '_')
        .replace(/^_+|_+$/g, '')
    },
    async updateInline(t) {
      const res = await fetch(`/api/admin/experience-types/${t.id}`, {
        method: 'PUT',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        credentials: 'same-origin',
        body: JSON.stringify(t)
      })
      if (!res.ok) {
        const err = await res.json().catch(() => ({}))
        window.AppToast?.(err?.error || err?.message || 'Failed to update type', 'error')
      }
    },
    async remove(t) {
      if (!window.confirm('Delete this type?')) return
      const res = await fetch(`/api/admin/experience-types/${t.id}`, { method: 'DELETE', headers: { Accept: 'application/json' }, credentials: 'same-origin' })
      if (!res.ok) {
        const err = await res.json().catch(() => ({}))
        window.AppToast?.(err?.error || err?.message || 'Failed to delete type', 'error')
        return
      }
      this.fetchTypes()
    }
  }
}
</script>
