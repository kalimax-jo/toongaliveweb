<template>
  <VendorLayout pageTitle="Reviews & Ratings" pageDescription="Monitor shopper feedback across your listings">
    <div class="space-y-4">
      <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-3">
        <article v-for="card in summaryCards" :key="card.label" class="admin-card p-4">
          <p class="text-[11px] uppercase tracking-[0.35em] text-gray-500">{{ card.label }}</p>
          <p class="mt-2 text-2xl font-semibold text-gray-900">{{ card.value }}</p>
          <p class="text-xs text-gray-500">{{ card.helper }}</p>
        </article>
      </section>

      <section class="admin-card">
        <header class="admin-card-header flex flex-wrap items-center justify-between gap-3">
          <div>
            <p class="text-[11px] uppercase tracking-[0.35em] text-gray-500">Product reviews</p>
            <h3 class="text-sm font-semibold text-gray-900">What shoppers are saying</h3>
          </div>
          <div class="flex items-center gap-2">
            <input
              v-model="search"
              type="search"
              placeholder="Search product or SKU"
              class="w-56 max-w-full rounded-md border border-gray-200 bg-white px-3 py-2 text-xs text-gray-900 placeholder-gray-400"
            />
            <button class="text-xs font-semibold text-green-700 hover:text-green-800" @click="fetchReviews">Refresh</button>
          </div>
        </header>
        <div v-if="loading" class="p-10 text-center text-gray-500">Loading reviews…</div>
        <div v-else class="admin-table-wrap">
          <table class="admin-table">
            <thead>
              <tr>
                <th class="text-left">Product</th>
                <th class="text-left">SKU</th>
                <th class="text-left">Rating</th>
                <th class="text-left">Reviews</th>
                <th class="text-left">Last updated</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="product in filteredProducts" :key="product.id">
                <td>
                  <p class="font-semibold text-gray-900">{{ product.name }}</p>
                  <p class="text-xs text-gray-500">Price {{ formatCurrency(product.price) }}</p>
                </td>
                <td class="text-gray-500">{{ product.sku || '—' }}</td>
                <td>
                  <span class="inline-flex items-center gap-1 rounded-full border border-gray-200 bg-gray-50 px-2.5 py-1 text-[11px] font-semibold text-gray-700">
                    <svg class="h-4 w-4 text-yellow-600" fill="currentColor" viewBox="0 0 20 20">
                      <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.802 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.802-2.034a1 1 0 00-1.176 0l-2.802 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.719c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                    </svg>
                    <span>{{ parseFloat(product.rating || 0).toFixed(1) }}</span>
                  </span>
                </td>
                <td class="font-semibold text-gray-900">{{ product.reviews_count }}</td>
                <td class="text-gray-500">{{ formatDate(product.updated_at) }}</td>
              </tr>
              <tr v-if="!filteredProducts.length">
                <td colspan="5" class="py-10 text-center text-gray-500">No reviews to display.</td>
              </tr>
            </tbody>
          </table>
        </div>
      </section>
    </div>
  </VendorLayout>
</template>

<script>
import axios from 'axios'
import VendorLayout from './VendorLayout.vue'

export default {
  name: 'VendorReviews',
  components: { VendorLayout },
  data() {
    return {
      loading: true,
      summary: {
        total_reviews: 0,
        average_rating: 0,
        products_with_reviews: 0,
      },
      products: [],
      search: '',
    }
  },
  computed: {
    summaryCards() {
      return [
        { label: 'Total reviews', value: this.summary.total_reviews, helper: 'Across all products' },
        { label: 'Average rating', value: this.summary.average_rating.toFixed(1), helper: 'Weighted across catalogue' },
        { label: 'Products reviewed', value: this.summary.products_with_reviews, helper: 'Products with at least one review' },
        { label: 'Catalogue size', value: this.products.length, helper: 'Total products monitored' },
      ]
    },
    filteredProducts() {
      if (!this.search.trim()) return this.products
      const q = this.search.trim().toLowerCase()
      return this.products.filter((p) => (p.name || '').toLowerCase().includes(q) || (p.sku || '').toLowerCase().includes(q))
    },
  },
  mounted() {
    this.fetchReviews()
  },
  methods: {
    async fetchReviews() {
      this.loading = true
      try {
        const { data } = await axios.get('/api/vendor/reviews', { withCredentials: true })
        this.summary = data.summary || this.summary
        this.products = Array.isArray(data.products) ? data.products : []
      } catch (error) {
        console.error('Failed to load reviews', error)
        this.products = []
      } finally {
        this.loading = false
      }
    },
    formatCurrency(value) {
      return 'RWF ' + Number(value || 0).toLocaleString(undefined, { maximumFractionDigits: 0 })
    },
    formatDate(date) {
      if (!date) return '—'
      const parsed = new Date(date)
      return Number.isNaN(parsed.getTime()) ? '—' : parsed.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })
    },
  },
}
</script>
