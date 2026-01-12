<template>
  <component :is="layoutComponent" v-bind="layoutProps">
    <!-- Header Actions -->
    <template #headerActions>
      <button 
        @click="goBack"
        class="px-4 py-2 bg-gray-600 text-white text-sm font-medium rounded-md hover:bg-gray-700 mr-2"
      >
        <i class="fa-solid fa-arrow-left mr-2"></i>Back to Vendors
      </button>
      <button 
        @click="saveVendor"
        :disabled="isSaving"
        class="px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-md hover:bg-green-700 disabled:opacity-50"
      >
        <i class="fa-solid fa-floppy-disk mr-2"></i>{{ isSaving ? 'Saving...' : (isSalesMode ? 'Submit Vendor' : 'Save Vendor') }}
      </button>
    </template>

    <!-- Loading State -->
    <div v-if="isLoading" class="flex justify-center items-center py-12">
      <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600"></div>
    </div>

    <!-- Form Content -->
    <div v-else class="max-w-4xl mx-auto">
      <div class="bg-white rounded-lg shadow-lg overflow-hidden">
        <form @submit.prevent="saveVendor" novalidate>
          <!-- Basic Information -->
          <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">Basic Information</h3>
          </div>
          
      <div class="p-6 space-y-6">
            <!-- Branding / Logo -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Vendor Logo</label>
              <div class="flex items-center gap-4">
                <div class="w-20 h-20 rounded overflow-hidden border bg-gray-50 flex items-center justify-center">
                  <img v-if="logoPreview || logoUrlResolved || vendorForm.logo" :src="logoPreview || normalizeImg(logoUrlResolved || vendorForm.logo)" alt="Logo preview" class="w-full h-full object-cover" />
                  <span v-else class="text-xs text-gray-400">No logo</span>
                </div>
                <div class="space-y-2">
                  <div>
                    <input type="file" accept="image/*" @change="onLogoChange" />
                    <p class="text-xs text-gray-500 mt-1">PNG/JPG up to 4MB. Square works best.</p>
                  </div>
                  <div>
                    <input 
                      v-model="logoUrlInput"
                      type="url"
                      placeholder="Or paste logo URL (http/https)"
                      class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                    />
                    <p class="text-xs text-gray-500 mt-1">If provided and no file selected, the URL will be used.</p>
                  </div>
                </div>
              </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6" v-if="!isSalesMode">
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
                <div v-if="errors.business_name" class="text-xs text-red-600 mt-1">{{ errors.business_name[0] }}</div>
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
                <div v-if="errors.contact_name" class="text-xs text-red-600 mt-1">{{ errors.contact_name[0] }}</div>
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
                <div v-if="errors.email" class="text-xs text-red-600 mt-1">{{ errors.email[0] }}</div>
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Phone Number</label>
                <input 
                  v-model="vendorForm.phone"
                  type="tel" 
                  required
                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                  placeholder="Enter phone number"
                />
                <div v-if="errors.phone" class="text-xs text-red-600 mt-1">{{ errors.phone[0] }}</div>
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
              
              <div v-if="!isSalesMode">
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
              <div v-else class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                <p class="text-sm text-gray-600">Sales submissions are automatically set to <span class="font-semibold text-yellow-600">Pending</span> until an admin approves them.</p>
              </div>
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Business Address</label>
              <textarea 
                v-model="vendorForm.address"
                rows="3"
                required
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                placeholder="Enter business address"
              ></textarea>
              <div v-if="errors.address" class="text-xs text-red-600 mt-1">{{ errors.address[0] }}</div>
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Business Description</label>
              <textarea 
                v-model="vendorForm.description"
                rows="4"
                required
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                placeholder="Describe the business and services offered"
              ></textarea>
              <div v-if="errors.description" class="text-xs text-red-600 mt-1">{{ errors.description[0] }}</div>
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
                <label class="block text-sm font-medium text-gray-700 mb-2">Commission Rate (%)</label>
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

          <!-- Payout Wallet (Mobile Money) -->
          <div class="px-6 py-4 border-t border-gray-200" v-if="!isSalesMode">
            <h3 class="text-lg font-medium text-gray-900">Payout Wallet (Mobile Money)</h3>
            <p class="text-sm text-gray-500 mt-1">Set the vendor's default mobile money number used for commission payouts.</p>
          </div>
          <div class="p-6 space-y-4" v-if="!isSalesMode">
            <div class="bg-blue-50 border border-blue-200 rounded-md p-4" v-if="isEditing">
              <div class="text-sm text-blue-900">
                <strong>Current default:</strong>
                <template v-if="currentPayout && currentPayout.account">
                  {{ currentPayout.account.provider ? currentPayout.account.provider.toUpperCase() + ' Â· ' : '' }}{{ currentPayout.account.phone }}
                </template>
                <template v-else>
                  No payout wallet set.
                </template>
              </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Provider</label>
                <select v-model="payout.provider" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                  <option value="">Select Provider</option>
                  <option value="mtn">MTN</option>
                  <option value="airtel">Airtel</option>
                </select>
              </div>
              <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">Mobile Number (Rwanda)</label>
                <input v-model="payout.phone" type="tel" placeholder="07XXXXXXXX or +2507XXXXXXXX" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" />
                <p class="text-xs text-gray-500 mt-1">Format: 07XXXXXXXX or +2507XXXXXXXX. This will be used for vendor payouts.</p>
              </div>
            </div>

            <div class="flex items-center justify-end">
              <button type="button" :disabled="!isEditing || isSavingPayout" @click="savePayout" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 disabled:opacity-50">
                {{ isSavingPayout ? 'Saving Wallet...' : (isEditing ? 'Save Payout Wallet' : 'Save after creating vendor') }}
              </button>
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
              {{ isSaving ? 'Saving...' : (isSalesMode ? 'Submit Vendor' : (isEditing ? 'Update Vendor' : 'Create Vendor')) }}
            </button>
          </div>
        </form>
      </div>
    </div>
  </component>
</template>

<script>
import { ref, onMounted, computed, watch } from 'vue'
import AdminLayout from './AdminLayout.vue'
import SalesLayout from './sales/SalesLayout.vue'
import { useSettings } from '../composables/useSettings.js'

export default {
  name: 'VendorForm',
  components: {
    AdminLayout,
    SalesLayout
  },
  props: {
    vendorId: {
      type: [String, Number],
      default: null
    },
    mode: {
      type: String,
      default: 'admin',
      validator: (value) => ['admin', 'sales'].includes(value)
    }
  },
  setup(props) {
    const { siteSettings, initializeFromWindow } = useSettings()

    // Computed properties
    const isEditing = computed(() => !!props.vendorId)
    const isSalesMode = computed(() => props.mode === 'sales')
    const pageTitle = computed(() => {
      if (isSalesMode.value) {
        return 'Onboard Vendor'
      }
      return `${isEditing.value ? 'Edit' : 'Add'} Vendor - ${siteSettings.value.site_name || 'Toonga'}`
    })
    const pageDescription = computed(() => {
      if (isSalesMode.value) {
        return 'Capture vendor details for review (admins must approve).'
      }
      return `${isEditing.value ? 'Edit' : 'Add'} vendor information and settings`
    })
    const layoutComponent = computed(() => (isSalesMode.value ? SalesLayout : AdminLayout))
    const layoutProps = computed(() => {
      if (isSalesMode.value) {
        return {
          pageTitle: pageTitle.value,
          pageDescription: pageDescription.value
        }
      }
      return {
        pageTitle: pageTitle.value,
        pageDescription: pageDescription.value,
        activePage: 'Vendor Management'
      }
    })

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
      logo: '',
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
    const logoFile = ref(null)
    const logoPreview = ref('')
    const logoUrlInput = ref('')
    const errors = ref({})
    const logoUrlResolved = computed(() => {
      const raw = String(logoUrlInput.value || '').trim()
      if (!raw) return ''
      if (/^https?:\/\//i.test(raw)) return raw
      if (/^www\./i.test(raw)) return `https://${raw}`
      return raw
    })

    const normalizeImg = (path) => {
      if (!path) return ''
      if (String(path).startsWith('http')) return path
      const p = String(path).replace(/^\/+/, '')
      return p.startsWith('storage/') ? `/${p}` : `/storage/${p}`
    }

    const onLogoChange = (ev) => {
      const file = ev.target.files && ev.target.files[0]
      if (!file) { logoFile.value = null; logoPreview.value = ''; return }
      logoFile.value = file
      // When a file is chosen, clear any URL input to avoid ambiguity
      if (logoUrlInput && logoUrlInput.value) { logoUrlInput.value = '' }
      const reader = new FileReader()
      reader.onload = (e) => { logoPreview.value = e.target.result }
      reader.readAsDataURL(file)
    }
    // When a URL is typed, clear any selected file so preview prefers URL
    watch(logoUrlInput, (val) => {
      if (val && val.trim() !== '') {
        logoFile.value = null
        logoPreview.value = ''
      }
    })
    const currentPayout = ref(null)
    const payout = ref({ provider: '', phone: '', is_default: true })
    const isSavingPayout = ref(false)

    // Load categories
    const loadCategories = async () => {
      try {
        const endpoint = isSalesMode.value ? '/api/sales/categories' : '/api/admin/categories'
        const response = await fetch(endpoint, {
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
      if (!props.vendorId || isSalesMode.value) return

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
            logo: vendor.logo || '',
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
          // Pre-fill URL input if existing logo is an absolute URL
          if (vendor.logo && String(vendor.logo).startsWith('http')) {
            logoUrlInput.value = vendor.logo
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
      if (isSalesMode.value) {
        users.value = []
        return
      }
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
        errors.value = {}
        isSaving.value = true

        if (isSalesMode.value) {
          vendorForm.value.status = 'pending'
        }

        const baseEndpoint = isSalesMode.value ? '/api/sales/vendors' : '/api/admin/vendors'
        const url = isEditing.value
          ? `${baseEndpoint}/${props.vendorId}`
          : baseEndpoint

        // Always send as POST with method override to ensure file uploads work reliably in PHP
        const method = 'POST'

        // Backward compatibility: ensure legacy category_id is set when possible
        if (!vendorForm.value.category_id) {
          vendorForm.value.category_id =
            vendorForm.value.primary_category_id ||
            (vendorForm.value.category_ids && vendorForm.value.category_ids.length
              ? vendorForm.value.category_ids[0]
              : vendorForm.value.category_id)
        }

        // Build multipart form to support logo upload
        const form = new FormData()
        const data = vendorForm.value
        const payload = {
          business_name: data.business_name,
          contact_name: data.contact_name,
          email: data.email,
          phone: data.phone,
          category_id: data.category_id,
          primary_category_id: data.primary_category_id,
          address: data.address,
          description: data.description,
          website: data.website,
          commission_rate: data.commission_rate,
          status: data.status,
        }
        if (!isSalesMode.value) {
          payload.user_id = data.user_id
          payload.new_user_name = data.new_user_name
          payload.new_user_email = data.new_user_email
          payload.new_user_password = data.new_user_password
        }
        Object.entries(payload).forEach(([k, v]) => {
          if (v !== undefined && v !== null && v !== '') form.append(k, v)
        })
        if (Array.isArray(data.category_ids) && data.category_ids.length) {
          data.category_ids.forEach(id => form.append('category_ids[]', id))
        }
        if (isEditing.value) {
          form.append('_method', 'PUT')
        }
        if (logoFile && logoFile.value) {
          form.append('logo', logoFile.value)
        } else {
          const logoFromUrl = logoUrlResolved && logoUrlResolved.value ? logoUrlResolved.value.trim() : ''
          if (logoFromUrl) form.append('logo_url', logoFromUrl)
        }
        const response = await fetch(url, {
          method,
          headers: {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
            'X-Requested-With': 'XMLHttpRequest'
          },
          credentials: 'same-origin',
          body: form
        })

        if (response.ok) {
          await response.json()
          const successMessage = isSalesMode.value
            ? 'Vendor submitted for approval!'
            : `Vendor ${isEditing.value ? 'updated' : 'created'} successfully!`
          alert(successMessage)
          goBack()
        } else {
          const errorData = await response.json().catch(() => ({}))
          console.error('Save failed:', response.status, errorData)
          if (response.status === 422 && errorData?.errors) {
            errors.value = errorData.errors
            alert('Failed to save vendor: please fix the highlighted fields.')
          } else {
            alert('Failed to save vendor: ' + (errorData.message || 'Unknown error'))
          }
        }
      } catch (error) {
        console.error('Failed to save vendor:', error)
        alert('Failed to save vendor: ' + error.message)
      } finally {
        isSaving.value = false
      }
    }

    // Load current payout wallet (editing only)
    const loadPayout = async () => {
      if (!isEditing.value || isSalesMode.value) return
      try {
        const res = await fetch(`/api/admin/vendors/${props.vendorId}/payout-account`, {
          headers: { 'Accept': 'application/json' },
          credentials: 'same-origin'
        })
        if (res.ok) {
          currentPayout.value = await res.json()
        }
      } catch (e) { console.error('Failed to load payout account', e) }
    }

    // Save payout wallet for vendor
    const savePayout = async () => {
      if (!isEditing.value || isSalesMode.value) return
      if (!payout.value.phone) { alert('Please enter a mobile number.'); return }
      try {
        isSavingPayout.value = true
        const res = await fetch(`/api/admin/vendors/${props.vendorId}/payout-account`, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') || ''
          },
          credentials: 'same-origin',
          body: JSON.stringify(payout.value)
        })
        const data = await res.json()
        if (!res.ok) {
          throw new Error(data.message || data.error || 'Failed to save payout wallet')
        }
        alert('Payout wallet saved')
        currentPayout.value = { account: data.account, preferred_msisdn: data.preferred_msisdn }
      } catch (e) {
        console.error(e)
        alert(e.message)
      } finally {
        isSavingPayout.value = false
      }
    }

    // Go back to vendors list
    const goBack = () => {
      window.location.href = isSalesMode.value ? '/sales/vendors' : '/admin/vendors'
    }

    // Initialize component
    onMounted(async () => {
      initializeFromWindow()
      await loadCategories()
      await loadUsers()
      if (isEditing.value) {
        await loadVendor()
        await loadPayout()
      } else {
        isLoading.value = false
      }
    })

    return {
      pageTitle,
      pageDescription,
      layoutComponent,
      layoutProps,
      isLoading,
      isSaving,
      isEditing,
      isSalesMode,
      categories,
      vendorForm,
      errors,
      users,
      logoPreview,
      logoUrlInput,
      logoUrlResolved,
      normalizeImg,
      onLogoChange,
      currentPayout,
      payout,
      isSavingPayout,
      saveVendor,
      savePayout,
      goBack
    }
  }
}
</script>





