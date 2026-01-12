<template>
  <AdminLayout 
    title="Offer Management" 
    description="Manage partner offers across all companies - activate, deactivate, and track redemptions"
    @page-changed="handlePageChange"
  >
    <!-- Statistics Cards -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-4">
      <div v-if="hasStat('total_offers')" class="bg-gradient-to-br from-white to-gray-50 rounded-xl shadow-sm border border-gray-200 hover:shadow-md hover:scale-[1.02] transition-all duration-300 p-4">
        <div class="flex items-center">
          <div class="bg-purple-100 p-3 rounded-lg">
            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
            </svg>
          </div>
          <div class="ml-4">
            <h3 class="text-2xl font-bold text-gray-900">{{ statistics.total_offers }}</h3>
            <p class="text-sm text-gray-600">Total Offers</p>
          </div>
        </div>
      </div>

      <div v-if="hasStat('active_offers')" class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="flex items-center">
          <div class="bg-green-100 p-3 rounded-lg">
            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
          </div>
          <div class="ml-4">
            <h3 class="text-2xl font-bold text-gray-900">{{ statistics.active_offers }}</h3>
            <p class="text-sm text-gray-600">Active Offers</p>
          </div>
        </div>
      </div>

      <div v-if="hasStat('expiring_offers')" class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="flex items-center">
          <div class="bg-orange-100 p-3 rounded-lg">
            <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
          </div>
          <div class="ml-4">
            <h3 class="text-2xl font-bold text-gray-900">{{ statistics.expiring_offers }}</h3>
            <p class="text-sm text-gray-600">Expiring Soon</p>
          </div>
        </div>
      </div>

      <div v-if="hasStat('total_redemptions')" class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="flex items-center">
          <div class="bg-blue-100 p-3 rounded-lg">
            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
            </svg>
          </div>
          <div class="ml-4">
            <h3 class="text-2xl font-bold text-gray-900">{{ statistics.total_redemptions }}</h3>
            <p class="text-sm text-gray-600">Total Redemptions</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Quick Actions -->
    <div class="mb-4 flex flex-wrap gap-3">
      <a
        href="/admin/offers/create"
        class="bg-purple-600 text-white px-4 py-2 rounded-md hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-purple-500 flex items-center"
      >
        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
        </svg>
        Add New Offer
      </a>

      <a
        href="/admin/offers/history"
        class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 flex items-center"
      >
        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
        </svg>
        Offer History
      </a>
      
      <button
        @click="bulkActivate"
        v-if="selectedOffers.length > 0"
        class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 flex items-center"
      >
        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        Activate Selected ({{ selectedOffers.length }})
      </button>
      
      <button
        @click="refreshOffers"
        class="bg-gray-600 text-white px-4 py-2 rounded-md hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 flex items-center"
      >
        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
        </svg>
        Refresh
      </button>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 mb-6">
      <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Search Offers</label>
          <input
            v-model="searchQuery"
            type="text"
            placeholder="Search by title, description..."
            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
            @input="debouncedSearch"
          />
        </div>
        
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
          <select
            v-model="statusFilter"
            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
            @change="loadOffers"
          >
            <option value="all">All Status</option>
            <option value="active">Active</option>
            <option value="inactive">Inactive</option>
          </select>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Partner</label>
          <select
            v-model="partnerFilter"
            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
            @change="loadOffers"
          >
            <option value="all">All Partners</option>
            <option v-for="partner in partners" :key="partner.id" :value="partner.id">
              {{ partner.company_name }}
            </option>
          </select>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Sort By</label>
          <select
            v-model="sortBy"
            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
            @change="loadOffers"
          >
            <option value="created_at">Date Created</option>
            <option value="title">Title</option>
            <option value="miles_required">Miles Required</option>
            <option value="expires_at">Expiry Date</option>
          </select>
        </div>
      </div>
    </div>

    <!-- Offers Grid -->
    <div v-if="loading" class="flex justify-center items-center py-12">
      <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-purple-600"></div>
      <span class="ml-2 text-gray-600">Loading offers...</span>
    </div>

    <div v-else-if="offers.data && offers.data.length > 0" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
      <div
        v-for="offer in offers.data"
        :key="offer.id"
        class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition-shadow duration-200"
      >
        <!-- Offer Image -->
        <div class="relative h-48 bg-gradient-to-br from-purple-400 to-pink-500">
          <img
            v-if="offer.image"
            :src="offer.image.startsWith('http') ? offer.image : `/storage/${offer.image}`"
            :alt="offer.title"
            class="w-full h-full object-cover"
          />
          <div v-else class="w-full h-full flex items-center justify-center">
            <svg class="w-16 h-16 text-white opacity-50" fill="currentColor" viewBox="0 0 24 24">
              <path d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
            </svg>
          </div>
          
          <!-- Status Badge -->
          <span 
            class="absolute top-2 right-2 px-2 py-1 text-xs font-medium rounded-full"
            :class="offer.status === 'active' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800'"
          >
            {{ offer.status === 'active' ? 'Active' : 'Inactive' }}
          </span>

          <!-- Selection Checkbox -->
          <div class="absolute top-2 left-2">
            <input
              type="checkbox"
              :value="offer.id"
              v-model="selectedOffers"
              class="w-4 h-4 text-purple-600 bg-white border-gray-300 rounded focus:ring-purple-500"
            />
          </div>

          <!-- Offer Management Button -->
          <div class="absolute bottom-2 right-2">
            <button 
              @click="openOfferModal(offer)"
              class="bg-black bg-opacity-70 text-white px-2 py-1 text-xs rounded-md hover:bg-opacity-90 transition-opacity"
            >
              Offer Management
            </button>
          </div>
        </div>

        <!-- Offer Details -->
        <div class="p-4">
          <h3 class="font-semibold text-gray-900 mb-2 line-clamp-2">{{ offer.title }}</h3>
          <p class="text-sm text-gray-600 mb-3 line-clamp-2">{{ offer.description }}</p>
          
          <!-- Partner Info -->
          <div v-if="offer.partner?.company_name" class="flex items-center mb-3">
            <div class="w-6 h-6 bg-blue-100 rounded-full flex items-center justify-center mr-2">
              <span class="text-xs font-semibold text-blue-600">{{ offer.partner.company_name.charAt(0) }}</span>
            </div>
            <span class="text-sm text-gray-700">{{ offer.partner.company_name }}</span>
          </div>

          <!-- Offer Stats -->
          <div class="space-y-2 text-sm">
            <div v-if="hasOfferField(offer, 'miles_required')" class="flex justify-between">
              <span class="text-gray-600">Miles Required:</span>
              <span class="font-semibold text-purple-600">{{ formatNumber(offer.miles_required) }}</span>
            </div>
            <div v-if="hasOfferField(offer, 'value')" class="flex justify-between">
              <span class="text-gray-600">Value:</span>
              <span class="font-semibold text-green-600">RWF {{ formatNumber(offer.value) }}</span>
            </div>
            <div v-if="hasOfferField(offer, 'quantity_available')" class="flex justify-between">
              <span class="text-gray-600">Available:</span>
              <span class="font-semibold text-gray-900">
                {{ hasOfferField(offer, 'quantity_redeemed') ? `${offer.quantity_available - offer.quantity_redeemed} left` : `${offer.quantity_available} total` }}
              </span>
            </div>
            <div v-if="hasOfferField(offer, 'quantity_redeemed')" class="flex justify-between">
              <span class="text-gray-600">Redeemed:</span>
              <span class="font-semibold text-blue-600">{{ offer.quantity_redeemed }} times</span>
            </div>
          </div>

          <!-- Action Buttons -->
          <div class="mt-4 flex gap-2">
            <button
              @click="editOffer(offer)"
              class="flex-1 bg-blue-50 text-blue-600 px-3 py-1 text-sm rounded-md hover:bg-blue-100 transition-colors"
            >
              Edit
            </button>
            <button
              @click="duplicateOffer(offer)"
              class="flex-1 bg-gray-50 text-gray-600 px-3 py-1 text-sm rounded-md hover:bg-gray-100 transition-colors"
            >
              Duplicate
            </button>
            <button
              @click="deleteOffer(offer)"
              class="flex-1 bg-red-50 text-red-600 px-3 py-1 text-sm rounded-md hover:bg-red-100 transition-colors"
            >
              Delete
            </button>
          </div>
        </div>
      </div>
    </div>

    <div v-else class="text-center py-12">
      <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
      </svg>
      <h3 class="mt-2 text-sm font-medium text-gray-900">No offers found</h3>
      <p class="mt-1 text-sm text-gray-500">Get started by creating your first offer.</p>
      <div class="mt-6">
        <a
          href="/admin/offers/create"
          class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-purple-600 hover:bg-purple-700"
        >
          <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
          </svg>
          Add New Offer
        </a>
      </div>
    </div>

    <!-- Pagination -->
    <div v-if="offers.data && offers.data.length > 0 && offers.last_page > 1" class="mt-8 flex justify-center">
      <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px">
        <button
          @click="goToPage(offers.current_page - 1)"
          :disabled="offers.current_page === 1"
          class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
        >
          <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd"/>
          </svg>
        </button>
        
        <button
          v-for="page in getVisiblePages()"
          :key="page"
          @click="goToPage(page)"
          :class="[
            'relative inline-flex items-center px-4 py-2 border text-sm font-medium',
            page === offers.current_page
              ? 'z-10 bg-purple-50 border-purple-500 text-purple-600'
              : 'bg-white border-gray-300 text-gray-500 hover:bg-gray-50'
          ]"
        >
          {{ page }}
        </button>
        
        <button
          @click="goToPage(offers.current_page + 1)"
          :disabled="offers.current_page === offers.last_page"
          class="relative inline-flex items-center px-2 py-2 rounded-r-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
        >
          <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
          </svg>
        </button>
      </nav>
    </div>
  </AdminLayout>
</template>

<script>
import { ref, reactive, onMounted } from 'vue'
import AdminLayout from './AdminLayout.vue'
import axios from 'axios'

export default {
  name: 'OfferManagement',
  components: {
    AdminLayout
  },
  setup() {
    const loading = ref(false)
    const offers = ref({ data: [], current_page: 1, last_page: 1 })
    const partners = ref([])
    const statistics = ref({})
    const selectedOffers = ref([])
    
    const searchQuery = ref('')
    const statusFilter = ref('all')
    const partnerFilter = ref('all')
    const sortBy = ref('created_at')

    const loadOffers = async (page = 1) => {
      loading.value = true
      try {
        const params = {
          page,
          search: searchQuery.value,
          status: statusFilter.value,
          partner_id: partnerFilter.value,
          sort_by: sortBy.value,
          per_page: 20
        }

        const response = await axios.get('/api/admin/offers', { params })
        offers.value = response.data
      } catch (error) {
        console.error('Error loading offers:', error)
        alert('Failed to load offers')
      } finally {
        loading.value = false
      }
    }

    const loadPartners = async () => {
      try {
        const response = await axios.get('/api/admin/partners', { params: { per_page: 100 } })
        partners.value = response.data.data || []
      } catch (error) {
        console.error('Error loading partners:', error)
      }
    }

    const loadStatistics = async () => {
      try {
        const response = await axios.get('/api/admin/partners/statistics')
        statistics.value = response.data
      } catch (error) {
        console.error('Error loading statistics:', error)
      }
    }

    const hasStat = (key) => Object.prototype.hasOwnProperty.call(statistics.value || {}, key)
    const hasOfferField = (offer, key) => Object.prototype.hasOwnProperty.call(offer || {}, key)

    const debouncedSearch = (() => {
      let timeout
      return () => {
        clearTimeout(timeout)
        timeout = setTimeout(() => loadOffers(), 500)
      }
    })()

    const goToPage = (page) => {
      loadOffers(page)
    }

    const getVisiblePages = () => {
      const currentPage = offers.value.current_page
      const lastPage = offers.value.last_page
      const pages = []
      
      const start = Math.max(1, currentPage - 2)
      const end = Math.min(lastPage, currentPage + 2)
      
      for (let i = start; i <= end; i++) {
        hasStat,
        hasOfferField,
        pages.push(i)
      }
      
      return pages
    }

    const bulkActivate = async () => {
      if (selectedOffers.value.length === 0) return
      
      try {
        await axios.post('/api/admin/offers/bulk-activate', {
          offer_ids: selectedOffers.value
        })
        selectedOffers.value = []
        loadOffers()
        alert('Offers activated successfully')
      } catch (error) {
        console.error('Error activating offers:', error)
        alert('Failed to activate offers')
      }
    }

    const refreshOffers = () => {
      loadOffers()
      loadStatistics()
    }

    const openOfferModal = (offer) => {
      // Navigate to offer edit page or open modal
      window.location.href = `/admin/offers/${offer.id}/edit`
    }

    const editOffer = (offer) => {
      window.location.href = `/admin/offers/${offer.id}/edit`
    }

    const duplicateOffer = async (offer) => {
      const confirmed = await (window.AppConfirm
        ? window.AppConfirm('Are you sure you want to duplicate this offer?')
        : Promise.resolve(false))
      if (!confirmed) return
      
      try {
        const data = { ...offer }
        delete data.id
        delete data.created_at
        delete data.updated_at
        data.title = `${data.title} (Copy)`
        
        await axios.post('/api/admin/offers', data)
        loadOffers()
        alert('Offer duplicated successfully')
      } catch (error) {
        console.error('Error duplicating offer:', error)
        alert('Failed to duplicate offer')
      }
    }

    const deleteOffer = async (offer) => {
      const confirmed = await (window.AppConfirm
        ? window.AppConfirm(`Are you sure you want to delete "${offer.title}"?`)
        : Promise.resolve(false))
      if (!confirmed) return
      
      try {
        await axios.delete(`/api/admin/offers/${offer.id}`)
        loadOffers()
        alert('Offer deleted successfully')
      } catch (error) {
        console.error('Error deleting offer:', error)
        alert('Failed to delete offer')
      }
    }

    const formatNumber = (number) => {
      return new Intl.NumberFormat().format(number)
    }

    const handlePageChange = (pageName) => {
      console.log('Page changed to:', pageName)
    }

    onMounted(() => {
      loadOffers()
      loadPartners()
      loadStatistics()
    })

    return {
      loading,
      offers,
      partners,
      statistics,
      selectedOffers,
      searchQuery,
      statusFilter,
      partnerFilter,
      sortBy,
      loadOffers,
      debouncedSearch,
      goToPage,
      getVisiblePages,
      bulkActivate,
      refreshOffers,
      openOfferModal,
      editOffer,
      duplicateOffer,
      deleteOffer,
      formatNumber,
      handlePageChange
    }
  }
}
</script>

<style scoped>
.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  line-clamp: 2;
  -webkit-box-orient: vertical;
  box-orient: vertical;
  overflow: hidden;
}
</style>
