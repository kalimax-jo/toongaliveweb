<template>
  <AdminLayout pageTitle="Restaurant" pageDescription="Manage layouts, menus, and policies" activePage="Category Management">
    <template #headerActions>
      <button class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold rounded-md bg-gradient-to-r from-admin-green to-admin-forest text-white hover:shadow-sm disabled:opacity-60" :disabled="saving" @click="save">
        <i class="fa-solid fa-floppy-disk mr-2"></i>{{ saving ? 'Saving...' : 'Save Changes' }}
      </button>
    </template>

    <div class="rounded-xl border border-gray-200 bg-white shadow-sm p-4 sm:p-5">
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 items-start">
      <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4">
        <h3 class="text-sm font-semibold text-gray-900 mb-3">Vendors</h3>
        <input v-model="search" class="w-full mb-3 px-3 py-2 text-xs border border-gray-200 rounded bg-white text-gray-900 placeholder:text-gray-400 focus:border-admin-forest focus:ring-1 focus:ring-admin-forest/30" placeholder="Search vendors..." />
        <div class="space-y-2">
          <button
            v-for="v in filteredVendors"
            :key="v.id"
            class="w-full text-left px-3 py-1.5 text-xs rounded border border-gray-200 hover:border-admin-green"
            :class="{ 'border-admin-green bg-admin-green/10': selectedVendor?.id === v.id }"
            @click="selectVendor(v)"
          >
            <div class="flex items-center justify-between">
              <div class="font-medium text-gray-900">{{ v.business_name }}</div>
              <span class="text-[10px] px-2 py-0.5 rounded-full" :class="v.restaurant_enabled ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-gray-50 text-gray-500 border border-gray-200'">
                {{ v.restaurant_enabled ? 'Enabled' : 'Disabled' }}
              </span>
            </div>
          </button>
        </div>
      </div>

      <div class="lg:col-span-2 bg-white rounded-xl border border-gray-200 shadow-sm p-4">
        <div v-if="loading" class="py-12 text-center text-gray-400">Loading vendor data...</div>
        <div v-else-if="!selectedVendor" class="py-12 text-center text-gray-400">
          <div class="max-w-md mx-auto space-y-3">
            <div class="text-xs text-gray-400">Select a vendor to manage.</div>
            <select v-model="selectedVendorId" @change="onVendorSelect" class="w-full px-3 py-2 text-xs border border-gray-200 rounded bg-white text-gray-900 focus:border-admin-forest focus:ring-1 focus:ring-admin-forest/30">
              <option value="" disabled>Select vendor</option>
              <option v-for="v in filteredVendors" :key="v.id" :value="String(v.id)">{{ v.business_name }}</option>
            </select>
          </div>
        </div>
        <div v-else class="space-y-6">
          <div class="flex items-center justify-between">
            <div>
              <h3 class="text-sm font-semibold text-gray-900">{{ selectedVendor.business_name }}</h3>
              <p class="text-xs text-gray-400">Restaurant privilege</p>
            </div>
            <label class="inline-flex items-center gap-2 text-xs font-semibold text-gray-700">
              <input type="checkbox" v-model="form.restaurant_enabled" class="h-4 w-4 text-admin-forest" />
              Enabled
            </label>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
              <label class="block text-[11px] font-semibold text-gray-600 mb-1">Restaurant name</label>
              <input v-model="form.name" class="w-full px-3 py-2 text-xs border border-gray-200 rounded bg-white text-gray-900 placeholder:text-gray-400 focus:border-admin-forest focus:ring-1 focus:ring-admin-forest/30" placeholder="Name" />
            </div>
            <div>
              <label class="block text-[11px] font-semibold text-gray-600 mb-1">Map image URL</label>
              <input v-model="form.map_image_url" class="w-full px-3 py-2 text-xs border border-gray-200 rounded bg-white text-gray-900 placeholder:text-gray-400 focus:border-admin-forest focus:ring-1 focus:ring-admin-forest/30" placeholder="https://..." />
            </div>
          </div>

          <div>
            <label class="block text-[11px] font-semibold text-gray-600 mb-1">Description</label>
            <textarea v-model="form.description" rows="3" class="w-full px-3 py-2 text-xs border border-gray-200 rounded bg-white text-gray-900 focus:border-admin-forest focus:ring-1 focus:ring-admin-forest/30"></textarea>
          </div>

          <div>
            <label class="block text-[11px] font-semibold text-gray-600 mb-1">Policies</label>
            <textarea v-model="form.policies" rows="3" class="w-full px-3 py-2 text-xs border border-gray-200 rounded bg-white text-gray-900 focus:border-admin-forest focus:ring-1 focus:ring-admin-forest/30"></textarea>
          </div>

          <div>
            <label class="block text-[11px] font-semibold text-gray-600 mb-2">Gallery (image URLs)</label>
            <div class="space-y-2">
              <div v-for="(item, index) in form.gallery" :key="index" class="flex gap-2">
                <input v-model="form.gallery[index]" class="flex-1 px-3 py-2 text-xs border border-gray-200 rounded bg-white text-gray-900 placeholder:text-gray-400 focus:border-admin-forest focus:ring-1 focus:ring-admin-forest/30" placeholder="https://..." />
                <button class="text-xs font-semibold text-rose-600" @click="removeGallery(index)">Remove</button>
              </div>
            </div>
            <button class="mt-2 text-xs font-semibold text-admin-forest" @click="addGallery">+ Add image</button>
          </div>

          <div>
            <label class="block text-[11px] font-semibold text-gray-600 mb-2">Menu</label>
            <div class="space-y-2">
              <div v-for="(item, index) in form.menu" :key="index" class="grid grid-cols-1 md:grid-cols-4 gap-2">
                <input v-model="item.name" class="px-3 py-2 text-xs border border-gray-200 rounded bg-white text-gray-900 placeholder:text-gray-400 focus:border-admin-forest focus:ring-1 focus:ring-admin-forest/30" placeholder="Item name" />
                <input v-model="item.price" class="px-3 py-2 text-xs border border-gray-200 rounded bg-white text-gray-900 placeholder:text-gray-400 focus:border-admin-forest focus:ring-1 focus:ring-admin-forest/30" placeholder="Price" />
                <input v-model="item.description" class="md:col-span-2 px-3 py-2 text-xs border border-gray-200 rounded bg-white text-gray-900 placeholder:text-gray-400 focus:border-admin-forest focus:ring-1 focus:ring-admin-forest/30" placeholder="Description" />
                <button class="text-xs font-semibold text-rose-600 md:col-span-4 justify-self-start" @click="removeMenu(index)">Remove</button>
              </div>
            </div>
            <button class="mt-2 text-xs font-semibold text-admin-forest" @click="addMenu">+ Add menu item</button>
          </div>

          <div>
            <label class="block text-[11px] font-semibold text-gray-600 mb-2">Services</label>
            <div class="space-y-2">
              <div v-for="(item, index) in form.services" :key="index" class="grid grid-cols-1 md:grid-cols-3 gap-2">
                <input v-model="item.name" class="px-3 py-2 text-xs border border-gray-200 rounded bg-white text-gray-900 placeholder:text-gray-400 focus:border-admin-forest focus:ring-1 focus:ring-admin-forest/30" placeholder="Service name" />
                <input v-model="item.description" class="md:col-span-2 px-3 py-2 text-xs border border-gray-200 rounded bg-white text-gray-900 placeholder:text-gray-400 focus:border-admin-forest focus:ring-1 focus:ring-admin-forest/30" placeholder="Description" />
                <button class="text-xs font-semibold text-rose-600 md:col-span-3 justify-self-start" @click="removeService(index)">Remove</button>
              </div>
            </div>
            <button class="mt-2 text-xs font-semibold text-admin-forest" @click="addService">+ Add service</button>
          </div>

          <div>
            <h4 class="text-md font-semibold text-gray-900 mb-2">Layout builder</h4>
            <RestaurantLayoutEditor v-model:layout="form.layout" :map-image-url="form.map_image_url" />
          </div>

          <div v-if="statusMessage" class="text-xs text-emerald-700">{{ statusMessage }}</div>
          <div v-if="errorMessage" class="text-xs text-rose-700">{{ errorMessage }}</div>
        </div>
      </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script>
import { computed, ref } from 'vue'
import AdminLayout from './AdminLayout.vue'
import RestaurantLayoutEditor from './RestaurantLayoutEditor.vue'

export default {
  name: 'RestaurantBookingManagement',
  components: { AdminLayout, RestaurantLayoutEditor },
  setup() {
    const vendors = ref([])
    const selectedVendor = ref(null)
    const selectedVendorId = ref('')
    const loading = ref(false)
    const saving = ref(false)
    const search = ref('')
    const statusMessage = ref('')
    const errorMessage = ref('')

    const emptyForm = () => ({
      restaurant_enabled: false,
      name: '',
      description: '',
      policies: '',
      map_image_url: '',
      gallery: [],
      menu: [],
      services: [],
      layout: { tables: [], paths: [] }
    })

    const form = ref(emptyForm())

    const token = () => document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''

    const filteredVendors = computed(() => {
      const term = search.value.toLowerCase().trim()
      if (!term) return vendors.value
      return vendors.value.filter(v => v.business_name.toLowerCase().includes(term))
    })

    const fetchVendors = async () => {
      const res = await fetch('/api/admin/vendors-simple', { headers: { Accept: 'application/json' }, credentials: 'same-origin' })
      if (!res.ok) return
      const data = await res.json()
      vendors.value = (data.vendors || []).map(v => ({
        id: v.id,
        business_name: v.business_name,
        restaurant_enabled: !!v.restaurant_enabled
      }))
    }

    const selectVendor = async (vendor) => {
      selectedVendor.value = vendor
      selectedVendorId.value = vendor ? String(vendor.id) : ''
      loading.value = true
      statusMessage.value = ''
      errorMessage.value = ''
      try {
        const res = await fetch(`/api/admin/restaurants/${vendor.id}`, { headers: { Accept: 'application/json' }, credentials: 'same-origin' })
        if (!res.ok) throw new Error('Failed to load profile.')
        const data = await res.json()
        form.value = {
          ...emptyForm(),
          restaurant_enabled: data.vendor?.restaurant_enabled || false,
          ...data.profile,
          gallery: data.profile?.gallery || [],
          menu: data.profile?.menu || [],
          services: data.profile?.services || [],
          layout: data.profile?.layout || { tables: [], paths: [] }
        }
      } catch (e) {
        errorMessage.value = e.message
      } finally {
        loading.value = false
      }
    }

    const onVendorSelect = () => {
      const id = Number(selectedVendorId.value)
      const vendor = vendors.value.find(v => v.id === id)
      if (vendor) selectVendor(vendor)
    }

    const save = async () => {
      if (!selectedVendor.value) return
      saving.value = true
      statusMessage.value = ''
      errorMessage.value = ''
      try {
        const payload = { ...form.value }
        const res = await fetch(`/api/admin/restaurants/${selectedVendor.value.id}`, {
          method: 'POST',
          headers: {
            Accept: 'application/json',
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': token()
          },
          credentials: 'same-origin',
          body: JSON.stringify(payload)
        })
        if (!res.ok) {
          const data = await res.json().catch(() => ({}))
          throw new Error(data?.message || 'Failed to save.')
        }
        const data = await res.json()
        statusMessage.value = 'Restaurant profile saved.'
        selectedVendor.value = data.vendor || selectedVendor.value
        const updated = vendors.value.map(v => (v.id === selectedVendor.value.id ? { ...v, restaurant_enabled: selectedVendor.value.restaurant_enabled } : v))
        vendors.value = updated
      } catch (e) {
        errorMessage.value = e.message
      } finally {
        saving.value = false
      }
    }

    const addGallery = () => form.value.gallery.push('')
    const removeGallery = (index) => form.value.gallery.splice(index, 1)
    const addMenu = () => form.value.menu.push({ name: '', price: '', description: '' })
    const removeMenu = (index) => form.value.menu.splice(index, 1)
    const addService = () => form.value.services.push({ name: '', description: '' })
    const removeService = (index) => form.value.services.splice(index, 1)

    fetchVendors()

    return {
      vendors,
      selectedVendor,
      selectedVendorId,
      loading,
      saving,
      search,
      form,
      filteredVendors,
      statusMessage,
      errorMessage,
      selectVendor,
      onVendorSelect,
      save,
      addGallery,
      removeGallery,
      addMenu,
      removeMenu,
      addService,
      removeService
    }
  }
}
</script>
