<template>
  <SalesLayout pageTitle="Add Product" pageDescription="Create catalog entries on behalf of vendors (auto pending)">
    <div class="bg-white border border-gray-200 rounded-xl p-6 shadow-sm max-w-5xl">
      <form class="grid grid-cols-1 md:grid-cols-2 gap-5" @submit.prevent="submit">
        <div>
          <label class="text-sm font-medium text-gray-700">Vendor</label>
          <select v-model="form.vendor_id" class="mt-1 w-full border border-gray-300 rounded-lg px-3 py-2">
            <option value="">Select vendor</option>
            <option v-for="vendor in vendors" :key="vendor.id" :value="vendor.id">
              {{ vendor.business_name }}
            </option>
          </select>
        </div>
        <div>
          <label class="text-sm font-medium text-gray-700">Category</label>
          <select v-model="form.category_id" class="mt-1 w-full border border-gray-300 rounded-lg px-3 py-2">
            <option value="">Select category</option>
            <option v-for="category in categories" :key="category.id" :value="category.id">{{ category.name }}</option>
          </select>
        </div>
        <div class="md:col-span-2">
          <label class="text-sm font-medium text-gray-700">Product Name</label>
          <input v-model="form.name" type="text" class="mt-1 w-full border border-gray-300 rounded-lg px-3 py-2">
        </div>
        <div>
          <label class="text-sm font-medium text-gray-700">Price (RWF)</label>
          <input v-model.number="form.price" type="number" min="0" class="mt-1 w-full border border-gray-300 rounded-lg px-3 py-2">
        </div>
        <div>
          <label class="text-sm font-medium text-gray-700">SKU</label>
          <input v-model="form.sku" type="text" class="mt-1 w-full border border-gray-300 rounded-lg px-3 py-2">
        </div>
        <div class="md:col-span-2">
          <label class="text-sm font-medium text-gray-700">Description</label>
          <textarea v-model="form.description" rows="4" class="mt-1 w-full border border-gray-300 rounded-lg px-3 py-2"></textarea>
        </div>
        <div class="md:col-span-2 flex justify-end gap-3">
          <button type="button" @click="reset" class="px-4 py-2 border border-gray-300 rounded-lg text-sm text-gray-700">Clear</button>
          <button type="submit" :disabled="submitting" class="px-5 py-2 bg-emerald-600 text-white rounded-lg text-sm font-medium hover:bg-emerald-700 disabled:opacity-50">
            {{ submitting ? 'Saving…' : 'Create Product' }}
          </button>
        </div>
      </form>
    </div>
  </SalesLayout>
</template>

<script>
import axios from 'axios'
import SalesLayout from './SalesLayout.vue'

export default {
  name: 'SalesProductCreate',
  components: { SalesLayout },
  data() {
    return {
      categories: [],
      vendors: [],
      form: {
        vendor_id: '',
        category_id: '',
        name: '',
        price: null,
        description: '',
        sku: '',
      },
      submitting: false,
    }
  },
  mounted() {
    this.loadLookups()
  },
  methods: {
    async loadLookups() {
      try {
        const [cat, ven] = await Promise.all([
          axios.get('/api/sales/categories', { withCredentials: true }),
          axios.get('/api/sales/vendors-simple', { withCredentials: true }),
        ])
        this.categories = cat.data.categories || []
        this.vendors = ven.data.vendors || []
      } catch (error) {
        console.error('Failed to load lookups', error)
      }
    },
    reset() {
      this.form = {
        vendor_id: '',
        category_id: '',
        name: '',
        price: null,
        description: '',
        sku: '',
      }
    },
    async submit() {
      this.submitting = true
      try {
        await axios.post('/api/sales/products', this.form, { withCredentials: true })
        alert('Product created and set to pending approval.')
        this.reset()
      } catch (error) {
        console.error('Failed to create product', error)
        alert(error.response?.data?.message || 'Failed to create product.')
      } finally {
        this.submitting = false
      }
    },
  },
}
</script>
