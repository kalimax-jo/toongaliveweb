<template>
  <AdminLayout 
    :pageTitle="pageTitle"
    :pageDescription="pageDescription"
    activePage="Terms & Conditions"
    @page-changed="handlePageChange"
  >
    <!-- Header Actions Slot -->
    <template #headerActions>
      <button 
        @click="saveTerms"
        :disabled="isSaving"
        class="px-4 py-2.5 bg-gradient-to-r from-admin-green to-admin-forest text-white text-sm font-semibold rounded-lg hover:shadow-lg hover:scale-105 disabled:opacity-50 mr-2 transition-all duration-200"
      >
        <i class="fa-solid fa-floppy-disk mr-2"></i>{{ isSaving ? 'Saving...' : 'Save Terms' }}
      </button>
      <button 
        @click="resetTerms"
        class="px-4 py-2 bg-gray-600 text-white text-sm font-medium rounded-md hover:bg-gray-700 transition-colors duration-200"
      >
        <i class="fa-solid fa-rotate-left mr-2"></i>Reset
      </button>
    </template>

    <!-- Loading State -->
    <div v-if="isLoading" class="flex justify-center items-center py-12">
      <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600"></div>
    </div>

    <!-- Main Content -->
    <div v-else class="space-y-6">
      <!-- Terms Editor -->
      <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200">
          <h2 class="text-lg font-medium text-gray-900">Terms & Conditions Template</h2>
          <p class="text-sm text-gray-500 mt-1">Manage the terms and conditions that vendors must accept when signing contracts.</p>
        </div>
        <div class="p-6">
          <form @submit.prevent="saveTerms" class="space-y-6">
            <!-- Section Title -->
            <div>
              <label for="terms_title" class="block text-sm font-medium text-gray-700 mb-2">
                Terms Title
              </label>
              <input
                type="text"
                id="terms_title"
                v-model="termsForm.terms_title"
                placeholder="e.g., Partnership Terms & Conditions"
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
              />
            </div>

            <!-- Terms Content -->
            <div>
              <label for="terms_content" class="block text-sm font-medium text-gray-700 mb-2">
                Terms Content
              </label>
              <textarea
                id="terms_content"
                v-model="termsForm.terms_content"
                rows="15"
                placeholder="Enter the detailed terms and conditions that vendors must accept..."
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 font-mono text-sm"
              ></textarea>
              <p class="text-xs text-gray-500 mt-2">You can use HTML formatting in the terms content.</p>
            </div>

            <!-- Acceptance Text -->
            <div>
              <label for="acceptance_text" class="block text-sm font-medium text-gray-700 mb-2">
                Acceptance Checkbox Text
              </label>
              <input
                type="text"
                id="acceptance_text"
                v-model="termsForm.acceptance_text"
                placeholder="e.g., I have read, understood, and agree to the terms and conditions outlined above."
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
              />
            </div>

            <!-- Version -->
            <div>
              <label for="terms_version" class="block text-sm font-medium text-gray-700 mb-2">
                Terms Version
              </label>
              <input
                type="text"
                id="terms_version"
                v-model="termsForm.terms_version"
                placeholder="e.g., 1.0"
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
              />
            </div>

            <!-- Effective Date -->
            <div>
              <label for="effective_date" class="block text-sm font-medium text-gray-700 mb-2">
                Effective Date
              </label>
              <input
                type="date"
                id="effective_date"
                v-model="termsForm.effective_date"
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
              />
            </div>
          </form>
        </div>
      </div>

      <!-- Preview Section -->
      <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200">
          <h2 class="text-lg font-medium text-gray-900">Preview</h2>
          <p class="text-sm text-gray-500 mt-1">This is how the terms will appear to vendors.</p>
        </div>
        <div class="p-6 bg-gray-50">
          <div class="bg-white rounded-lg border p-6 max-h-96 overflow-y-auto">
            <h3 class="text-xl font-semibold text-gray-900 mb-4">
              {{ termsForm.terms_title || 'Partnership Terms & Conditions' }}
            </h3>
            <div 
              v-if="termsForm.terms_content"
              class="prose max-w-none text-sm"
              v-html="termsForm.terms_content"
            ></div>
            <div v-else class="text-gray-500 italic">
              Terms content will appear here...
            </div>
            <div class="mt-6 pt-4 border-t border-gray-200">
              <div class="flex items-center">
                <input type="checkbox" disabled class="h-4 w-4 text-blue-600 border-gray-300 rounded">
                <label class="ml-2 block text-sm text-gray-900">
                  {{ termsForm.acceptance_text || 'I have read, understood, and agree to the terms and conditions outlined above.' }}
                </label>
              </div>
              <div class="mt-4">
                <button disabled class="bg-blue-600 text-white px-6 py-2 rounded-lg">
                  Accept Terms & Continue
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Usage Information -->
      <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
        <div class="flex">
          <div class="flex-shrink-0">
            <svg class="h-5 w-5 text-blue-400" viewBox="0 0 20 20" fill="currentColor">
              <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
            </svg>
          </div>
          <div class="ml-3">
            <h3 class="text-sm font-medium text-blue-800">
              Terms & Conditions Usage
            </h3>
            <div class="mt-2 text-sm text-blue-700">
              <p>These terms will be displayed to vendors when they visit their contract signing page. Vendors must accept these terms before they can download and upload signed contracts.</p>
            </div>
          </div>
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
  name: 'TermsManagement',
  components: {
    AdminLayout
  },
  setup() {
    const { siteSettings, fetchSettings } = useSettings()

    // Computed properties for dynamic titles
    const pageTitle = computed(() => `Terms & Conditions - ${siteSettings.value.name || 'Toonga'}`)
    const pageDescription = computed(() => `Manage contract terms and conditions - ${siteSettings.value.description || 'Toonga Marketplace Admin'}`)
    
    const isLoading = ref(true)
    const isSaving = ref(false)

    const termsForm = ref({
      terms_title: '',
      terms_content: '',
      acceptance_text: '',
      terms_version: '',
      effective_date: ''
    })

    const originalTerms = ref({})

    // Fetch current terms
    const fetchTerms = async () => {
      try {
        isLoading.value = true
        
        const response = await fetch('/api/admin/terms', {
          headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
          },
          credentials: 'same-origin'
        })

        if (response.ok) {
          const data = await response.json()
          termsForm.value = { ...data }
          originalTerms.value = { ...data }
        } else {
          console.error('Failed to fetch terms:', response.status)
        }
      } catch (error) {
        console.error('Failed to fetch terms:', error)
      } finally {
        isLoading.value = false
      }
    }

    // Save terms
    const saveTerms = async () => {
      try {
        isSaving.value = true

        const response = await fetch('/api/admin/terms', {
          method: 'PUT',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
            'X-Requested-With': 'XMLHttpRequest'
          },
          credentials: 'same-origin',
          body: JSON.stringify(termsForm.value)
        })

        if (response.ok) {
          const data = await response.json()
          originalTerms.value = { ...termsForm.value }
          alert('Terms updated successfully!')
        } else {
          const errorText = await response.text()
          alert('Failed to save terms: ' + errorText)
        }
      } catch (error) {
        console.error('Failed to save terms:', error)
        alert('Failed to save terms: ' + error.message)
      } finally {
        isSaving.value = false
      }
    }

    // Reset terms
    const resetTerms = async () => {
      const ok = await window.AppConfirm?.('Reset all changes?')
      if (ok) {
        termsForm.value = { ...originalTerms.value }
      }
    }

    const handlePageChange = (pageName) => {
      // Handle page navigation if needed
    }

    // Load data on mount
    onMounted(async () => {
      await fetchSettings()
      fetchTerms()
    })

    return {
      pageTitle,
      pageDescription,
      isLoading,
      isSaving,
      termsForm,
      handlePageChange,
      saveTerms,
      resetTerms
    }
  }
}
</script>
