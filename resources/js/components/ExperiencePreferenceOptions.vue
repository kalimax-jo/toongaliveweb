<template>
  <AdminLayout pageTitle="Preference Options" pageDescription="Manage question options and weights" activePage="Preference Options">
    <div class="space-y-6">
      <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4">
        <div class="grid grid-cols-1 md:grid-cols-6 gap-3">
          <select v-model="form.question_id" class="rounded border border-gray-200 px-3 py-2 text-xs">
            <option value="">Select question</option>
            <option v-for="q in questions" :key="q.id" :value="q.id">{{ q.title }}</option>
          </select>
          <input v-model="form.label" type="text" placeholder="Label" class="rounded border border-gray-200 px-3 py-2 text-xs" />
          <input v-model="form.code" type="text" placeholder="Code" class="rounded border border-gray-200 px-3 py-2 text-xs" />
          <input v-model.number="form.sort_order" type="number" placeholder="Sort" class="rounded border border-gray-200 px-3 py-2 text-xs" />
          <input v-model.number="form.weight" type="number" placeholder="Weight" class="rounded border border-gray-200 px-3 py-2 text-xs" />
          <button class="rounded bg-admin-forest text-white text-xs px-3 py-2" @click="saveOption">{{ form.id ? 'Update' : 'Add' }}</button>
        </div>
        <textarea v-model="form.value_json_text" placeholder="Value JSON (optional)" class="mt-3 w-full rounded border border-gray-200 px-3 py-2 text-xs"></textarea>
        <div class="mt-2">
          <label class="text-xs text-gray-600">
            <input type="checkbox" v-model="form.active" /> Active
          </label>
        </div>
      </div>

      <div class="flex gap-3">
        <select v-model="filters.question_id" @change="fetchOptions" class="rounded border border-gray-200 px-3 py-2 text-xs">
          <option value="">All Questions</option>
          <option v-for="q in questions" :key="q.id" :value="q.id">{{ q.title }}</option>
        </select>
      </div>

      <div v-if="loading" class="text-sm text-gray-500">Loading options...</div>
      <div v-else-if="error" class="text-sm text-red-600">{{ error }}</div>

      <div v-else class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <table class="min-w-full text-xs">
          <thead class="text-gray-500 border-b bg-gray-50">
            <tr class="text-left">
              <th class="py-3 px-4">Question</th>
              <th class="py-3 px-4">Label</th>
              <th class="py-3 px-4">Code</th>
              <th class="py-3 px-4">Sort</th>
              <th class="py-3 px-4">Active</th>
              <th class="py-3 px-4 text-right">Actions</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="o in options" :key="o.id" class="border-b last:border-b-0">
              <td class="py-3 px-4">{{ o.question_title }}</td>
              <td class="py-3 px-4">{{ o.label }}</td>
              <td class="py-3 px-4">{{ o.code }}</td>
              <td class="py-3 px-4">
                <input v-model.number="o.sort_order" type="number" class="w-16 border border-gray-200 rounded px-2 py-1 text-xs" @change="updateInline(o)" />
              </td>
              <td class="py-3 px-4">
                <input type="checkbox" v-model="o.active" @change="updateInline(o)" />
              </td>
              <td class="py-3 px-4 text-right">
                <button class="text-admin-forest hover:underline mr-2" @click="edit(o)">Edit</button>
                <button class="text-red-600 hover:underline" @click="remove(o)">Delete</button>
              </td>
            </tr>
            <tr v-if="!options.length">
              <td colspan="6" class="py-6 text-center text-gray-400">No options found.</td>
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
  name: 'ExperiencePreferenceOptions',
  components: { AdminLayout },
  data() {
    return {
      loading: true,
      error: null,
      options: [],
      questions: [],
      filters: { question_id: '' },
      form: {
        id: null,
        question_id: '',
        label: '',
        code: '',
        sort_order: 0,
        weight: '',
        active: true,
        value_json_text: ''
      }
    }
  },
  mounted() {
    this.fetchOptions()
  },
  methods: {
    async fetchOptions() {
      this.loading = true
      this.error = null
      try {
        const params = new URLSearchParams()
        if (this.filters.question_id) params.append('question_id', this.filters.question_id)
        const res = await fetch(`/api/admin/experience-preference-options?${params.toString()}`, { headers: { Accept: 'application/json' }, credentials: 'same-origin' })
        const data = await res.json()
        this.options = data.options || []
        this.questions = data.questions || []
      } catch (err) {
        this.error = 'Failed to load options'
      } finally {
        this.loading = false
      }
    },
    async saveOption() {
      const payload = {
        question_id: this.form.question_id,
        label: this.form.label,
        code: this.form.code,
        active: this.form.active,
        sort_order: this.form.sort_order || 0,
        weight: this.form.weight,
        value_json: this.safeJson(this.form.value_json_text)
      }
      const url = this.form.id ? `/api/admin/experience-preference-options/${this.form.id}` : '/api/admin/experience-preference-options'
      const method = this.form.id ? 'PUT' : 'POST'
      await fetch(url, {
        method,
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        credentials: 'same-origin',
        body: JSON.stringify(payload)
      })
      this.resetForm()
      this.fetchOptions()
    },
    edit(o) {
      this.form = {
        id: o.id,
        question_id: o.question_id,
        label: o.label,
        code: o.code,
        sort_order: o.sort_order,
        weight: o.weight,
        active: o.active,
        value_json_text: JSON.stringify(o.value_json || {}, null, 2)
      }
    },
    resetForm() {
      this.form = { id: null, question_id: '', label: '', code: '', sort_order: 0, weight: '', active: true, value_json_text: '' }
    },
    async updateInline(o) {
      await fetch(`/api/admin/experience-preference-options/${o.id}`, {
        method: 'PUT',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        credentials: 'same-origin',
        body: JSON.stringify({
          question_id: o.question_id,
          label: o.label,
          code: o.code,
          active: o.active,
          sort_order: o.sort_order,
          weight: o.weight,
          value_json: o.value_json || {}
        })
      })
    },
    async remove(o) {
      if (!window.confirm('Delete this option?')) return
      await fetch(`/api/admin/experience-preference-options/${o.id}`, { method: 'DELETE', headers: { Accept: 'application/json' }, credentials: 'same-origin' })
      this.fetchOptions()
    },
    safeJson(text) {
      if (!text) return {}
      try { return JSON.parse(text) } catch (_) { return {} }
    }
  }
}
</script>
