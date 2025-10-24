<template>
  <AdminLayout :pageTitle="pageTitle" :pageDescription="pageDescription" activePage="Category Management">
    <template #headerActions>
      <button @click="openCreate" class="px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-md hover:bg-green-700 mr-2 transition-colors duration-200">
        <i class="fas fa-plus mr-2"></i>Add Subcategory
      </button>
      <button class="px-4 py-2 bg-gray-600 text-white text-sm font-medium rounded-md hover:bg-gray-700 transition-colors duration-200" @click="fetchAll">
        <i class="fas fa-sync-alt mr-2"></i>Refresh
      </button>
    </template>

    <div class="p-6">
      <!-- Create Card -->
      <div class="bg-white rounded-lg shadow mb-6 p-6">
        <h3 class="text-lg font-medium text-gray-900 mb-3">Create Subcategory</h3>
        <div class="flex flex-col md:flex-row md:items-center gap-3">
          <div class="flex-1">
            <label class="block text-sm font-medium text-gray-700 mb-1">Parent Category</label>
            <select v-model="newSub.category_id" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
              <option v-for="c in categories" :key="c.id" :value="c.id">{{ c.name }}</option>
            </select>
          </div>

          <div class="flex-1">
            <label class="block text-sm font-medium text-gray-700 mb-1">Subcategory Name</label>
            <input v-model="newSub.name" placeholder="Subcategory name" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" />
          </div>

          <div class="mt-2 md:mt-6 md:ml-4">
            <button @click="createSub" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Create</button>
          </div>
        </div>
      </div>

      <!-- Table Card -->
      <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="p-4 border-b border-gray-100 flex items-center justify-between">
          <div class="text-sm text-gray-700">Subcategories <span class="font-medium">({{ subs.length }})</span></div>
          <div class="text-sm text-gray-500">Manage all subcategories for your categories</div>
        </div>

        <div class="overflow-x-auto">
          <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
              <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
              </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
              <tr v-if="loading">
                <td colspan="4" class="px-6 py-4 text-center text-sm text-gray-500">Loading...</td>
              </tr>
              <tr v-else v-for="s in subs" :key="s.id" class="hover:bg-gray-50">
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ s.id }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ s.category_name }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ s.name }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                  <div class="flex space-x-3">
                    <button @click="editSub(s)" class="text-indigo-600 hover:text-indigo-900">Edit</button>
                    <button @click="removeSub(s.id)" class="text-red-600 hover:text-red-900">Delete</button>
                  </div>
                </td>
              </tr>
              <tr v-if="!loading && subs.length === 0">
                <td colspan="4" class="px-6 py-4 text-center text-sm text-gray-500">No subcategories found.</td>
              </tr>
            </tbody>
          </table>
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
  name: 'SubcategoryManagement',
  components: { AdminLayout },
  setup() {
    const subs = ref([])
    const categories = ref([])
    const loading = ref(true)
    const newSub = ref({ category_id: null, name: '' })

    const fetchAll = async () => {
      loading.value = true
      try {
        const [r1, r2] = await Promise.all([
          fetch('/api/admin/subcategories', { headers: { 'Accept': 'application/json' }, credentials: 'same-origin' }),
          fetch('/api/admin/categories', { headers: { 'Accept': 'application/json' }, credentials: 'same-origin' })
        ])
        const sdata = await r1.json()
        const cdata = await r2.json()
        subs.value = Array.isArray(sdata) ? sdata : (sdata.subcategories || sdata.data || [])
        categories.value = Array.isArray(cdata) ? cdata : (cdata.categories || cdata.data || [])
        if (categories.value.length && !newSub.value.category_id) newSub.value.category_id = categories.value[0].id
      } catch (e) { console.error(e) }
      finally { loading.value = false }
    }

    const createSub = async () => {
      try {
        const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
        const res = await fetch('/api/admin/subcategories', { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token, 'Accept': 'application/json' }, credentials: 'same-origin', body: JSON.stringify(newSub.value) })
        if (res.ok) {
          newSub.value.name = ''
          await fetchAll()
        } else {
          const text = await res.text()
          alert('Failed to create subcategory: ' + text)
        }
      } catch (e) { console.error(e) }
    }

    const removeSub = async (id) => {
      if (!confirm('Delete subcategory?')) return
      try {
        const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
        const res = await fetch(`/api/admin/subcategories/${id}`, { method: 'DELETE', headers: { 'X-CSRF-TOKEN': token, 'Accept': 'application/json' }, credentials: 'same-origin' })
        if (res.ok) await fetchAll()
        else {
          const text = await res.text()
          alert('Failed to delete: ' + text)
        }
      } catch (e) { console.error(e) }
    }

    const editSub = async (sub) => {
      const name = prompt('Edit subcategory name', sub.name)
      if (!name || name === sub.name) return
      try {
        const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
        const res = await fetch(`/api/admin/subcategories/${sub.id}`, { method: 'PUT', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token, 'Accept': 'application/json' }, credentials: 'same-origin', body: JSON.stringify({ name }) })
        if (res.ok) await fetchAll()
        else {
          const text = await res.text()
          alert('Failed to update: ' + text)
        }
      } catch (e) { console.error(e) }
    }

    onMounted(fetchAll)
    const { siteSettings, fetchSettings } = useSettings()

    const pageTitle = computed(() => `Subcategory Management - ${siteSettings.value.name || 'Toonga'}`)
    const pageDescription = computed(() => `Manage subcategories for ${siteSettings.value.description || 'Toonga Marketplace'}`)

    const openCreate = () => {
      // scroll to create card
      const el = document.querySelector('.bg-white.rounded-lg')
      if (el) el.scrollIntoView({ behavior: 'smooth' })
    }

    return { subs, categories, loading, newSub, createSub, removeSub, editSub, siteSettings, openCreate, pageTitle, pageDescription }
  }
}
</script>
