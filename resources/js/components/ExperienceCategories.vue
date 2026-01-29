<template>
  <AdminLayout pageTitle="Categories & Tags" pageDescription="Manage vibes, occasions, curated days" activePage="Categories & Tags">
    <div class="space-y-6">
      <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
        <input v-model="form.label" type="text" placeholder="Label" class="rounded border border-gray-200 px-3 py-2 text-sm" />
        <input v-model="form.code" type="text" placeholder="Code (snake_case)" class="rounded border border-gray-200 px-3 py-2 text-sm" />
          <select v-model="form.type" class="rounded border border-gray-200 px-3 py-2 text-sm">
            <option value="occasion">Occasion</option>
            <option value="curated_day">Curated Day</option>
          </select>
        <div class="flex items-center gap-2">
          <button class="rounded bg-admin-forest text-white text-xs px-3 py-2" @click="saveCategory">{{ form.id ? 'Update' : 'Add' }}</button>
          <button v-if="form.id" class="text-xs text-gray-500 hover:underline" @click="resetForm">Cancel</button>
        </div>
      </div>

      <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <table class="min-w-full text-xs">
          <thead class="text-gray-500 border-b bg-gray-50">
            <tr class="text-left">
              <th class="py-3 px-4">Label</th>
              <th class="py-3 px-4">Code</th>
              <th class="py-3 px-4">Type</th>
              <th class="py-3 px-4">Sort</th>
              <th class="py-3 px-4">Active</th>
              <th class="py-3 px-4 text-right">Actions</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="cat in categories" :key="cat.id" class="border-b last:border-b-0">
              <td class="py-3 px-4">{{ cat.label }}</td>
              <td class="py-3 px-4">{{ cat.code }}</td>
              <td class="py-3 px-4">{{ formatType(cat.type) }}</td>
              <td class="py-3 px-4">
                <input v-model.number="cat.sort_order" type="number" class="w-20 border border-gray-200 rounded px-2 py-1 text-xs" @change="updateInline(cat)" />
              </td>
              <td class="py-3 px-4">
                <input type="checkbox" v-model="cat.active" @change="updateInline(cat)" />
              </td>
              <td class="py-3 px-4 text-right">
                <button class="text-admin-forest hover:underline mr-2" @click="edit(cat)">Edit</button>
                <button class="text-red-600 hover:underline" @click="remove(cat)">Delete</button>
              </td>
            </tr>
            <tr v-if="!categories.length">
              <td colspan="6" class="py-6 text-center text-gray-400">No categories yet.</td>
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
  name: 'ExperienceCategories',
  components: { AdminLayout },
  data() {
    return {
      categories: [],
      form: {
        id: null,
        label: '',
        code: '',
        type: 'occasion'
      }
    }
  },
  mounted() {
    this.fetchCategories()
  },
  methods: {
    async fetchCategories() {
      const res = await fetch('/api/admin/experience-categories', { headers: { Accept: 'application/json' }, credentials: 'same-origin' })
      const data = await res.json()
      this.categories = data.categories || []
    },
    async saveCategory() {
      const payload = {
        label: this.form.label,
        code: this.form.code,
        type: this.form.type,
        active: true,
        sort_order: 0
      }
      if (this.form.id) {
        await fetch(`/api/admin/experience-categories/${this.form.id}`, {
          method: 'PUT',
          headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
          credentials: 'same-origin',
          body: JSON.stringify(payload)
        })
      } else {
        await fetch('/api/admin/experience-categories', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
          credentials: 'same-origin',
          body: JSON.stringify(payload)
        })
      }
      this.resetForm()
      this.fetchCategories()
    },
    async updateInline(cat) {
      await fetch(`/api/admin/experience-categories/${cat.id}`, {
        method: 'PUT',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        credentials: 'same-origin',
        body: JSON.stringify({
          label: cat.label,
          code: cat.code,
          type: cat.type,
          active: cat.active,
          sort_order: cat.sort_order || 0
        })
      })
    },
    edit(cat) {
      this.form = { id: cat.id, label: cat.label, code: cat.code, type: cat.type }
    },
    resetForm() {
      this.form = { id: null, label: '', code: '', type: 'occasion' }
    },
    async remove(cat) {
      if (!window.confirm('Delete this category?')) return
      await fetch(`/api/admin/experience-categories/${cat.id}`, { method: 'DELETE', headers: { Accept: 'application/json' }, credentials: 'same-origin' })
      this.fetchCategories()
    },
    formatType(type) {
      const map = { vibe: 'Vibe', occasion: 'Occasion', curated_day: 'Curated Day' }
      return map[type] || type
    }
  }
}
</script>
