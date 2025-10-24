<template>
  <AdminLayout
    title="Create Offer"
    description="Add a new partner offer"
  >
    <div class="max-w-4xl mx-auto">
      <div class="bg-white rounded-lg shadow-sm border border-gray-200">
        <div class="px-6 py-4 border-b border-gray-200">
          <h2 class="text-xl font-semibold text-gray-900">New Offer</h2>
          <p class="mt-1 text-sm text-gray-600">Fill out the details below to create an offer.</p>
        </div>

        <form @submit.prevent="submit" class="p-6">
          <div class="space-y-6">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">
                Partner Company <span class="text-red-500">*</span>
              </label>
              <select
                v-model="form.partner_id"
                required
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
              >
                <option value="">Select Partner</option>
                <option v-for="p in partners" :key="p.id" :value="p.id">{{ p.company_name }}</option>
              </select>
              <span v-if="errors.partner_id" class="text-red-500 text-xs mt-1">{{ errors.partner_id[0] }}</span>
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Offer Title <span class="text-red-500">*</span></label>
              <input v-model="form.title" type="text" required placeholder="e.g., Free Coffee & Pastry"
                     class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500" />
              <span v-if="errors.title" class="text-red-500 text-xs mt-1">{{ errors.title[0] }}</span>
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Description <span class="text-red-500">*</span></label>
              <textarea v-model="form.description" rows="4" required placeholder="Describe the offer"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500"></textarea>
              <span v-if="errors.description" class="text-red-500 text-xs mt-1">{{ errors.description[0] }}</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Miles Required <span class="text-red-500">*</span></label>
                <input v-model.number="form.miles_required" type="number" min="1" required
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500" />
                <span v-if="errors.miles_required" class="text-red-500 text-xs mt-1">{{ errors.miles_required[0] }}</span>
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Cash Value</label>
                <input v-model.number="form.value" type="number" min="0"
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500" />
                <span v-if="errors.value" class="text-red-500 text-xs mt-1">{{ errors.value[0] }}</span>
              </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Quantity Available</label>
                <input v-model.number="form.quantity_available" type="number" min="1"
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500" />
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                <select v-model="form.status" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                  <option value="active">Active</option>
                  <option value="inactive">Inactive</option>
                </select>
              </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Starts At</label>
                <input v-model="form.starts_at" type="date"
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500" />
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Expires At</label>
                <input v-model="form.expires_at" type="date"
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500" />
                <span v-if="errors.expires_at" class="text-red-500 text-xs mt-1">{{ errors.expires_at[0] }}</span>
              </div>
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Image</label>
              <input type="file" accept="image/*" @change="onFileChange"
                     class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer focus:outline-none" />
              <div v-if="imagePreview" class="mt-2">
                <img :src="imagePreview" alt="Preview" class="h-32 rounded" />
              </div>
              <span v-if="errors.image" class="text-red-500 text-xs mt-1">{{ errors.image[0] }}</span>
            </div>

            <div class="pt-4 border-t border-gray-200 flex items-center justify-between">
              <a href="/admin/offers" class="text-gray-600 hover:text-gray-800 text-sm font-medium">Cancel</a>
              <button type="submit" :disabled="submitting"
                      class="px-6 py-2 text-sm font-medium text-white bg-purple-600 rounded-md hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-purple-500 disabled:opacity-50">
                {{ submitting ? 'Creating...' : 'Create Offer' }}
              </button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </AdminLayout>
  
</template>

<script>
import { ref, reactive, onMounted } from 'vue'
import axios from 'axios'
import AdminLayout from './AdminLayout.vue'

export default {
  name: 'OfferCreate',
  components: { AdminLayout },
  setup() {
    const partners = ref([])
    const submitting = ref(false)
    const imagePreview = ref(null)
    const errors = reactive({})

    const form = reactive({
      partner_id: '',
      title: '',
      description: '',
      miles_required: '',
      value: '',
      quantity_available: '',
      status: 'active',
      starts_at: '',
      expires_at: '',
      image: null
    })

    const loadPartners = async () => {
      try {
        const res = await axios.get('/api/admin/partners')
        partners.value = res.data?.data || res.data || []
      } catch (e) {
        console.error('Failed to load partners', e)
      }
    }

    const onFileChange = (e) => {
      const file = e.target.files && e.target.files[0]
      form.image = file || null
      if (file) {
        const reader = new FileReader()
        reader.onload = () => { imagePreview.value = reader.result }
        reader.readAsDataURL(file)
      } else {
        imagePreview.value = null
      }
    }

    const submit = async () => {
      submitting.value = true
      Object.keys(errors).forEach(k => delete errors[k])
      try {
        const fd = new FormData()
        Object.entries(form).forEach(([k, v]) => {
          if (v !== null && v !== undefined && v !== '') {
            fd.append(k, v)
          }
        })
        const res = await axios.post('/api/admin/offers', fd, {
          headers: { 'Content-Type': 'multipart/form-data' }
        })
        alert('Offer created successfully')
        window.location.href = '/admin/offers'
      } catch (e) {
        if (e.response && e.response.status === 422) {
          const val = e.response.data?.errors || {}
          Object.assign(errors, val)
        } else {
          alert('Failed to create offer')
        }
      } finally {
        submitting.value = false
      }
    }

    onMounted(() => {
      loadPartners()
    })

    return { partners, form, errors, submit, submitting, onFileChange, imagePreview }
  }
}
</script>

<style scoped>
</style>

