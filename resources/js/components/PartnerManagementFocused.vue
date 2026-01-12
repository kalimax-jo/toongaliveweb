<template>
  <AdminLayout 
    title="Partner Management" 
    description="Manage partner companies and their business relationships with comprehensive approval workflow"
    @page-changed="handlePageChange"
  >
    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
      <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="flex items-center">
          <div class="bg-blue-100 p-3 rounded-lg">
            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
            </svg>
          </div>
          <div class="ml-4">
            <h3 class="text-2xl font-bold text-gray-900">{{ statistics.total_partners || 0 }}</h3>
            <p class="text-sm text-gray-600">Total Partners</p>
          </div>
        </div>
      </div>

      <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="flex items-center">
          <div class="bg-green-100 p-3 rounded-lg">
            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
          </div>
          <div class="ml-4">
            <h3 class="text-2xl font-bold text-gray-900">{{ statistics.approved_partners || 0 }}</h3>
            <p class="text-sm text-gray-600">Approved Partners</p>
          </div>
        </div>
      </div>

      <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="flex items-center">
          <div class="bg-orange-100 p-3 rounded-lg">
            <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
          </div>
          <div class="ml-4">
            <h3 class="text-2xl font-bold text-gray-900">{{ statistics.pending_partners || 0 }}</h3>
            <p class="text-sm text-gray-600">Pending Approval</p>
          </div>
        </div>
      </div>

      <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="flex items-center">
          <div class="bg-purple-100 p-3 rounded-lg">
            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
            </svg>
          </div>
          <div class="ml-4">
            <h3 class="text-2xl font-bold text-gray-900">{{ statistics.active_offers || 0 }}</h3>
            <p class="text-sm text-gray-600">Total Offers</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Quick Actions -->
    <div class="mb-6 flex flex-wrap gap-3">
      <a
        href="/admin/partners/create"
        class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 flex items-center"
      >
        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
        </svg>
        Add New Partner
      </a>
      
      <button
        @click="approveAllPending"
        v-if="statistics.pending_partners > 0"
        class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 flex items-center"
      >
        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        Approve All Pending ({{ statistics.pending_partners }})
      </button>
      
      <a
        href="/admin/offers"
        class="bg-purple-600 text-white px-4 py-2 rounded-md hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-purple-500 flex items-center"
      >
        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
        </svg>
        Manage Offers
      </a>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 mb-6">
      <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Search Partners</label>
          <input
            v-model="searchQuery"
            type="text"
            placeholder="Search by company, contact, email..."
            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
            @input="debouncedSearch"
          />
        </div>
        
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
          <select
            v-model="statusFilter"
            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
            @change="loadPartners"
          >
            <option value="all">All Status</option>
            <option value="approved">Approved</option>
            <option value="pending">Pending</option>
            <option value="rejected">Rejected</option>
          </select>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Sort By</label>
          <select
            v-model="sortBy"
            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
            @change="loadPartners"
          >
            <option value="created_at">Date Created</option>
            <option value="company_name">Company Name</option>
            <option value="approved_at">Approval Date</option>
          </select>
        </div>
      </div>
    </div>

    <!-- Partners List -->
    <div v-if="loading" class="flex justify-center items-center py-12">
      <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-indigo-600"></div>
      <span class="ml-2 text-gray-600">Loading partners...</span>
    </div>

    <div v-else-if="partners.data && partners.data.length > 0" class="space-y-4">
      <div
        v-for="partner in partners.data"
        :key="partner.id"
        class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow duration-200"
      >
        <div class="flex items-start justify-between">
          <!-- Partner Info -->
          <div class="flex items-center space-x-4">
            <!-- Logo -->
            <div class="w-12 h-12 bg-indigo-100 rounded-lg flex items-center justify-center">
              <img
                v-if="partner.logo"
                :src="partner.logo.startsWith('http') ? partner.logo : `/storage/${partner.logo}`"
                :alt="partner.company_name"
                class="w-12 h-12 rounded-lg object-cover"
              />
              <span v-else class="text-lg font-semibold text-indigo-600">
                {{ partner.company_name.charAt(0) }}
              </span>
            </div>

            <!-- Details -->
            <div>
              <div class="flex items-center space-x-3">
                <h3 class="text-lg font-semibold text-gray-900">{{ partner.company_name }}</h3>
                <span 
                  class="px-2 py-1 text-xs font-medium rounded-full"
                  :class="getStatusBadgeClass(partner.status)"
                >
                  {{ partner.status }}
                </span>
              </div>
              <p class="text-sm text-gray-600">Contact: {{ partner.contact_name }}</p>
              <p class="text-sm text-gray-600">Email: {{ partner.email }}</p>
              <p class="text-sm text-gray-600">Phone: {{ partner.phone }}</p>
            </div>
          </div>

          <!-- Actions -->
          <div class="flex items-center space-x-2">
            <button
              @click="viewDetails(partner)"
              class="text-indigo-600 hover:text-indigo-900 text-sm font-medium"
            >
              View Details
            </button>
            <button
              @click="editPartner(partner)"
              class="text-blue-600 hover:text-blue-900 text-sm font-medium"
            >
              Edit
            </button>
            <button
              @click="deletePartner(partner)"
              class="text-red-600 hover:text-red-900 text-sm font-medium"
            >
              Delete
            </button>
          </div>
        </div>

        <!-- Partner Stats -->
        <div class="mt-4 grid grid-cols-3 gap-4 pt-4 border-t border-gray-200">
          <div class="text-center">
            <div class="flex items-center justify-center mb-1">
              <svg class="w-4 h-4 text-purple-600 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
              </svg>
              <span class="text-lg font-semibold text-purple-600">{{ partner.active_offers || 0 }}</span>
            </div>
            <p class="text-xs text-gray-600">active offers</p>
          </div>

          <div class="text-center">
            <div class="flex items-center justify-center mb-1">
              <svg class="w-4 h-4 text-green-600 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
              </svg>
              <span class="text-lg font-semibold text-green-600">{{ partner.total_redemptions || 0 }}</span>
            </div>
            <p class="text-xs text-gray-600">miles redeemed</p>
          </div>

          <div class="text-center">
            <div class="flex items-center justify-center mb-1">
              <svg class="w-4 h-4 text-gray-600 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
              </svg>
              <span class="text-lg font-semibold text-gray-600">{{ formatDate(partner.approved_at || partner.created_at) }}</span>
            </div>
            <p class="text-xs text-gray-600">{{ partner.approved_at ? 'Approved' : 'Created' }}</p>
          </div>
        </div>

        <!-- Approval Actions for Pending Partners -->
        <div v-if="partner.status === 'pending'" class="mt-4 pt-4 border-t border-gray-200">
          <div class="flex space-x-3">
            <button
              @click="approvePartner(partner)"
              class="flex-1 bg-green-600 text-white py-2 px-4 rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 text-sm font-medium"
            >
              Approve Partner
            </button>
            <button
              @click="rejectPartner(partner)"
              class="flex-1 bg-red-600 text-white py-2 px-4 rounded-md hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 text-sm font-medium"
            >
              Reject Partner
            </button>
          </div>
        </div>
      </div>
    </div>

    <div v-else class="text-center py-12">
      <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
      </svg>
      <h3 class="mt-2 text-sm font-medium text-gray-900">No partners found</h3>
      <p class="mt-1 text-sm text-gray-500">Get started by adding your first partner company.</p>
      <div class="mt-6">
        <a
          href="/admin/partners/create"
          class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700"
        >
          <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
          </svg>
          Add New Partner
        </a>
      </div>
    </div>

    <!-- Pagination -->
    <div v-if="partners.data && partners.data.length > 0 && partners.last_page > 1" class="mt-8 flex justify-center">
      <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px">
        <button
          @click="goToPage(partners.current_page - 1)"
          :disabled="partners.current_page === 1"
          class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
        >
          <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd"/>
          </svg>
        </button>
        
        <span class="relative inline-flex items-center px-4 py-2 border border-gray-300 bg-white text-sm font-medium text-gray-700">
          Page {{ partners.current_page }} of {{ partners.last_page }}
        </span>
        
        <button
          @click="goToPage(partners.current_page + 1)"
          :disabled="partners.current_page === partners.last_page"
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
  name: 'PartnerManagementFocused',
  components: {
    AdminLayout
  },
  setup() {
    const loading = ref(false)
    const partners = ref({ data: [], current_page: 1, last_page: 1 })
    const statistics = ref({})
    
    const searchQuery = ref('')
    const statusFilter = ref('all')
    const sortBy = ref('created_at')

    const loadPartners = async (page = 1) => {
      loading.value = true
      try {
        const params = {
          page,
          search: searchQuery.value,
          status: statusFilter.value,
          sort_by: sortBy.value,
          per_page: 15
        }

        const response = await axios.get('/api/admin/partners', { params })
        partners.value = response.data
      } catch (error) {
        console.error('Error loading partners:', error)
        alert('Failed to load partners')
      } finally {
        loading.value = false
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

    const debouncedSearch = (() => {
      let timeout
      return () => {
        clearTimeout(timeout)
        timeout = setTimeout(() => loadPartners(), 500)
      }
    })()

    const goToPage = (page) => {
      loadPartners(page)
    }

    const approvePartner = async (partner) => {
      try {
        await axios.post(`/api/admin/partners/${partner.id}/approve`)
        loadPartners()
        loadStatistics()
        alert('Partner approved successfully')
      } catch (error) {
        console.error('Error approving partner:', error)
        alert('Failed to approve partner')
      }
    }

    const rejectPartner = async (partner) => {
      const confirmed = await (window.AppConfirm
        ? window.AppConfirm(`Are you sure you want to reject ${partner.company_name}?`)
        : Promise.resolve(false))
      if (!confirmed) return
      
      try {
        await axios.post(`/api/admin/partners/${partner.id}/reject`)
        loadPartners()
        loadStatistics()
        alert('Partner rejected successfully')
      } catch (error) {
        console.error('Error rejecting partner:', error)
        alert('Failed to reject partner')
      }
    }

    const approveAllPending = async () => {
      const confirmed = await (window.AppConfirm
        ? window.AppConfirm('Are you sure you want to approve all pending partners?')
        : Promise.resolve(false))
      if (!confirmed) return
      
      try {
        const pendingPartners = partners.value.data.filter(p => p.status === 'pending')
        for (const partner of pendingPartners) {
          await axios.post(`/api/admin/partners/${partner.id}/approve`)
        }
        loadPartners()
        loadStatistics()
        alert('All pending partners approved successfully')
      } catch (error) {
        console.error('Error approving all partners:', error)
        alert('Failed to approve all partners')
      }
    }

    const viewDetails = (partner) => {
      // Navigate to partner details page or open modal
      window.location.href = `/admin/partners/${partner.id}`
    }

    const editPartner = (partner) => {
      window.location.href = `/admin/partners/${partner.id}/edit`
    }

    const deletePartner = async (partner) => {
      const confirmed = await (window.AppConfirm
        ? window.AppConfirm(`Are you sure you want to delete ${partner.company_name}? This action cannot be undone.`)
        : Promise.resolve(false))
      if (!confirmed) return
      
      try {
        await axios.delete(`/api/admin/partners/${partner.id}`)
        loadPartners()
        loadStatistics()
        alert('Partner deleted successfully')
      } catch (error) {
        console.error('Error deleting partner:', error)
        alert('Failed to delete partner')
      }
    }

    const getStatusBadgeClass = (status) => {
      switch (status) {
        case 'approved':
          return 'bg-green-100 text-green-800'
        case 'pending':
          return 'bg-yellow-100 text-yellow-800'
        case 'rejected':
          return 'bg-red-100 text-red-800'
        default:
          return 'bg-gray-100 text-gray-800'
      }
    }

    const formatDate = (date) => {
      if (!date) return 'N/A'
      return new Date(date).toLocaleDateString()
    }

    const handlePageChange = (pageName) => {
      console.log('Page changed to:', pageName)
    }

    onMounted(() => {
      loadPartners()
      loadStatistics()
    })

    return {
      loading,
      partners,
      statistics,
      searchQuery,
      statusFilter,
      sortBy,
      loadPartners,
      debouncedSearch,
      goToPage,
      approvePartner,
      rejectPartner,
      approveAllPending,
      viewDetails,
      editPartner,
      deletePartner,
      getStatusBadgeClass,
      formatDate,
      handlePageChange
    }
  }
}
</script>

<style scoped>
/* Component-specific styles */
</style>
