<template>
  <AdminLayout 
    :pageTitle="pageTitle"
    :pageDescription="pageDescription"
    activePage="Vendor Management"
    @page-changed="handlePageChange"
  >
    <!-- Header Actions Slot -->
    <template #headerActions>
      <button 
        @click="goToCreatePage"
        class="group px-4 py-2 bg-gradient-to-r from-green-600 to-green-700 text-white text-sm font-semibold rounded-lg hover:shadow-lg hover:scale-105 transition-all duration-200 mr-2 flex items-center gap-2"
      >
        <svg class="w-4 h-4 group-hover:rotate-90 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
        Add Vendor
      </button>
      <button 
        class="px-4 py-2 bg-white border-2 border-gray-300 text-gray-700 text-sm font-semibold rounded-lg hover:border-admin-green hover:bg-gray-50 transition-all duration-200 flex items-center gap-2"
        @click="refreshData"
      >
        <svg class="w-4 h-4 hover:rotate-180 transition-transform duration-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" /></svg>
        Refresh
      </button>
    </template>

    <!-- Loading State -->
    <div v-if="isLoading" class="flex justify-center items-center py-12">
      <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600"></div>
    </div>

    <!-- Main Content -->
    <div v-else>
      <!-- Statistics Cards -->
      <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3 mb-4">
        <div class="group bg-gradient-to-br from-white to-gray-50 rounded-xl shadow-sm hover:shadow-md border border-gray-200 p-4 transition-all duration-300 hover:scale-[1.05] cursor-pointer">
          <div class="text-xl font-bold text-admin-green mb-1">{{ statistics.total_vendors }}</div>
          <div class="text-sm text-gray-600">Total Vendors</div>
        </div>
        <div class="bg-white rounded-lg shadow p-4">
          <div class="text-xl font-bold text-orange-600 mb-1">{{ statistics.pending_vendors }}</div>
          <div class="text-sm text-gray-600">Pending Approval</div>
        </div>
        <div class="bg-white rounded-lg shadow p-4">
          <div class="text-xl font-bold text-admin-green mb-1">{{ statistics.approved_vendors }}</div>
          <div class="text-sm text-gray-600">Approved</div>
        </div>
        <div class="bg-white rounded-lg shadow p-4">
          <div class="text-xl font-bold text-red-600 mb-1">{{ statistics.rejected_vendors }}</div>
          <div class="text-sm text-gray-600">Rejected</div>
        </div>
        <div class="bg-white rounded-lg shadow p-4">
          <div class="text-xl font-bold text-gray-900 mb-1">{{ formatCurrency(statistics.total_revenue) }}</div>
          <div class="text-sm text-gray-600">Total Revenue</div>
        </div>
        <div class="bg-white rounded-lg shadow p-4">
          <div class="text-xl font-bold text-gray-700 mb-1">{{ formatCurrency(statistics.total_commission) }}</div>
          <div class="text-sm text-gray-600">Total Commission</div>
        </div>
      </div>

      <!-- Filters -->
      <div class="bg-white rounded-lg shadow mb-4 p-4">
        <div class="flex flex-wrap gap-4 items-center">
          <div class="flex-1 min-w-64">
            <input
              type="text"
              v-model="filters.search"
              @input="debouncedSearch"
              placeholder="Search by name, email, or business..."
              class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
            />
          </div>
          <div>
            <select 
              v-model="filters.status"
              @change="applyFilters"
              class="px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
            >
              <option value="">All Status</option>
              <option value="pending">Pending</option>
              <option value="approved">Approved</option>
              <option value="rejected">Rejected</option>
            </select>
          </div>
          <div>
            <select 
              v-model="filters.category"
              @change="applyFilters"
              class="px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
            >
              <option value="">All Categories</option>
              <option v-for="category in categories" :key="category.id" :value="category.id">
                {{ category.name }}
              </option>
            </select>
          </div>
        </div>
      </div>

      <!-- Vendors Table -->
      <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="overflow-x-auto">
          <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
              <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Vendor</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Contact</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Contract</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Commission</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Revenue</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Joined</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Wallet</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
              </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
              <tr v-for="vendor in vendors" :key="vendor.id" class="hover:bg-gray-50">
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="flex items-center">
                    <div class="h-10 w-10 rounded-full overflow-hidden bg-gray-100 mr-3 flex items-center justify-center">
                      <img v-if="vendor.logo_url || vendor.logo" :src="normalizeImg(vendor.logo_url || vendor.logo)" alt="Logo" class="h-full w-full object-cover" @error="onImgError" />
                      <span v-else class="text-[10px] text-gray-400">N/A</span>
                    </div>
                    <div>
                      <div class="text-sm font-medium text-gray-900">{{ vendor.business_name }}</div>
                      <div class="text-sm text-gray-500">{{ vendor.contact_name }}</div>
                    </div>
                  </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="text-sm text-gray-900">{{ vendor.email }}</div>
                  <div class="text-sm text-gray-500">{{ vendor.phone }}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="text-sm text-gray-900">
                    <!-- Primary category -->
                    <span v-if="vendor.category?.name" class="inline-block bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full mr-1 mb-1">
                      {{ vendor.category.name }} (Primary)
                    </span>
                    <!-- Additional categories -->
                    <span 
                      v-for="cat in vendor.categories?.filter(c => c.id !== vendor.category_id)" 
                      :key="cat.id"
                      class="inline-block bg-gray-100 text-gray-800 text-xs px-2 py-1 rounded-full mr-1 mb-1"
                    >
                      {{ cat.name }}
                    </span>
                    <!-- Fallback if no categories -->
                    <span v-if="!vendor.category?.name && (!vendor.categories || vendor.categories.length === 0)" class="text-gray-500">
                      N/A
                    </span>
                  </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <span :class="getStatusClass(vendor.status)" class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full">
                    {{ vendor.status.charAt(0).toUpperCase() + vendor.status.slice(1) }}
                  </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="flex items-center space-x-2">
                    <div>
                      <template v-if="vendor.contract">
                        <span :class="getContractStatusClass(vendor.contract.status)" class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full">
                          {{ getContractStatusText(vendor.contract.status) }}
                        </span>
                      </template>
                      <template v-else>
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">No Contract</span>
                      </template>
                    </div>

                    <!-- Download buttons based on contract status -->
                    <div v-if="vendor.contract" class="flex space-x-1">
                      <!-- Download unsigned PDF (available after terms accepted) -->
                      <template v-if="vendor.contract.status === 'terms_accepted' || vendor.contract.status === 'uploaded' || vendor.contract.status === 'under_review' || vendor.contract.status === 'approved'">
                        <a :href="`/contract/${vendor.contract.contract_token}/download-pdf`" 
                           target="_blank" 
                           class="text-xs text-blue-600 hover:text-blue-900 bg-blue-50 px-2 py-1 rounded"
                           title="Download unsigned contract PDF">
                          📄 PDF
                        </a>
                      </template>
                      
                      <!-- Download signed contract (available when uploaded) -->
                      <template v-if="vendor.contract.signed_pdf_path">
                        <a :href="`/admin/download-signed-contract/${vendor.contract.id}`" 
                           target="_blank" 
                           class="text-xs text-green-600 hover:text-green-900 bg-green-50 px-2 py-1 rounded"
                           title="Download signed contract">
                          ✓ Signed
                        </a>
                      </template>
                      
                      <!-- Contract link for pending contracts -->
                      <template v-if="vendor.contract.status === 'pending'">
                        <button @click="copyContractUrl(vendor.contract.contract_token)"
                                class="text-xs text-purple-600 hover:text-purple-900 bg-purple-50 px-2 py-1 rounded"
                                title="Copy contract link">
                          🔗 Link
                        </button>
                      </template>
                    </div>
                  </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                  {{ vendor.commission_rate }}%
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                  {{ formatCurrency(vendor.vendor_earnings || 0) }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ formatDate(vendor.created_at) }}</td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <span v-if="vendor.preferred_momo" class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Set</span>
                  <span v-else class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">Missing</span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                  <div class="flex space-x-2">
                    <button @click="viewVendor(vendor)" class="text-blue-600 hover:text-blue-900">View</button>
                    <button @click="goToEditPage(vendor)" class="text-indigo-600 hover:text-indigo-900">Edit</button>
                    <button @click="openPasswordModal(vendor)" class="text-amber-600 hover:text-amber-900">Password</button>
                    <button v-if="vendor.status === 'pending'" @click="approveVendor(vendor)" class="text-green-600 hover:text-green-900">Approve</button>
                    <button v-if="vendor.status === 'pending'" @click="rejectVendor(vendor)" class="text-red-600 hover:text-red-900">Reject</button>
                    <button @click="deleteVendor(vendor)" class="text-red-600 hover:text-red-900">Delete</button>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
        <div class="bg-white px-4 py-3 flex items-center justify-between border-t border-gray-200 sm:px-6">
          <div class="flex-1 flex justify-between sm:hidden">
            <button
              @click="changePage(pagination.current_page - 1)"
              :disabled="pagination.current_page <= 1"
              class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 disabled:opacity-50"
            >
              Previous
            </button>
            <button
              @click="changePage(pagination.current_page + 1)"
              :disabled="pagination.current_page >= pagination.last_page"
              class="ml-3 relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 disabled:opacity-50"
            >
              Next
            </button>
          </div>
          <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
            <div>
              <p class="text-sm text-gray-700">
                Showing
                <span class="font-medium">{{ ((pagination.current_page - 1) * pagination.per_page) + 1 }}</span>
                to
                <span class="font-medium">{{ Math.min(pagination.current_page * pagination.per_page, pagination.total) }}</span>
                of
                <span class="font-medium">{{ pagination.total }}</span>
                results
              </p>
            </div>
            <div>
              <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px" aria-label="Pagination">
                <button
                  @click="changePage(pagination.current_page - 1)"
                  :disabled="pagination.current_page <= 1"
                  class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50 disabled:opacity-50"
                >
                  <i class="fa-solid fa-chevron-left"></i>
                </button>
                <template v-for="page in Array.from({length: Math.min(5, pagination.last_page)}, (_, i) => i + Math.max(1, pagination.current_page - 2))" :key="page">
                  <button
                    v-if="page <= pagination.last_page"
                    @click="changePage(page)"
                    :class="[
                      'relative inline-flex items-center px-4 py-2 border text-sm font-medium',
                      page === pagination.current_page
                        ? 'z-10 bg-blue-50 border-blue-500 text-blue-600'
                        : 'bg-white border-gray-300 text-gray-500 hover:bg-gray-50'
                    ]"
                  >
                    {{ page }}
                  </button>
                </template>
                <button
                  @click="changePage(pagination.current_page + 1)"
                  :disabled="pagination.current_page >= pagination.last_page"
                  class="relative inline-flex items-center px-2 py-2 rounded-r-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50 disabled:opacity-50"
                >
                  <i class="fa-solid fa-chevron-right"></i>
                </button>
              </nav>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div v-if="passwordModalOpen" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 px-4">
      <div class="w-full max-w-md rounded-xl bg-white shadow-xl border border-gray-200">
        <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
          <div>
            <div class="text-sm text-gray-500">Update password</div>
            <div class="text-lg font-semibold text-gray-900">{{ passwordForm.vendorName }}</div>
          </div>
          <button @click="closePasswordModal" class="text-gray-400 hover:text-gray-600">
            <i class="fa-solid fa-xmark"></i>
          </button>
        </div>
        <div class="px-5 py-4 space-y-4">
          <div v-if="passwordError" class="text-sm text-red-600">{{ passwordError }}</div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">New password</label>
            <input
              v-model="passwordForm.password"
              type="password"
              class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-500"
              placeholder="Minimum 8 characters"
            />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Confirm password</label>
            <input
              v-model="passwordForm.passwordConfirmation"
              type="password"
              class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-500"
              placeholder="Repeat new password"
            />
          </div>
        </div>
        <div class="px-5 py-4 border-t border-gray-100 flex items-center justify-end gap-2">
          <button
            @click="closePasswordModal"
            class="px-4 py-2 rounded-md border border-gray-300 text-gray-700 text-sm font-medium hover:bg-gray-50"
            :disabled="passwordSaving"
          >
            Cancel
          </button>
          <button
            @click="submitPasswordUpdate"
            class="px-4 py-2 rounded-md bg-amber-500 text-black text-sm font-semibold hover:bg-amber-400 disabled:opacity-60"
            :disabled="passwordSaving"
          >
            {{ passwordSaving ? 'Saving...' : 'Save Password' }}
          </button>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script>
import { ref, onMounted, computed } from 'vue'
import AdminLayout from './AdminLayout.vue'
import { useSettings } from '../composables/useSettings.js'

export default {
  name: 'VendorManagementNew',
  components: {
    AdminLayout
  },
  setup() {
    const { siteSettings, fetchSettings, formatCurrency } = useSettings()

    // Computed properties for dynamic titles
    const pageTitle = computed(() => `Vendor Management - ${siteSettings.value.name || 'Toonga'}`)
    const pageDescription = computed(() => `Manage vendors and partnerships - ${siteSettings.value.description || 'Toonga Marketplace Admin'}`)
    
    const isLoading = ref(true)
    const vendors = ref([])
    const categories = ref([])
    const statistics = ref({
      total_vendors: 0,
      pending_vendors: 0,
      approved_vendors: 0,
      rejected_vendors: 0,
      total_revenue: 0,
      total_commission: 0
    })
    
    const pagination = ref({
      current_page: 1,
      last_page: 1,
      per_page: 15,
      total: 0
    })

    const filters = ref({
      search: '',
      status: '',
      category: ''
    })

    const passwordModalOpen = ref(false)
    const passwordSaving = ref(false)
    const passwordError = ref('')
    const passwordForm = ref({
      vendorId: null,
      vendorName: '',
      password: '',
      passwordConfirmation: ''
    })

    let searchTimeout = null

    // Image helpers
    const normalizeImg = (path) => {
      if (!path) return ''
      const str = String(path)
      if (str.startsWith('http://') || str.startsWith('https://')) return str
      const p = str.replace(/^\/+/, '')
      return p.startsWith('storage/') ? `/${p}` : `/storage/${p}`
    }
    const onImgError = (e) => { if (e && e.target) e.target.style.display = 'none' }

    // Fetch vendors
    const fetchVendors = async (page = 1) => {
      try {
        isLoading.value = true

        const response = await fetch('/api/admin/vendors-simple', {
          headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
          },
          credentials: 'same-origin'
        })

        if (response.ok) {
          const data = await response.json()
          vendors.value = data.vendors || []
          
          // Set simple statistics
          statistics.value = {
            total_vendors: data.vendors?.length || 0,
            pending_vendors: data.vendors?.filter(v => v.status === 'pending').length || 0,
            approved_vendors: data.vendors?.filter(v => v.status === 'approved').length || 0,
            rejected_vendors: data.vendors?.filter(v => v.status === 'rejected').length || 0,
            total_revenue: data.vendors?.reduce((sum, v) => sum + parseFloat(v.vendor_earnings || 0), 0) || 0,
            total_commission: data.vendors?.reduce((sum, v) => sum + parseFloat(v.commission_earned || 0), 0) || 0
          }
          
          // Simple pagination for all results
          pagination.value = {
            current_page: 1,
            last_page: 1,
            per_page: data.vendors?.length || 0,
            total: data.vendors?.length || 0
          }
        } else {
          console.error('Failed to fetch vendors:', response.status)
        }
      } catch (error) {
        console.error('Failed to fetch vendors:', error)
      } finally {
        isLoading.value = false
      }
    }

    // Fetch categories for filter dropdown
    const fetchCategories = async () => {
      try {
        const resp = await fetch('/api/admin/categories', {
          headers: { 'Accept': 'application/json' },
          credentials: 'same-origin'
        })
        if (resp.ok) {
          const data = await resp.json()
          categories.value = Array.isArray(data.categories) ? data.categories : []
        }
      } catch (e) {
        console.error('Failed to load categories', e)
      }
    }

    // Debounced search
    const debouncedSearch = () => {
      clearTimeout(searchTimeout)
      searchTimeout = setTimeout(() => {
        applyFilters()
      }, 500)
    }

    // Apply filters
    const applyFilters = () => {
      fetchVendors(1)
    }

    // Change page
    const changePage = (page) => {
      if (page >= 1 && page <= pagination.value.last_page) {
        fetchVendors(page)
      }
    }

    // Navigation functions
    const goToCreatePage = () => {
      window.location.href = '/admin/vendors/create'
    }

    const goToEditPage = (vendor) => {
      window.location.href = `/admin/vendors/${vendor.id}/edit`
    }

    // View vendor details
    const viewVendor = (vendor) => {
      // Navigate to vendor details page or open detailed modal
    }

    const openPasswordModal = (vendor) => {
      if (!vendor?.user_id && !vendor?.user?.id) {
        alert('This vendor has no user account assigned.')
        return
      }
      passwordError.value = ''
      passwordForm.value = {
        vendorId: vendor.id,
        vendorName: vendor.business_name || 'Vendor',
        password: '',
        passwordConfirmation: ''
      }
      passwordModalOpen.value = true
    }

    const closePasswordModal = () => {
      passwordModalOpen.value = false
      passwordError.value = ''
      passwordForm.value = {
        vendorId: null,
        vendorName: '',
        password: '',
        passwordConfirmation: ''
      }
    }

    const submitPasswordUpdate = async () => {
      if (!passwordForm.value.password || passwordForm.value.password.length < 8) {
        passwordError.value = 'Password must be at least 8 characters.'
        return
      }
      if (passwordForm.value.password !== passwordForm.value.passwordConfirmation) {
        passwordError.value = 'Passwords do not match.'
        return
      }

      passwordSaving.value = true
      passwordError.value = ''

      try {
        const response = await fetch(`/api/admin/vendors/${passwordForm.value.vendorId}/password`, {
          method: 'PUT',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
            'X-Requested-With': 'XMLHttpRequest'
          },
          credentials: 'same-origin',
          body: JSON.stringify({
            password: passwordForm.value.password,
            password_confirmation: passwordForm.value.passwordConfirmation
          })
        })

        if (response.ok) {
          closePasswordModal()
          alert('Vendor password updated.')
        } else {
          const data = await response.json().catch(() => ({}))
          passwordError.value = data.message || data.errors?.password?.[0] || 'Failed to update password.'
        }
      } catch (error) {
        console.error('Failed to update password:', error)
        passwordError.value = 'Failed to update password.'
      } finally {
        passwordSaving.value = false
      }
    }

    // Approve vendor
    const approveVendor = async (vendor) => {
      try {
        const response = await fetch(`/api/admin/vendors/${vendor.id}/approve`, {
          method: 'PUT',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
            'X-Requested-With': 'XMLHttpRequest'
          },
          credentials: 'same-origin'
        })

        if (response.ok) {
          fetchVendors()
        } else {
          const errorText = await response.text()
          alert('Failed to approve vendor: ' + errorText)
        }
      } catch (error) {
        console.error('Failed to approve vendor:', error)
        alert('Failed to approve vendor: ' + error.message)
      }
    }

    // Reject vendor
    const rejectVendor = async (vendor) => {
      try {
        const response = await fetch(`/api/admin/vendors/${vendor.id}/reject`, {
          method: 'PUT',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
            'X-Requested-With': 'XMLHttpRequest'
          },
          credentials: 'same-origin'
        })

        if (response.ok) {
          fetchVendors()
        } else {
          const errorText = await response.text()
          alert('Failed to reject vendor: ' + errorText)
        }
      } catch (error) {
        console.error('Failed to reject vendor:', error)
        alert('Failed to reject vendor: ' + error.message)
      }
    }

    // Delete vendor
    const deleteVendor = async (vendor) => {
      const ok = await window.AppConfirm?.(`Delete ${vendor.business_name}?`)
      if (!ok) return
      
      try {
        const response = await fetch(`/api/admin/vendors/${vendor.id}`, {
          method: 'DELETE',
          headers: {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
            'X-Requested-With': 'XMLHttpRequest'
          },
          credentials: 'same-origin'
        })

        if (response.ok) {
          fetchVendors()
        } else {
          const errorText = await response.text()
          alert('Failed to delete vendor: ' + errorText)
        }
      } catch (error) {
        console.error('Failed to delete vendor:', error)
        alert('Failed to delete vendor: ' + error.message)
      }
    }

    const copyContractUrl = async (token) => {
      const url = `${window.location.origin}/contract/${token}`
      try {
        await navigator.clipboard.writeText(url)
        alert('Contract URL copied to clipboard!')
      } catch (error) {
        console.error('Failed to copy URL:', error)
        // Fallback for older browsers
        const textArea = document.createElement('textarea')
        textArea.value = url
        document.body.appendChild(textArea)
        textArea.select()
        document.execCommand('copy')
        document.body.removeChild(textArea)
        alert('Contract URL copied to clipboard!')
      }
    }

    // Utility functions
    const getStatusClass = (status) => {
      switch (status) {
        case 'approved':
          return 'bg-green-100 text-green-800'
        case 'rejected':
          return 'bg-red-100 text-red-800'
        case 'pending':
          return 'bg-yellow-100 text-yellow-800'
        default:
          return 'bg-gray-100 text-gray-800'
      }
    }

    const getContractStatusClass = (status) => {
      switch (status) {
        case 'approved':
          return 'bg-green-100 text-green-800'
        case 'rejected':
          return 'bg-red-100 text-red-800'
        case 'under_review':
          return 'bg-orange-100 text-orange-800'
        case 'uploaded':
          return 'bg-purple-100 text-purple-800'
        case 'terms_accepted':
          return 'bg-blue-100 text-blue-800'
        case 'pending':
          return 'bg-yellow-100 text-yellow-800'
        default:
          return 'bg-gray-100 text-gray-800'
      }
    }

    const getContractStatusText = (status) => {
      switch (status) {
        case 'pending':
          return 'Contract Sent'
        case 'terms_accepted':
          return 'Terms Accepted'
        case 'uploaded':
          return 'Contract Uploaded'
        case 'under_review':
          return 'Under Review'
        case 'approved':
          return 'Approved'
        case 'rejected':
          return 'Rejected'
        default:
          return status
      }
    }

    const formatDate = (dateString) => {
      return new Date(dateString).toLocaleDateString()
    }

    const refreshData = () => {
      fetchVendors()
    }

    const handlePageChange = (pageName) => {
      // Handle page navigation if needed
    }

    // Load data on mount
    onMounted(async () => {
      await fetchSettings()
      fetchCategories()
      fetchVendors()
    })

    return {
      pageTitle,
      pageDescription,
      isLoading,
      vendors,
      categories,
      statistics,
      pagination,
      filters,
      handlePageChange,
      fetchVendors,
      fetchCategories,
      debouncedSearch,
      applyFilters,
      changePage,
      goToCreatePage,
      goToEditPage,
      viewVendor,
      approveVendor,
      rejectVendor,
      deleteVendor,
      openPasswordModal,
      closePasswordModal,
      submitPasswordUpdate,
      getStatusClass,
      getContractStatusClass,
      getContractStatusText,
      copyContractUrl,
      formatDate,
      formatCurrency,
      refreshData,
      normalizeImg,
      onImgError,
      passwordModalOpen,
      passwordSaving,
      passwordError,
      passwordForm
    }
  }
}
</script>
