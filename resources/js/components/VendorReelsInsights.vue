<template>
  <VendorLayout pageTitle="Reels Engagement" pageDescription="Understand how shoppers interact with your reels">
    <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-6">
      <div class="bg-white border border-gray-200 rounded-xl p-4 text-center">
        <p class="text-xs text-gray-500 uppercase tracking-wide">Reels</p>
        <p class="text-2xl font-semibold text-gray-900 mt-1">{{ summary.total_reels }}</p>
      </div>
      <div class="bg-white border border-gray-200 rounded-xl p-4 text-center">
        <p class="text-xs text-gray-500 uppercase tracking-wide">Views</p>
        <p class="text-2xl font-semibold text-gray-900 mt-1">{{ formatNumber(summary.views) }}</p>
      </div>
      <div class="bg-white border border-gray-200 rounded-xl p-4 text-center">
        <p class="text-xs text-gray-500 uppercase tracking-wide">Likes</p>
        <p class="text-2xl font-semibold text-gray-900 mt-1">{{ formatNumber(summary.likes) }}</p>
      </div>
      <div class="bg-white border border-gray-200 rounded-xl p-4 text-center">
        <p class="text-xs text-gray-500 uppercase tracking-wide">Comments</p>
        <p class="text-2xl font-semibold text-gray-900 mt-1">{{ formatNumber(summary.comments) }}</p>
      </div>
      <div class="bg-white border border-gray-200 rounded-xl p-4 text-center">
        <p class="text-xs text-gray-500 uppercase tracking-wide">Followers</p>
        <p class="text-2xl font-semibold text-gray-900 mt-1">{{ formatNumber(summary.followers) }}</p>
      </div>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 shadow-sm">
      <div class="p-5 border-b border-gray-100 flex flex-col lg:flex-row gap-4 lg:items-center lg:justify-between">
        <input
          v-model="filters.search"
          @keyup.enter="applyFilters"
          type="search"
          placeholder="Search title or product"
          class="w-full lg:max-w-sm px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
        />
        <div class="flex gap-2">
          <button @click="applyFilters" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">Search</button>
          <button @click="resetFilters" class="px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50">Reset</button>
        </div>
      </div>

      <div v-if="loading" class="p-10 text-center text-gray-500">Loading reel insights…</div>

      <div v-else class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500">Title</th>
              <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500">Product</th>
              <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500">Views</th>
              <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500">Likes</th>
              <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500">Comments</th>
              <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500">Saves</th>
              <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500">Engagement</th>
              <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500">Orders</th>
              <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500">Revenue</th>
              <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500">Created</th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-gray-200 text-sm">
            <tr v-for="reel in reels" :key="reel.id" class="hover:bg-gray-50">
              <td class="px-4 py-3">
                <p class="font-medium text-gray-900">{{ reel.title || 'Untitled reel' }}</p>
              </td>
              <td class="px-4 py-3 text-gray-600">{{ reel.product_name || '—' }}</td>
              <td class="px-4 py-3 font-semibold text-gray-900">{{ formatNumber(reel.total_views) }}</td>
              <td class="px-4 py-3 text-gray-600">{{ formatNumber(reel.total_likes) }}</td>
              <td class="px-4 py-3 text-gray-600">{{ formatNumber(reel.total_comments) }}</td>
              <td class="px-4 py-3 text-gray-600">{{ formatNumber(reel.total_saves) }}</td>
              <td class="px-4 py-3 text-gray-600">{{ (reel.engagement_rate * 100).toFixed(1) }}%</td>
              <td class="px-4 py-3 text-gray-900 font-medium">{{ reel.conversions.orders }}</td>
              <td class="px-4 py-3 text-gray-900 font-medium">{{ formatCurrency(reel.conversions.revenue) }}</td>
              <td class="px-4 py-3 text-gray-600">{{ formatDate(reel.created_at) }}</td>
            </tr>
            <tr v-if="reels.length === 0">
              <td colspan="10" class="px-4 py-10 text-center text-gray-500">No reels match your search.</td>
            </tr>
          </tbody>
        </table>
      </div>

      <div class="p-4 border-t border-gray-100 flex flex-col sm:flex-row gap-2 sm:items-center sm:justify-between">
        <div class="text-sm text-gray-500">Page {{ pagination.page }} of {{ pagination.lastPage }}</div>
        <div class="flex items-center gap-2">
          <button @click="changePage(pagination.page - 1)" :disabled="pagination.page === 1" class="px-3 py-1.5 rounded border text-sm"
            :class="pagination.page === 1 ? 'bg-gray-100 text-gray-400 cursor-not-allowed' : 'border-gray-300 text-gray-700 hover:bg-gray-50'">
            Previous
          </button>
          <button @click="changePage(pagination.page + 1)" :disabled="pagination.page === pagination.lastPage" class="px-3 py-1.5 rounded border text-sm"
            :class="pagination.page === pagination.lastPage ? 'bg-gray-100 text-gray-400 cursor-not-allowed' : 'border-gray-300 text-gray-700 hover:bg-gray-50'">
            Next
          </button>
        </div>
      </div>
    </div>
  </VendorLayout>
</template>

<script>
import axios from 'axios'
import VendorLayout from './VendorLayout.vue'

export default {
  name: 'VendorReelsInsights',
  components: { VendorLayout },
  data() {
    return {
      summary: { total_reels: 0, views: 0, likes: 0, comments: 0, saves: 0, followers: 0 },
      reels: [],
      filters: { search: '' },
      pagination: { page: 1, perPage: 10, lastPage: 1 },
      loading: false,
    }
  },
  mounted() {
    this.fetchReels()
  },
  methods: {
    async fetchReels() {
      this.loading = true
      try {
        const { data } = await axios.get('/api/vendor/reels/insights', {
          params: {
            page: this.pagination.page,
            per_page: this.pagination.perPage,
            search: this.filters.search,
          },
          withCredentials: true,
        })
        this.summary = data.summary || this.summary
        if (data.reels?.data) {
          this.reels = data.reels.data
          this.pagination.lastPage = data.reels.last_page || 1
        } else {
          this.reels = []
          this.pagination.lastPage = 1
        }
      } catch (error) {
        console.error('Failed to load reel insights', error)
        this.reels = []
      } finally {
        this.loading = false
      }
    },
    applyFilters() {
      this.pagination.page = 1
      this.fetchReels()
    },
    resetFilters() {
      this.filters.search = ''
      this.applyFilters()
    },
    changePage(page) {
      if (page < 1 || page > this.pagination.lastPage) return
      this.pagination.page = page
      this.fetchReels()
    },
    formatNumber(value) {
      return Number(value || 0).toLocaleString()
    },
    formatCurrency(value) {
      return 'RWF ' + Number(value || 0).toLocaleString()
    },
    formatDate(date) {
      if (!date) return '—'
      const d = new Date(date)
      return isNaN(d.getTime()) ? '—' : d.toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' })
    },
  },
}
</script>
