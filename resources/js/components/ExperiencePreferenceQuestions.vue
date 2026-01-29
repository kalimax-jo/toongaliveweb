<template>
  <AdminLayout pageTitle="Preference Questions" pageDescription="Manage onboarding questions" activePage="Preference Questions">
    <div class="space-y-6">
      <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4">
        <div class="grid grid-cols-1 md:grid-cols-6 gap-3">
          <input v-model="form.title" type="text" placeholder="Question title" class="rounded border border-gray-200 px-3 py-2 text-xs" />
          <input v-model="form.code" type="text" placeholder="Code" class="rounded border border-gray-200 px-3 py-2 text-xs" />
          <select v-model="form.question_type" class="rounded border border-gray-200 px-3 py-2 text-xs">
            <option value="single_choice">Single choice</option>
            <option value="multi_choice">Multi choice</option>
            <option value="range">Range</option>
            <option value="boolean">Boolean</option>
            <option value="text">Text</option>
          </select>
          <input v-model.number="form.sort_order" type="number" placeholder="Sort" class="rounded border border-gray-200 px-3 py-2 text-xs" />
          <label class="flex items-center gap-2 text-xs text-gray-600">
            <input type="checkbox" v-model="form.is_required" />
            Required
          </label>
          <button class="rounded bg-admin-forest text-white text-xs px-3 py-2" @click="saveQuestion">{{ form.id ? 'Update' : 'Add' }}</button>
        </div>
        <textarea v-model="form.description" placeholder="Description (optional)" class="mt-3 w-full rounded border border-gray-200 px-3 py-2 text-xs"></textarea>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-3 mt-3">
          <input v-model.number="form.min_value" type="number" placeholder="Min (range)" class="rounded border border-gray-200 px-3 py-2 text-xs" />
          <input v-model.number="form.max_value" type="number" placeholder="Max (range)" class="rounded border border-gray-200 px-3 py-2 text-xs" />
          <input v-model.number="form.step_value" type="number" placeholder="Step (range)" class="rounded border border-gray-200 px-3 py-2 text-xs" />
          <input v-model="form.ui_hint" type="text" placeholder="UI hint (chips/slider)" class="rounded border border-gray-200 px-3 py-2 text-xs" />
        </div>
        <div class="mt-2">
          <label class="text-xs text-gray-600">
            <input type="checkbox" v-model="form.active" /> Active
          </label>
        </div>
      </div>

      <div v-if="loading" class="text-sm text-gray-500">Loading questions...</div>
      <div v-else-if="error" class="text-sm text-red-600">{{ error }}</div>

      <div v-else class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <table class="min-w-full text-xs">
          <thead class="text-gray-500 border-b bg-gray-50">
            <tr class="text-left">
              <th class="py-3 px-4">Title</th>
              <th class="py-3 px-4">Code</th>
              <th class="py-3 px-4">Type</th>
              <th class="py-3 px-4">Sort</th>
              <th class="py-3 px-4">Active</th>
              <th class="py-3 px-4 text-right">Actions</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="q in questions" :key="q.id" class="border-b last:border-b-0">
              <td class="py-3 px-4">{{ q.title }}</td>
              <td class="py-3 px-4">{{ q.code }}</td>
              <td class="py-3 px-4">{{ q.question_type }}</td>
              <td class="py-3 px-4">
                <input v-model.number="q.sort_order" type="number" class="w-16 border border-gray-200 rounded px-2 py-1 text-xs" @change="updateInline(q)" />
              </td>
              <td class="py-3 px-4">
                <input type="checkbox" v-model="q.active" @change="updateInline(q)" />
              </td>
              <td class="py-3 px-4 text-right">
                <button class="text-admin-forest hover:underline mr-2" @click="edit(q)">Edit</button>
                <button class="text-red-600 hover:underline" @click="remove(q)">Delete</button>
              </td>
            </tr>
            <tr v-if="!questions.length">
              <td colspan="6" class="py-6 text-center text-gray-400">No questions found.</td>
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
  name: 'ExperiencePreferenceQuestions',
  components: { AdminLayout },
  data() {
    return {
      loading: true,
      error: null,
      questions: [],
      form: {
        id: null,
        code: '',
        title: '',
        description: '',
        question_type: 'single_choice',
        is_required: false,
        active: true,
        sort_order: 0,
        min_value: '',
        max_value: '',
        step_value: '',
        ui_hint: ''
      }
    }
  },
  mounted() {
    this.fetchQuestions()
  },
  methods: {
    async fetchQuestions() {
      this.loading = true
      this.error = null
      try {
        const res = await fetch('/api/admin/experience-preference-questions', { headers: { Accept: 'application/json' }, credentials: 'same-origin' })
        const data = await res.json()
        this.questions = data.questions || []
      } catch (err) {
        this.error = 'Failed to load questions'
      } finally {
        this.loading = false
      }
    },
    async saveQuestion() {
      const payload = { ...this.form }
      const url = this.form.id ? `/api/admin/experience-preference-questions/${this.form.id}` : '/api/admin/experience-preference-questions'
      const method = this.form.id ? 'PUT' : 'POST'
      await fetch(url, {
        method,
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        credentials: 'same-origin',
        body: JSON.stringify(payload)
      })
      this.resetForm()
      this.fetchQuestions()
    },
    edit(q) {
      this.form = { ...q }
    },
    resetForm() {
      this.form = { id: null, code: '', title: '', description: '', question_type: 'single_choice', is_required: false, active: true, sort_order: 0, min_value: '', max_value: '', step_value: '', ui_hint: '' }
    },
    async updateInline(q) {
      await fetch(`/api/admin/experience-preference-questions/${q.id}`, {
        method: 'PUT',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        credentials: 'same-origin',
        body: JSON.stringify(q)
      })
    },
    async remove(q) {
      if (!window.confirm('Delete this question?')) return
      await fetch(`/api/admin/experience-preference-questions/${q.id}`, { method: 'DELETE', headers: { Accept: 'application/json' }, credentials: 'same-origin' })
      this.fetchQuestions()
    }
  }
}
</script>
