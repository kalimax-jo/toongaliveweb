<template>
  <div class="min-h-screen bg-gray-50" data-admin-shell>
    <!-- Mobile sidebar overlay -->
    <div
      v-show="sidebarOpen"
      class="fixed inset-0 bg-black/40 z-40 lg:hidden"
      @click="sidebarOpen = false"
    ></div>

    <!-- Sidebar -->
    <div
      class="fixed inset-y-0 left-0 w-64 bg-admin-black text-gray-100 shadow-lg z-50 transform transition-transform duration-200 ease-in-out lg:translate-x-0"
      :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
    >
      <div class="flex flex-col h-full">
        <!-- Brand -->
        <div class="flex items-center justify-between h-14 border-b border-admin-forest px-4">
          <a href="/admin" class="flex items-center gap-3 min-w-0">
            <img
              src="/image/logo.png"
              alt="Toonga"
              class="h-8 w-auto object-contain"
            />
            <span class="text-xs font-semibold text-gray-100 truncate">Toonga Admin</span>
          </a>
          <button
            type="button"
            class="lg:hidden p-2 rounded-md text-gray-300 hover:bg-admin-forest"
            @click="sidebarOpen = false"
            aria-label="Close sidebar"
          >
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>

        <!-- Navigation -->
        <nav class="admin-scrollbar flex-1 px-3 py-3 space-y-1 overflow-y-auto">
          <template v-for="item in navigation" :key="item.name">
            <div v-if="!item.children">
              <a
                :href="item.href"
                :class="[
                  item.current
                    ? 'bg-admin-forest text-white'
                    : 'text-gray-200 hover:bg-admin-forest hover:text-white',
                  'group flex items-center px-3 py-1.5 text-xs font-semibold rounded-md transition-colors duration-200'
                ]"
                @click.prevent="navigateToPage(item)"
              >
                <component
                  :is="item.icon"
                  :class="[
                    item.current
                      ? 'text-gray-200'
                      : 'text-gray-400 group-hover:text-gray-200',
                    'mr-2.5 h-4 w-4 transition-colors duration-200'
                  ]"
                />
                {{ item.name }}
              </a>
            </div>

            <div v-else>
              <!-- Parent item -->
              <button
                type="button"
                class="w-full text-left group flex items-center px-3 py-1.5 text-xs font-semibold rounded-md text-gray-200 hover:bg-admin-forest hover:text-white transition-colors duration-200"
                @click.prevent="toggleGroup(item.name)"
              >
                <component
                  :is="item.icon"
                  :class="[
                    item.current
                      ? 'text-gray-200'
                      : 'text-gray-400 group-hover:text-gray-200',
                    'mr-2.5 h-4 w-4 transition-colors duration-200'
                  ]"
                />
                <span class="flex-1">{{ item.name }}</span>
                <svg class="w-4 h-4 transform transition-transform" :class="{ 'rotate-180': isGroupOpen(item.name) }" viewBox="0 0 20 20" fill="currentColor">
                  <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.584l3.71-4.354a.75.75 0 111.14.976l-4.25 5a.75.75 0 01-1.14 0l-4.25-5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                </svg>
              </button>

              <!-- Children -->
              <div v-show="isGroupOpen(item.name)" class="mt-1 space-y-1 pl-10">
                <template v-for="child in item.children" :key="child.name">
                  <a
                    v-if="!child.children"
                    :href="child.href"
                    :class="[
                      child.current
                        ? 'bg-admin-forest text-white font-semibold'
                        : 'text-gray-300 hover:bg-admin-forest hover:text-white',
                      'block px-3 py-1.5 text-xs rounded-md transition-colors duration-150'
                    ]"
                    @click.prevent="navigateToPage(child)"
                  >
                    {{ child.name }}
                  </a>

                  <div v-else>
                    <button
                      type="button"
                      class="w-full text-left group flex items-center px-3 py-1.5 text-xs font-semibold rounded-md text-gray-200 hover:bg-admin-forest hover:text-white transition-colors duration-200"
                      @click.prevent="toggleGroup(childGroupKey(item.name, child.name))"
                    >
                      <span class="flex-1">{{ child.name }}</span>
                      <svg class="w-4 h-4 transform transition-transform" :class="{ 'rotate-180': isGroupOpen(childGroupKey(item.name, child.name)) }" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.584l3.71-4.354a.75.75 0 111.14.976l-4.25 5a.75.75 0 01-1.14 0l-4.25-5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                      </svg>
                    </button>
                    <div v-show="isGroupOpen(childGroupKey(item.name, child.name))" class="mt-1 space-y-1 pl-4">
                      <a
                        v-for="sub in child.children"
                        :key="sub.name"
                        :href="sub.href"
                        :class="[
                          sub.current
                            ? 'bg-admin-forest text-white font-semibold'
                            : 'text-gray-300 hover:bg-admin-forest hover:text-white',
                          'block px-3 py-1.5 text-xs rounded-md transition-colors duration-150'
                        ]"
                        @click.prevent="navigateToPage(sub)"
                      >
                        {{ sub.name }}
                      </a>
                    </div>
                  </div>
                </template>
              </div>
            </div>
          </template>
        </nav>
      </div>
    </div>

    <!-- Main content -->
    <div class="lg:ml-64">
      <!-- Top navigation -->
      <div class="admin-topbar sticky top-0 z-40 border-b border-admin-forest bg-gradient-to-r from-admin-black via-admin-forest to-admin-black">
        <div class="flex items-center justify-between h-12 px-3 sm:px-5">
          <div class="min-w-0">
            <h1 class="text-sm sm:text-base font-semibold text-white leading-tight truncate">{{ resolvedPageTitle }}</h1>
            <p v-if="resolvedPageDescription" class="text-[10px] sm:text-[11px] text-gray-200 mt-0.5 leading-snug truncate">{{ resolvedPageDescription }}</p>
          </div>
          <div class="flex items-center gap-2 sm:gap-3">
            <!-- Mobile menu button -->
            <button
              type="button"
              class="lg:hidden p-1.5 rounded-md text-gray-200 hover:bg-admin-forest"
              @click="sidebarOpen = true"
              aria-label="Open sidebar"
            >
              <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
              </svg>
            </button>

            <!-- Business Info -->
            <div class="hidden lg:flex items-center gap-4 text-[11px] text-gray-200">
              <div v-if="isLoaded && siteSettings.email" class="flex items-center space-x-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
                <span>{{ siteSettings.email }}</span>
              </div>
              <div v-if="isLoaded && siteSettings.phone" class="flex items-center space-x-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                </svg>
                <span>{{ siteSettings.phone }}</span>
              </div>
            </div>
            
            <!-- Quick Actions -->
            <div
              class="admin-topbar-actions hidden sm:flex items-center gap-2 text-xs
                [&>a]:inline-flex [&>a]:items-center [&>a]:gap-1.5 [&>a]:!px-3 [&>a]:!py-1.5 [&>a]:rounded-md [&>a]:font-semibold
                [&>button]:inline-flex [&>button]:items-center [&>button]:gap-1.5 [&>button]:!px-3 [&>button]:!py-1.5 [&>button]:rounded-md [&>button]:font-semibold
                [&>a]:!text-xs [&>button]:!text-xs"
            >
              <slot name="headerActions"></slot>
            </div>
            
            <!-- Notifications (badge hidden until real count exists) -->
            <button class="p-1 text-white/90 hover:bg-admin-forest rounded-md relative" type="button" aria-label="Notifications">
              <BellIcon class="h-5 w-5" />
              <span v-if="notificationCount > 0" class="absolute -top-1 -right-1 h-5 w-5 bg-red-500 text-white text-xs rounded-full flex items-center justify-center">
                {{ notificationCount }}
              </span>
            </button>
            
            <!-- Profile dropdown -->
            <div class="relative">
              <button 
                @click="showProfileMenu = !showProfileMenu"
                class="flex items-center gap-2 text-xs sm:text-sm font-medium text-gray-100 hover:text-white focus:outline-none transition-colors duration-200"
              >
                <div class="h-6 w-6 rounded-full bg-admin-forest flex items-center justify-center text-gray-100 font-semibold text-[11px] overflow-hidden">
                  <span v-if="userInitials">{{ userInitials }}</span>
                  <svg v-else class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A10.97 10.97 0 0112 15c2.5 0 4.847.831 6.879 2.232M15 10a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 22a10 10 0 100-20 10 10 0 000 20z" />
                  </svg>
                </div>
                <div class="hidden sm:flex flex-col items-start">
                  <span v-if="userName" class="text-xs font-semibold leading-none">{{ userName }}</span>
                  <span v-if="userRole" class="text-[10px] text-gray-300 leading-none mt-0.5">{{ userRole }}</span>
                </div>
                <svg class="h-4 w-4 transition-transform duration-200 text-gray-200" :class="{ 'rotate-180': showProfileMenu }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
                  class="absolute right-0 mt-2 w-56 rounded-md shadow-lg py-1 z-50 border border-admin-forest bg-admin-black"
                  @click.stop
                >
                  <div class="px-4 py-2 border-b border-admin-forest/60">
                    <p v-if="userName" class="text-sm font-semibold text-white">{{ userName }}</p>
                    <p v-if="userEmail" class="text-xs text-gray-300">{{ userEmail }}</p>
                  </div>
                  <button 
                    @click="handleLogout"
                    class="block w-full text-left px-4 py-2 text-sm text-gray-100 hover:bg-admin-forest transition-colors duration-150"
                  >
                    <i class="fa-solid fa-right-from-bracket mr-2"></i>Sign out
                  </button>
                </div>
              </transition>
            </div>
          </div>
        </div>
      </div>

      <!-- Page content -->
      <div class="p-3 sm:p-4">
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
  ClipboardDocumentListIcon,
  BellAlertIcon,
  TruckIcon,
  PhotoIcon
} from '@heroicons/vue/24/outline'
import { useSettings } from '../composables/useSettings.js'

export default {
  name: 'AdminLayout',
  components: {
    BellIcon
  },
  props: {
    title: {
      type: String,
      default: ''
    },
    description: {
      type: String,
      default: ''
    },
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

    const resolvedPageTitle = computed(() => props.pageTitle || props.title || 'Dashboard')
    const resolvedPageDescription = computed(() => props.pageDescription || props.description || '')
    const notificationCount = ref(0)
    const showProfileMenu = ref(false)
    const userName = ref(null)
    const userEmail = ref(null)
    const userRole = ref(null)
    const sidebarOpen = ref(false)
    const userInitials = computed(() => {
      if (!userName.value) return ''
      return userName.value
        .split(' ')
        .filter(Boolean)
        .map(name => name.charAt(0))
        .join('')
        .toUpperCase()
    })

    const expandedGroups = ref({})

    const toggleGroup = (name) => {
      expandedGroups.value[name] = !expandedGroups.value[name]
    }

    const isGroupOpen = (name) => !!expandedGroups.value[name]
    const childGroupKey = (parent, child) => `${parent}::${child}`

    const navigation = ref([
      {
        name: 'Dashboard',
        href: '/admin',
        route: 'admin.dashboard',
        icon: HomeIcon,
        current: false
      },
      {
        name: 'Category Management',
        href: '#',
        route: 'admin.categories',
        icon: CubeIcon,
        current: false,
        children: [
          { name: 'Main Categories', href: '/admin/categories', route: 'admin.categories', current: false },
          { name: 'Sub Categories', href: '/admin/subcategories', route: 'admin.subcategories', current: false },
          { name: 'Attribute', href: '/admin/attributes', route: 'admin.attributes', current: false },
          { name: 'Landing Pages', href: '/admin/categories/landing', route: 'admin.categories.landing', current: false },
          { name: 'Experience Landing', href: '/admin/experience-landing', route: 'admin.experience-landing', current: false },
          { name: 'Restaurant', href: '/admin/restaurants', route: 'admin.restaurants', current: false }
        ]
      },
      {
        name: 'Vendor Management',
        href: '/admin/vendors',
        route: 'admin.vendors',
        icon: BuildingStorefrontIcon,
        current: false
      },
      {
        name: 'Contract Management',
        href: '/admin/contracts',
        route: 'admin.contracts',
        icon: DocumentTextIcon,
        current: false
      },
      {
        name: 'Contract Settings',
        href: '/admin/contract-settings',
        route: 'admin.contract-settings',
        icon: DocumentDuplicateIcon,
        current: false
      },
      {
        name: 'Terms & Conditions',
        href: '/admin/terms',
        route: 'admin.terms',
        icon: ClipboardDocumentListIcon,
        current: false
      },
      {
        name: 'Products',
        href: '#',
        icon: ShoppingBagIcon,
        current: false,
        children: [
          { name: 'Product List', href: '/admin/products', route: 'admin.products', current: false },
          { name: 'Product Approval', href: '/admin/products/approval', route: 'admin.products.approval', current: false }
        ]
      },
      {
        name: 'Experience',
        href: '#',
        icon: PlayCircleIcon,
        current: false,
        children: [
          { name: 'Dashboard', href: '/admin/experience/dashboard', route: 'admin.experience.dashboard', current: false },
          { name: 'Experiences', href: '/admin/experience/experiences', route: 'admin.experience.experiences', current: false },
          { name: 'Pending Approvals', href: '/admin/experience/pending', route: 'admin.experience.pending', current: false },
          { name: 'Categories & Tags', href: '/admin/experience/categories', route: 'admin.experience.categories', current: false },
          { name: 'Slots', href: '/admin/experience/slots', route: 'admin.experience.slots', current: false },
          { name: 'Add-ons', href: '/admin/experience/addons', route: 'admin.experience.addons', current: false },
          { name: 'Policies', href: '/admin/experience/policies', route: 'admin.experience.policies', current: false },
          { name: 'Bookings', href: '/admin/experience/bookings', route: 'admin.experience.bookings', current: false },
          { name: 'Tickets (QR)', href: '/admin/experience/tickets', route: 'admin.experience.tickets', current: false },
          { name: 'Experience Types', href: '/admin/experience/types', route: 'admin.experience.types', current: false },
          { name: 'Vibes', href: '/admin/experience/vibes', route: 'admin.experience.vibes', current: false },
          {
            name: 'Table Management',
            href: '#',
            current: false,
            children: [
              { name: 'Venues', href: '/admin/experience/table-management/venues', route: 'admin.experience.table.venues', current: false },
              { name: 'Tables', href: '/admin/experience/table-management/tables', route: 'admin.experience.table.tables', current: false },
              { name: 'Slot Inventory', href: '/admin/experience/table-management/slot-inventory', route: 'admin.experience.table.slot-inventory', current: false },
              { name: 'Table Holds', href: '/admin/experience/table-management/table-holds', route: 'admin.experience.table.holds', current: false },
              { name: 'Booking Tables', href: '/admin/experience/table-management/booking-tables', route: 'admin.experience.table.booking-tables', current: false }
            ]
          },
          { name: 'Preference Questions', href: '/admin/experience/preferences/questions', route: 'admin.experience.preferences.questions', current: false },
          { name: 'Preference Options', href: '/admin/experience/preferences/options', route: 'admin.experience.preferences.options', current: false },
          { name: 'Preference Answers', href: '/admin/experience/preferences/answers', route: 'admin.experience.preferences.answers', current: false }
        ]
      },
      {
        name: 'Media Library',
        href: '/admin/media',
        route: 'admin.media',
        icon: PhotoIcon,
        current: false
      },
      {
        name: 'Toonga Stock',
        href: '/admin/toonga-stock',
        route: 'admin.toonga-stock',
        icon: CubeIcon,
        current: false
      },
      {
        name: 'Orders & Sales',
        href: '/admin/orders',
        route: 'admin.orders',
        icon: ShoppingBagIcon,
        current: false
      },
      {
        name: 'Delivery Desk',
        href: '/admin/deliveries',
        route: 'admin.deliveries',
        icon: TruckIcon,
        current: false
      },
      {
        name: 'Driver Portal',
        href: '/driver/login',
        route: 'driver.login',
        icon: TruckIcon,
        current: false
      },
      {
        name: 'Partner Management',
        href: '/admin/partners',
        route: 'admin.partners',
        icon: UserGroupIcon,
        current: false
      },
      {
        name: 'Offer Management',
        href: '/admin/offers',
        route: 'admin.offers',
        icon: GiftIcon,
        current: false
      },
      {
        name: 'Ads Management',
        href: '/admin/ads',
        route: 'admin.ads',
        icon: MegaphoneIcon,
        current: false
      },
      {
        name: 'Nightlife',
        href: '/admin/nightlife',
        route: 'admin.nightlife',
        icon: PlayCircleIcon,
        current: false,
        children: [
          { name: 'Nightlife Overview', href: '/admin/nightlife', route: 'admin.nightlife', current: false },
          { name: 'Ticket Management', href: '/admin/nightlife/tickets', route: 'admin.nightlife.tickets', current: false }
        ]
      },
      {
        name: 'Payments & Commissions',
        href: '/admin/payments',
        route: 'admin.payments',
        icon: CreditCardIcon,
        current: false
      },
      {
        name: 'Payment Testing',
        href: '/admin/tools/momo-test',
        route: 'admin.momo-test',
        icon: CreditCardIcon,
        current: false
      },
      {
        name: 'Rewards Configuration',
        href: '/admin/rewards',
        route: 'admin.rewards',
        icon: TrophyIcon,
        current: false
      },
      {
        name: 'Analytics & Reports',
        href: '/admin/analytics',
        route: 'admin.analytics',
        icon: ChartBarIcon,
        current: false
      },
      {
        name: 'Push Notifications',
        href: '/admin/notifications',
        route: 'admin.notifications',
        icon: BellAlertIcon,
        current: false
      },
      {
        name: 'User Management',
        href: '/admin/users',
        route: 'admin.users',
        icon: UsersIcon,
        current: false
      },
      {
        name: 'Sales Management',
        href: '/admin/sales',
        route: 'admin.sales',
        icon: UsersIcon,
        current: false
      },
      {
        name: 'System Settings',
        href: '/admin/settings',
        route: 'admin.settings',
        icon: CogIcon,
        current: false
      }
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
          userName.value = userData?.name || null
          userEmail.value = userData?.email || null
          userRole.value = userData?.role || null
        }
      } catch (error) {
        console.log('Could not fetch user info:', error)
      }
    }

    const updateNavigationState = (identifier) => {
      const key = identifier || navigation.value[0]?.route || navigation.value[0]?.name
      navigation.value.forEach(item => {
        let childActive = false
        if (item.children) {
          item.children.forEach(child => {
            const childKey = child.route || child.name
            if (child.children) {
              let grandChildActive = false
              child.children.forEach(sub => {
                const subKey = sub.route || sub.name
                sub.current = subKey === key
                if (sub.current) {
                  grandChildActive = true
                }
              })
              child.current = grandChildActive
              if (grandChildActive) {
                expandedGroups.value[childGroupKey(item.name, child.name)] = true
                childActive = true
              }
            } else {
              child.current = childKey === key
              if (child.current) {
                childActive = true
              }
            }
          })
        }
        const itemKey = item.route || item.name
        item.current = itemKey === key || childActive
        if (childActive) {
          expandedGroups.value[item.name] = true
        }
      })
      emit('page-changed', key)
    }

    const deriveActiveKeyFromPath = () => {
      const path = window.location?.pathname || ''
      if (!path) return null

      // Normalize some nested paths to their parent nav items
      const normalizedPath =
        path.startsWith('/admin/categories/') ? '/admin/categories' :
        path.startsWith('/admin/products/') ? (path.startsWith('/admin/products/approval') ? '/admin/products/approval' : '/admin/products') :
        path.startsWith('/admin/experience/') ? path :
        path.startsWith('/admin/offers/') ? '/admin/offers' :
        path.startsWith('/admin/ads/') ? '/admin/ads' :
        path.startsWith('/admin/partners/') ? '/admin/partners' :
        path

      const candidates = []
      navigation.value.forEach(item => {
        if (item.href && item.href !== '#') {
          candidates.push({ href: item.href, key: item.route || item.name })
        }
        if (item.children?.length) {
          item.children.forEach(child => {
            if (child.children?.length) {
              child.children.forEach(sub => {
                if (sub.href && sub.href !== '#') {
                  candidates.push({ href: sub.href, key: sub.route || sub.name })
                }
              })
            } else if (child.href && child.href !== '#') {
              candidates.push({ href: child.href, key: child.route || child.name })
            }
          })
        }
      })

      let best = null
      for (const c of candidates) {
        if (c.href === normalizedPath) {
          if (!best || c.href.length > best.href.length) best = c
        }
      }
      return best?.key || null
    }

    // Navigation handler
    const navigateToPage = (item) => {
      showProfileMenu.value = false
      sidebarOpen.value = false
      const identifier = item.route || item.name
      updateNavigationState(identifier)
      window.location.href = item.href
    }

    const setActivePage = (identifier) => {
      updateNavigationState(identifier)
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
      const derived = deriveActiveKeyFromPath()
      if (derived) {
        setActivePage(derived)
        return
      }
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
      sidebarOpen,
      resolvedPageTitle,
      resolvedPageDescription,
      setActivePage,
      navigateToPage,
      handleLogout,
      toggleGroup,
      isGroupOpen,
      childGroupKey
    }
  }
}
</script>
