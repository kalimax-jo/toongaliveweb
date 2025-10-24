<template>
  <AdminLayout 
    :pageTitle="`Category Management - ${siteSettings.site_name || 'Toonga'}`"
    :pageDescription="`Manage your ${siteSettings.site_name || 'marketplace'} categories, settings, and branding`"
    activePage="Category Management"
    @page-changed="handlePageChange"
  >
    <!-- Header Actions Slot -->
    <template #headerActions>
      <button 
        @click="goToCreatePage"
        class="px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-md hover:bg-green-700 mr-2 transition-colors duration-200"
      >
        <i class="fas fa-plus mr-2"></i>Add Category
      </button>
      <button 
        class="px-4 py-2 bg-gray-600 text-white text-sm font-medium rounded-md hover:bg-gray-700 transition-colors duration-200"
        @click="refreshData"
      >
        <i class="fas fa-sync-alt mr-2"></i>Refresh
      </button>
    </template>

    <!-- Loading State -->
    <div v-if="isLoading" class="flex justify-center items-center py-12">
      <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600"></div>
    </div>

    <!-- Main Content -->
    <div v-else>
      <div v-if="errorMessage" class="mb-4 p-4 rounded bg-red-50 border border-red-200 text-red-800">
        <strong class="block font-semibold">Error</strong>
        <div class="mt-1 text-sm">{{ errorMessage }}</div>
      </div>
      <!-- Categories Grid -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
        <div 
          v-for="category in categories" 
          :key="category.id"
          class="bg-white rounded-lg shadow-lg overflow-hidden transition-transform duration-200 hover:scale-[1.02]"
          :style="{ borderTop: `4px solid ${category.color}` }"
        >
          <!-- Category Header -->
          <div class="p-6 pb-4">
            <div class="flex items-center justify-between mb-4">
              <div class="flex items-center space-x-3">
                <div 
                  class="w-12 h-12 rounded-lg flex items-center justify-center text-white font-bold text-lg"
                  :style="{ backgroundColor: category.color }"
                >
                  {{ category.icon || category.name.charAt(0) }}
                </div>
                <div>
                  <h3 class="text-lg font-semibold text-gray-900">{{ category.name }}</h3>
                  <p class="text-sm text-gray-500">{{ category.description }}</p>
                </div>
              </div>
              <Switch
                :modelValue="category.is_active"
                @update:modelValue="toggleCategory(category)"
                :class="category.is_active ? 'bg-green-600' : 'bg-gray-200'"
                class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-blue-600 focus:ring-offset-2"
              >
                <span
                  :class="category.is_active ? 'translate-x-5' : 'translate-x-0'"
                  class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out"
                />
              </Switch>
            </div>

            <!-- Category Stats -->
            <div class="grid grid-cols-3 gap-4 mb-4">
              <div class="text-center">
                <p class="text-2xl font-bold text-gray-900">{{ category.vendors || 0 }}</p>
                <p class="text-xs text-gray-500">Vendors</p>
              </div>
              <div class="text-center">
                <p class="text-2xl font-bold text-gray-900">{{ category.products || 0 }}</p>
                <p class="text-xs text-gray-500">Products</p>
              </div>
              <div class="text-center">
                <p class="text-2xl font-bold text-gray-900">{{ formatCurrency(category.revenue || 0) }}</p>
                <p class="text-xs text-gray-500">Revenue</p>
              </div>
            </div>

            <!-- Category Settings -->
            <div class="space-y-3">
              <div class="flex justify-between items-center">
                <span class="text-sm text-gray-700">Commission Rate</span>
                <span class="text-sm font-medium text-gray-900">{{ category.default_commission_rate }}%</span>
              </div>
              <div class="flex justify-between items-center">
                <span class="text-sm text-gray-700">Default Reward</span>
                <span class="text-sm font-medium capitalize" :style="{ color: category.color }">
                  {{ category.default_reward_type }}
                </span>
              </div>
              <div class="flex justify-between items-center">
                <span class="text-sm text-gray-700">Theme Color</span>
                <div class="flex items-center space-x-2">
                  <div 
                    class="w-4 h-4 rounded-full border border-gray-300"
                    :style="{ backgroundColor: category.color }"
                  ></div>
                  <span class="text-xs text-gray-500">{{ category.color }}</span>
                </div>
              </div>
              <div class="flex justify-between items-center">
                <span class="text-sm text-gray-700">Sort Order</span>
                <span class="text-sm font-medium text-gray-900">{{ category.sort_order }}</span>
              </div>
            </div>
          </div>

          <!-- Category Actions -->
          <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
            <div class="flex space-x-2">
              <button 
                @click="goToEditPage(category)"
                class="flex-1 px-3 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 transition-colors duration-200"
              >
                <i class="fas fa-edit mr-1"></i>Edit
              </button>
              <button 
                @click="viewCategoryDetails(category)"
                class="flex-1 px-3 py-2 text-sm font-medium text-white rounded-md hover:opacity-90 transition-opacity duration-200"
                :style="{ backgroundColor: category.color }"
              >
                <i class="fas fa-eye mr-1"></i>View
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- Category Statistics Panel -->
      <div class="bg-white rounded-lg shadow mb-8">
        <div class="p-6 border-b border-gray-200">
          <h3 class="text-lg font-medium text-gray-900">Category Statistics</h3>
        </div>
        <div class="p-6">
          <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <div class="text-center">
              <div class="text-3xl font-bold text-blue-600 mb-2">{{ statistics.total_categories }}</div>
              <div class="text-sm text-gray-600">Total Categories</div>
            </div>
            <div class="text-center">
              <div class="text-3xl font-bold text-green-600 mb-2">{{ statistics.active_categories }}</div>
              <div class="text-sm text-gray-600">Active Categories</div>
            </div>
            <div class="text-center">
              <div class="text-3xl font-bold text-purple-600 mb-2">{{ formatCurrency(statistics.total_revenue) }}</div>
              <div class="text-sm text-gray-600">Total Revenue</div>
            </div>
            <div class="text-center">
              <div class="text-3xl font-bold text-orange-600 mb-2">{{ formatCurrency(statistics.total_commission) }}</div>
              <div class="text-sm text-gray-600">Commission Earned</div>
            </div>
          </div>
        </div>
      </div>

      <!-- Global Settings Panel -->
      <div class="bg-white rounded-lg shadow">
        <div class="p-6 border-b border-gray-200">
          <h3 class="text-lg font-medium text-gray-900">Global Category Settings</h3>
        </div>
        <div class="p-6">
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Global Settings -->
            <div class="space-y-4">
              <h4 class="text-md font-medium text-gray-900">Default Settings</h4>
              
              <!-- Currency Display -->
              <div class="mb-4 p-4 bg-blue-50 rounded-lg border border-blue-200">
                <div class="flex items-center justify-between mb-2">
                  <span class="text-sm font-medium text-blue-900">Current Currency</span>
                  <span class="text-lg font-bold text-blue-600">
                    {{ currencySettings.symbol }} {{ currencySettings.code }}
                  </span>
                </div>
                <p class="text-xs text-blue-700">
                  All revenue calculations use {{ currencySettings.name }} currency
                </p>
              </div>
              
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Default Commission Rate</label>
                <div class="flex items-center space-x-2">
                  <input 
                    type="number" 
                    v-model="globalSettings.default_commission_rate"
                    @change="updateGlobalSettings"
                    class="flex-1 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" 
                  />
                  <span class="text-sm text-gray-500">%</span>
                </div>
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Auto-approve Vendors</label>
                <Switch
                  v-model="globalSettings.auto_approve_vendors"
                  @update:modelValue="updateGlobalSettings"
                  :class="globalSettings.auto_approve_vendors ? 'bg-blue-600' : 'bg-gray-200'"
                  class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-blue-600 focus:ring-offset-2"
                >
                  <span
                    :class="globalSettings.auto_approve_vendors ? 'translate-x-5' : 'translate-x-0'"
                    class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out"
                  />
                </Switch>
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Miles Conversion Rate</label>
                <div class="flex items-center space-x-2">
                  <span class="text-sm text-gray-500">RWF</span>
                  <input 
                    type="number" 
                    v-model="globalSettings.miles_conversion_rate"
                    @change="updateGlobalSettings"
                    class="w-20 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" 
                  />
                  <span class="text-sm text-gray-500">= 1 Mile</span>
                </div>
              </div>
              
              <!-- Business Info Section -->
              <div class="mt-6 p-4 bg-green-50 rounded-lg border border-green-200">
                <h5 class="text-sm font-medium text-green-900 mb-2">Business Information</h5>
                <div class="space-y-2 text-xs text-green-700">
                  <div class="flex justify-between">
                    <span>Business Name:</span>
                    <span class="font-medium">{{ siteSettings.site_name || 'Not Set' }}</span>
                  </div>
                  <div class="flex justify-between">
                    <span>Contact Email:</span>
                    <span class="font-medium">{{ siteSettings.contact_email || 'Not Set' }}</span>
                  </div>
                  <div class="flex justify-between">
                    <span>Contact Phone:</span>
                    <span class="font-medium">{{ siteSettings.contact_phone || 'Not Set' }}</span>
                  </div>
                </div>
              </div>
            </div>

            <!-- Recent Activity -->
            <div class="space-y-4">
              <h4 class="text-md font-medium text-gray-900">Recent Activity</h4>
              
              <div class="space-y-3 max-h-48 overflow-y-auto">
                <div v-for="activity in recentActivity" :key="activity.id" class="flex items-center p-3 bg-gray-50 rounded-lg">
                  <div class="flex-shrink-0 w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center">
                    <i :class="activity.icon" class="text-blue-600 text-sm"></i>
                  </div>
                  <div class="ml-3 flex-1">
                    <p class="text-sm font-medium text-gray-900">{{ activity.title }}</p>
                    <p class="text-xs text-gray-500">{{ activity.time }}</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Create/Edit Category Modal -->
    <div v-if="showModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
      <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
          <h3 class="text-lg font-medium text-gray-900 mb-4">
            {{ isEditing ? 'Edit Category' : 'Create New Category' }}
          </h3>
          
          <form @submit.prevent="saveCategory" class="space-y-4">
            <div>
              <label class="block text-sm font-medium text-gray-700">Name</label>
              <input 
                type="text" 
                v-model="categoryForm.name"
                required
                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                placeholder="Category name"
              />
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700">Description</label>
              <textarea 
                v-model="categoryForm.description"
                required
                rows="3"
                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                placeholder="Category description"
              ></textarea>
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700">Color</label>
              <input 
                type="color" 
                v-model="categoryForm.color"
                class="mt-1 block w-full h-10 border border-gray-300 rounded-md"
              />
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700">Parent Category (optional)</label>
              <select v-model="categoryForm.parent_id" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                <option :value="null">-- None --</option>
                <option v-for="opt in parentOptions" :key="opt.id" :value="opt.id">{{ opt.name }}</option>
              </select>
              <p class="text-xs text-gray-500 mt-1">Choose a parent category to create a sub-category.</p>
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700">Commission Rate (%)</label>
              <input 
                type="number" 
                v-model="categoryForm.default_commission_rate"
                required
                min="0"
                max="100"
                step="0.01"
                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
              />
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700">Default Reward Type</label>
              <select 
                v-model="categoryForm.default_reward_type"
                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
              >
                <option value="miles">Miles</option>
                <option value="cashback">Cashback</option>
                <option value="none">None</option>
              </select>
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700">Sort Order</label>
              <input 
                type="number" 
                v-model="categoryForm.sort_order"
                required
                min="0"
                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
              />
            </div>

            <div class="flex items-center">
              <input 
                type="checkbox" 
                v-model="categoryForm.is_active"
                class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
              />
              <label class="ml-2 block text-sm text-gray-900">Enabled</label>
            </div>

            <div class="flex justify-end space-x-3 pt-4">
              <button 
                type="button"
                @click="closeModal"
                class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-200 rounded-md hover:bg-gray-300"
              >
                Cancel
              </button>
              <button 
                type="submit"
                :disabled="isSaving"
                class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-md hover:bg-blue-700 disabled:opacity-50"
              >
                {{ isSaving ? 'Saving...' : (isEditing ? 'Update' : 'Create') }}
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script>
import { ref, onMounted, computed } from 'vue'
import { Switch } from '@headlessui/vue'
import AdminLayout from './AdminLayout.vue'
import { useSettings } from '../composables/useSettings.js'

export default {
  name: 'CategoryManagement',
  components: {
    AdminLayout,
    Switch
  },
  setup() {
    const { 
      settings, 
      siteSettings, 
      currencySettings, 
      paymentSettings,
      shippingSettings,
      socialSettings,
      formatCurrency,
      fetchSettings,
      getSetting 
    } = useSettings()
    
    const isLoading = ref(true)
    const isSaving = ref(false)
    const showModal = ref(false)
    const isEditing = ref(false)
    const categories = ref([])
  const errorMessage = ref('')
  const categoryErrors = ref({})
    const statistics = ref({
      total_categories: 0,
      active_categories: 0,
      total_revenue: 0,
      total_commission: 0
    })
    
    const globalSettings = ref({
      default_commission_rate: 15,
      auto_approve_vendors: false,
      miles_conversion_rate: 1000
    })

    const recentActivity = ref([])

    const categoryForm = ref({
      id: null,
      name: '',
      description: '',
      color: '#0EA5E9',
      parent_id: null,
      default_commission_rate: 15,
      default_reward_type: 'miles',
      sort_order: 0,
  is_active: true
    })

    const parentOptions = ref([])

    // Fetch categories from API
    const fetchCategories = async () => {
      try {
        isLoading.value = true
        const response = await fetch('/api/admin/categories', {
          credentials: 'same-origin',
          headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
          }
        })

        if (response.ok) {
          const data = await response.json()
          categories.value = data.categories || []
          // build parent options list
          parentOptions.value = categories.value.map(c => ({ id: c.id, name: c.name }))
          
          // Calculate statistics
          statistics.value = {
            total_categories: categories.value.length,
            active_categories: categories.value.filter(cat => cat.is_active).length,
            total_revenue: categories.value.reduce((sum, cat) => sum + parseFloat(cat.revenue || 0), 0),
            total_commission: categories.value.reduce((sum, cat) => sum + parseFloat(cat.revenue || 0) * (cat.default_commission_rate / 100), 0)
          }

          // Mock recent activity - you can replace this with real API data
          recentActivity.value = [
            { id: 1, title: 'Travel category updated', icon: 'fas fa-edit', time: '2 minutes ago' },
            { id: 2, title: 'New vendor approved in Cars', icon: 'fas fa-check', time: '15 minutes ago' },
            { id: 3, title: 'Beverage category settings changed', icon: 'fas fa-cog', time: '1 hour ago' },
            { id: 4, title: 'Houses category enabled', icon: 'fas fa-toggle-on', time: '2 hours ago' }
          ]
        }
      } catch (error) {
        console.error('Failed to fetch categories:', error)
      } finally {
        isLoading.value = false
      }
    }

    // Improved error handling for fetchCategories responses
    const safeFetchCategories = async () => {
      try {
        isLoading.value = true
        const response = await fetch('/api/admin/categories', {
          credentials: 'same-origin',
          headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
          }
        })

          if (!response.ok) {
          // Try to parse JSON error body
          let body = null
          try { body = await response.json() } catch (e) { body = null }
          console.error('Failed to fetch categories (status ' + response.status + ')', body)
          // Show friendly message for unauthenticated or server errors
          if (response.status === 401) {
            errorMessage.value = 'You are not authenticated. Please log in to manage categories.'
          } else if (body && body.message) {
            errorMessage.value = body.message
          } else {
            errorMessage.value = 'Failed to load categories. Please try again later.'
          }
          categories.value = []
          statistics.value = {
            total_categories: 0,
            active_categories: 0,
            total_revenue: 0,
            total_commission: 0
          }
          return
        }

        const data = await response.json()
        categories.value = data.categories || []
          statistics.value = {
            total_categories: categories.value.length,
            active_categories: categories.value.filter(cat => cat.is_active).length,
          total_revenue: categories.value.reduce((sum, cat) => sum + parseFloat(cat.revenue || 0), 0),
          total_commission: categories.value.reduce((sum, cat) => sum + parseFloat(cat.revenue || 0) * (cat.default_commission_rate / 100), 0)
        }
      } catch (error) {
        console.error('Failed to fetch categories:', error)
        errorMessage.value = 'Error loading categories: ' + (error.message || 'Unknown error')
        categories.value = []
      } finally {
        isLoading.value = false
      }
    }

    // Toggle category status
    const toggleCategory = async (category) => {
      try {
        const response = await fetch(`/api/admin/categories/${category.id}`, {
          credentials: 'same-origin',
          method: 'PUT',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content'),
            'X-Requested-With': 'XMLHttpRequest'
          },
          body: JSON.stringify({
              is_active: !category.is_active
          })
        })

        if (response.ok) {
          category.is_active = !category.is_active
          // Update statistics
          statistics.value.active_categories = categories.value.filter(cat => cat.is_active).length
        }
      } catch (error) {
        console.error('Failed to toggle category:', error)
      }
    }

    // Open create modal
    const openCreateModal = () => {
      isEditing.value = false
      categoryForm.value = {
        id: null,
        name: '',
        description: '',
        color: '#0EA5E9',
        parent_id: null,
        default_commission_rate: 15,
        default_reward_type: 'miles',
        sort_order: categories.value.length,
  is_active: true
      }
      showModal.value = true
    }

    // Edit category
    const editCategory = (category) => {
      isEditing.value = true
      categoryForm.value = { ...category, parent_id: category.parent_id || null }
      showModal.value = true
    }

    // Save category (create or update)
    const saveCategory = async () => {
      try {
        isSaving.value = true
        const url = isEditing.value 
          ? `/api/admin/categories/${categoryForm.value.id}`
          : '/api/admin/categories'
        
        const method = isEditing.value ? 'PUT' : 'POST'

        const response = await fetch(url, {
          credentials: 'same-origin',
          method,
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content'),
            'X-Requested-With': 'XMLHttpRequest'
          },
          body: JSON.stringify(categoryForm.value)
        })

        if (response.ok) {
          // clear previous errors
          categoryErrors.value = {}
          errorMessage.value = ''
          await safeFetchCategories() // Refresh data
          closeModal()
        } else {
          let body = null
          try { body = await response.json() } catch (e) { body = null }
          if (response.status === 422 && body && body.errors) {
            categoryErrors.value = body.errors
            errorMessage.value = Object.values(body.errors).flat().join(' ')
          } else if (response.status === 419) {
            errorMessage.value = 'Session expired (CSRF token mismatch). Please reload the page and log in.'
          } else if (response.status === 401) {
            errorMessage.value = 'You are not authenticated. Please log in to perform this action.'
          } else if (body && body.message) {
            errorMessage.value = body.message
          } else {
            errorMessage.value = 'Failed to save category. Please try again.'
          }
          console.error('Save category failed', response.status, body)
        }
      } catch (error) {
        console.error('Failed to save category:', error)
      } finally {
        isSaving.value = false
      }
    }

    // Close modal
    const closeModal = () => {
      showModal.value = false
      isEditing.value = false
      categoryForm.value = {
        id: null,
        name: '',
        description: '',
        color: '#0EA5E9',
        parent_id: null,
        default_commission_rate: 15,
        default_reward_type: 'miles',
        sort_order: 0,
    is_active: true
      }
    }

    // Navigate to dedicated pages
    const goToCreatePage = () => {
      window.location.href = '/admin/categories/create'
    }

    const goToEditPage = (category) => {
      if (!category || !category.id) return
      window.location.href = `/admin/categories/${category.id}/edit`
    }

    // View category details
    const viewCategoryDetails = (category) => {
      // Navigate to category details page or open detailed modal
      console.log('View category details:', category)
    }

    // Refresh data
    const refreshData = () => {
  safeFetchCategories()
    }

    // Update global settings
    const updateGlobalSettings = async () => {
      try {
        // This would typically save to a settings table
        console.log('Updating global settings:', globalSettings.value)
      } catch (error) {
        console.error('Failed to update global settings:', error)
      }
    }

    // Format number for display
    const formatNumber = (value) => {
      return new Intl.NumberFormat('en-NG').format(value)
    }

    // Handle page change
    const handlePageChange = (pageName) => {
      console.log('Page changed to:', pageName)
    }

    // Initialize
    onMounted(() => {
      fetchSettings()
  safeFetchCategories()
    })

    return {
      isLoading,
      isSaving,
      showModal,
      isEditing,
      categories,
      statistics,
      globalSettings,
      recentActivity,
      categoryForm,
      settings,
      siteSettings,
      currencySettings,
      paymentSettings,
      shippingSettings,
      socialSettings,
      formatCurrency,
      handlePageChange,
      fetchCategories,
      toggleCategory,
      openCreateModal,
      editCategory,
      goToCreatePage,
      goToEditPage,
      saveCategory,
      closeModal,
      viewCategoryDetails,
      refreshData,
      updateGlobalSettings,
      formatNumber
    }
  }
}
</script>