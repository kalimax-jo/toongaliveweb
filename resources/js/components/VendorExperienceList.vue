<template>
  <VendorLayout pageTitle="Experiences" pageDescription="Manage your experience listings">
    <div class="space-y-6">
      <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div class="flex-1 min-w-0">
          <div class="relative">
            <input
              v-model="filters.q"
              @input="applyFilter"
              type="text"
              placeholder="Search by title or location"
              class="w-full rounded-lg border border-gray-200 bg-white pl-4 pr-4 py-2.5 text-sm text-gray-700 focus:border-admin-forest focus:ring-2 focus:ring-admin-forest/30"
            />
          </div>
        </div>
        <div class="flex items-center gap-2 flex-wrap">
          <a href="/vendor/experiences/create" class="inline-flex items-center gap-2 rounded-lg bg-admin-forest px-4 py-2 text-xs font-semibold text-white hover:bg-admin-green">
            Create Experience
          </a>
        </div>
      </div>

      <div v-if="loading" class="text-sm text-gray-500">Loading experiences...</div>
      <div v-else-if="error" class="text-sm text-red-600">{{ error }}</div>

      <div v-else class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
          <table class="min-w-full text-xs">
            <thead class="text-gray-500 border-b bg-gray-50">
              <tr class="text-left">
                <th class="py-3 px-4">Image</th>
                <th class="py-3 px-4">Title</th>
                <th class="py-3 px-4">Type</th>
                <th class="py-3 px-4">Location</th>
                <th class="py-3 px-4">Status</th>
                <th class="py-3 px-4 text-right">Base Price</th>
                <th class="py-3 px-4 text-right">Actions</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="exp in filtered" :key="exp.id" class="border-b last:border-b-0">
                <td class="py-3 px-4">
                  <div class="h-12 w-12 rounded-lg bg-gray-100 overflow-hidden">
                    <img v-if="exp.cover_media_url" :src="exp.cover_media_url" alt="" class="h-12 w-12 object-cover" />
                  </div>
                </td>
                <td class="py-3 px-4">
                  <div class="font-semibold text-gray-800">{{ exp.title }}</div>
                </td>
                <td class="py-3 px-4 text-gray-600">{{ exp.type_name || '—' }}</td>
                <td class="py-3 px-4 text-gray-600">{{ exp.location_name || '—' }}</td>
                <td class="py-3 px-4">
                  <span class="inline-flex rounded-full px-2 py-0.5 text-[10px] font-semibold" :class="statusClass(exp.status)">
                    {{ exp.status }}
                  </span>
                </td>
                <td class="py-3 px-4 text-right">{{ formatCurrency(exp.base_price, exp.currency) }}</td>
                <td class="py-3 px-4 text-right">
                  <a :href="`/vendor/experiences/${exp.id}/edit`" class="text-xs text-admin-forest font-semibold hover:underline">Edit</a>
                </td>
              </tr>
              <tr v-if="!filtered.length">
                <td colspan="7" class="py-6 px-4 text-center text-gray-500">No experiences yet.</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </VendorLayout>
</template>

<script>
import VendorLayout from './VendorLayout.vue'

export default {
  name: 'VendorExperienceList',
  components: { VendorLayout },
  data() {
    return {
      experiences: [],
      filtered: [],
      loading: false,
      error: '',
      filters: { q: '' },
    }
  },
  mounted() {
    this.fetchExperiences()
  },
  methods: {
    statusClass(status) {
      switch (status) {
        case 'published':
          return 'bg-emerald-100 text-emerald-700'
        case 'pending_approval':
          return 'bg-amber-100 text-amber-700'
        case 'paused':
          return 'bg-gray-100 text-gray-600'
        case 'rejected':
          return 'bg-red-100 text-red-700'
        default:
          return 'bg-gray-100 text-gray-600'
      }
    },
    formatCurrency(amount, currency) {
      if (amount === null || amount === undefined) return '—'
      return `${currency || 'RWF'} ${Number(amount).toLocaleString()}`
    },
    applyFilter() {
      const q = this.filters.q.trim().toLowerCase()
      if (!q) {
        this.filtered = [...this.experiences]
        return
      }
      this.filtered = this.experiences.filter((exp) => {
        return [exp.title, exp.location_name, exp.type_name]
          .filter(Boolean)
          .some((val) => String(val).toLowerCase().includes(q))
      })
    },
    async fetchExperiences() {
      this.loading = true
      this.error = ''
      try {
        const res = await fetch('/api/vendor/experiences', { headers: { Accept: 'application/json' }, credentials: 'same-origin' })
        if (!res.ok) throw new Error('Failed to load experiences')
        const data = await res.json()
        this.experiences = data.experiences || []
        this.applyFilter()
      } catch (e) {
        this.error = e?.message || 'Failed to load experiences'
      } finally {
        this.loading = false
      }
    },
  },
}
</script>
