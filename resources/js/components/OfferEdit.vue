<template>
  <AdminLayout 
    title="Edit Offer" 
    description="Update offer details and configuration"
    @page-changed="handlePageChange"
  >
    <!-- Breadcrumb -->
    <nav class="flex mb-6" aria-label="Breadcrumb">
      <ol class="inline-flex items-center space-x-1 md:space-x-3">
        <li class="inline-flex items-center">
          <a href="/admin" class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-blue-600">
            <svg class="w-3 h-3 mr-2.5" fill="currentColor" viewBox="0 0 20 20">
              <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
            </svg>
            Dashboard
          </a>
        </li>
        <li>
          <div class="flex items-center">
            <svg class="w-3 h-3 text-gray-400 mx-1" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
            </svg>
            <a href="/admin/offers" class="ml-1 text-sm font-medium text-gray-700 hover:text-blue-600 md:ml-2">Offers</a>
          </div>
        </li>
        <li aria-current="page">
          <div class="flex items-center">
            <svg class="w-3 h-3 text-gray-400 mx-1" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
            </svg>
            <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2">Edit Offer</span>
          </div>
        </li>
      </ol>
    </nav>

    <!-- Loading State -->
    <div v-if="loading" class="flex justify-center items-center py-12">
      <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-purple-600"></div>
      <span class="ml-2 text-gray-600">Loading offer...</span>
    </div>

    <!-- Main Content -->
    <div v-else class="max-w-4xl mx-auto">
      <!-- Header -->
      <div class="bg-white rounded-lg shadow-sm border border-gray-200 mb-6">
        <div class="px-6 py-4 border-b border-gray-200">
          <div class="flex items-center justify-between">
            <div>
              <h2 class="text-xl font-semibold text-gray-900">Edit Offer: {{ offerForm.title }}</h2>
              <p class="mt-1 text-sm text-gray-600">
                Update the offer details and configuration.
              </p>
            </div>
            <div class="flex items-center space-x-3">
              <a
                href="/admin/offers"
                class="text-gray-600 hover:text-gray-800 text-sm font-medium"
              >
                Cancel
              </a>
            </div>
          </div>
        </div>

        <!-- Form -->
        <form @submit.prevent="updateOffer" class="p-6">
          <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left Column -->
            <div class="lg:col-span-2 space-y-6">
              <!-- Partner Selection -->
              <div class="bg-gray-50 rounded-lg p-4">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Partner & Basic Info</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                  <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                      Partner Company <span class="text-red-500">*</span>
                    </label>
                    <select
                      v-model="offerForm.partner_id"
                      required
                      class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
                    >
                      <option value="">Select Partner</option>
                      <option v-for="partner in partners" :key="partner.id" :value="partner.id">
                        {{ partner.company_name }}
                      </option>
                    </select>
                    <span v-if="formErrors.partner_id" class="text-red-500 text-xs mt-1">{{ formErrors.partner_id[0] }}</span>
                  </div>

                  <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                      Offer Title <span class="text-red-500">*</span>
                    </label>
                    <input
                      v-model="offerForm.title"
                      type="text"
                      required
                      placeholder="e.g., Free Coffee & Pastry"
                      class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
                    />
                    <span v-if="formErrors.title" class="text-red-500 text-xs mt-1">{{ formErrors.title[0] }}</span>
                  </div>

                  <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                      Detailed Description <span class="text-red-500">*</span>
                    </label>
                    <textarea
                      v-model="offerForm.description"
                      rows="4"
                      required
                      placeholder="Describe what customers will receive, any terms or conditions, and how to redeem..."
                      class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
                    ></textarea>
                    <span v-if="formErrors.description" class="text-red-500 text-xs mt-1">{{ formErrors.description[0] }}</span>
                  </div>
                </div>
              </div>

              <!-- Value & Miles -->
              <div class="bg-gray-50 rounded-lg p-4">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Value & Miles Configuration</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                  <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                      Miles Required <span class="text-red-500">*</span>
                    </label>
                    <input
                      v-model="offerForm.miles_required"
                      type="number"
                      required
                      min="1"
                      step="0.01"
                      placeholder="e.g., 100"
                      class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
                    />
                    <span v-if="formErrors.miles_required" class="text-red-500 text-xs mt-1">{{ formErrors.miles_required[0] }}</span>
                  </div>

                  <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                      Actual Value (RWF) <span class="text-red-500">*</span>
                    </label>
                    <input
                      v-model="offerForm.value"
                      type="number"
                      required
                      min="0"
                      step="0.01"
                      placeholder="e.g., 5000"
                      class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
                    />
                    <span v-if="formErrors.value" class="text-red-500 text-xs mt-1">{{ formErrors.value[0] }}</span>
                  </div>

                  <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                      Discount Value
                    </label>
                    <div class="px-3 py-2 bg-green-50 border border-green-200 rounded-md text-sm text-green-700 font-medium">
                      {{ discountPercentage }}% savings
                    </div>
                  </div>
                </div>
              </div>

              <!-- Availability & Timing -->
              <div class="bg-gray-50 rounded-lg p-4">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Availability & Timing</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                  <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                      Quantity Available
                    </label>
                    <input
                      v-model="offerForm.quantity_available"
                      type="number"
                      min="1"
                      placeholder="Leave empty for unlimited"
                      class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
                    />
                    <p class="text-xs text-gray-500 mt-1">Leave blank for unlimited quantity</p>
                    <span v-if="formErrors.quantity_available" class="text-red-500 text-xs mt-1">{{ formErrors.quantity_available[0] }}</span>
                  </div>

                  <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                      Start Date
                    </label>
                    <input
                      v-model="offerForm.starts_at"
                      type="date"
                      class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
                    />
                    <span v-if="formErrors.starts_at" class="text-red-500 text-xs mt-1">{{ formErrors.starts_at[0] }}</span>
                  </div>

                  <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                      End Date
                    </label>
                    <input
                      v-model="offerForm.expires_at"
                      type="date"
                      class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
                    />
                    <span v-if="formErrors.expires_at" class="text-red-500 text-xs mt-1">{{ formErrors.expires_at[0] }}</span>
                  </div>
                </div>
              </div>
            </div>

            <!-- Right Column -->
            <div class="space-y-6">
              <!-- Offer Image -->
              <div class="bg-white border border-gray-200 rounded-lg p-4">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Offer Image</h3>
                
                <!-- Image Preview -->
                <div class="mb-4">
                  <div v-if="imagePreview || (offerForm.image && !imagePreview)" class="relative">
                    <img
                      :src="imagePreview || (offerForm.image ? `/storage/${offerForm.image}` : '')"
                      alt="Offer preview"
                      class="w-full h-48 object-cover rounded-lg border-2 border-gray-200"
                    />
                    <button
                      type="button"
                      @click="removeImage"
                      class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center text-xs hover:bg-red-600"
                    >
                      ×
                    </button>
                  </div>
                  <div v-else class="w-full h-48 bg-gray-100 rounded-lg border-2 border-dashed border-gray-300 flex items-center justify-center">
                    <div class="text-center">
                      <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                      </svg>
                      <p class="mt-2 text-sm text-gray-500">No image selected</p>
                    </div>
                  </div>
                </div>

                <input
                  ref="imageInput"
                  type="file"
                  accept="image/*"
                  @change="handleImageUpload"
                  class="hidden"
                />
                
                <button
                  type="button"
                  @click="$refs.imageInput.click()"
                  class="w-full bg-purple-50 border border-purple-300 rounded-md px-4 py-2 text-sm font-medium text-purple-700 hover:bg-purple-100 focus:outline-none focus:ring-2 focus:ring-purple-500"
                >
                  {{ imagePreview || offerForm.image ? 'Change Image' : 'Upload Image' }}
                </button>
                
                <p class="text-xs text-gray-500 mt-2 text-center">
                  PNG, JPG, or GIF. Max 2MB. Recommended: 400x300px
                </p>
                <span v-if="formErrors.image" class="text-red-500 text-xs">{{ formErrors.image[0] }}</span>
              </div>

              <!-- Offer Status -->
              <div class="bg-white border border-gray-200 rounded-lg p-4">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Offer Status</h3>
                <select
                  v-model="offerForm.status"
                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
                >
                  <option value="active">Active (Available for redemption)</option>
                  <option value="inactive">Inactive (Not available)</option>
                </select>
              </div>

              <!-- Usage Statistics -->
              <div class="bg-blue-50 border border-blue-200 rounded-lg p-4" v-if="offer">
                <h3 class="text-sm font-medium text-blue-900 mb-2">Usage Statistics</h3>
                <div class="space-y-2 text-sm text-blue-800">
                  <div class="flex justify-between">
                    <span>Times Redeemed:</span>
                    <span class="font-semibold">{{ offer.quantity_redeemed || 0 }}</span>
                  </div>
                  <div class="flex justify-between">
                    <span>Available Left:</span>
                    <span class="font-semibold">
                      {{ offer.quantity_available ? (offer.quantity_available - (offer.quantity_redeemed || 0)) : 'Unlimited' }}
                    </span>
                  </div>
                  <div class="flex justify-between">
                    <span>Created:</span>
                    <span class="font-semibold">{{ formatDate(offer.created_at) }}</span>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Form Actions -->
          <div class="mt-8 pt-6 border-t border-gray-200">
            <div class="flex items-center justify-between">
              <div class="flex items-center space-x-4">
                <a
                  href="/admin/offers"
                  class="text-gray-600 hover:text-gray-800 text-sm font-medium"
                >
                  ← Back to Offers
                </a>
              </div>
              
              <div class="flex items-center space-x-3">
                <button
                  type="submit"
                  :disabled="saving"
                  class="px-6 py-2 text-sm font-medium text-white bg-purple-600 rounded-md hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-purple-500 disabled:opacity-50 flex items-center"
                >
                  <svg v-if="saving" class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                  </svg>
                  {{ saving ? 'Updating Offer...' : 'Update Offer' }}
                </button>
              </div>
            </div>
          </div>
        </form>
      </div>
    </div>
  </AdminLayout>
</template>

<script>
import { ref, reactive, computed, onMounted } from 'vue'
import AdminLayout from './AdminLayout.vue'
import axios from 'axios'

export default {
  name: 'OfferEdit',
  props: {
    offerId: {
      type: [String, Number],
      required: true
    }
  },
  components: {
    AdminLayout
  },
  setup(props) {
    const loading = ref(true)
    const saving = ref(false)
    const imagePreview = ref(null)
    const partners = ref([])
    const formErrors = ref({})
    const offer = ref(null)
    
    const offerForm = reactive({
      partner_id: '',
      title: '',
      description: '',
      miles_required: '',
      value: '',
      quantity_available: '',
      status: 'active',
      starts_at: '',
      expires_at: '',
      image: null,
      newImage: null
    })

    // Computed values for discount calculation
    const discountPercentage = computed(() => {
      if (!offerForm.miles_required || !offerForm.value) return 0
      const milesValue = parseFloat(offerForm.miles_required)
      const actualValue = parseFloat(offerForm.value)
      if (actualValue <= milesValue) return 0
      return Math.round(((actualValue - milesValue) / actualValue) * 100)
    })

    const loadOffer = async () => {
      try {
        const response = await axios.get(`/api/admin/offers/${props.offerId}`)
        offer.value = response.data
        
        // Populate form
        offerForm.partner_id = offer.value.partner_id
        offerForm.title = offer.value.title
        offerForm.description = offer.value.description
        offerForm.miles_required = offer.value.miles_required
        offerForm.value = offer.value.value
        offerForm.quantity_available = offer.value.quantity_available
        offerForm.status = offer.value.status
        offerForm.starts_at = offer.value.starts_at ? offer.value.starts_at.split('T')[0] : ''
        offerForm.expires_at = offer.value.expires_at ? offer.value.expires_at.split('T')[0] : ''
        offerForm.image = offer.value.image
        
      } catch (error) {
        console.error('Error loading offer:', error)
        alert('Failed to load offer')
      }
    }

    const loadPartners = async () => {
      try {
        const response = await axios.get('/api/admin/partners', { 
          params: { status: 'approved', per_page: 100 } 
        })
        partners.value = response.data.data || []
      } catch (error) {
        console.error('Error loading partners:', error)
      }
    }

    const handleImageUpload = (event) => {
      const file = event.target.files[0]
      if (file) {
        offerForm.newImage = file
        
        // Create preview
        const reader = new FileReader()
        reader.onload = (e) => {
          imagePreview.value = e.target.result
        }
        reader.readAsDataURL(file)
      }
    }

    const removeImage = () => {
      offerForm.newImage = null
      offerForm.image = null
      imagePreview.value = null
      // Reset file input
      if (this.$refs.imageInput) {
        this.$refs.imageInput.value = ''
      }
    }

    const updateOffer = async () => {
      saving.value = true
      formErrors.value = {}
      
      try {
        const formData = new FormData()
        
        // Add form fields
        Object.keys(offerForm).forEach(key => {
          if (key !== 'image' && key !== 'newImage' && offerForm[key] !== '') {
            formData.append(key, offerForm[key])
          }
        })
        
        // Add new image if uploaded
        if (offerForm.newImage) {
          formData.append('image', offerForm.newImage)
        }

        const response = await axios.post(`/api/admin/offers/${props.offerId}`, formData, {
          headers: { 'Content-Type': 'multipart/form-data' }
        })

        // Success - redirect to offers list
        alert('Offer updated successfully!')
        window.location.href = '/admin/offers'
        
      } catch (error) {
        if (error.response?.data?.errors) {
          formErrors.value = error.response.data.errors
        } else {
          alert('Failed to update offer')
        }
      } finally {
        saving.value = false
      }
    }

    const formatDate = (date) => {
      if (!date) return 'N/A'
      return new Date(date).toLocaleDateString()
    }

    const handlePageChange = (pageName) => {
      console.log('Page changed to:', pageName)
    }

    onMounted(async () => {
      loading.value = true
      await Promise.all([loadOffer(), loadPartners()])
      loading.value = false
    })

    return {
      loading,
      saving,
      imagePreview,
      partners,
      formErrors,
      offer,
      offerForm,
      discountPercentage,
      handleImageUpload,
      removeImage,
      updateOffer,
      formatDate,
      handlePageChange
    }
  }
}
</script>

<style scoped>
/* Component-specific styles */
</style>