<template>
  <AdminLayout>
    <div class="space-y-6">
      <!-- Header -->
      <div class="flex justify-between items-center">
        <div>
          <h1 class="text-2xl font-bold text-gray-900">Contract Management</h1>
          <p class="mt-1 text-sm text-gray-600">Review and approve vendor contracts</p>
        </div>
        <div class="flex items-center space-x-4">
          <div class="flex rounded-md shadow-sm">
            <button 
              @click="activeTab = 'pending'"
              :class="[
                'px-4 py-2 text-sm font-medium rounded-l-md border',
                activeTab === 'pending' 
                  ? 'bg-blue-50 text-blue-700 border-blue-500 z-10' 
                  : 'bg-white text-gray-500 border-gray-300 hover:text-gray-700'
              ]"
            >
              Pending ({{ stats.pending }})
            </button>
            <button 
              @click="activeTab = 'approved'"
              :class="[
                'px-4 py-2 text-sm font-medium border-t border-b',
                activeTab === 'approved' 
                  ? 'bg-blue-50 text-blue-700 border-blue-500 z-10' 
                  : 'bg-white text-gray-500 border-gray-300 hover:text-gray-700'
              ]"
            >
              Approved ({{ stats.approved }})
            </button>
            <button 
              @click="activeTab = 'rejected'"
              :class="[
                'px-4 py-2 text-sm font-medium rounded-r-md border',
                activeTab === 'rejected' 
                  ? 'bg-blue-50 text-blue-700 border-blue-500 z-10' 
                  : 'bg-white text-gray-500 border-gray-300 hover:text-gray-700'
              ]"
            >
              Rejected ({{ stats.rejected }})
            </button>
          </div>
        </div>
      </div>

      <!-- Stats Cards -->
      <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white overflow-hidden shadow rounded-lg">
          <div class="p-5">
            <div class="flex items-center">
              <div class="flex-shrink-0">
                <div class="w-8 h-8 bg-yellow-100 rounded-md flex items-center justify-center">
                  <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                  </svg>
                </div>
              </div>
              <div class="ml-5 w-0 flex-1">
                <dl>
                  <dt class="text-sm font-medium text-gray-500 truncate">Pending Review</dt>
                  <dd class="text-lg font-medium text-gray-900">{{ stats.pending }}</dd>
                </dl>
              </div>
            </div>
          </div>
        </div>

        <div class="bg-white overflow-hidden shadow rounded-lg">
          <div class="p-5">
            <div class="flex items-center">
              <div class="flex-shrink-0">
                <div class="w-8 h-8 bg-green-100 rounded-md flex items-center justify-center">
                  <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                  </svg>
                </div>
              </div>
              <div class="ml-5 w-0 flex-1">
                <dl>
                  <dt class="text-sm font-medium text-gray-500 truncate">Approved</dt>
                  <dd class="text-lg font-medium text-gray-900">{{ stats.approved }}</dd>
                </dl>
              </div>
            </div>
          </div>
        </div>

        <div class="bg-white overflow-hidden shadow rounded-lg">
          <div class="p-5">
            <div class="flex items-center">
              <div class="flex-shrink-0">
                <div class="w-8 h-8 bg-red-100 rounded-md flex items-center justify-center">
                  <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                  </svg>
                </div>
              </div>
              <div class="ml-5 w-0 flex-1">
                <dl>
                  <dt class="text-sm font-medium text-gray-500 truncate">Rejected</dt>
                  <dd class="text-lg font-medium text-gray-900">{{ stats.rejected }}</dd>
                </dl>
              </div>
            </div>
          </div>
        </div>

        <div class="bg-white overflow-hidden shadow rounded-lg">
          <div class="p-5">
            <div class="flex items-center">
              <div class="flex-shrink-0">
                <div class="w-8 h-8 bg-blue-100 rounded-md flex items-center justify-center">
                  <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                  </svg>
                </div>
              </div>
              <div class="ml-5 w-0 flex-1">
                <dl>
                  <dt class="text-sm font-medium text-gray-500 truncate">Total Contracts</dt>
                  <dd class="text-lg font-medium text-gray-900">{{ stats.total }}</dd>
                </dl>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Contracts Table -->
      <div class="bg-white shadow overflow-hidden sm:rounded-md">
        <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
          <h3 class="text-lg leading-6 font-medium text-gray-900">
            {{ activeTab.charAt(0).toUpperCase() + activeTab.slice(1) }} Contracts
          </h3>
        </div>
        
        <div v-if="loading" class="p-6 text-center">
          <div class="inline-flex items-center px-4 py-2 font-semibold leading-6 text-sm shadow rounded-md text-gray-500 bg-white">
            <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            Loading contracts...
          </div>
        </div>

        <ul v-else-if="filteredContracts.length > 0" class="divide-y divide-gray-200">
          <li v-for="contract in filteredContracts" :key="contract.id" class="px-4 py-4 hover:bg-gray-50">
            <div class="flex items-center justify-between">
              <div class="flex items-center space-x-4">
                <div class="flex-shrink-0">
                  <div :class="[
                    'w-10 h-10 rounded-full flex items-center justify-center text-white text-sm font-medium',
                    getStatusColor(contract.status)
                  ]">
                    {{ contract.vendor.business_name.substring(0, 2).toUpperCase() }}
                  </div>
                </div>
                <div class="flex-1 min-w-0">
                  <p class="text-sm font-medium text-gray-900 truncate">
                    {{ contract.vendor.business_name }}
                  </p>
                  <p class="text-sm text-gray-500 truncate">
                    {{ contract.vendor.contact_name }} • {{ contract.vendor.email }}
                  </p>
                  <div class="mt-1 flex items-center space-x-4 text-xs text-gray-500">
                    <span>Created: {{ formatDate(contract.created_at) }}</span>
                    <span v-if="contract.terms_accepted_at">Terms accepted: {{ formatDate(contract.terms_accepted_at) }}</span>
                    <span v-if="contract.signed_pdf_path">Contract signed</span>
                  </div>
                </div>
              </div>
              
              <div class="flex items-center space-x-3">
                <span :class="[
                  'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium',
                  getStatusBadgeColor(contract.status)
                ]">
                  {{ contract.status.charAt(0).toUpperCase() + contract.status.slice(1) }}
                </span>
                
                <div class="flex items-center space-x-2">
                  <button
                    @click="viewContract(contract)"
                    class="text-blue-600 hover:text-blue-900 text-sm font-medium"
                  >
                    View
                  </button>
                  
                  <button
                    v-if="contract.signed_pdf_path && contract.status === 'under_review'"
                    @click="approveContract(contract)"
                    class="text-green-600 hover:text-green-900 text-sm font-medium"
                  >
                    Approve
                  </button>
                  
                  <button
                    v-if="contract.signed_pdf_path && contract.status === 'under_review'"
                    @click="showRejectModal(contract)"
                    class="text-red-600 hover:text-red-900 text-sm font-medium"
                  >
                    Reject
                  </button>
                </div>
              </div>
            </div>
          </li>
        </ul>
        
        <div v-else class="p-6 text-center text-gray-500">
          <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
          </svg>
          <p class="mt-2">No {{ activeTab }} contracts found</p>
        </div>
      </div>
    </div>

    <!-- Contract Details Modal -->
    <div v-if="selectedContract" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50" @click="closeModal">
      <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white" @click.stop>
        <div class="mt-3">
          <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-medium text-gray-900">Contract Details</h3>
            <button @click="closeModal" class="text-gray-400 hover:text-gray-600">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
              </svg>
            </button>
          </div>
          
          <div class="space-y-4">
            <div class="grid grid-cols-2 gap-4">
              <div>
                <label class="block text-sm font-medium text-gray-500">Business Name</label>
                <p class="mt-1 text-sm text-gray-900">{{ selectedContract.vendor.business_name }}</p>
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-500">Contact Person</label>
                <p class="mt-1 text-sm text-gray-900">{{ selectedContract.vendor.contact_name }}</p>
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-500">Email</label>
                <p class="mt-1 text-sm text-gray-900">{{ selectedContract.vendor.email }}</p>
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-500">Phone</label>
                <p class="mt-1 text-sm text-gray-900">{{ selectedContract.vendor.phone }}</p>
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-500">Commission Rate</label>
                <p class="mt-1 text-sm text-gray-900">{{ selectedContract.vendor.commission_rate }}%</p>
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-500">Status</label>
                <span :class="[
                  'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium',
                  getStatusBadgeColor(selectedContract.status)
                ]">
                  {{ selectedContract.status.charAt(0).toUpperCase() + selectedContract.status.slice(1) }}
                </span>
              </div>
            </div>
            
            <div>
              <label class="block text-sm font-medium text-gray-500">Contract URL</label>
              <div class="mt-1 flex items-center space-x-2">
                <input 
                  type="text" 
                  :value="getContractUrl(selectedContract.contract_token)"
                  readonly
                  class="flex-1 text-sm bg-gray-50 border border-gray-300 rounded-md px-3 py-2"
                >
                <button
                  @click="copyContractUrl(selectedContract.contract_token)"
                  class="text-blue-600 hover:text-blue-900 text-sm font-medium"
                >
                  Copy
                </button>
              </div>
            </div>
            
            <div v-if="selectedContract.signed_pdf_path" class="flex items-center space-x-4">
              <a 
                :href="`/admin/download-signed-contract/${selectedContract.id}`"
                target="_blank"
                class="text-blue-600 hover:text-blue-900 text-sm font-medium"
              >
                Download Signed Contract
              </a>
            </div>
          </div>
          
          <div class="mt-6 flex justify-end space-x-3">
            <button
              @click="closeModal"
              class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50"
            >
              Close
            </button>
            <button
              v-if="selectedContract.signed_contract_path && selectedContract.status === 'under_review'"
              @click="approveContract(selectedContract)"
              class="px-4 py-2 text-sm font-medium text-white bg-green-600 border border-transparent rounded-md hover:bg-green-700"
            >
              Approve Contract
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Reject Modal -->
    <div v-if="showRejectModalFlag" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50" @click="closeRejectModal">
      <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white" @click.stop>
        <div class="mt-3">
          <h3 class="text-lg font-medium text-gray-900 mb-4">Reject Contract</h3>
          
          <div class="mb-4">
            <label for="rejectionReason" class="block text-sm font-medium text-gray-700 mb-2">
              Reason for rejection
            </label>
            <textarea
              id="rejectionReason"
              v-model="rejectionReason"
              rows="3"
              class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm"
              placeholder="Please provide a reason for rejecting this contract..."
            ></textarea>
          </div>
          
          <div class="flex justify-end space-x-3">
            <button
              @click="closeRejectModal"
              class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50"
            >
              Cancel
            </button>
            <button
              @click="rejectContract"
              class="px-4 py-2 text-sm font-medium text-white bg-red-600 border border-transparent rounded-md hover:bg-red-700"
            >
              Reject Contract
            </button>
          </div>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script>
import AdminLayout from './AdminLayout.vue'

export default {
  name: 'ContractManagement',
  components: {
    AdminLayout
  },
  data() {
    return {
      contracts: [],
      loading: true,
      activeTab: 'pending',
      selectedContract: null,
      showRejectModalFlag: false,
      rejectionReason: '',
      contractToReject: null,
      stats: {
        pending: 0,
        approved: 0,
        rejected: 0,
        total: 0
      }
    }
  },
  computed: {
    filteredContracts() {
      return this.contracts.filter(contract => {
        if (this.activeTab === 'pending') {
          return ['pending', 'terms_accepted', 'under_review'].includes(contract.status)
        }
        return contract.status === this.activeTab
      })
    }
  },
  mounted() {
    this.fetchContracts()
  },
  methods: {
    async fetchContracts() {
      try {
        this.loading = true
        const response = await fetch('/api/admin/contracts', {
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
          }
        })
        
        if (response.ok) {
          const data = await response.json()
          this.contracts = data.contracts || []
          this.updateStats()
        } else {
          console.error('Failed to fetch contracts')
        }
      } catch (error) {
        console.error('Error fetching contracts:', error)
      } finally {
        this.loading = false
      }
    },
    
    updateStats() {
      this.stats = {
        pending: this.contracts.filter(c => ['pending', 'terms_accepted', 'under_review'].includes(c.status)).length,
        approved: this.contracts.filter(c => c.status === 'approved').length,
        rejected: this.contracts.filter(c => c.status === 'rejected').length,
        total: this.contracts.length
      }
    },
    
    getStatusColor(status) {
      const colors = {
        pending: 'bg-yellow-500',
        terms_accepted: 'bg-blue-500',
        under_review: 'bg-orange-500',
        approved: 'bg-green-500',
        rejected: 'bg-red-500'
      }
      return colors[status] || 'bg-gray-500'
    },
    
    getStatusBadgeColor(status) {
      const colors = {
        pending: 'bg-yellow-100 text-yellow-800',
        terms_accepted: 'bg-blue-100 text-blue-800',
        under_review: 'bg-orange-100 text-orange-800',
        approved: 'bg-green-100 text-green-800',
        rejected: 'bg-red-100 text-red-800'
      }
      return colors[status] || 'bg-gray-100 text-gray-800'
    },
    
    formatDate(dateString) {
      return new Date(dateString).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric'
      })
    },
    
    viewContract(contract) {
      this.selectedContract = contract
    },
    
    closeModal() {
      this.selectedContract = null
    },
    
    getContractUrl(token) {
      return `${window.location.origin}/contract/${token}`
    },
    
    async copyContractUrl(token) {
      const url = this.getContractUrl(token)
      try {
        await navigator.clipboard.writeText(url)
        // You can add a toast notification here
        alert('Contract URL copied to clipboard!')
      } catch (error) {
        console.error('Failed to copy URL:', error)
      }
    },
    
    async approveContract(contract) {
      try {
        const response = await fetch(`/api/admin/contracts/${contract.id}/approve`, {
          method: 'PUT',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
          }
        })
        
        if (response.ok) {
          // Refresh contracts
          await this.fetchContracts()
          this.closeModal()
          alert('Contract approved successfully!')
        } else {
          alert('Failed to approve contract')
        }
      } catch (error) {
        console.error('Error approving contract:', error)
        alert('Error approving contract')
      }
    },
    
    showRejectModal(contract) {
      this.contractToReject = contract
      this.showRejectModalFlag = true
      this.rejectionReason = ''
    },
    
    closeRejectModal() {
      this.showRejectModalFlag = false
      this.contractToReject = null
      this.rejectionReason = ''
    },
    
    async rejectContract() {
      if (!this.rejectionReason.trim()) {
        alert('Please provide a reason for rejection')
        return
      }
      
      try {
        const response = await fetch(`/api/admin/contracts/${this.contractToReject.id}/reject`, {
          method: 'PUT',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
          },
          body: JSON.stringify({
            reason: this.rejectionReason
          })
        })
        
        if (response.ok) {
          // Refresh contracts
          await this.fetchContracts()
          this.closeRejectModal()
          this.closeModal()
          alert('Contract rejected successfully!')
        } else {
          alert('Failed to reject contract')
        }
      } catch (error) {
        console.error('Error rejecting contract:', error)
        alert('Error rejecting contract')
      }
    }
  }
}
</script>