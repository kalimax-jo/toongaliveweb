<template>
  <AdminLayout 
    :pageTitle="pageTitle"
    :pageDescription="pageDescription"
    activePage="Vendor Management"
  >
    <!-- Header Actions -->
    <template #headerActions>
      <button 
        @click="goBack"
        class="px-4 py-2 bg-gray-600 text-white text-sm font-medium rounded-md hover:bg-gray-700 mr-2"
      >
        <i class="fas fa-arrow-left mr-2"></i>Back to Vendors
      </button>
      <button 
        @click="saveVendor"
        :disabled="isSaving"
        class="px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-md hover:bg-green-700 disabled:opacity-50"
      >
        <i class="fas fa-save mr-2"></i>{{ isSaving ? 'Saving...' : 'Save Vendor' }}
      </button>
    </template>

    <!-- Loading State -->
    <div v-if="isLoading" class="flex justify-center items-center py-12">
      <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600"></div>
    </div>

    <!-- Form Content -->
    <div v-else class="max-w-4xl mx-auto">
      <div class="bg-white rounded-lg shadow-lg overflow-hidden">
        <form @submit.prevent="saveVendor">
          <!-- Basic Information -->
          <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">Basic Information</h3>
          </div>
          
      <div class="p-6 space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Assign User *</label>
                <select v-model="vendorForm.user_id" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                  <option value="">-- Select User --</option>
                  <option v-for="u in users" :key="u.id" :value="String(u.id)">{{ u.name }} ({{ u.email }})</option>
                </select>
                <p class="text-xs text-gray-500 mt-1">Choose an existing user or create a new one below.</p>
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Or Create New User</label>
                <div class="space-y-2">
                  <input v-model="vendorForm.new_user_name" type="text" placeholder="Full name" class="w-full px-3 py-2 border border-gray-300 rounded-md" />
                  <input v-model="vendorForm.new_user_email" type="email" placeholder="Email" class="w-full px-3 py-2 border border-gray-300 rounded-md" />
                  <input v-model="vendorForm.new_user_password" type="password" placeholder="Password (min 8 chars)" class="w-full px-3 py-2 border border-gray-300 rounded-md" />
                </div>
                <p class="text-xs text-gray-500 mt-1">If you fill these, a new vendor user will be created and linked.</p>
              </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Business Name *</label>
                <input 
                  v-model="vendorForm.business_name"
                  type="text" 
                  required
                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                  placeholder="Enter business name"
                />
              </div>
              
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Contact Name *</label>
                <input 
                  v-model="vendorForm.contact_name"
                  type="text" 
                  required
                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                  placeholder="Enter contact person name"
                />
              </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Email Address *</label>
                <input 
                  v-model="vendorForm.email"
                  type="email" 
                  required
                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                  placeholder="Enter email address"
                />
              </div>
              
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Phone Number</label>
                <input 
                  v-model="vendorForm.phone"
                  type="tel" 
                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                  placeholder="Enter phone number"
                />
              </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Categories *</label>
                <div class="space-y-2 max-h-40 overflow-y-auto border border-gray-300 rounded-md p-3">
                  <div v-for="category in categories" :key="category.id" class="flex items-center">
                    <input 
                      :id="`category-${category.id}`"
                      type="checkbox"
                      :value="category.id"
                      v-model="vendorForm.category_ids"
                      class="mr-2 h-4 w-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500"
                    />
                    <label 
                      :for="`category-${category.id}`"
                      class="text-sm text-gray-700 cursor-pointer flex-1"
                    >
                      {{ category.name }}
                      <span class="text-gray-500 text-xs">({{ category.default_commission_rate }}%)</span>
                    </label>
                  </div>
                </div>
                <p class="text-xs text-gray-500 mt-1">Select one or more categories for this vendor</p>
              </div>
              
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Primary Category</label>
                <select 
                  v-model="vendorForm.primary_category_id"
                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
                  <option value="">Select Primary Category</option>
                  <option 
                    v-for="categoryId in vendorForm.category_ids" 
                    :key="categoryId" 
                    :value="categoryId"
                  >
                    {{ categories.find(c => c.id == categoryId)?.name }}
                  </option>
                </select>
                <p class="text-xs text-gray-500 mt-1">Primary category for main classification</p>
              </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Legacy Category (Backward Compatibility)</label>
                <select 
                  v-model="vendorForm.category_id"
                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
                  <option value="">Select Legacy Category</option>
                  <option v-for="category in categories" :key="category.id" :value="category.id">
                    {{ category.name }}
                  </option>
                </select>
                <p class="text-xs text-gray-500 mt-1">For backward compatibility with existing system</p>
              </div>
              
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                <select 
                  v-model="vendorForm.status"
                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
                  <option value="pending">Pending</option>
                  <option value="approved">Approved</option>
                  <option value="rejected">Rejected</option>
                </select>
              </div>
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Business Address</label>
              <textarea 
                v-model="vendorForm.address"
                rows="3"
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                placeholder="Enter business address"
              ></textarea>
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Business Description</label>
              <textarea 
                v-model="vendorForm.description"
                rows="4"
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                placeholder="Describe the business and services offered"
              ></textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Website URL</label>
                <input 
                  v-model="vendorForm.website"
                  type="url" 
                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                  placeholder="https://example.com"
                />
              </div>
              
              <div>
              
                <input 
                  v-model="vendorForm.commission_rate"
                  type="number" 
                  min="0"
                  max="100"
                  step="0.1"
                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                  placeholder="15.0"
                />
              </div>
            </div>
          </div>

          <!-- Form Actions -->
          <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex justify-end space-x-3">
            <button 
              type="button"
              @click="goBack"
              class="px-4 py-2 text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50"
            >
              Cancel
            </button>
            <button 
              type="submit"
              :disabled="isSaving"
              class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 disabled:opacity-50"
            >
              {{ isSaving ? 'Saving...' : (isEditing ? 'Update Vendor' : 'Create Vendor') }}
            </button>
          </div>
        </form>
      </div>
    </div>
  </AdminLayout>
</template>

<script>
import { ref, onMounted, computed } from 'vue'
import AdminLayout from './AdminLayout.vue'
import { useSettings } from '../composables/useSettings.js'

export default {
  name: 'VendorForm',
  components: {
    AdminLayout
  },
  props: {
    vendorId: {
      type: [String, Number],
      default: null
    }
  },
  setup(props) {
    const { siteSettings, initializeFromWindow } = useSettings()

    // Computed properties
    const isEditing = computed(() => !!props.vendorId)
    const pageTitle = computed(() => 
      `${isEditing.value ? 'Edit' : 'Add'} Vendor - ${siteSettings.value.site_name || 'Toonga'}`
    )
    const pageDescription = computed(() => 
      `${isEditing.value ? 'Edit' : 'Add'} vendor information and settings`
    )

    // Reactive data
    const isLoading = ref(false)
    const isSaving = ref(false)
    const categories = ref([])
    
    const vendorForm = ref({
      id: null,
      business_name: '',
      contact_name: '',
      email: '',
      phone: '',
      user_id: '',
      new_user_name: '',
      new_user_email: '',
      new_user_password: '',
      category_id: '', // Legacy single category
      category_ids: [], // New multiple categories
      primary_category_id: '', // Primary category from selected categories
      address: '',
      description: '',
      website: '',
      commission_rate: 15,
      status: 'pending'
    })

    const users = ref([])

    // Load categories
    const loadCategories = async () => {
      try {
        const response = await fetch('/api/admin/categories', {
          headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
          },
          credentials: 'same-origin'
        })

        if (response.ok) {
          const data = await response.json()
          categories.value = data.categories || []
        }
      } catch (error) {
        console.error('Failed to load categories:', error)
      }
    }

    // Load vendor data for editing
    const loadVendor = async () => {
      if (!props.vendorId) return

      try {
        isLoading.value = true
        const response = await fetch(`/api/admin/vendors/${props.vendorId}`, {
          headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
          },
          credentials: 'same-origin'
        })

        if (response.ok) {
          const data = await response.json()
          const vendor = data.vendor
          
          vendorForm.value = {
            id: vendor.id,
            business_name: vendor.business_name || '',
            contact_name: vendor.contact_name || '',
            email: vendor.email || '',
            phone: vendor.phone || '',
            user_id: vendor.user_id ? String(vendor.user_id) : '',
            new_user_name: '',
            new_user_email: '',
            new_user_password: '',
            category_id: vendor.category_id || '',
            category_ids: vendor.categories ? vendor.categories.map(c => c.id) : [],
            primary_category_id: vendor.categories ? vendor.categories.find(c => c.pivot.is_primary)?.id || '' : '',
            address: vendor.address || '',
            description: vendor.description || '',
            website: vendor.website || '',
            commission_rate: vendor.commission_rate || 15,
            status: vendor.status || 'pending'
          }
        } else {
          alert('Failed to load vendor data')
          goBack()
        }
      } catch (error) {
        console.error('Failed to load vendor:', error)
        alert('Failed to load vendor data')
        goBack()
      } finally {
        isLoading.value = false
      }
    }

    const loadUsers = async () => {
      try {
        const res = await fetch('/api/admin/users', { headers: { 'Accept': 'application/json' }, credentials: 'same-origin' })
        if (res.ok) {
          const data = await res.json()
          const list = data.users || []
          // Only show users with vendor role
          users.value = list.filter(u => String(u.role).toLowerCase() === 'vendor')
        }
      } catch (e) { console.error('Failed to load users', e) }
    }

    // Save vendor
    const saveVendor = async () => {
      try {
        isSaving.value = true
        
        const url = isEditing.value 
          ? `/api/admin/vendors/${props.vendorId}` 
          : '/api/admin/vendors'
        
        const method = isEditing.value ? 'PUT' : 'POST'

        // Backward compatibility: ensure legacy category_id is set when possible
        if (!vendorForm.value.category_id) {
          vendorForm.value.category_id = vendorForm.value.primary_category_id || (vendorForm.value.category_ids && vendorForm.value.category_ids.length ? vendorForm.value.category_ids[0] : vendorForm.value.category_id)
        }

        const response = await fetch(url, {
          method: method,
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
            'X-Requested-With': 'XMLHttpRequest'
          },
          credentials: 'same-origin',
          body: JSON.stringify(vendorForm.value)
        })

        if (response.ok) {
          const result = await response.json()
          alert(`Vendor ${isEditing.value ? 'updated' : 'created'} successfully!`)
          goBack()
        } else {
          const errorData = await response.json()
          console.error('Save failed:', response.status, errorData)
          alert('Failed to save vendor: ' + (errorData.message || 'Unknown error'))
        }
      } catch (error) {
        console.error('Failed to save vendor:', error)
        alert('Failed to save vendor: ' + error.message)
      } finally {
        isSaving.value = false
      }
    }

    // Go back to vendors list
    const goBack = () => {
      window.location.href = '/admin/vendors'
    }

    // Initialize component
    onMounted(async () => {
      initializeFromWindow()
      await loadCategories()
      await loadUsers()
      if (isEditing.value) {
        await loadVendor()
      } else {
        isLoading.value = false
      }
    })

    return {
      pageTitle,
      pageDescription,
      isLoading,
      isSaving,
      isEditing,
      categories,
      vendorForm,
      users,
      saveVendor,
      goBack
    }
  }
}
</script>
