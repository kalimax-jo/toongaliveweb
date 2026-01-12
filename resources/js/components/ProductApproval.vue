<template>
  <AdminLayout 
    pageTitle="Product Approval" 
    pageDescription="Review and approve pending products"
    activePage="Products"
    @page-changed="handlePageChange"
  >
    <!-- Main Content -->
    <div class="product-approval">
      <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4">

        <!-- Filters -->
        <div class="flex flex-wrap gap-3 mb-4">
          <div class="w-full md:w-auto">
            <select v-model="filters.status" class="w-full md:w-48 rounded-xl border border-gray-200 bg-white px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-admin-green">
              <option value="all">All Status</option>
              <option value="pending">Pending</option>
              <option value="approved">Approved</option>
              <option value="rejected">Rejected</option>
            </select>
          </div>
          <div class="w-full md:w-auto">
            <select v-model="filters.category" class="w-full md:w-48 rounded-xl border border-gray-200 bg-white px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-admin-green">
              <option value="">All Categories</option>
              <option v-for="category in categories" :key="category.id" :value="category.id">
                {{ category.name }}
              </option>
            </select>
          </div>
          <div class="flex-1">
            <div class="relative">
              <input
                type="text"
                v-model="filters.search"
                placeholder="Search products..."
                class="w-full md:w-72 rounded-xl border border-gray-200 bg-white px-3 py-2 pl-10 text-sm focus:outline-none focus:ring-2 focus:ring-admin-green"
              >
              <span class="absolute left-3 top-2.5 text-gray-400">
                <i class="fa-solid fa-search"></i>
              </span>
            </div>
          </div>
        </div>

        <!-- Products Table -->
        <div class="overflow-x-auto">
          <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
              <tr>
                <th scope="col" class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Product</th>
                <th scope="col" class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Category</th>
                <th scope="col" class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Vendor</th>
                <th scope="col" class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                <th scope="col" class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Storefront</th>
                <th scope="col" class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider text-right">Actions</th>
              </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
              <tr v-if="filteredProducts.length === 0">
                <td colspan="6" class="px-6 py-12 text-center text-sm text-gray-500">
                  <i class="fa-solid fa-box-open text-2xl mb-3 text-gray-300"></i>
                  <div>No products match your filters.</div>
                </td>
              </tr>
              <tr v-for="product in filteredProducts" :key="product.id" class="hover:bg-gray-50">
                <td class="px-4 py-3 whitespace-nowrap">
                  <div class="flex items-center">
                    <div class="flex-shrink-0 h-10 w-10">
                      <img :src="product.image_url" class="h-10 w-10 rounded-full object-cover" :alt="product.name">
                    </div>
                    <div class="ml-4">
                      <div class="text-sm font-medium text-gray-900">{{ product.name }}</div>
                      <div class="text-sm text-gray-500">SKU: {{ product.sku }}</div>
                    </div>
                  </div>
                </td>
                <td class="px-4 py-3 whitespace-nowrap">
                  <div class="text-sm text-gray-900">{{ product.category_name }}</div>
                </td>
                <td class="px-4 py-3 whitespace-nowrap">
                  <div class="text-sm text-gray-900">{{ product.vendor_name }}</div>
                </td>
                <td class="px-4 py-3 whitespace-nowrap">
                  <span :class="getStatusClasses(product.status)">
                    {{ product.status }}
                  </span>
                </td>
                <td class="px-4 py-3 whitespace-nowrap">
                  <div v-if="storefrontAvailable" class="flex items-center space-x-3">
                    <button
                      type="button"
                      role="switch"
                      :aria-checked="isStorefrontActive(product)"
                      :aria-label="`Set ${product.name} ${isStorefrontActive(product) ? 'inactive' : 'active'}`"
                      @click="toggleStorefront(product)"
                      :disabled="product._toggling"
                      class="relative inline-flex h-6 w-11 items-center rounded-full transition focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-admin-green"
                      :class="isStorefrontActive(product) ? 'bg-admin-green' : 'bg-gray-300'"
                    >
                      <span
                        class="inline-block h-4 w-4 transform rounded-full bg-white transition"
                        :class="isStorefrontActive(product) ? 'translate-x-5' : 'translate-x-1'"
                      />
                    </button>
                    <span class="text-sm font-medium" :class="isStorefrontActive(product) ? 'text-admin-green' : 'text-gray-500'">
                      {{ isStorefrontActive(product) ? 'Active' : 'Inactive' }}
                    </span>
                    <i class="fa-solid fa-eye"></i>
                  </div>
                  <div v-else class="text-xs text-gray-400 italic">
                    Not available
                  </div>
                </td>
                <td class="px-4 py-3 whitespace-nowrap text-right text-sm font-medium space-x-2">
                  <button
                    v-if="product.status === 'pending'"
                    @click="approveProduct(product.id)"
                    class="inline-flex items-center rounded-lg bg-admin-green px-3 py-1.5 text-xs font-semibold text-white shadow-sm hover:bg-admin-forest"
                  >
                    Approve
                  </button>
                  <button
                    v-if="product.status === 'pending'"
                    @click="rejectProduct(product.id)"
                    class="inline-flex items-center rounded-lg border border-red-200 bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-700 hover:bg-red-100"
                  >
                    Reject
                  </button>
                  <button
                    @click="viewProduct(product.id)"
                    class="inline-flex items-center rounded-lg border border-admin-forest/30 bg-white px-3 py-1.5 text-xs font-semibold text-admin-forest hover:bg-admin-forest/10"
                    aria-label="View product details"
                  >
                    <i class="fa-solid fa-eye"></i>
                  </button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
        <div class="flex items-center justify-between border-t border-gray-200 bg-white px-4 py-3 sm:px-6 mt-4">
          <div class="flex flex-1 justify-between sm:hidden">
            <button
              @click="prevPage"
              :disabled="currentPage === 1"
              class="relative inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50"
            >
              Previous
            </button>
            <button
              @click="nextPage"
              :disabled="currentPage === totalPages"
              class="relative ml-3 inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50"
            >
              Next
            </button>
          </div>
          <div class="hidden sm:flex sm:flex-1 sm:items-center sm:justify-between">
            <div>
              <p class="text-sm text-gray-700">
                Showing
                <span class="font-medium">{{ paginationStart }}</span>
                to
                <span class="font-medium">{{ paginationEnd }}</span>
                of
                <span class="font-medium">{{ totalProducts }}</span>
                results
              </p>
            </div>
            <div>
              <nav class="isolate inline-flex -space-x-px rounded-md shadow-sm" aria-label="Pagination">
                <button
                  @click="prevPage"
                  :disabled="currentPage === 1"
                  class="relative inline-flex items-center rounded-l-md px-2 py-2 text-gray-400 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 focus:z-20 focus:outline-offset-0"
                >
                  <span class="sr-only">Previous</span>
                  <i class="fa-solid fa-chevron-left h-5 w-5"></i>
                </button>
                <button
                  @click="nextPage"
                  :disabled="currentPage === totalPages"
                  class="relative inline-flex items-center rounded-r-md px-2 py-2 text-gray-400 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 focus:z-20 focus:outline-offset-0"
                >
                  <span class="sr-only">Next</span>
                  <i class="fa-solid fa-chevron-right h-5 w-5"></i>
                </button>
              </nav>
            </div>
          </div>
        </div>
      </div>
    </div>
  </AdminLayout>

  <!-- Product Detail Modal -->
  <transition name="fade">
    <div
      v-if="showProductModal"
      class="fixed inset-0 z-50 flex items-center justify-center px-4 sm:px-6 lg:px-8"
      aria-modal="true"
      role="dialog"
    >
      <div class="absolute inset-0 bg-gray-900/60" @click="closeProductModal" aria-hidden="true"></div>

      <div class="relative z-10 w-full max-w-4xl overflow-hidden rounded-xl bg-white shadow-2xl">
        <div class="flex items-center justify-between border-b border-gray-100 px-6 py-4">
          <div>
            <h3 class="text-lg font-semibold text-gray-900">
              {{ selectedProduct?.name || 'Product Details' }}
            </h3>
            <p class="text-sm text-gray-500">
              SKU: {{ selectedProduct?.sku || '—' }}
            </p>
          </div>
          <button
            class="rounded-full bg-gray-100 p-2 text-gray-500 hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-admin-green"
            @click="closeProductModal"
            aria-label="Close"
          >
            <i class="fa-solid fa-xmark"></i>
          </button>
        </div>

        <div class="max-h-[70vh] overflow-y-auto px-6 py-5">
          <div v-if="productDetailsLoading" class="flex items-center justify-center py-16 text-gray-500">
            <svg class="mr-3 h-5 w-5 animate-spin text-indigo-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
            </svg>
            Loading product details...
          </div>

          <div v-else-if="productDetailsError" class="rounded-lg bg-red-50 p-4 text-sm text-red-600">
            {{ productDetailsError }}
          </div>

          <div v-else-if="selectedProduct" class="space-y-6">
            <div class="grid gap-6 md:grid-cols-3">
              <div class="md:col-span-1">
                <div class="aspect-square overflow-hidden rounded-lg border border-gray-100 bg-gray-50">
                  <img
                    v-if="productPrimaryImage"
                    :src="productPrimaryImage"
                    :alt="selectedProduct.name"
                    class="h-full w-full object-cover"
                    @error="handleImageFallback"
                  >
                  <div v-else class="flex h-full w-full items-center justify-center text-gray-400">
                    <i class="fa-solid fa-image text-3xl"></i>
                  </div>
                </div>
              </div>

              <div class="md:col-span-2 space-y-4">
                <div class="grid gap-4 sm:grid-cols-2">
                  <div>
                    <p class="text-xs uppercase tracking-wide text-gray-500">Approval Status</p>
                    <span :class="getStatusClasses(selectedProduct.status)" class="mt-1 inline-flex">
                      {{ selectedProduct.status }}
                    </span>
                  </div>
                  <div>
                    <p class="text-xs uppercase tracking-wide text-gray-500">Storefront Status</p>
                    <span
                      class="mt-1 inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold"
                      :class="isStorefrontActive(selectedProduct) ? 'bg-green-100 text-green-700' : 'bg-gray-200 text-gray-600'"
                    >
                      {{ isStorefrontActive(selectedProduct) ? 'Active' : 'Inactive' }}
                    </span>
                  </div>
                  <div>
                    <p class="text-xs uppercase tracking-wide text-gray-500">Vendor</p>
                    <p class="mt-1 text-sm text-gray-800">{{ selectedProduct.vendor?.business_name || selectedProduct.vendor_name || '—' }}</p>
                  </div>
                  <div>
                    <p class="text-xs uppercase tracking-wide text-gray-500">Category</p>
                    <p class="mt-1 text-sm text-gray-800">{{ selectedProduct.category?.name || selectedProduct.category_name || '—' }}</p>
                  </div>
                  <div>
                    <p class="text-xs uppercase tracking-wide text-gray-500">Price</p>
                    <p class="mt-1 text-sm font-medium text-gray-900">
                      {{ formatCurrency(selectedProduct.price) }}
                    </p>
                  </div>
                  <div>
                    <p class="text-xs uppercase tracking-wide text-gray-500">Inventory</p>
                    <p class="mt-1 text-sm text-gray-800">
                      {{ selectedProduct.quantity ?? selectedProduct.stock_quantity ?? '—' }}
                    </p>
                  </div>
                </div>

                <div>
                  <p class="text-xs uppercase tracking-wide text-gray-500 mb-1">Description</p>
                  <p class="whitespace-pre-line text-sm leading-relaxed text-gray-700">
                    {{ selectedProduct.description || 'No description provided.' }}
                  </p>
                </div>

                <div v-if="selectedProduct.subcategory || selectedProduct.subcategory_name" class="mt-2">
                  <p class="text-xs uppercase tracking-wide text-gray-500 mb-1">Subcategory</p>
                  <p class="text-sm text-gray-800">{{ selectedProduct.subcategory?.name || selectedProduct.subcategory_name }}</p>
                </div>

                <div v-if="selectedProduct.attribute_summary && selectedProduct.attribute_summary.length" class="mt-2 space-y-1">
                  <p class="text-xs uppercase tracking-wide text-gray-500 mb-1">Attributes</p>
                  <dl class="space-y-1 text-sm text-gray-700">
                    <div
                      v-for="attr in selectedProduct.attribute_summary"
                      :key="attr.id || attr.name"
                      class="flex flex-wrap gap-2"
                    >
                      <dt class="font-semibold text-gray-800">{{ attr.name }}:</dt>
                      <dd class="flex-1 text-gray-700">{{ attr.value }}</dd>
                    </div>
                  </dl>
                </div>

                <div v-if="selectedProduct.tags && selectedProduct.tags.length">
                  <p class="text-xs uppercase tracking-wide text-gray-500 mb-1">Tags</p>
                  <div class="flex flex-wrap gap-2">
                    <span
                      v-for="tag in selectedProduct.tags"
                      :key="tag"
                      class="rounded-full bg-indigo-50 px-3 py-1 text-xs font-medium text-indigo-600"
                    >
                      {{ tag }}
                    </span>
                  </div>
                </div>
              </div>
            </div>

            <div class="grid gap-4 md:grid-cols-3">
              <div class="rounded-lg border border-gray-100 bg-white p-4 shadow-sm">
                <h4 class="mb-3 text-sm font-semibold text-gray-900">Revenue Split</h4>
                <dl class="space-y-2 text-sm">
                  <div class="flex items-center justify-between">
                    <dt class="text-gray-500">Vendor share</dt>
                    <dd class="text-right text-gray-900 font-medium">
                      {{ formatPercent(productFinancials.vendor_share_rate) }}
                      <span class="ml-1 text-xs text-gray-500">({{ formatCurrency(productFinancials.vendor_share_value) }})</span>
                    </dd>
                  </div>
                  <div class="flex items-center justify-between">
                    <dt class="text-gray-500">Toonga share</dt>
                    <dd class="text-right text-gray-900 font-medium">
                      {{ formatPercent(productFinancials.platform_share_rate) }}
                      <span class="ml-1 text-xs text-gray-500">({{ formatCurrency(productFinancials.platform_share_value) }})</span>
                    </dd>
                  </div>
                  <div class="flex items-center justify-between">
                    <dt class="text-gray-500">Commission source</dt>
                    <dd class="capitalize text-gray-600">{{ productFinancials.commission_source || 'default' }}</dd>
                  </div>
                </dl>
              </div>

              <div class="rounded-lg border border-gray-100 bg-white p-4 shadow-sm">
                <h4 class="mb-3 text-sm font-semibold text-gray-900">Cashback</h4>
                <div v-if="productCashback.enabled" class="space-y-2 text-sm">
                  <div class="flex items-center justify-between">
                    <span class="text-gray-500">Percentage</span>
                    <span class="font-medium text-gray-900">{{ formatPercent(productCashback.percentage) }}</span>
                  </div>
                  <div class="flex items-center justify-between">
                    <span class="text-gray-500">Value</span>
                    <span class="font-medium text-gray-900">{{ formatCurrency(productCashback.value) }}</span>
                  </div>
                  <p class="text-xs text-gray-500">
                    Source: {{ productCashback.source || 'default' }}
                  </p>
                </div>
                <div v-else class="text-sm text-gray-500">
                  Cashback is disabled for this product.
                  <span v-if="productCashback.default_percentage" class="mt-1 block text-xs text-gray-400">
                    Default cashback: {{ formatPercent(productCashback.default_percentage) }}
                  </span>
                </div>
              </div>

              <div class="rounded-lg border border-gray-100 bg-white p-4 shadow-sm">
                <h4 class="mb-3 text-sm font-semibold text-gray-900">Miles</h4>
                <div v-if="productMiles.enabled" class="space-y-2 text-sm">
                  <div class="flex items-center justify-between">
                    <span class="text-gray-500">Earned miles</span>
                    <span class="font-medium text-gray-900">{{ formatMiles(productMiles.calculated_miles) }}</span>
                  </div>
                  <div class="flex items-center justify-between">
                    <span class="text-gray-500">Conversion rate</span>
                    <span class="font-medium text-gray-900">
                      {{ productMiles.rate ? `1 mile per ${formatCurrency(productMiles.rate)}` : 'Configured rate unavailable' }}
                    </span>
                  </div>
                </div>
                <div v-else class="text-sm text-gray-500">
                  Miles rewards are disabled for this product.
                </div>
              </div>
            </div>

            <div v-if="selectedProduct.images && selectedProduct.images.length" class="space-y-2">
              <p class="text-xs uppercase tracking-wide text-gray-500">Gallery</p>
              <div class="flex gap-3 overflow-x-auto pb-2">
                <div
                  v-for="image in selectedProduct.images"
                  :key="image.id || image.path || image.url"
                  class="h-24 w-24 flex-shrink-0 overflow-hidden rounded-lg border border-gray-100 bg-gray-50"
                >
                  <img
                    :src="resolveImageUrl(image)"
                    :alt="`${selectedProduct.name} image`"
                    class="h-full w-full object-cover"
                    @error="handleImageFallback"
                  >
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="flex items-center justify-end gap-3 border-t border-gray-100 bg-gray-50 px-6 py-4">
          <button
            class="rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100"
            @click="closeProductModal"
          >
            Close
          </button>
          <a
            v-if="selectedProduct"
            :href="`/admin/products/${selectedProduct.id}/edit`"
            class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700"
          >
            <i class="fa-solid fa-pen mr-2 text-xs"></i>
            Edit Product
          </a>
        </div>
      </div>
    </div>
  </transition>
</template>

<script>
import AdminLayout from './AdminLayout.vue'
import axios from 'axios'

export default {
  name: 'ProductApproval',
  
  components: {
    AdminLayout
  },

  data() {
    return {
      products: [],
      categories: [],
      filters: {
        status: 'pending',
        category: '',
        search: ''
      },
      currentPage: 1,
      perPage: 10,
      totalProducts: 0,
      storefrontAvailable: false,
      showProductModal: false,
      selectedProduct: null,
      productDetailsLoading: false,
      productDetailsError: '',
      fetchTimeout: null
    }
  },

  computed: {
    filteredProducts() {
      return this.products.filter(product => {
        const matchesStatus =
          this.filters.status === 'all' ||
          product.status === this.filters.status
        const matchesCategory = !this.filters.category || product.category_id === this.filters.category
        const matchesSearch = !this.filters.search || 
          product.name.toLowerCase().includes(this.filters.search.toLowerCase()) ||
          product.sku.toLowerCase().includes(this.filters.search.toLowerCase())
        
        return matchesStatus && matchesCategory && matchesSearch
      })
    },

    paginationStart() {
      return (this.currentPage - 1) * this.perPage + 1
    },

    paginationEnd() {
      return Math.min(this.currentPage * this.perPage, this.totalProducts)
    },

    totalPages() {
      return Math.ceil(this.totalProducts / this.perPage)
    },

    productPrimaryImage() {
      if (!this.selectedProduct) return ''

      const featured = this.resolveImageUrl(this.selectedProduct.featured_image)
      if (featured) return featured

      if (this.selectedProduct.images && this.selectedProduct.images.length) {
        return this.resolveImageUrl(this.selectedProduct.images[0])
      }

      return ''
    },

    productFinancials() {
      if (!this.selectedProduct || !this.selectedProduct.financial_breakdown) {
        return {
          price: 0,
          platform_share_rate: 0,
          platform_share_value: 0,
          vendor_share_rate: 0,
          vendor_share_value: 0,
          commission_rate: 0,
          commission_source: 'default'
        }
      }
      return {
        commission_source: 'default',
        ...this.selectedProduct.financial_breakdown
      }
    },

    productCashback() {
      if (!this.selectedProduct || !this.selectedProduct.cashback_breakdown) {
        return {
          enabled: false,
          percentage: 0,
          value: 0,
          source: null,
          default_percentage: 0
        }
      }
      return {
        default_percentage: 0,
        ...this.selectedProduct.cashback_breakdown
      }
    },

    productMiles() {
      if (!this.selectedProduct || !this.selectedProduct.miles_breakdown) {
        return {
          enabled: false,
          calculated_miles: 0,
          rate: 0
        }
      }
      return {
        calculated_miles: 0,
        ...this.selectedProduct.miles_breakdown
      }
    }
  },

  methods: {
    handlePageChange(page) {
      // Handle page navigation from AdminLayout
    },

    getStatusClasses(status) {
      const baseClasses = 'px-2 inline-flex text-xs leading-5 font-semibold rounded-full'
      switch (status) {
        case 'pending':
          return `${baseClasses} bg-yellow-100 text-yellow-800`
        case 'approved':
          return `${baseClasses} bg-green-100 text-green-800`
        case 'rejected':
          return `${baseClasses} bg-red-100 text-red-800`
        default:
          return `${baseClasses} bg-gray-100 text-gray-800`
      }
    },

    async fetchProducts() {
      try {
        const response = await axios.get('/api/admin/products', {
          params: {
            page: this.currentPage,
            per_page: this.perPage,
            ...this.filters
          }
        })
        const rawProducts = Array.isArray(response.data?.data) ? response.data.data : []
        const storefrontDetected = rawProducts.some(product =>
          Object.prototype.hasOwnProperty.call(product, 'product_status')
        )

        this.products = rawProducts.map(product => {
          const normalized = { ...product, _toggling: false }
          if (storefrontDetected) {
            const rawStatus = String(product.product_status || '').toLowerCase()
            normalized.product_status = rawStatus === 'active' ? 'active' : 'inactive'
          }
          return normalized
        })
        this.storefrontAvailable = storefrontDetected
        this.totalProducts = response.data.total
      } catch (error) {
        console.error('Error fetching products:', error)
        this.notify('error', 'Failed to fetch products. Please try again.')
      }
    },

    scheduleFetch(delay = 0) {
      if (this.fetchTimeout) {
        clearTimeout(this.fetchTimeout)
        this.fetchTimeout = null
      }
      if (delay <= 0) {
        this.fetchProducts()
        return
      }
      this.fetchTimeout = setTimeout(() => {
        this.fetchTimeout = null
        this.fetchProducts()
      }, delay)
    },

    async fetchCategories() {
      try {
        const response = await axios.get('/api/categories')
        this.categories = response.data
      } catch (error) {
        console.error('Error fetching categories:', error)
        // TODO: Show error notification
      }
    },

    async approveProduct(productId) {
      try {
        await axios.put(`/api/admin/products/${productId}/status`, {
          status: 'approved'
        })
        this.updateProductStatusLocally(productId, 'approved')
        this.notify('success', 'Product has been approved successfully.')
      } catch (error) {
        console.error('Error approving product:', error)
        this.notify('error', 'Failed to approve product. Please try again.')
      }
    },

    async rejectProduct(productId) {
      try {
        await axios.put(`/api/admin/products/${productId}/status`, {
          status: 'rejected'
        })
        this.updateProductStatusLocally(productId, 'rejected')
        this.notify('success', 'Product has been rejected.')
      } catch (error) {
        console.error('Error rejecting product:', error)
        this.notify('error', 'Failed to reject product. Please try again.')
      }
    },

    isStorefrontActive(product) {
      return String(product.product_status || '').toLowerCase() === 'active'
    },

    async toggleStorefront(product) {
      if (!this.storefrontAvailable || product._toggling) {
        return
      }

      const nextStatus = this.isStorefrontActive(product) ? 'inactive' : 'active'
      product._toggling = true

      try {
        await axios.put(`/api/admin/products/${product.id}/storefront-status`, {
          product_status: nextStatus
        })
        product.product_status = nextStatus
        this.notify(
          'success',
          `Storefront status updated to ${nextStatus === 'active' ? 'Active' : 'Inactive'}.`
        )
      } catch (error) {
        console.error('Error toggling storefront status:', error)
        this.notify('error', 'Failed to update storefront status. Please try again.')
      } finally {
        product._toggling = false
      }
    },

    notify(type, message) {
      if (this.$root && this.$root.$emit) {
        this.$root.$emit('show-notification', { type, message })
      }
    },

    updateProductStatusLocally(productId, status) {
      const index = this.products.findIndex(p => p.id === productId)
      if (index !== -1) {
        const existing = this.products[index]
        const previousStatus = existing.status
        this.products.splice(index, 1, { ...existing, status })

        if (this.filters.status !== 'all') {
          if (previousStatus === this.filters.status && status !== this.filters.status) {
            this.totalProducts = Math.max(0, this.totalProducts - 1)
          } else if (previousStatus !== this.filters.status && status === this.filters.status) {
            this.totalProducts += 1
          }
        }
      }

      if (this.selectedProduct && this.selectedProduct.id === productId) {
        this.selectedProduct.status = status
      }
    },

    resolveImageUrl(image) {
      if (!image) return ''

      const raw = typeof image === 'string' ? image : (image?.path || image?.url || image?.image_url || '')
      if (!raw) return ''

      if (raw.startsWith('http://') || raw.startsWith('https://')) {
        return raw
      }

      return `/storage/${raw.replace(/^\/+/, '')}`
    },

    handleImageFallback(event) {
      if (event?.target) {
        event.target.style.display = 'none'
      }
    },

    formatCurrency(amount) {
      const value = Number(amount || 0)
      if (Number.isNaN(value)) return '—'
      return new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: 'RWF',
        minimumFractionDigits: 0,
        maximumFractionDigits: 0
      }).format(value)
    },

    formatPercent(amount) {
      const value = Number(amount || 0)
      if (Number.isNaN(value)) return '0%'

      const precision = Math.abs(value) < 1 && value !== 0 ? 2 : (Number.isInteger(value) ? 0 : 2)
      return `${value.toFixed(precision)}%`
    },

    formatMiles(amount) {
      const value = Number(amount || 0)
      if (Number.isNaN(value)) return '0'
      return new Intl.NumberFormat('en-US', { minimumFractionDigits: 0, maximumFractionDigits: 2 }).format(value)
    },

    async viewProduct(productId) {
      this.showProductModal = true
      this.selectedProduct = null
      this.productDetailsLoading = true
      this.productDetailsError = ''

      try {
        const response = await axios.get(`/api/admin/products/${productId}`)
        const data = response.data || {}

        let normalizedTags = []
        if (Array.isArray(data.tags)) {
          normalizedTags = data.tags.filter(Boolean)
        } else if (typeof data.tags === 'string' && data.tags.trim() !== '') {
          try {
            const parsed = JSON.parse(data.tags)
            if (Array.isArray(parsed)) {
              normalizedTags = parsed.filter(Boolean)
            } else {
              normalizedTags = data.tags.split(',').map(tag => tag.trim()).filter(Boolean)
            }
          } catch (e) {
            normalizedTags = data.tags.split(',').map(tag => tag.trim()).filter(Boolean)
          }
        }

        const normalizedImages = Array.isArray(data.images) ? data.images : []

        const attributeSummary = Array.isArray(data.attribute_summary)
          ? data.attribute_summary
              .map(entry => ({
                id: entry.id,
                name: entry.name,
                value: Array.isArray(entry.value) ? entry.value.join(', ') : (entry.value || '')
              }))
              .filter(entry => entry.value && entry.value.trim() !== '')
          : (() => {
              const summary = []
              const attributeAccumulator = new Map()
              const rawAttributes = Array.isArray(data.product_attribute_values) ? data.product_attribute_values : []

              const addValue = (entry, value) => {
                if (value === null || value === undefined) return
                const str = String(value).trim()
                if (!str || entry.values.includes(str)) return
                entry.values.push(str)
              }

              rawAttributes.forEach(item => {
                const attrId = item.attribute_id
                const attrName = (item.attribute && item.attribute.name) ? item.attribute.name : `Attribute ${attrId}`
                const existing = attributeAccumulator.get(attrId) || { id: attrId, name: attrName, values: [] }
                attributeAccumulator.set(attrId, existing)

                if (item.option && (item.option.label || item.option.value)) {
                  addValue(existing, item.option.label || item.option.value)
                } else if (item.value_json !== null && item.value_json !== undefined) {
                  let parsed = item.value_json
                  if (typeof parsed === 'string') {
                    try {
                      parsed = JSON.parse(parsed)
                    } catch (e) {
                      parsed = item.value_json
                    }
                  }
                  if (Array.isArray(parsed)) {
                    parsed.forEach(val => addValue(existing, val))
                  } else if (parsed && typeof parsed === 'object') {
                    addValue(existing, JSON.stringify(parsed))
                  } else {
                    addValue(existing, parsed)
                  }
                } else if (item.value !== null && item.value !== undefined) {
                  addValue(existing, item.value)
                }
              })

              attributeAccumulator.forEach(entry => {
                if (!entry.values.length) return
                summary.push({
                  id: entry.id,
                  name: entry.name,
                  value: entry.values.join(', ')
                })
              })

              summary.sort((a, b) => a.name.localeCompare(b.name))
              return summary
            })()

        this.selectedProduct = {
          ...data,
          product_status: data.product_status || data.status || 'inactive',
          subcategory_name: data.subcategory?.name || data.subcategory_name || null,
          tags: normalizedTags,
          images: normalizedImages,
          attribute_summary: attributeSummary
        }
      } catch (error) {
        console.error('Failed to load product details', error)
        this.productDetailsError = 'Unable to load product details. Please try again later.'
      } finally {
        this.productDetailsLoading = false
      }
    },

    closeProductModal() {
      this.showProductModal = false
      this.selectedProduct = null
      this.productDetailsLoading = false
      this.productDetailsError = ''
    },

    prevPage() {
      if (this.currentPage > 1) {
        this.currentPage--
        this.fetchProducts()
      }
    },

    nextPage() {
      if (this.currentPage < this.totalPages) {
        this.currentPage++
        this.fetchProducts()
      }
    }
  },

  created() {
    this.fetchProducts()
    this.fetchCategories()
  },

  beforeUnmount() {
    if (this.fetchTimeout) {
      clearTimeout(this.fetchTimeout)
      this.fetchTimeout = null
    }
  },

  watch: {
    'filters.status'() {
      this.currentPage = 1
      this.scheduleFetch()
    },
    'filters.category'() {
      this.currentPage = 1
      this.scheduleFetch()
    },
    'filters.search'() {
      this.currentPage = 1
      this.scheduleFetch(350)
    }
  }
}
</script>

<style scoped>
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.2s ease;
}

.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}
</style>

