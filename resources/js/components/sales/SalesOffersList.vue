<template>
  <SalesLayout pageTitle="Partner Offers" pageDescription="Read-only access to current partner offers">
    <div class="bg-white border border-gray-200 rounded-xl shadow-sm">
      <div class="p-5 border-b border-gray-100 flex flex-col lg:flex-row gap-3 lg:items-center lg:justify-between">
        <div class="flex gap-3">
          <select v-model="filters.status" class="border border-gray-300 rounded-lg px-3 py-2 text-sm" @change="fetchOffers">
            <option value="all">All statuses</option>
            <option value="active">Active</option>
            <option value="pending">Pending</option>
            <option value="inactive">Inactive</option>
          </select>
          <input v-model="filters.search" @keyup.enter="fetchOffers" placeholder="Search title or partner" class="border border-gray-300 rounded-lg px-3 py-2 text-sm">
          <button @click="fetchOffers" class="px-4 py-2 bg-indigo-600 text-white rounded-lg text-sm font-medium">Filter</button>
        </div>
        <div class="text-sm text-gray-500">Page {{ pagination.page }} of {{ pagination.lastPage }}</div>
      </div>
      <div v-if="loading" class="p-10 text-center text-gray-500">Loading offers…</div>
      <div v-else class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-4 py-3 text-left font-medium text-gray-500 uppercase text-xs">Title</th>
              <th class="px-4 py-3 text-left font-medium text-gray-500 uppercase text-xs">Partner</th>
              <th class="px-4 py-3 text-left font-medium text-gray-500 uppercase text-xs">Miles</th>
              <th class="px-4 py-3 text-left font-medium text-gray-500 uppercase text-xs">Value</th>
              <th class="px-4 py-3 text-left font-medium text-gray-500 uppercase text-xs">Status</th>
              <th class="px-4 py-3 text-left font-medium text-gray-500 uppercase text-xs">Created</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200">
            <tr v-for="offer in offers" :key="offer.id">
              <td class="px-4 py-3 font-semibold text-gray-900">{{ offer.title }}</td>
              <td class="px-4 py-3 text-gray-600">{{ offer.partner?.company_name || '—' }}</td>
              <td class="px-4 py-3 text-gray-600">{{ formatNumber(offer.miles_required) }}</td>
              <td class="px-4 py-3 text-gray-900 font-semibold">{{ formatCurrency(offer.value) }}</td>
              <td class="px-4 py-3 text-gray-600 capitalize">{{ offer.status }}</td>
              <td class="px-4 py-3 text-gray-600">{{ formatDate(offer.created_at) }}</td>
            </tr>
            <tr v-if="!offers.length">
              <td colspan="6" class="px-4 py-10 text-center text-gray-500">No offers found.</td>
            </tr>
          </tbody>
        </table>
      </div>
      <div class="p-4 border-t border-gray-100 flex gap-2 justify-end">
        <button @click="changePage(pagination.page - 1)" :disabled="pagination.page === 1" class="px-3 py-1.5 rounded border text-sm"
          :class="pagination.page === 1 ? 'bg-gray-100 text-gray-400 cursor-not-allowed' : 'border-gray-300 text-gray-700'">Prev</button>
        <button @click="changePage(pagination.page + 1)" :disabled="pagination.page === pagination.lastPage" class="px-3 py-1.5 rounded border text-sm"
          :class="pagination.page === pagination.lastPage ? 'bg-gray-100 text-gray-400 cursor-not-allowed' : 'border-gray-300 text-gray-700'">Next</button>
      </div>
    </div>
  </SalesLayout>
</template>

<script>
import axios from 'axios'
import SalesLayout from './SalesLayout.vue'

export default {
  name: 'SalesOffersList',
  components: { SalesLayout },
  data() {
    return {
      offers: [],
      loading: false,
      filters: { status: 'all', search: '' },
      pagination: { page: 1, lastPage: 1 },
    }
  },
  mounted() {
    this.fetchOffers()
  },
  methods: {
    async fetchOffers() {
      this.loading = true
      try {
        const { data } = await axios.get('/api/sales/offers', {
          params: {
            page: this.pagination.page,
            per_page: 20,
            status: this.filters.status,
            search: this.filters.search,
          },
          withCredentials: true,
        })
        this.offers = data.offers?.data || []
        this.pagination.lastPage = data.offers?.last_page || 1
      } catch (error) {
        console.error('Failed to load offers', error)
        this.offers = []
      } finally {
        this.loading = false
      }
    },
    changePage(page) {
      if (page < 1 || page > this.pagination.lastPage) return
      this.pagination.page = page
      this.fetchOffers()
    },
    formatCurrency(value) {
      return 'RWF ' + Number(value || 0).toLocaleString()
    },
    formatNumber(value) {
      return Number(value || 0).toLocaleString()
    },
    formatDate(value) {
      if (!value) return '—'
      const d = new Date(value)
      return isNaN(d.getTime()) ? '—' : d.toLocaleDateString()
    },
  },
}
</script>
