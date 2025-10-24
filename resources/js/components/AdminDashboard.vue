<template>
  <AdminLayout 
    pageTitle="Dashboard Overview" 
    pageDescription="Monitor your platform performance and manage key metrics"
    activePage="Dashboard"
    @page-changed="handlePageChange"
  >
    <!-- Header Actions Slot -->
    <template #headerActions>
      <button class="px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700">
        Generate Report
      </button>
    </template>

    <!-- Main Content -->
    <div v-if="loading" class="flex items-center justify-center h-64">
      <div class="animate-spin rounded-full h-32 w-32 border-b-2 border-gray-900"></div>
    </div>

    <div v-else>
      <!-- Stats overview -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div 
          v-for="stat in stats" 
          :key="stat.name"
          class="bg-white rounded-lg shadow p-6"
        >
          <div class="flex items-center justify-between">
            <div>
              <p class="text-sm font-medium text-gray-600">{{ stat.name }}</p>
              <p class="text-3xl font-semibold text-gray-900">{{ stat.value }}</p>
            </div>
            <div :class="[stat.iconColor, 'p-3 rounded-full']">
              <component :is="stat.icon" class="h-6 w-6 text-white" />
            </div>
          </div>
          <div class="mt-4 flex items-center">
            <span :class="[
              stat.change > 0 ? 'text-green-600' : 'text-red-600',
              'text-sm font-medium'
            ]">
              {{ stat.change > 0 ? '+' : '' }}{{ stat.change }}%
            </span>
            <span class="text-sm text-gray-500 ml-2">from last month</span>
          </div>
        </div>
      </div>

      <!-- System Settings Overview -->
      <div class="bg-white rounded-lg shadow mb-8">
        <div class="p-6 border-b border-gray-200">
          <h3 class="text-lg font-medium text-gray-900">System Configuration</h3>
          <p class="text-sm text-gray-500 mt-1">Current marketplace settings and configurations</p>
        </div>
        <div class="p-6">
          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Business Info -->
            <div class="bg-blue-50 rounded-lg p-4">
              <div class="flex items-center mb-3">
                <div class="bg-blue-100 rounded-lg p-2 mr-3">
                  <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-4m-5 0H9m0 0H5m4 0V9a1 1 0 011-1h4a1 1 0 011 1v12m-6 0h6"/>
                  </svg>
                </div>
                <h4 class="font-medium text-gray-900">Business Info</h4>
              </div>
              <div class="space-y-2 text-sm">
                <div class="flex justify-between">
                  <span class="text-gray-600">Name:</span>
                  <span class="font-medium">{{ siteSettings.name }}</span>
                </div>
                <div class="flex justify-between">
                  <span class="text-gray-600">Email:</span>
                  <span class="font-medium">{{ siteSettings.email }}</span>
                </div>
                <div class="flex justify-between">
                  <span class="text-gray-600">Phone:</span>
                  <span class="font-medium">{{ siteSettings.phone }}</span>
                </div>
              </div>
            </div>

            <!-- Payment Methods -->
            <div class="bg-green-50 rounded-lg p-4">
              <div class="flex items-center mb-3">
                <div class="bg-green-100 rounded-lg p-2 mr-3">
                  <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                  </svg>
                </div>
                <h4 class="font-medium text-gray-900">Payment Methods</h4>
              </div>
              <div class="space-y-1 text-sm">
                <div class="flex items-center justify-between">
                  <span class="text-gray-600">MTN MoMo:</span>
                  <span :class="paymentSettings.mtnMomoEnabled ? 'text-green-600' : 'text-gray-400'">
                    {{ paymentSettings.mtnMomoEnabled ? 'Active' : 'Disabled' }}
                  </span>
                </div>
                <div class="flex items-center justify-between">
                  <span class="text-gray-600">Airtel Money:</span>
                  <span :class="paymentSettings.airtelMoneyEnabled ? 'text-green-600' : 'text-gray-400'">
                    {{ paymentSettings.airtelMoneyEnabled ? 'Active' : 'Disabled' }}
                  </span>
                </div>
                <div class="flex items-center justify-between">
                  <span class="text-gray-600">Cards:</span>
                  <span :class="paymentSettings.cardPaymentsEnabled ? 'text-green-600' : 'text-gray-400'">
                    {{ paymentSettings.cardPaymentsEnabled ? 'Active' : 'Disabled' }}
                  </span>
                </div>
                <div class="flex items-center justify-between">
                  <span class="text-gray-600">COD:</span>
                  <span :class="paymentSettings.codEnabled ? 'text-green-600' : 'text-gray-400'">
                    {{ paymentSettings.codEnabled ? 'Active' : 'Disabled' }}
                  </span>
                </div>
              </div>
            </div>

            <!-- Shipping Info -->
            <div class="bg-purple-50 rounded-lg p-4">
              <div class="flex items-center mb-3">
                <div class="bg-purple-100 rounded-lg p-2 mr-3">
                  <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                  </svg>
                </div>
                <h4 class="font-medium text-gray-900">Shipping & Delivery</h4>
              </div>
              <div class="space-y-2 text-sm">
                <div class="flex justify-between">
                  <span class="text-gray-600">Service:</span>
                  <span :class="shippingSettings.enabled ? 'text-green-600' : 'text-gray-400'">
                    {{ shippingSettings.enabled ? 'Active' : 'Disabled' }}
                  </span>
                </div>
                <div class="flex justify-between">
                  <span class="text-gray-600">Standard:</span>
                  <span class="font-medium">{{ formatCurrency(shippingSettings.standardCost) }}</span>
                </div>
                <div class="flex justify-between">
                  <span class="text-gray-600">Express:</span>
                  <span class="font-medium">{{ formatCurrency(shippingSettings.expressCost) }}</span>
                </div>
                <div class="flex justify-between">
                  <span class="text-gray-600">Free at:</span>
                  <span class="font-medium">{{ formatCurrency(shippingSettings.freeThreshold) }}</span>
                </div>
              </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-gray-50 rounded-lg p-4">
              <div class="flex items-center mb-3">
                <div class="bg-gray-100 rounded-lg p-2 mr-3">
                  <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                  </svg>
                </div>
                <h4 class="font-medium text-gray-900">Quick Actions</h4>
              </div>
              <div class="space-y-2">
                <a href="/admin/settings" class="block w-full text-center bg-blue-600 text-white py-2 px-3 rounded-md text-sm font-medium hover:bg-blue-700 transition-colors">
                  Manage Settings
                </a>
                <a href="/admin/categories" class="block w-full text-center bg-gray-200 text-gray-700 py-2 px-3 rounded-md text-sm font-medium hover:bg-gray-300 transition-colors">
                  Manage Categories
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Category Performance -->
      <div class="bg-white rounded-lg shadow mb-8">
        <div class="p-6 border-b border-gray-200">
          <h3 class="text-lg font-medium text-gray-900">Category Performance</h3>
        </div>
        <div class="p-6">
          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
            <div 
              v-for="category in categories" 
              :key="category.name"
              class="relative p-4 rounded-lg border-2"
              :style="{ borderColor: category.color }"
            >
              <div class="flex items-center justify-between mb-2">
                <h4 class="font-medium text-gray-900">{{ category.name }}</h4>
                <div 
                  class="w-3 h-3 rounded-full"
                  :style="{ backgroundColor: category.color }"
                ></div>
              </div>
              <p class="text-2xl font-bold text-gray-900">{{ category.revenue }}</p>
              <p class="text-sm text-gray-500">{{ category.vendors }} vendors</p>
              <p class="text-sm text-gray-500">{{ category.products }} products</p>
              
              <!-- Toggle switch -->
              <div class="mt-3 flex items-center justify-between">
                <span class="text-xs text-gray-500">Status</span>
                <Switch
                  v-model="category.enabled"
                  @update:modelValue="handleCategoryToggle(category)"
                  :class="category.enabled ? 'bg-blue-600' : 'bg-gray-200'"
                  class="relative inline-flex h-5 w-9 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-blue-600 focus:ring-offset-2"
                >
                  <span
                    :class="category.enabled ? 'translate-x-4' : 'translate-x-0'"
                    class="pointer-events-none inline-block h-4 w-4 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out"
                  />
                </Switch>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Recent Activity -->
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Pending Approvals -->
        <div class="bg-white rounded-lg shadow">
          <div class="p-6 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">Pending Approvals</h3>
          </div>
          <div class="p-6">
            <div class="space-y-4">
              <div 
                v-for="approval in pendingApprovals" 
                :key="approval.id"
                class="flex items-center justify-between p-4 border border-gray-200 rounded-lg"
              >
                <div>
                  <p class="font-medium text-gray-900">{{ approval.title }}</p>
                  <p class="text-sm text-gray-500">{{ approval.type }} - {{ approval.category }}</p>
                </div>
                <div class="flex space-x-2">
                  <button class="px-3 py-1 text-sm bg-green-100 text-green-800 rounded-md hover:bg-green-200">
                    Approve
                  </button>
                  <button class="px-3 py-1 text-sm bg-red-100 text-red-800 rounded-md hover:bg-red-200">
                    Reject
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Recent Activity Feed -->
        <div class="bg-white rounded-lg shadow">
          <div class="p-6 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">Recent Activity</h3>
          </div>
          <div class="p-6">
            <div class="space-y-4">
              <div 
                v-for="activity in recentActivity" 
                :key="activity.id"
                class="flex items-start space-x-3"
              >
                <div 
                  class="flex-shrink-0 w-8 h-8 rounded-full flex items-center justify-center"
                  :style="{ backgroundColor: activity.color }"
                >
                  <component :is="activity.icon" class="h-4 w-4 text-white" />
                </div>
                <div class="flex-1 min-w-0">
                  <p class="text-sm text-gray-900">{{ activity.description }}</p>
                  <p class="text-xs text-gray-500">{{ activity.time }}</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script>
import { ref, onMounted } from 'vue'
import { Switch } from '@headlessui/vue'
import AdminLayout from './AdminLayout.vue'
import {
  CurrencyDollarIcon,
  UsersIcon,
  ShoppingCartIcon,
  BellIcon,
  BuildingStorefrontIcon,
  ShoppingBagIcon,
  GiftIcon
} from '@heroicons/vue/24/outline'
import { useSettings } from '../composables/useSettings.js'

export default {
  name: 'AdminDashboard',
  components: {
    AdminLayout,
    Switch
  },
  setup() {
    const { formatCurrency, siteSettings, paymentSettings, shippingSettings } = useSettings()
    
    const handlePageChange = (pageName) => {
      console.log('Page changed to:', pageName)
      // Handle navigation here - you can emit events or use router
    }

    const stats = ref([])
    const categories = ref([])
    const pendingApprovals = ref([])
    const recentActivity = ref([])
    const loading = ref(true)

    // Fetch dashboard data from API
    const fetchDashboardData = async () => {
      try {
        loading.value = true
        const response = await fetch('/api/admin/dashboard', {
          credentials: 'same-origin',
          headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
        })
        const data = await response.json()
        
        // Transform stats for display
        stats.value = [
          {
            name: 'Total Revenue',
            value: formatCurrency(data.stats.total_revenue || 0),
            change: 12.5, // This could come from API calculation
            icon: CurrencyDollarIcon,
            iconColor: 'bg-green-500'
          },
          {
            name: 'Active Users',
            value: (data.stats.active_users || 0).toLocaleString(),
            change: 8.2,
            icon: UsersIcon,
            iconColor: 'bg-blue-500'
          },
          {
            name: 'Total Orders',
            value: (data.stats.total_orders || 0).toLocaleString(),
            change: -2.1,
            icon: ShoppingCartIcon,
            iconColor: 'bg-purple-500'
          },
          {
            name: 'Pending Approvals',
            value: (data.stats.pending_approvals || 0).toString(),
            change: 15.3,
            icon: BellIcon,
            iconColor: 'bg-orange-500'
          }
        ]

        categories.value = (data.categories || []).map(cat => ({
          ...cat,
          revenue: formatCurrency(cat.revenue || 0)
        }))
        
        pendingApprovals.value = data.pending_approvals
        recentActivity.value = data.recent_activity

      } catch (error) {
        console.error('Error fetching dashboard data:', error)
      } finally {
        loading.value = false
      }
    }

    // Update category status
    const updateCategoryStatus = async (categoryId, enabled) => {
      try {
        const response = await fetch(`/api/admin/categories/${categoryId}`, {
          method: 'PUT',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') || '',
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
          },
          credentials: 'same-origin',
          body: JSON.stringify({ is_active: enabled })
        })
        
        if (response.ok) {
          // Update local state
          const categoryIndex = categories.value.findIndex(cat => cat.id === categoryId)
          if (categoryIndex !== -1) {
            // keep local display field `enabled` in sync but update source is_active
            categories.value[categoryIndex].enabled = enabled
            categories.value[categoryIndex].is_active = enabled
          }
        }
      } catch (error) {
        console.error('Error updating category:', error)
      }
    }

    // Watch for category status changes
    const handleCategoryToggle = (category) => {
      updateCategoryStatus(category.id, category.enabled)
    }

    // Load data on component mount
    onMounted(() => {
      fetchDashboardData()
    })

    return {
      handlePageChange,
      stats,
      categories,
      pendingApprovals,
      recentActivity,
      loading,
      handleCategoryToggle,
      formatCurrency,
      siteSettings,
      paymentSettings,
      shippingSettings
    }
  }
}
</script>
