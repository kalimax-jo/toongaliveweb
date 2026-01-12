<template>
  <AdminLayout pageTitle="Category Landing" pageDescription="Manage featured products on category landing pages" activePage="Category Management">
    <template #headerActions>
      <button @click="refresh" class="px-4 py-2 bg-gray-600 text-white text-sm rounded-md hover:bg-gray-700">
        <i class="fa-solid fa-arrows-rotate mr-2"></i>Refresh
      </button>
    </template>

    <div v-if="loading" class="flex justify-center items-center py-12">
      <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600"></div>
    </div>

    <div v-else class="grid grid-cols-1 lg:grid-cols-3 gap-4">
      <!-- Categories list -->
      <div class="bg-white rounded-lg shadow p-4">
        <h3 class="text-lg font-medium text-gray-900 mb-3">Categories</h3>
        <div class="space-y-2 max-h-[480px] overflow-y-auto">
          <button 
            v-for="c in categories" :key="c.id"
            class="w-full text-left px-3 py-2 rounded hover:bg-gray-50 border" 
            :class="{ 'border-blue-500 bg-blue-50': selected?.slug === c.slug }"
            @click="loadCategory(c.slug)">
            <div class="flex items-center justify-between">
              <div>
                <div class="font-medium">{{ c.name }}</div>
                <div class="text-xs text-gray-500">/{{ c.slug }}</div>
              </div>
              <span class="text-xs px-2 py-0.5 rounded-full bg-gray-100 text-gray-700">{{ c.featured_count }} featured</span>
            </div>
          </button>
        </div>
      </div>

      <!-- Selected category details -->
      <div class="lg:col-span-2 bg-white rounded-lg shadow p-4" v-if="selected">
        <div class="flex items-center justify-between mb-3">
          <div>
            <h3 class="text-lg font-medium text-gray-900">Featured for "{{ selected.name }}"</h3>
            <div class="text-xs text-gray-500">Slug: {{ selected.slug }}</div>
          </div>
          <button class="text-sm text-gray-600 hover:text-gray-900" @click="selected = null">Back to categories</button>
        </div>

        <!-- Product picker: filter by vendor, search by name, select multiple -->
        <div class="mb-4 border rounded-lg p-3 bg-gray-50">
          <div class="grid grid-cols-1 md:grid-cols-4 gap-3 items-end">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Vendor</label>
              <select v-model="productSearch.vendor" class="w-full px-3 py-2 border rounded">
                <option value="">All Vendors</option>
                <option v-for="v in vendorsSimple" :key="v.id" :value="v.id">{{ v.business_name }}</option>
              </select>
            </div>
            <div class="md:col-span-2">
              <label class="block text-sm font-medium text-gray-700 mb-1">Product name</label>
              <input v-model="productSearch.search" @keyup.enter="searchProducts()" type="text" class="w-full px-3 py-2 border rounded" placeholder="Search products..." />
            </div>
            <div>
              <button @click="searchProducts()" class="w-full px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Search</button>
            </div>
          </div>

          <!-- Results -->
          <div v-if="productResults.data.length" class="mt-4">
            <div class="flex items-center justify-between mb-2">
              <div class="text-sm text-gray-600">{{ productResults.total }} results</div>
              <div>
                <button @click="addSelected" :disabled="selectedProductIds.length===0" class="px-3 py-1.5 bg-emerald-600 text-white text-sm rounded disabled:opacity-50">Add Selected ({{ selectedProductIds.length }})</button>
              </div>
            </div>

            <div class="overflow-x-auto border rounded">
              <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-100">
                  <tr>
                    <th class="px-3 py-2"><input type="checkbox" :checked="allCheckedOnPage" @change="toggleAllOnPage($event)" /></th>
                    <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Product</th>
                    <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Vendor</th>
                    <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Category</th>
                  </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                  <tr v-for="p in productResults.data" :key="p.id">
                    <td class="px-3 py-2"><input type="checkbox" :value="p.id" v-model="selectedProductIds" /></td>
                    <td class="px-3 py-2 text-sm">{{ p.name }}</td>
                    <td class="px-3 py-2 text-sm">{{ p.vendor?.business_name || p.vendor_id }}</td>
                    <td class="px-3 py-2 text-sm">{{ p.category?.name || p.category_id }}</td>
                  </tr>
                </tbody>
              </table>
            </div>

            <div class="flex justify-between items-center mt-3 text-sm">
              <button class="px-3 py-1 border rounded" :disabled="productResults.current_page<=1" @click="searchProducts(productResults.current_page-1)">Prev</button>
              <div>Page {{ productResults.current_page }} / {{ productResults.last_page }}</div>
              <button class="px-3 py-1 border rounded" :disabled="productResults.current_page>=productResults.last_page" @click="searchProducts(productResults.current_page+1)">Next</button>
            </div>
          </div>
        </div>

        <div v-if="featured.length === 0" class="text-gray-500 mb-4">No featured products yet.</div>

        <div v-else class="overflow-x-auto mb-6">
          <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
              <tr>
                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Order</th>
                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Product</th>
                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Title</th>
                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Active</th>
                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
              </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
              <tr v-for="item in featured" :key="item.id">
                <td class="px-4 py-2">
                  <input type="number" v-model.number="item.order_index" class="w-20 px-2 py-1 border rounded" />
                </td>
                <td class="px-4 py-2 text-sm">
                  {{ item.product?.name || ('ID: ' + item.product_id) }}
                </td>
                <td class="px-4 py-2">
                  <input type="text" v-model="item.title" class="w-full px-2 py-1 border rounded" placeholder="Optional title" />
                </td>
                <td class="px-4 py-2">
                  <label class="inline-flex items-center">
                    <input type="checkbox" v-model="item.is_active" class="h-4 w-4 text-blue-600 border-gray-300 rounded" />
                    <span class="ml-2 text-sm">{{ item.is_active ? 'Yes' : 'No' }}</span>
                  </label>
                </td>
                <td class="px-4 py-2 space-x-2">
                  <button class="text-blue-600 hover:text-blue-800 text-sm" @click="saveItem(item)">Save</button>
                  <button class="text-red-600 hover:text-red-800 text-sm" @click="removeItem(item)">Delete</button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Add new featured -->
        <div class="border-t pt-4">
          <h4 class="text-md font-medium mb-2">Add Featured Product</h4>
          <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
            <input v-model.number="newItem.product_id" type="number" class="px-3 py-2 border rounded" placeholder="Product ID" />
            <input v-model="newItem.title" class="px-3 py-2 border rounded md:col-span-2" placeholder="Title (optional)" />
            <input v-model.number="newItem.order_index" type="number" class="px-3 py-2 border rounded" placeholder="Order" />
          </div>
          <div class="mt-3 flex items-center justify-between">
            <label class="inline-flex items-center">
              <input type="checkbox" v-model="newItem.is_active" class="h-4 w-4 text-blue-600 border-gray-300 rounded" />
              <span class="ml-2 text-sm">Active</span>
            </label>
            <button @click="addItem" class="px-4 py-2 bg-amber-500 text-white rounded hover:bg-amber-600">Add Featured</button>
          </div>
        </div>
      </div>
    </div>
  </AdminLayout>
  
</template>

<script>
import { ref, onMounted, computed } from 'vue'
import AdminLayout from './AdminLayout.vue'

export default {
  name: 'CategoryLandingManagement',
  components: { AdminLayout },
  setup() {
    const loading = ref(true)
    const categories = ref([])
    const selected = ref(null)
    const featured = ref([])
    const newItem = ref({ product_id: null, title: '', order_index: 0, is_active: true })
    const vendorsSimple = ref([])
    const productSearch = ref({ vendor: '', search: '' })
    const selectedProductIds = ref([])
    const productResults = ref({ data: [], current_page: 1, last_page: 1, per_page: 10, total: 0 })

    const token = () => document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''

    const fetchCategories = async () => {
      try {
        const res = await fetch('/api/admin/category-landing/categories', { headers: { 'Accept': 'application/json' }, credentials: 'same-origin' })
        if (res.ok) {
          const data = await res.json()
          categories.value = data.categories || []
        }
      } catch (e) { console.error(e) }
    }

    const loadCategory = async (slug) => {
      try {
        loading.value = true
        const res = await fetch(`/api/admin/category-landing/${slug}`, { headers: { 'Accept': 'application/json' }, credentials: 'same-origin' })
        if (res.ok) {
          const data = await res.json()
          selected.value = data.category
          featured.value = data.featured || []
        }
      } catch (e) { console.error(e) }
      finally { loading.value = false }
    }

    const fetchVendorsSimple = async () => {
      try {
        const res = await fetch('/api/admin/vendors-simple', { headers: { 'Accept': 'application/json' }, credentials: 'same-origin' })
        if (res.ok) {
          const data = await res.json()
          const list = Array.isArray(data.vendors) ? data.vendors : (data.vendors?.data || [])
          vendorsSimple.value = list.map(v => ({ id: v.id, business_name: v.business_name }))
        }
      } catch (e) { console.error('Failed to load vendors', e) }
    }

    const searchProducts = async (page = 1) => {
      try {
        const params = new URLSearchParams()
        if (productSearch.value.vendor) params.append('vendor', productSearch.value.vendor)
        if (productSearch.value.search) params.append('search', productSearch.value.search)
        params.append('per_page', '10')
        params.append('page', String(page))
        // Only include products ready for storefront (approved + active)
        params.append('storefront_ready', '1')
        const res = await fetch('/api/admin/products?' + params.toString(), { headers: { 'Accept': 'application/json' }, credentials: 'same-origin' })
        if (res.ok) {
          const data = await res.json()
          // data is paginated object
          productResults.value = {
            data: data.data || data.products || [],
            current_page: data.current_page || 1,
            last_page: data.last_page || 1,
            per_page: data.per_page || 10,
            total: data.total || (data.data ? data.data.length : 0)
          }
        }
      } catch (e) { console.error('Failed to search products', e) }
    }

    const addSelected = async () => {
      if (!selected.value) return
      if (selectedProductIds.value.length === 0) return
      try {
        for (let i = 0; i < selectedProductIds.value.length; i++) {
          const pid = selectedProductIds.value[i]
          const payload = { product_id: pid, order_index: (featured.value.length + i), is_active: true }
          const res = await fetch(`/api/admin/category-landing/${selected.value.slug}`, {
            method: 'POST', headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': token() }, credentials: 'same-origin', body: JSON.stringify(payload)
          })
          if (res.ok) {
            const data = await res.json()
            featured.value.push(data.item)
          }
        }
        selectedProductIds.value = []
      } catch (e) { console.error(e); alert('Failed to add selected products') }
    }

    const allCheckedOnPage = computed(() => {
      const idsOnPage = productResults.value.data.map(p => p.id)
      return idsOnPage.length > 0 && idsOnPage.every(id => selectedProductIds.value.includes(id))
    })

    const toggleAllOnPage = (evt) => {
      const checked = evt.target.checked
      const idsOnPage = productResults.value.data.map(p => p.id)
      if (checked) {
        const set = new Set(selectedProductIds.value)
        idsOnPage.forEach(id => set.add(id))
        selectedProductIds.value = Array.from(set)
      } else {
        selectedProductIds.value = selectedProductIds.value.filter(id => !idsOnPage.includes(id))
      }
    }

    const addItem = async () => {
      if (!selected.value) return
      if (!newItem.value.product_id) { alert('Product ID is required'); return }
      try {
        const res = await fetch(`/api/admin/category-landing/${selected.value.slug}`, {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': token() },
          credentials: 'same-origin',
          body: JSON.stringify(newItem.value)
        })
        const data = await res.json()
        if (!res.ok) throw new Error(data.message || 'Failed to add')
        featured.value.push(data.item)
        // reset form
        newItem.value = { product_id: null, title: '', order_index: 0, is_active: true }
      } catch (e) { console.error(e); alert(e.message) }
    }

    const saveItem = async (item) => {
      if (!selected.value) return
      try {
        const payload = { title: item.title, order_index: item.order_index, is_active: !!item.is_active }
        const res = await fetch(`/api/admin/category-landing/${selected.value.slug}/${item.id}`, {
          method: 'PUT',
          headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': token() },
          credentials: 'same-origin',
          body: JSON.stringify(payload)
        })
        const data = await res.json()
        if (!res.ok) throw new Error(data.message || 'Failed to save')
      } catch (e) { console.error(e); alert(e.message) }
    }

    const removeItem = async (item) => {
      if (!selected.value) return
      const ok = await window.AppConfirm?.('Remove this featured item?')
      if (!ok) return
      try {
        const res = await fetch(`/api/admin/category-landing/${selected.value.slug}/${item.id}`, {
          method: 'DELETE',
          headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': token() },
          credentials: 'same-origin'
        })
        if (res.ok) {
          featured.value = featured.value.filter(i => i.id !== item.id)
        }
      } catch (e) { console.error(e) }
    }

    const refresh = async () => {
      await fetchCategories()
      await fetchVendorsSimple()
      if (selected.value?.slug) await loadCategory(selected.value.slug)
    }

    onMounted(async () => {
      await fetchCategories()
      await fetchVendorsSimple()
      loading.value = false
    })

    return { loading, categories, selected, featured, newItem, vendorsSimple, productSearch, productResults, selectedProductIds, allCheckedOnPage, fetchCategories, loadCategory, addItem, saveItem, removeItem, refresh, searchProducts, toggleAllOnPage, addSelected }
  }
}
</script>
