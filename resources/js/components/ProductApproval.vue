<template>
  <AdminLayout 
    pageTitle="Product Approval" 
    pageDescription="Review and approve pending products"
    activePage="Products"
    @page-changed="handlePageChange"
  >
    <!-- Main Content -->
    <div class="product-approval">
      <div class="bg-white rounded-lg shadow p-4">
        <div class="flex justify-between items-center mb-6">
          <div class="flex-1">
            <h2 class="text-lg font-semibold flex items-center">
              <span class="mr-2">
                <i class="fa-solid fa-check-circle"></i>
              </span>
              Product Approval
            </h2>
          </div>
        </div>

        <!-- Filters -->
        <div class="flex flex-wrap gap-4 mb-6">
          <div class="w-full md:w-auto">
            <select v-model="filters.status" class="w-full md:w-48 border border-gray-300 rounded px-3 py-2">
              <option value="all">All Status</option>
              <option value="pending">Pending</option>
              <option value="approved">Approved</option>
              <option value="rejected">Rejected</option>
            </select>
          </div>
          <div class="w-full md:w-auto">
            <select v-model="filters.category" class="w-full md:w-48 border border-gray-300 rounded px-3 py-2">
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
                class="w-full md:w-64 border border-gray-300 rounded px-3 py-2 pl-10"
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
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Product</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Vendor</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
              </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
              <tr v-for="product in filteredProducts" :key="product.id" class="hover:bg-gray-50">
                <td class="px-6 py-4 whitespace-nowrap">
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
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="text-sm text-gray-900">{{ product.category_name }}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="text-sm text-gray-900">{{ product.vendor_name }}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <span :class="getStatusClasses(product.status)">
                    {{ product.status }}
                  </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                  <button
                    v-if="product.status === 'pending'"
                    @click="approveProduct(product.id)"
                    class="text-green-600 hover:text-green-900"
                  >
                    Approve
                  </button>
                  <button
                    v-if="product.status === 'pending'"
                    @click="rejectProduct(product.id)"
                    class="text-red-600 hover:text-red-900"
                  >
                    Reject
                  </button>
                  <button
                    @click="viewProduct(product.id)"
                    class="text-indigo-600 hover:text-indigo-900"
                  >
                    View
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
      totalProducts: 0
    }
  },

  computed: {
    filteredProducts() {
      return this.products.filter(product => {
        const matchesStatus =
          this.filters.status === 'all' ||
          product.status === this.filters.status ||
          // Treat draft as pending in the approval UI
          (this.filters.status === 'pending' && product.status === 'draft')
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
        case 'draft':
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
        this.products = response.data.data
        this.totalProducts = response.data.total
      } catch (error) {
        console.error('Error fetching products:', error)
        // Show error notification using global event bus
        this.$root.$emit('show-notification', {
          type: 'error',
          message: 'Failed to fetch products. Please try again.'
        })
      }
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
        this.fetchProducts() // Refresh the list
        this.$root.$emit('show-notification', {
          type: 'success',
          message: 'Product has been approved successfully.'
        })
      } catch (error) {
        console.error('Error approving product:', error)
        this.$root.$emit('show-notification', {
          type: 'error',
          message: 'Failed to approve product. Please try again.'
        })
      }
    },

    async rejectProduct(productId) {
      try {
        await axios.put(`/api/admin/products/${productId}/status`, {
          status: 'rejected'
        })
        this.fetchProducts() // Refresh the list
        this.$root.$emit('show-notification', {
          type: 'success',
          message: 'Product has been rejected.'
        })
      } catch (error) {
        console.error('Error rejecting product:', error)
        this.$root.$emit('show-notification', {
          type: 'error',
          message: 'Failed to reject product. Please try again.'
        })
      }
    },

    viewProduct(productId) {
      // Navigate to product view/edit page
      this.$router.push(`/admin/products/${productId}/edit`)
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

  watch: {
    'filters.status'() {
      this.currentPage = 1
      this.fetchProducts()
    },
    'filters.category'() {
      this.currentPage = 1
      this.fetchProducts()
    },
    'filters.search'() {
      this.currentPage = 1
      this.fetchProducts()
    }
  }
}
</script>
