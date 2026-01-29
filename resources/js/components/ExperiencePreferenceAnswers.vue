<template>
  <AdminLayout pageTitle="Preference Answers" pageDescription="Review user answers and completion status" activePage="Preference Answers">
    <div class="space-y-6">
      <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white border border-gray-200 rounded-xl p-4 shadow-sm">
          <div class="text-xs text-gray-500">Total users</div>
          <div class="mt-2 text-2xl font-semibold">{{ completion.total_users }}</div>
        </div>
        <div class="bg-white border border-gray-200 rounded-xl p-4 shadow-sm">
          <div class="text-xs text-gray-500">Completed profiles</div>
          <div class="mt-2 text-2xl font-semibold">{{ completion.completed }}</div>
        </div>
        <div class="bg-white border border-gray-200 rounded-xl p-4 shadow-sm">
          <div class="text-xs text-gray-500">Completion rate</div>
          <div class="mt-2 text-2xl font-semibold">{{ completion.completion_rate }}%</div>
        </div>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
        <select v-model="filters.question_id" @change="fetchAnswers" class="rounded border border-gray-200 px-3 py-2 text-sm">
          <option value="">All Questions</option>
          <option v-for="q in questions" :key="q.id" :value="q.id">{{ q.title }}</option>
        </select>
        <input v-model="filters.user_id" @change="fetchAnswers" type="number" placeholder="User ID" class="rounded border border-gray-200 px-3 py-2 text-sm" />
      </div>

      <div v-if="loading" class="text-sm text-gray-500">Loading answers...</div>
      <div v-else-if="error" class="text-sm text-red-600">{{ error }}</div>

      <div v-else class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <table class="min-w-full text-xs">
          <thead class="text-gray-500 border-b bg-gray-50">
            <tr class="text-left">
              <th class="py-3 px-4">User</th>
              <th class="py-3 px-4">Question</th>
              <th class="py-3 px-4">Answer</th>
              <th class="py-3 px-4">Submitted</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="a in answers" :key="a.id" class="border-b last:border-b-0">
              <td class="py-3 px-4">
                <div class="font-semibold">{{ a.user_name || 'Unknown' }}</div>
                <div class="text-[11px] text-gray-400">{{ a.user_email }}</div>
              </td>
              <td class="py-3 px-4">{{ a.question_title }}</td>
              <td class="py-3 px-4">{{ a.option_label || a.free_text || a.numeric_value }}</td>
              <td class="py-3 px-4">{{ formatDateTime(a.created_at) }}</td>
            </tr>
            <tr v-if="!answers.length">
              <td colspan="4" class="py-6 text-center text-gray-400">No answers found.</td>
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
  name: 'ExperiencePreferenceAnswers',
  components: { AdminLayout },
  data() {
    return {
      loading: true,
      error: null,
      answers: [],
      questions: [],
      completion: { total_users: 0, completed: 0, completion_rate: 0 },
      filters: { question_id: '', user_id: '' }
    }
  },
  mounted() {
    this.fetchAnswers()
  },
  methods: {
    async fetchAnswers() {
      this.loading = true
      this.error = null
      try {
        const params = new URLSearchParams()
        if (this.filters.question_id) params.append('question_id', this.filters.question_id)
        if (this.filters.user_id) params.append('user_id', this.filters.user_id)
        const res = await fetch(`/api/admin/experience-preference-answers?${params.toString()}`, { headers: { Accept: 'application/json' }, credentials: 'same-origin' })
        const data = await res.json()
        this.answers = data.answers || []
        this.questions = data.questions || []
        this.completion = data.completion || { total_users: 0, completed: 0, completion_rate: 0 }
      } catch (err) {
        this.error = 'Failed to load answers'
      } finally {
        this.loading = false
      }
    },
    formatDateTime(value) {
      if (!value) return ''
      return new Date(value).toLocaleString()
    }
  }
}
</script>
