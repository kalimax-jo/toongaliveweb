<template>
  <SalesLayout pageTitle="Products" pageDescription="Read-only list of marketplace products">
    <div class="admin-card">
      <div class="admin-card-header flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div class="flex flex-col sm:flex-row gap-3 flex-1">
          <input
            v-model="filters.search"
            @keyup.enter="refresh"
            type="search"
            placeholder="Search by name or SKU"
            class="w-full sm:max-w-xs border border-gray-300 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
          />
          <select
            v-model="filters.vendor_id"
            @change="refresh"
            class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
          >
            <option value="">All vendors</option>
            <option v-for="vendor in vendors" :key="vendor.id" :value="vendor.id">
              {{ vendor.business_name }}
            </option>
          </select>
          <select
            v-model="filters.category"
            @change="refresh"
            class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
          >
            <option value="">All categories</option>
            <option v-for="category in categories" :key="category.id" :value="category.id">
              {{ category.name }}
            </option>
          </select>
        </div>
        <div class="flex items-center gap-3">
          <label class="text-sm text-gray-600">Per page</label>
          <select
            v-model.number="pagination.perPage"
            @change="refresh(1)"
            class="border border-gray-300 rounded-lg px-3 py-2 text-sm"
          >
            <option :value="10">10</option>
            <option :value="20">20</option>
            <option :value="50">50</option>
          </select>
        </div>
      </div>

      <div v-if="loading" class="p-10 text-center text-gray-500">Loading products…</div>

      <div v-else class="admin-table-wrap">
        <table class="admin-table">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-4 py-3 text-left font-semibold text-gray-500 uppercase text-xs">Product</th>
              <th class="px-4 py-3 text-left font-semibold text-gray-500 uppercase text-xs">Vendor</th>
              <th class="px-4 py-3 text-left font-semibold text-gray-500 uppercase text-xs">Category</th>
              <th class="px-4 py-3 text-left font-semibold text-gray-500 uppercase text-xs">Price</th>
              <th class="px-4 py-3 text-left font-semibold text-gray-500 uppercase text-xs">Status</th>
              <th class="px-4 py-3 text-left font-semibold text-gray-500 uppercase text-xs">Created</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200">
            <tr v-for="product in products" :key="product.id">
              <td class="px-4 py-3 font-semibold text-gray-900">
                <div>{{ product.name }}</div>
                <div v-if="product.sku" class="text-xs text-gray-500">SKU: {{ product.sku }}</div>
              </td>
              <td class="px-4 py-3 text-gray-600">{{ product.vendor?.business_name || '—' }}</td>
              <td class="px-4 py-3 text-gray-600">{{ product.category?.name || '—' }}</td>
              <td class="px-4 py-3 font-semibold text-gray-900">{{ formatCurrency(product.price) }}</td>
              <td class="px-4 py-3">
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium"
                  :class="statusClass(product)"
                >
                  {{ statusLabel(product) }}
                </span>
              </td>
              <td class="px-4 py-3 text-gray-600">{{ formatDate(product.created_at) }}</td>
            </tr>
            <tr v-if="!products.length">
              <td colspan="6" class="px-4 py-10 text-center text-gray-500">No products found.</td>
            </tr>
          </tbody>
        </table>
      </div>

      <div class="admin-card-footer flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
        <div class="text-sm text-gray-500">
          Page {{ pagination.page }} of {{ pagination.lastPage }} &middot; {{ pagination.total }} products
        </div>
        <div class="flex gap-2">
          <button
            @click="changePage(pagination.page - 1)"
            :disabled="pagination.page === 1"
            class="px-3 py-1.5 rounded border text-sm"
            :class="pagination.page === 1 ? 'bg-gray-100 text-gray-400 cursor-not-allowed' : 'border-gray-300 text-gray-700 hover:bg-gray-50'"
          >
            Previous
          </button>
          <button
            @click="changePage(pagination.page + 1)"
            :disabled="pagination.page === pagination.lastPage"
            class="px-3 py-1.5 rounded border text-sm"
            :class="pagination.page === pagination.lastPage ? 'bg-gray-100 text-gray-400 cursor-not-allowed' : 'border-gray-300 text-gray-700 hover:bg-gray-50'"
          >
            Next
          </button>
        </div>
      </div>

      <div class="px-5 pb-5 border-b border-gray-100 space-y-3">
        <div class="flex items-center justify-between gap-3">
          <div>
            <h3 class="text-sm font-semibold text-gray-700">Add product review</h3>
            <p class="text-xs text-gray-500">Sales reps can submit a review, which updates the storefront stars immediately.</p>
          </div>
          <div v-if="reviewMessage" class="text-xs text-green-600">{{ reviewMessage }}</div>
          <div v-if="reviewError" class="text-xs text-red-600">{{ reviewError }}</div>
        </div>
        <form class="grid gap-3 md:grid-cols-3" @submit.prevent="submitReview">
          <div class="grid gap-1">
            <label class="text-xs font-semibold text-gray-500">Product</label>
            <select
              v-model="reviewForm.product_id"
              required
              class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
            >
              <option value="">Select product</option>
              <option
                v-for="product in reviewProductOptions"
                :key="product.id"
                :value="product.id"
              >
                {{ product.name }} ({{ formatCurrency(product.price) }})
              </option>
            </select>
          </div>
          <div class="grid gap-1">
            <label class="text-xs font-semibold text-gray-500">Rating</label>
            <div class="flex gap-1">
              <button
                v-for="value in [1,2,3,4,5]"
                :key="value"
                type="button"
                @click="setReviewRating(value)"
                :class="[ratingButtonClass(value), 'rounded-full w-8 h-8 flex items-center justify-center text-sm transition']"
              >
                <span class="leading-none text-sm">&#9733;</span>
              </button>
            </div>
          </div>
          <div class="grid gap-1">
            <label class="text-xs font-semibold text-gray-500">Title (optional)</label>
            <input
              v-model="reviewForm.title"
              type="text"
              maxlength="255"
              placeholder="Short headline"
              class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
            />
          </div>
          <div class="md:col-span-3 grid gap-1">
            <label class="text-xs font-semibold text-gray-500">Comment</label>
            <textarea
              v-model="reviewForm.comment"
              rows="3"
              maxlength="2048"
              placeholder="Add additional context..."
              class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
            ></textarea>
          </div>
          <div class="md:col-span-3 flex justify-end">
            <button
              type="submit"
              class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-semibold shadow-sm hover:bg-indigo-500 disabled:opacity-60 disabled:cursor-not-allowed"
              :disabled="reviewSubmitting"
            >
              {{ reviewSubmitting ? 'Saving...' : 'Save review' }}
            </button>
          </div>
        </form>
      </div>
    </div>
  </SalesLayout>
</template>

<script>
import axios from 'axios'
import SalesLayout from './SalesLayout.vue'

export default {
  name: 'SalesProductsList',
  components: { SalesLayout },
  data() {
    return {
      products: [],
      vendors: [],
      categories: [],
      loading: false,
      filters: {
        search: '',
        vendor_id: '',
        category: '',
      },
      pagination: {
        page: 1,
        perPage: 20,
        lastPage: 1,
        total: 0,
      },
      reviewForm: {
        product_id: '',
        rating: 5,
        title: '',
        comment: '',
      },
      reviewSubmitting: false,
      reviewMessage: null,
      reviewError: null,
    }
  },
  computed: {
    reviewProductOptions() {
      return this.products || []
    },
  },
  mounted() {
    this.loadLookups()
    this.fetchProducts()
  },
  methods: {
    async loadLookups() {
      try {
        const [vendorsRes, categoriesRes] = await Promise.all([
          axios.get('/api/sales/vendors-simple', { params: { limit: 100 }, withCredentials: true }),
          axios.get('/api/sales/categories', { withCredentials: true }),
        ])
        this.vendors = vendorsRes.data?.vendors || []
        this.categories = categoriesRes.data?.categories || []
      } catch (error) {
        console.error('Failed to load lookups', error)
      }
    },
    async fetchProducts() {
      this.loading = true
      try {
        const { data } = await axios.get('/api/sales/products', {
          params: {
            page: this.pagination.page,
            per_page: this.pagination.perPage,
            search: this.filters.search || undefined,
            vendor_id: this.filters.vendor_id || undefined,
            category_id: this.filters.category || undefined,
          },
          withCredentials: true,
        })
        this.products = data.products?.data || data.data || []
        const meta = data.products || data
        this.pagination.lastPage = meta.last_page || 1
        this.pagination.total = meta.total || this.products.length
        if (!this.reviewForm.product_id && this.products.length) {
          this.reviewForm.product_id = this.products[0].id
        }
      } catch (error) {
        console.error('Failed to load products', error)
        this.products = []
      } finally {
        this.loading = false
      }
    },
    refresh(page = this.pagination.page) {
      this.pagination.page = page
      this.fetchProducts()
    },
    changePage(page) {
      if (page < 1 || page > this.pagination.lastPage) return
      this.pagination.page = page
      this.fetchProducts()
    },
    formatCurrency(value) {
      return 'RWF ' + Number(value || 0).toLocaleString()
    },
    formatDate(value) {
      if (!value) return '—'
      const d = new Date(value)
      return isNaN(d.getTime()) ? '—' : d.toLocaleDateString()
    },
    statusLabel(product) {
      const approval = (product.approval_status || product.status || '').toLowerCase()
      if (approval === 'approved' || approval === 'active') return 'Approved'
      if (approval === 'pending') return 'Pending'
      if (approval === 'rejected' || approval === 'inactive') return 'Rejected'
      return approval ? approval.charAt(0).toUpperCase() + approval.slice(1) : 'Unknown'
    },
    statusClass(product) {
      const approval = (product.approval_status || product.status || '').toLowerCase()
      return {
        'bg-green-100 text-green-800': approval === 'approved' || approval === 'active',
        'bg-yellow-100 text-yellow-800': approval === 'pending',
        'bg-red-100 text-red-800': approval === 'rejected' || approval === 'inactive',
        'bg-gray-100 text-gray-800': !approval,
      }
    },
    setReviewRating(value) {
      this.reviewForm.rating = value
    },
    ratingButtonClass(value) {
      return {
        'bg-indigo-600 text-white': this.reviewForm.rating >= value,
        'bg-gray-100 text-gray-500': this.reviewForm.rating < value,
      }
    },
    async submitReview() {
      if (!this.reviewForm.product_id) {
        this.reviewError = 'Please select a product.'
        return
      }

      this.reviewSubmitting = true
      this.reviewMessage = null
      this.reviewError = null

      try {
        const { data } = await axios.post('/api/sales/product-reviews', this.reviewForm, {
          withCredentials: true,
        })
        this.reviewMessage = data.message || 'Review saved.'
        if (data.product) {
          const product = this.products.find((p) => p.id === this.reviewForm.product_id)
          if (product) {
            product.rating = data.product.rating
            product.reviews_count = data.product.reviews_count
          }
        }
        this.resetReviewForm()
      } catch (error) {
        console.error('Failed to save review', error)
        this.reviewError =
          error.response?.data?.message || 'Failed to save review. Please try again.'
      } finally {
        this.reviewSubmitting = false
      }
    },
    resetReviewForm() {
      this.reviewForm.rating = 5
      this.reviewForm.title = ''
      this.reviewForm.comment = ''
    },
  },
}
</script>
