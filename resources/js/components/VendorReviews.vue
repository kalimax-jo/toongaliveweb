<template>
  <VendorLayout pageTitle="Reviews & Ratings" pageDescription="Monitor shopper feedback across your listings">
    <div class="space-y-8">
      <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <article
          v-for="card in summaryCards"
          :key="card.label"
          class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm"
        >
          <p class="text-xs uppercase tracking-[0.35em] text-amber-600">{{ card.label }}</p>
          <p class="mt-3 text-3xl font-semibold text-gray-900">{{ card.value }}</p>
          <p class="text-xs text-gray-500">{{ card.helper }}</p>
        </article>
      </section>

      <section class="rounded-3xl border border-gray-200 bg-white shadow-sm">
        <header class="px-6 py-5 border-b border-gray-100 flex items-center justify-between">
          <div>
            <p class="text-xs uppercase tracking-[0.35em] text-amber-600">Product reviews</p>
            <h3 class="text-xl font-semibold text-gray-900">What shoppers are saying</h3>
          </div>
          <div class="flex items-center gap-2">
            <input
              v-model="search"
              type="search"
              placeholder="Search product or SKU"
              class="px-4 py-2 rounded-2xl bg-gray-50 border border-gray-200 text-sm text-gray-900 placeholder-gray-400 focus:ring-2 focus:ring-amber-400/60 focus:border-amber-300"
            />
            <button class="text-xs font-semibold text-amber-600 hover:text-amber-700" @click="fetchReviews">Refresh</button>
          </div>
        </header>
        <div v-if="loading" class="p-10 text-center text-gray-500">Loading reviews…</div>
        <div v-else class="overflow-x-auto">
          <table class="min-w-full divide-y divide-gray-100 text-sm text-gray-800">
            <thead class="text-xs uppercase text-gray-400 bg-gray-50">
              <tr>
                <th class="px-6 py-3 text-left">Product</th>
                <th class="px-6 py-3 text-left">SKU</th>
                <th class="px-6 py-3 text-left">Rating</th>
                <th class="px-6 py-3 text-left">Reviews</th>
                <th class="px-6 py-3 text-left">Last updated</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 bg-white">
              <tr
                v-for="product in filteredProducts"
                :key="product.id"
                class="hover:bg-gray-50 transition-colors"
              >
                <td class="px-6 py-4">
                  <p class="font-semibold text-gray-900">{{ product.name }}</p>
                  <p class="text-xs text-gray-500">Price {{ formatCurrency(product.price) }}</p>
                </td>
                <td class="px-6 py-4 text-gray-500">{{ product.sku || '—' }}</td>
                <td class="px-6 py-4">
                  <span class="inline-flex items-center gap-1 rounded-full px-3 py-1 border border-amber-100 bg-amber-50 text-xs text-amber-700">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                      <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.802 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.802-2.034a1 1 0 00-1.176 0l-2.802 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.719c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                    </svg>
                    <span class="font-semibold">{{ parseFloat(product.rating || 0).toFixed(1) }}</span>
                  </span>
                </td>
                <td class="px-6 py-4 text-gray-900 font-semibold">{{ product.reviews_count }}</td>
                <td class="px-6 py-4 text-gray-500">{{ formatDate(product.updated_at) }}</td>
              </tr>
              <tr v-if="!filteredProducts.length">
                <td colspan="5" class="px-6 py-12 text-center text-gray-500">No reviews to display.</td>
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
