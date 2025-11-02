<template>
  <div class="min-h-screen bg-gray-50">
    <!-- Sidebar -->
    <div class="fixed inset-y-0 left-0 w-64 bg-white shadow-lg z-50">
      <div class="flex flex-col h-full">
        <!-- Logo -->
        <div class="flex items-center justify-center h-16 border-b border-gray-200 px-4">
          <div v-if="isLoaded && siteSettings.admin_logo" class="flex items-center">
            <img 
              :src="`/storage/${siteSettings.admin_logo}`" 
              :alt="siteSettings.site_name || 'Toonga'"
              class="h-8 w-auto object-contain"
              @error="showFallbackLogo = true"
              v-show="!showFallbackLogo"
            />
            <span v-show="showFallbackLogo" class="text-xl font-bold text-gray-900">
              {{ (siteSettings.site_name || 'Toonga').split(' ')[0] }}
            </span>
          </div>
          <div v-else-if="isLoaded && siteSettings.site_logo" class="flex items-center">
            <img 
              :src="`/storage/${siteSettings.site_logo}`" 
              :alt="siteSettings.site_name || 'Toonga'"
              class="h-8 w-auto object-contain"
              @error="showFallbackLogo = true"
              v-show="!showFallbackLogo"
            />
            <span v-show="showFallbackLogo" class="text-xl font-bold text-gray-900">
              {{ (siteSettings.site_name || 'Toonga').split(' ')[0] }}
            </span>
          </div>
          <div v-else class="flex items-center">
            <div class="bg-blue-600 text-white rounded-lg p-2 mr-3">
              <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                <path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z"/>
              </svg>
            </div>
            <h1 class="text-xl font-bold text-gray-900">{{ (isLoaded ? siteSettings.site_name : 'Toonga') || 'Toonga Marketplace' }}</h1>
          </div>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 px-4 py-4 space-y-2 overflow-y-auto">
          <template v-for="item in navigation" :key="item.name">
            <div v-if="!item.children">
              <a
                :href="item.href"
                :class="[
                  item.current
                    ? 'bg-gray-100 text-gray-900'
                    : 'text-gray-700 hover:bg-gray-50 hover:text-gray-900',
                  'group flex items-center px-2 py-2 text-sm font-medium rounded-md transition-colors duration-200'
                ]"
                @click.prevent="navigateToPage(item)"
              >
                <component
                  :is="item.icon"
                  :class="[
                    item.current
                      ? 'text-gray-500'
                      : 'text-gray-400 group-hover:text-gray-500',
                    'mr-3 h-6 w-6 transition-colors duration-200'
                  ]"
                />
                {{ item.name }}
              </a>
            </div>

            <div v-else>
              <!-- Parent item -->
              <button
                type="button"
                class="w-full text-left group flex items-center px-2 py-2 text-sm font-medium rounded-md text-gray-700 hover:bg-gray-50 hover:text-gray-900 transition-colors duration-200"
                @click.prevent="showCategoryChildren = !showCategoryChildren"
              >
                <component
                  :is="item.icon"
                  class="mr-3 h-6 w-6 text-gray-400 group-hover:text-gray-500"
                />
                <span class="flex-1">{{ item.name }}</span>
                <svg class="w-4 h-4 transform transition-transform" :class="{ 'rotate-180': showCategoryChildren }" viewBox="0 0 20 20" fill="currentColor">
                  <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.584l3.71-4.354a.75.75 0 111.14.976l-4.25 5a.75.75 0 01-1.14 0l-4.25-5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                </svg>
              </button>

              <!-- Children -->
              <div v-show="showCategoryChildren" class="mt-1 space-y-1 pl-9">
                <a v-for="child in item.children" :key="child.name" :href="child.href" class="block px-2 py-2 text-sm text-gray-600 hover:bg-gray-50 rounded-md" @click.prevent="navigateToPage(child)">
                  {{ child.name }}
                </a>
              </div>
            </div>
          </template>
        </nav>
      </div>
    </div>

    <!-- Main content -->
    <div class="ml-64">
      <!-- Top navigation -->
      <div class="bg-white shadow-sm border-b border-gray-200">
        <div class="flex items-center justify-between h-16 px-6">
          <div>
            <h1 class="text-2xl font-semibold text-gray-900">{{ pageTitle }}</h1>
            <p v-if="pageDescription" class="text-sm text-gray-500 mt-1">{{ pageDescription }}</p>
          </div>
          <div class="flex items-center space-x-4">
            <!-- Business Info -->
            <div class="hidden lg:flex items-center space-x-4 text-sm text-gray-600">
              <div v-if="isLoaded && siteSettings.contact_email" class="flex items-center space-x-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
                <span>{{ siteSettings.contact_email }}</span>
              </div>
              <div v-if="isLoaded && siteSettings.contact_phone" class="flex items-center space-x-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                </svg>
                <span>{{ siteSettings.contact_phone }}</span>
              </div>
            </div>
            
            <!-- Quick Actions -->
            <div class="flex items-center space-x-2">
              <slot name="headerActions"></slot>
            </div>
            
            <!-- Notifications -->
            <button class="p-2 text-gray-400 hover:text-gray-500 relative">
              <BellIcon class="h-6 w-6" />
              <span v-if="notificationCount > 0" class="absolute -top-1 -right-1 h-5 w-5 bg-red-500 text-white text-xs rounded-full flex items-center justify-center">
                {{ notificationCount }}
              </span>
            </button>
            
            <!-- Profile dropdown -->
            <div class="relative">
              <button 
                @click="showProfileMenu = !showProfileMenu"
                class="flex items-center space-x-3 text-sm font-medium text-gray-700 hover:text-gray-900 focus:outline-none transition-colors duration-200"
              >
                <div class="h-8 w-8 rounded-full bg-gradient-to-r from-blue-500 to-purple-600 flex items-center justify-center text-white font-semibold text-sm">
                  {{ userInitials }}
                </div>
                <div class="flex flex-col items-start">
                  <span class="text-sm font-medium">{{ userName }}</span>
                  <span class="text-xs text-gray-500">{{ userRole }}</span>
                </div>
                <svg class="h-4 w-4 transition-transform duration-200" :class="{ 'rotate-180': showProfileMenu }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
              </button>
              
              <!-- Dropdown menu -->
              <transition
                enter-active-class="transition ease-out duration-100"
                enter-from-class="transform opacity-0 scale-95"
                enter-to-class="transform opacity-100 scale-100"
                leave-active-class="transition ease-in duration-75"
                leave-from-class="transform opacity-100 scale-100"
                leave-to-class="transform opacity-0 scale-95"
              >
                <div 
                  v-if="showProfileMenu"
                  class="absolute right-0 mt-2 w-56 bg-white rounded-md shadow-lg py-1 z-50 border border-gray-200"
                  @click.stop
                >
                  <div class="px-4 py-2 border-b border-gray-100">
                    <p class="text-sm font-medium text-gray-900">{{ userName }}</p>
                    <p class="text-sm text-gray-500">{{ userEmail }}</p>
                  </div>
                  <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition-colors duration-150">
                    <i class="fas fa-user mr-2"></i>Profile Settings
                  </a>
                  <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition-colors duration-150">
                    <i class="fas fa-cog mr-2"></i>Account Settings
                  </a>
                  <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition-colors duration-150">
                    <i class="fas fa-shield-alt mr-2"></i>Security
                  </a>
                  <hr class="my-1">
                  <button 
                    @click="handleLogout"
                    class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition-colors duration-150"
                  >
                    <i class="fas fa-sign-out-alt mr-2"></i>Sign out
                  </button>
                </div>
              </transition>
            </div>
          </div>
        </div>
      </div>

      <!-- Page content -->
      <div class="p-6">
        <slot></slot>
      </div>
    </div>
  </div>
</template>

<script>
import { ref, computed, onMounted, onUnmounted } from 'vue'
import { BellIcon } from '@heroicons/vue/24/outline'
import {
  HomeIcon,
  PlayCircleIcon,
  CubeIcon,
  UserGroupIcon,
  ShoppingBagIcon,
  GiftIcon,
  CreditCardIcon,
  TrophyIcon,
  ChartBarIcon,
  MegaphoneIcon,
  CogIcon,
  UsersIcon,
  BuildingStorefrontIcon,
  DocumentTextIcon,
  DocumentDuplicateIcon,
  ClipboardDocumentListIcon
} from '@heroicons/vue/24/outline'
import { useSettings } from '../composables/useSettings.js'

export default {
  name: 'AdminLayout',
  components: {
    BellIcon
  },
  props: {
    pageTitle: {
      type: String,
      default: 'Dashboard'
    },
    pageDescription: {
      type: String,
      default: ''
    },
    activePage: {
      type: String,
      default: 'Dashboard'
    }
  },
  emits: ['page-changed'],
  setup(props, { emit }) {
    const { siteSettings, isLoaded } = useSettings()
    const showFallbackLogo = ref(false)
    const notificationCount = ref(5)
    const showProfileMenu = ref(false)
    const userName = ref('Admin User')
    const userEmail = computed(() => (isLoaded.value ? siteSettings.value.contact_email : null) || 'admin@toonga.rw')
    const userRole = ref('Administrator')
    const userInitials = computed(() => {
      return userName.value.split(' ').map(name => name.charAt(0)).join('').toUpperCase()
    })

    const showCategoryChildren = ref(false)

    const navigation = ref([
      { name: 'Dashboard', href: '/admin', route: 'admin.dashboard', icon: HomeIcon, current: false },
      { name: 'Category Management', href: '#', route: 'admin.categories', icon: CubeIcon, current: false, children: [
        { name: 'Main Categories', href: '/admin/categories', route: 'admin.categories' },
        { name: 'Sub Categories', href: '/admin/subcategories', route: 'admin.subcategories' },
        { name: 'Attribute', href: '/admin/attributes', route: 'admin.attributes' },
        { name: 'Landing Pages', href: '/admin/categories/landing', route: 'admin.categories.landing' }
      ] },
  { name: 'Vendor Management', href: '/admin/vendors', route: 'admin.vendors', icon: BuildingStorefrontIcon, current: false },
      { name: 'Contract Management', href: '/admin/contracts', route: 'admin.contracts', icon: DocumentTextIcon, current: false },
      { name: 'Contract Settings', href: '/admin/contract-settings', route: 'admin.contract-settings', icon: DocumentDuplicateIcon, current: false },
      { name: 'Terms & Conditions', href: '/admin/terms', route: 'admin.terms', icon: ClipboardDocumentListIcon, current: false },
      { 
        name: 'Products', 
        href: '#', 
        icon: ShoppingBagIcon, 
        current: false,
        children: [
          { name: 'Product List', href: '/admin/products', route: 'admin.products' },
          { name: 'Product Approval', href: '/admin/products/approval', route: 'admin.products.approval' }
        ] 
      },
  { name: 'Orders & Sales', href: '/admin/orders', route: 'admin.orders', icon: ShoppingBagIcon, current: false },
  { name: 'Partner Management', href: '/admin/partners', route: 'admin.partners', icon: UserGroupIcon, current: false },
  { name: 'Offer Management', href: '/admin/offers', route: 'admin.offers', icon: GiftIcon, current: false },
  { name: 'Ads Management', href: '/admin/ads', route: 'admin.ads', icon: MegaphoneIcon, current: false },
  { name: 'Nightlife', href: '/admin/nightlife', route: 'admin.nightlife', icon: PlayCircleIcon, current: false },
  { name: 'Payments & Commissions', href: '/admin/payments', route: 'admin.payments', icon: CreditCardIcon, current: false },
      { name: 'Rewards Configuration', href: '/admin/rewards', route: 'admin.rewards', icon: TrophyIcon, current: false },
      { name: 'Analytics & Reports', href: '/admin/analytics', route: 'admin.analytics', icon: ChartBarIcon, current: false },
      { name: 'User Management', href: '/admin/users', route: 'admin.users', icon: UsersIcon, current: false },
      { name: 'Sales Management', href: '/admin/sales', route: 'admin.sales', icon: UsersIcon, current: false },
      { name: 'System Settings', href: '/admin/settings', route: 'admin.settings', icon: CogIcon, current: false },
    ])

    // Fetch user information
    const fetchUserInfo = async () => {
      try {
        const response = await fetch('/api/admin/user', {
          headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
          }
        })
        
        if (response.ok) {
          const userData = await response.json()
          userName.value = userData.name || 'Admin User'
          userEmail.value = userData.email || 'admin@toonga.com'
          userRole.value = userData.role || 'Administrator'
        }
      } catch (error) {
        console.log('Could not fetch user info:', error)
        // Keep default values
      }
    }

    // Navigation handler
    const navigateToPage = (item) => {
      // Close profile menu if open
      showProfileMenu.value = false
      
      // Update active state
      setActivePage(item.name)
      
      // Navigate to the page
      window.location.href = item.href
    }

    // Update active page
    const setActivePage = (pageName) => {
      navigation.value.forEach(item => {
        item.current = item.name === pageName
      })
      emit('page-changed', pageName)
    }

    // Handle logout
    const handleLogout = async () => {
      try {
        const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
        
        const response = await fetch('/logout', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': token
          }
        })

        if (response.ok) {
          window.location.href = '/login'
        }
      } catch (error) {
        console.error('Logout error:', error)
      }
    }

    // Click outside handler for profile menu
    const handleClickOutside = (event) => {
      if (showProfileMenu.value && !event.target.closest('.relative')) {
        showProfileMenu.value = false
      }
    }

    // Set initial active page
    const initializeActivePage = () => {
      setActivePage(props.activePage)
    }

    // Lifecycle hooks
    onMounted(() => {
      initializeActivePage()
      fetchUserInfo()
      document.addEventListener('click', handleClickOutside)
    })

    onUnmounted(() => {
      document.removeEventListener('click', handleClickOutside)
    })

    return {
      navigation,
      notificationCount,
      showProfileMenu,
      userName,
      userEmail,
      userRole,
      userInitials,
      siteSettings,
      isLoaded,
      showFallbackLogo,
      setActivePage,
      navigateToPage,
      handleLogout,
      showCategoryChildren
    }
  }
}
</script>
