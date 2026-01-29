<template>
  <VendorLayout pageTitle="Restaurant" pageDescription="Manage your tables, menu, and booking details">
    <template #headerActions>
      <button class="px-4 py-2 bg-amber-500 text-white rounded hover:bg-amber-600" :disabled="saving" @click="save">
        <i class="fa-solid fa-floppy-disk mr-2"></i>{{ saving ? 'Saving...' : 'Save Changes' }}
      </button>
    </template>

    <div class="bg-white rounded-lg shadow p-4">
      <div v-if="loading" class="py-12 text-center text-gray-500">Loading restaurant profile...</div>
      <div v-else-if="blocked" class="py-12 text-center text-red-600">
        Restaurant booking is not enabled for your account.
      </div>
      <div v-else class="space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Restaurant name</label>
            <input v-model="form.name" class="w-full px-3 py-2 border rounded" placeholder="Name" />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Map image URL</label>
            <input v-model="form.map_image_url" class="w-full px-3 py-2 border rounded" placeholder="https://..." />
          </div>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
          <textarea v-model="form.description" rows="3" class="w-full px-3 py-2 border rounded"></textarea>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Policies</label>
          <textarea v-model="form.policies" rows="3" class="w-full px-3 py-2 border rounded"></textarea>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Gallery (image URLs)</label>
          <div class="space-y-2">
            <div v-for="(item, index) in form.gallery" :key="index" class="flex gap-2">
              <input v-model="form.gallery[index]" class="flex-1 px-3 py-2 border rounded" placeholder="https://..." />
              <button class="text-sm text-red-600" @click="removeGallery(index)">Remove</button>
            </div>
          </div>
          <button class="mt-2 text-sm text-amber-600" @click="addGallery">+ Add image</button>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Menu</label>
          <div class="space-y-2">
            <div v-for="(item, index) in form.menu" :key="index" class="grid grid-cols-1 md:grid-cols-4 gap-2">
              <input v-model="item.name" class="px-3 py-2 border rounded" placeholder="Item name" />
              <input v-model="item.price" class="px-3 py-2 border rounded" placeholder="Price" />
              <input v-model="item.description" class="md:col-span-2 px-3 py-2 border rounded" placeholder="Description" />
              <button class="text-sm text-red-600 md:col-span-4 justify-self-start" @click="removeMenu(index)">Remove</button>
            </div>
          </div>
          <button class="mt-2 text-sm text-amber-600" @click="addMenu">+ Add menu item</button>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Services</label>
          <div class="space-y-2">
            <div v-for="(item, index) in form.services" :key="index" class="grid grid-cols-1 md:grid-cols-3 gap-2">
              <input v-model="item.name" class="px-3 py-2 border rounded" placeholder="Service name" />
              <input v-model="item.description" class="md:col-span-2 px-3 py-2 border rounded" placeholder="Description" />
              <button class="text-sm text-red-600 md:col-span-3 justify-self-start" @click="removeService(index)">Remove</button>
            </div>
          </div>
          <button class="mt-2 text-sm text-amber-600" @click="addService">+ Add service</button>
        </div>

        <div>
          <h4 class="text-md font-semibold text-gray-800 mb-2">Layout builder</h4>
          <RestaurantLayoutEditor v-model:layout="form.layout" :map-image-url="form.map_image_url" />
        </div>

        <div v-if="statusMessage" class="text-sm text-emerald-600">{{ statusMessage }}</div>
        <div v-if="errorMessage" class="text-sm text-red-600">{{ errorMessage }}</div>
      </div>
    </div>
  </VendorLayout>
</template>

<script>
import { ref } from 'vue'
import VendorLayout from './VendorLayout.vue'
import RestaurantLayoutEditor from './RestaurantLayoutEditor.vue'

export default {
  name: 'VendorRestaurantLayout',
  components: { VendorLayout, RestaurantLayoutEditor },
  setup() {
    const loading = ref(true)
    const saving = ref(false)
    const blocked = ref(false)
    const statusMessage = ref('')
    const errorMessage = ref('')
    const form = ref({
      name: '',
      description: '',
      policies: '',
      map_image_url: '',
      gallery: [],
      menu: [],
      services: [],
      layout: { tables: [], paths: [] }
    })

    const token = () => document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''

    const load = async () => {
      loading.value = true
      blocked.value = false
      try {
        const res = await fetch('/api/vendor/restaurant-profile', { headers: { Accept: 'application/json' }, credentials: 'same-origin' })
        if (res.status === 403) {
          blocked.value = true
          return
        }
        if (!res.ok) throw new Error('Failed to load profile.')
        const data = await res.json()
        form.value = {
          ...form.value,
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

    const save = async () => {
      saving.value = true
      statusMessage.value = ''
      errorMessage.value = ''
      try {
        const res = await fetch('/api/vendor/restaurant-profile', {
          method: 'POST',
          headers: {
            Accept: 'application/json',
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': token()
          },
          credentials: 'same-origin',
          body: JSON.stringify(form.value)
        })
        if (!res.ok) {
          const data = await res.json().catch(() => ({}))
          throw new Error(data?.message || 'Failed to save.')
        }
        statusMessage.value = 'Restaurant profile saved.'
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

    load()

    return {
      form,
      loading,
      saving,
      blocked,
      statusMessage,
      errorMessage,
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
