<template>
  <AdminLayout :pageTitle="pageTitle" :pageDescription="pageDescription" activePage="Category Management">
    <template #headerActions>
      <button @click="openCreate" class="px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-md hover:bg-green-700 mr-2 transition-colors duration-200">
        <i class="fas fa-plus mr-2"></i>Add Attribute
      </button>
      <button class="px-4 py-2 bg-gray-600 text-white text-sm font-medium rounded-md hover:bg-gray-700 transition-colors duration-200" @click="fetchAll">
        <i class="fas fa-sync-alt mr-2"></i>Refresh
      </button>
    </template>

    <div class="p-6">
      <!-- Create Card -->
      <div class="bg-white rounded-lg shadow mb-6 p-6">
        <h3 class="text-lg font-medium text-gray-900 mb-3">Create Attribute</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Name</label>
            <input v-model="newAttr.name" placeholder="Attribute name" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Type</label>
            <select v-model="newAttr.input_type" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
              <option value="text">Text</option>
              <option value="select">Select</option>
              <option value="checkbox">Checkbox</option>
              <option value="radio">Radio</option>
              <option value="range">Range</option>
            </select>
          </div>
          <div class="md:col-span-3">
            <label class="block text-sm font-medium text-gray-700 mb-1">Subcategory</label>
            <select v-model="newAttr.subcategory_id" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
              <option :value="null">-- Select subcategory (required) --</option>
              <option v-for="c in subcats" :key="c.id" :value="c.id">{{ c.name }} ({{ c.category_name }})</option>
            </select>
          </div>
        
        <!-- Dynamic inputs based on type -->
        <div class="md:col-span-3 mt-4">
          <!-- Options editor for choice types -->
          <div v-if="['select','radio','checkbox'].includes(newAttr.input_type)">
            <label class="block text-sm font-medium text-gray-700 mb-2">Options</label>
            <div class="space-y-2">
              <div v-for="(opt, idx) in newAttr.options" :key="opt.value || idx" class="flex items-center space-x-2">
                <input v-model="opt.label" @input="syncOptionValue(idx)" placeholder="Label" class="px-3 py-2 border rounded w-1/3" />
                <input v-model="opt.value" placeholder="Value (auto from label)" class="px-3 py-2 border rounded w-1/3" />
                <button @click.prevent="removeOption(idx)" class="px-3 py-2 bg-red-500 text-white rounded">Remove</button>
              </div>
              <div>
                <button @click.prevent="addOption" class="px-4 py-2 bg-gray-200 rounded">Add option</button>
              </div>
            </div>
          </div>

          <!-- Range inputs -->
          <div v-else-if="newAttr.input_type === 'range'" class="space-y-2">
            <label class="block text-sm font-medium text-gray-700 mb-2">Range settings</label>
            <div class="flex space-x-2">
              <input v-model="newAttr.min" type="number" placeholder="Min" class="px-3 py-2 border rounded w-1/3" />
              <input v-model="newAttr.max" type="number" placeholder="Max" class="px-3 py-2 border rounded w-1/3" />
            </div>
          </div>
        </div>
        </div>

        <div class="mt-4">
          <button @click="createAttr" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Create Attribute</button>
        </div>
      </div>

      <!-- Attributes Table -->
      <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="p-4 border-b border-gray-100 flex items-center justify-between">
          <div class="text-sm text-gray-700">Attributes <span class="font-medium">({{ attrs.length }})</span></div>
          <div class="flex items-center space-x-3">
            <div>
              <label class="text-xs text-gray-500">Filter Subcategory</label>
              <select v-model="filterSubcategoryId" @change="fetchAll" class="ml-2 px-2 py-1 border rounded">
                <option :value="null">All</option>
                <option v-for="s in subcats" :key="s.id" :value="s.id">{{ s.name }}</option>
              </select>
            </div>
            <div class="text-sm text-gray-500">Manage product attributes and options</div>
          </div>
        </div>

        <div class="overflow-x-auto">
          <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
              <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Subcategory</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Options</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
              </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
              <tr v-if="loading">
                <td colspan="5" class="px-6 py-4 text-center text-sm text-gray-500">Loading...</td>
              </tr>
              <tr v-else v-for="a in attrs" :key="a.id" class="hover:bg-gray-50">
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ a.name }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ a.type }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ a.subcategory_name || '—' }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                  <template v-if="a.options && a.options.length">
                    <span v-for="o in a.options" :key="o.id" class="inline-block bg-gray-100 text-gray-800 text-xs px-2 py-1 rounded-full mr-1">{{ o.label || o.value }}</span>
                  </template>
                  <span v-else class="text-gray-400">—</span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                  <div class="flex space-x-3">
                    <button @click="editAttr(a)" class="text-indigo-600 hover:text-indigo-900">Edit</button>
                    <button @click="deleteAttr(a.id)" class="text-red-600 hover:text-red-900">Delete</button>
                  </div>
                </td>
              </tr>
              <tr v-if="!loading && attrs.length === 0">
                <td colspan="5" class="px-6 py-4 text-center text-sm text-gray-500">No attributes found.</td>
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
  name: 'AttributeManagement',
  components: { AdminLayout },
  setup() {
  const attrs = ref([])
  const categories = ref([])
  const subcats = ref([])
    const loading = ref(true)
  const newAttr = ref({ name: '', input_type: 'text', category_id: null, subcategory_id: null, options: [], min: null, max: null })
  const filterCategoryId = ref(null)
  const filterSubcategoryId = ref(null)

    const fetchAll = async () => {
      loading.value = true
      try {
        // Fetch attributes (filtered by category/subcategory when set), categories, and subcategories
        const params = new URLSearchParams()
        if (filterCategoryId.value) params.set('category_id', filterCategoryId.value)
        if (filterSubcategoryId.value) params.set('subcategory_id', filterSubcategoryId.value)

        const [r1, r2, r3] = await Promise.all([
          fetch('/api/admin/attributes' + (params.toString() ? ('?' + params.toString()) : ''), { headers: { 'Accept': 'application/json' }, credentials: 'same-origin' }),
          fetch('/api/admin/categories', { headers: { 'Accept': 'application/json' }, credentials: 'same-origin' }),
          fetch('/api/admin/subcategories', { headers: { 'Accept': 'application/json' }, credentials: 'same-origin' })
        ])
        const ajson = await r1.json()
        const cjson = await r2.json()
        const sjson = await r3.json()
        // allow for API that returns array or wrapped object
        attrs.value = Array.isArray(ajson) ? ajson : (ajson.attributes || ajson.data || [])
        categories.value = Array.isArray(cjson) ? cjson : (cjson.categories || cjson.data || [])
        subcats.value = Array.isArray(sjson) ? sjson : (sjson.subcategories || sjson.data || [])
        // set default category/subcategory for newAttr if available
        if (categories.value.length && !newAttr.value.category_id) {
          newAttr.value.category_id = categories.value[0].id
        }
        if (subcats.value.length && (newAttr.value.subcategory_id === null || newAttr.value.subcategory_id === undefined)) {
          // prefer subcategory that belongs to the selected category
          const byCat = subcats.value.find(s => s.category_id === newAttr.value.category_id)
          newAttr.value.subcategory_id = byCat ? byCat.id : (subcats.value[0].id)
        }
      } catch (e) { console.error(e) }
      finally { loading.value = false }
    }

    // Compute the subcategories visible for the selected category filter
    const filteredSubcats = computed(() => {
      if (!filterCategoryId.value) return subcats.value
      return subcats.value.filter(s => s.category_id == filterCategoryId.value)
    })

    const createAttr = async () => {
      try {
        const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
        if (!newAttr.value.category_id) {
          alert('Please select a category for this attribute')
          return
        }
        // validate choice types have at least one option
        if (['select','radio','checkbox'].includes(newAttr.value.input_type)) {
          if (!newAttr.value.options || !newAttr.value.options.length) {
            alert('Please add at least one option for this attribute type')
            return
          }
        }
        // Infer category_id from selected subcategory
        let categoryId = null
        if (newAttr.value.subcategory_id) {
          const sc = subcats.value.find(s => s.id === newAttr.value.subcategory_id)
          if (sc) categoryId = sc.category_id
        }
        const payload = {
          name: newAttr.value.name,
          input_type: newAttr.value.input_type,
          category_id: categoryId,
          subcategory_id: newAttr.value.subcategory_id,
          options: newAttr.value.options
        }
        const res = await fetch('/api/admin/attributes', { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token, 'Accept': 'application/json' }, credentials: 'same-origin', body: JSON.stringify(payload) })
        if (res.ok) {
          // reset form
          newAttr.value.name = ''
          newAttr.value.input_type = 'text'
          newAttr.value.category_id = null
          newAttr.value.subcategory_id = null
          newAttr.value.options = []
          newAttr.value.min = null
          newAttr.value.max = null
          await fetchAll()
        } else {
          console.error('Create failed', await res.text())
        }
      } catch (e) { console.error(e) }
    }

    const deleteAttr = async (id) => {
      if (!confirm('Delete attribute?')) return
      try {
        const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
  const res = await fetch(`/api/admin/attributes/${id}`, { method: 'DELETE', headers: { 'X-CSRF-TOKEN': token, 'Accept': 'application/json' }, credentials: 'same-origin' })
        if (res.ok) {
          await fetchAll()
          return
        }

        // If DELETE failed (CSRF/verb blocked), try POST fallback with _method=DELETE
        const status = res.status
        let bodyText = ''
        try { bodyText = await res.text() } catch (e) { bodyText = String(e) }
        if (![200,204].includes(status)) {
          try {
            const form = new URLSearchParams()
            form.set('_method', 'DELETE')
            const res2 = await fetch(`/api/admin/attributes/${id}`, { method: 'POST', headers: { 'Content-Type': 'application/x-www-form-urlencoded', 'X-CSRF-TOKEN': token, 'Accept': 'application/json' }, credentials: 'same-origin', body: form.toString() })
            if (res2.ok) {
              await fetchAll()
              return
            }
            let fallbackText = ''
            try { fallbackText = await res2.text() } catch (e) { fallbackText = String(e) }
            console.error('Delete failed (fallback)', fallbackText)
            alert('Delete failed (fallback): ' + (fallbackText || res2.status + ''))
            return
          } catch (err2) {
            console.error('Delete fallback failed', err2)
            alert('Delete fallback failed: ' + String(err2))
            return
          }
        } else {
          console.error('Delete failed', bodyText)
          alert('Delete failed: ' + (bodyText || status))
          return
        }
      } catch (e) { console.error(e) }
    }

    const editAttr = async (a) => {
      const name = prompt('Edit attribute name', a.name)
      if (!name || name === a.name) return
      try {
        const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
  const res = await fetch(`/api/admin/attributes/${a.id}`, { method: 'PUT', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token, 'Accept': 'application/json' }, credentials: 'same-origin', body: JSON.stringify({ name }) })
        if (res.ok) await fetchAll()
        else console.error('Update failed', await res.text())
      } catch (e) { console.error(e) }
    }

    // Option helpers
    const addOption = () => {
      newAttr.value.options.push({ label: '', value: '' })
    }
    const removeOption = (idx) => {
      newAttr.value.options.splice(idx, 1)
    }
    const syncOptionValue = (idx) => {
      const opt = newAttr.value.options[idx]
      if (!opt) return
      // auto-generate a value from label if empty
      if (!opt.value) {
        opt.value = String(opt.label || '').toLowerCase().replace(/[^a-z0-9]+/g, '_').replace(/^_|_$/g, '')
      }
    }

  onMounted(fetchAll)

  const { siteSettings, fetchSettings } = useSettings()
    const pageTitle = computed(() => `Attribute Management - ${siteSettings.value.name || 'Toonga'}`)
    const pageDescription = computed(() => `Manage product attributes for ${siteSettings.value.description || 'Toonga Marketplace'}`)

    const openCreate = () => {
      // scroll to the first card (create card)
      const el = document.querySelector('.bg-white.rounded-lg')
      if (el) el.scrollIntoView({ behavior: 'smooth' })
    }

    return { attrs, subcats, filterCategoryId, filterSubcategoryId, filteredSubcats, loading, newAttr, createAttr, deleteAttr, editAttr, fetchAll, pageTitle, pageDescription, openCreate, siteSettings, fetchSettings, addOption, removeOption, syncOptionValue }
  }
}
</script>
