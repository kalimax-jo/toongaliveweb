<template>
  <AdminLayout :pageTitle="pageTitle" :pageDescription="pageDescription" activePage="Category Management">
    <template #headerActions>
      <button
        @click="openCreate"
        class="group px-4 py-2 bg-gradient-to-r from-green-600 to-green-700 text-white text-sm font-semibold rounded-lg hover:shadow-lg hover:scale-105 transition-all duration-200 mr-2 flex items-center gap-2"
      >
        <svg class="w-4 h-4 group-hover:rotate-90 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
        Add Attribute
      </button>
      <button
        class="px-4 py-2 bg-white border-2 border-gray-300 text-gray-700 text-sm font-semibold rounded-lg hover:border-admin-green hover:bg-gray-50 transition-all duration-200 flex items-center gap-2"
        @click="fetchAll"
      >
        <svg class="w-4 h-4 hover:rotate-180 transition-transform duration-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" /></svg>
        Refresh
      </button>
    </template>

    <div class="p-4 space-y-4">
      <!-- Create Card -->
      <div class="bg-white rounded-lg shadow p-4" data-attribute-form>
        <h3 class="text-lg font-medium text-gray-900 mb-3">Create Attribute</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Name</label>
            <input
              v-model="newAttr.name"
              placeholder="Attribute name"
              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
            />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Type</label>
            <select
              v-model="newAttr.input_type"
              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
            >
              <option value="text">Text</option>
              <option value="select">Select</option>
              <option value="checkbox">Checkbox</option>
              <option value="radio">Radio</option>
              <option value="range">Range</option>
            </select>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Category</label>
            <select
              v-model="newAttr.category_id"
              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
            >
              <option :value="null">-- Select category --</option>
              <option v-for="c in categories" :key="c.id" :value="c.id">{{ c.name }}</option>
            </select>
          </div>
          <div class="md:col-span-3">
            <label class="block text-sm font-medium text-gray-700 mb-1">Subcategory</label>
            <select
              v-model="newAttr.subcategory_id"
              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
            >
              <option :value="null">-- Attach to category only --</option>
              <option v-for="c in createSubcategoryOptions" :key="c.id" :value="c.id">
                {{ c.name }} ({{ c.category_name }})
              </option>
            </select>
          </div>

          <!-- Dynamic inputs based on type -->
          <div class="md:col-span-3 mt-3 space-y-3">
            <!-- Options editor for choice types -->
            <div v-if="['select', 'radio', 'checkbox'].includes(newAttr.input_type)" class="space-y-2">
              <div class="flex items-center justify-between">
                <label class="block text-sm font-medium text-gray-700">Options</label>
                <button
                  @click.prevent="addOption(newAttr)"
                  class="px-3 py-2 text-sm bg-gray-100 text-gray-700 rounded hover:bg-gray-200 transition-colors duration-150"
                >
                  <i class="fa-solid fa-plus mr-1"></i>Add option
                </button>
              </div>
              <div class="space-y-2">
                <div
                  v-for="(opt, idx) in newAttr.options"
                  :key="opt.value || idx"
                  class="flex flex-col md:flex-row md:items-center md:space-x-2 space-y-2 md:space-y-0"
                >
                  <input
                    v-model="opt.label"
                    @input="syncOptionValue(idx, newAttr)"
                    placeholder="Label"
                    class="px-3 py-2 border rounded w-full md:w-1/3"
                  />
                  <input
                    v-model="opt.value"
                    placeholder="Value (auto from label)"
                    class="px-3 py-2 border rounded w-full md:w-1/3"
                  />
                  <button
                    @click.prevent="removeOption(idx, newAttr)"
                    class="px-3 py-2 bg-red-500 text-white rounded hover:bg-red-600 transition-colors duration-150"
                  >
                    <i class="fa-solid fa-trash mr-1"></i>Remove
                  </button>
                </div>
              </div>
            </div>

            <!-- Range inputs -->
            <div v-else-if="newAttr.input_type === 'range'" class="space-y-2">
              <label class="block text-sm font-medium text-gray-700 mb-2">Range settings</label>
              <div class="flex space-x-2">
                <input
                  v-model="newAttr.min"
                  type="number"
                  placeholder="Min"
                  class="px-3 py-2 border rounded w-1/3"
                />
                <input
                  v-model="newAttr.max"
                  type="number"
                  placeholder="Max"
                  class="px-3 py-2 border rounded w-1/3"
                />
              </div>
            </div>
          </div>
        </div>

        <div class="mt-4">
          <button
            @click="createAttr"
            class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors duration-150"
          >
            Create Attribute
          </button>
        </div>
      </div>

      <!-- Attributes Table -->
      <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="p-4 border-b border-gray-100 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
          <div class="text-sm text-gray-700">
            Attributes <span class="font-medium">({{ attrs.length }})</span>
          </div>
          <div class="flex flex-col sm:flex-row sm:items-center gap-3">
            <div>
              <label class="text-xs text-gray-500 block mb-1">Filter Category</label>
              <select
                v-model="filterCategoryId"
                class="px-2 py-1 border rounded w-full sm:w-44"
              >
                <option :value="null">All</option>
                <option v-for="c in categories" :key="c.id" :value="c.id">{{ c.name }}</option>
              </select>
            </div>
            <div>
              <label class="text-xs text-gray-500 block mb-1">Filter Subcategory</label>
              <select
                v-model="filterSubcategoryId"
                class="px-2 py-1 border rounded w-full sm:w-52"
              >
                <option :value="null">All</option>
                <option v-for="s in filterSubcategoryOptions" :key="s.id" :value="s.id">{{ s.name }}</option>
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
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Subcategory</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Options</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
              </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
              <tr v-if="loading">
                <td colspan="6" class="px-6 py-4 text-center text-sm text-gray-500">Loading...</td>
              </tr>
              <tr v-else v-for="a in attrs" :key="a.id" class="hover:bg-gray-50">
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ a.name }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 capitalize">{{ a.type }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                  {{ categoryLookup.get(a.category_id) || a.category_name || '--' }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ a.subcategory_name || '--' }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                  <template v-if="a.options && a.options.length">
                    <span
                      v-for="o in a.options"
                      :key="`${a.id}-${o.value}`"
                      class="inline-flex items-center bg-gray-100 text-gray-800 text-xs px-2 py-1 rounded-full mr-1"
                    >
                      <i class="fa-solid fa-tag mr-1 text-gray-400"></i>{{ o.label || o.value }}
                    </span>
                  </template>
                  <span v-else class="text-gray-400">--</span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                  <div class="flex items-center space-x-2">
                    <button
                      @click="openEdit(a)"
                      class="p-2 text-indigo-600 hover:text-indigo-900 hover:bg-indigo-50 rounded-full transition-colors duration-150"
                      title="Edit attribute"
                    >
                      <i class="fa-solid fa-pen-to-square"></i>
                      <span class="sr-only">Edit attribute</span>
                    </button>
                    <button
                      @click="startDelete(a)"
                      class="p-2 text-red-600 hover:text-red-900 hover:bg-red-50 rounded-full transition-colors duration-150"
                      title="Delete attribute"
                    >
                      <i class="fa-solid fa-trash"></i>
                      <span class="sr-only">Delete attribute</span>
                    </button>
                  </div>
                </td>
              </tr>
              <tr v-if="!loading && attrs.length === 0">
                <td colspan="6" class="px-6 py-4 text-center text-sm text-gray-500">No attributes found.</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Edit modal -->
      <div v-if="editingAttr" class="fixed inset-0 z-50 flex items-center justify-center px-4">
        <div class="absolute inset-0 bg-gray-900 bg-opacity-60" @click="closeEdit"></div>
        <div class="relative bg-white rounded-lg shadow-xl w-full max-w-3xl">
          <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
            <div>
              <h3 class="text-lg font-semibold text-gray-900">Edit Attribute</h3>
              <p class="text-sm text-gray-500">Update the attribute details and options.</p>
            </div>
            <button
              @click="closeEdit"
              class="text-gray-400 hover:text-gray-600 transition-colors duration-150"
              title="Close"
            >
              <i class="fa-solid fa-xmark"></i>
              <span class="sr-only">Close edit modal</span>
            </button>
          </div>

          <form @submit.prevent="saveEdit" class="px-6 py-6 space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Name</label>
                <input
                  v-model="editForm.name"
                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                />
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Type</label>
                <select
                  v-model="editForm.input_type"
                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
                  <option value="text">Text</option>
                  <option value="select">Select</option>
                  <option value="checkbox">Checkbox</option>
                  <option value="radio">Radio</option>
                  <option value="range">Range</option>
                </select>
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                <select
                  v-model="editForm.category_id"
                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
                  <option :value="null">-- Select category --</option>
                  <option v-for="c in categories" :key="c.id" :value="c.id">{{ c.name }}</option>
                </select>
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Subcategory</label>
                <select
                  v-model="editForm.subcategory_id"
                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
                  <option :value="null">-- Attach to category only --</option>
                  <option v-for="c in editSubcategoryOptions" :key="c.id" :value="c.id">
                    {{ c.name }} ({{ c.category_name }})
                  </option>
                </select>
              </div>
            </div>

            <div v-if="['select', 'radio', 'checkbox'].includes(editForm.input_type)" class="space-y-3">
              <div class="flex items-center justify-between">
                <label class="block text-sm font-medium text-gray-700">Options</label>
                <button
                  @click.prevent="addOption(editForm)"
                  class="px-3 py-2 text-sm bg-gray-100 text-gray-700 rounded hover:bg-gray-200 transition-colors duration-150"
                >
                  <i class="fa-solid fa-plus mr-1"></i>Add option
                </button>
              </div>
              <div class="space-y-2">
                <div
                  v-for="(opt, idx) in editForm.options"
                  :key="opt.value || idx"
                  class="flex flex-col md:flex-row md:items-center md:space-x-2 space-y-2 md:space-y-0"
                >
                  <input
                    v-model="opt.label"
                    @input="syncOptionValue(idx, editForm)"
                    placeholder="Label"
                    class="px-3 py-2 border rounded w-full md:w-1/3"
                  />
                  <input
                    v-model="opt.value"
                    placeholder="Value (auto from label)"
                    class="px-3 py-2 border rounded w-full md:w-1/3"
                  />
                  <button
                    @click.prevent="removeOption(idx, editForm)"
                    class="px-3 py-2 bg-red-500 text-white rounded hover:bg-red-600 transition-colors duration-150"
                  >
                    <i class="fa-solid fa-trash mr-1"></i>Remove
                  </button>
                </div>
              </div>
            </div>

            <div class="flex justify-end space-x-3">
              <button
                type="button"
                @click="closeEdit"
                class="px-4 py-2 bg-gray-100 text-gray-700 rounded-md hover:bg-gray-200 transition-colors duration-150"
              >
                Cancel
              </button>
              <button
                type="submit"
                class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors duration-150"
              >
                Save changes
              </button>
            </div>
          </form>
        </div>
      </div>

      <!-- Delete confirmation -->
      <div v-if="pendingDelete" class="fixed inset-0 z-40 flex items-center justify-center px-4">
        <div class="absolute inset-0 bg-gray-900 bg-opacity-50" @click="cancelDelete"></div>
        <div class="relative bg-white rounded-lg shadow-lg w-full max-w-md p-6">
          <div class="flex items-center space-x-3 text-red-600 mb-4">
            <i class="fa-solid fa-triangle-exclamation text-2xl"></i>
            <h3 class="text-lg font-semibold text-gray-900">Delete attribute</h3>
          </div>
          <p class="text-sm text-gray-600 mb-6">
            Are you sure you want to delete <span class="font-medium">{{ pendingDelete.name }}</span>? This action
            cannot be undone.
          </p>
          <div class="flex justify-end space-x-3">
            <button
              @click="cancelDelete"
              class="px-4 py-2 bg-gray-100 text-gray-700 rounded-md hover:bg-gray-200 transition-colors duration-150"
            >
              Cancel
            </button>
            <button
              @click="confirmDelete"
              class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 transition-colors duration-150"
            >
              Delete
            </button>
          </div>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script>
import { ref, onMounted, computed, watch } from 'vue'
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

    const newAttr = ref({
      name: '',
      input_type: 'text',
      category_id: null,
      subcategory_id: null,
      options: [],
      is_filterable: true,
      is_required: false,
      is_active: true,
      min: null,
      max: null
    })

    const filterCategoryId = ref(null)
    const filterSubcategoryId = ref(null)

    const editingAttr = ref(null)
    const editForm = ref({
      id: null,
      name: '',
      input_type: 'text',
      category_id: null,
      subcategory_id: null,
      options: [],
      is_filterable: true,
      is_required: false,
      is_active: true
    })

    const pendingDelete = ref(null)

    const csrfToken = () =>
      document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''

    const ensureCategoryFromSubcategory = (subcategoryId) => {
      if (!subcategoryId) return null
      const subcategory = subcats.value.find((s) => s.id === subcategoryId)
      return subcategory ? subcategory.category_id : null
    }

    const cloneOptions = (options = []) =>
      options.map((o) => ({
        label: (o?.label ?? o?.value ?? '').toString(),
        value: (o?.value ?? o?.label ?? '').toString()
      }))

    const sanitizeOptions = (options = []) =>
      cloneOptions(options).filter((o) => (o.label || o.value).toString().trim() !== '')

    const resetNewAttr = () => {
      Object.assign(newAttr.value, {
        name: '',
        input_type: 'text',
        category_id: categories.value[0]?.id ?? null,
        subcategory_id: null,
        options: [],
        is_filterable: true,
        is_required: false,
        is_active: true,
        min: null,
        max: null
      })
    }

    const fetchAll = async () => {
      loading.value = true
      try {
        const params = new URLSearchParams()
        if (filterCategoryId.value) params.set('category_id', filterCategoryId.value)
        if (filterSubcategoryId.value) params.set('subcategory_id', filterSubcategoryId.value)

        const [attrRes, categoryRes, subcatRes] = await Promise.all([
          fetch(
            '/api/admin/attributes' + (params.toString() ? `?${params.toString()}` : ''),
            { headers: { Accept: 'application/json' }, credentials: 'same-origin' }
          ),
          fetch('/api/admin/categories', {
            headers: { Accept: 'application/json' },
            credentials: 'same-origin'
          }),
          fetch('/api/admin/subcategories', {
            headers: { Accept: 'application/json' },
            credentials: 'same-origin'
          })
        ])

        const attrJson = await attrRes.json()
        const categoryJson = await categoryRes.json()
        const subcatJson = await subcatRes.json()

        attrs.value = Array.isArray(attrJson)
          ? attrJson
          : attrJson.attributes || attrJson.data || []
        categories.value = Array.isArray(categoryJson)
          ? categoryJson
          : categoryJson.categories || categoryJson.data || []
        subcats.value = Array.isArray(subcatJson)
          ? subcatJson
          : subcatJson.subcategories || subcatJson.data || []

        if (!newAttr.value.category_id && categories.value.length) {
          newAttr.value.category_id = categories.value[0].id
        }
        if (
          newAttr.value.subcategory_id &&
          !createSubcategoryOptions.value.some((s) => s.id === newAttr.value.subcategory_id)
        ) {
          newAttr.value.subcategory_id = null
        }
      } catch (error) {
        console.error('Failed to load attributes', error)
      } finally {
        loading.value = false
      }
    }

    const createAttr = async () => {
      try {
        const token = csrfToken()
        const name = (newAttr.value.name || '').trim()
        if (!name) {
          alert('Please provide a name for the attribute')
          return
        }

        const categoryId =
          newAttr.value.category_id || ensureCategoryFromSubcategory(newAttr.value.subcategory_id)
        if (!categoryId) {
          alert('Please select a valid category or subcategory')
          return
        }

        if (['select', 'radio', 'checkbox'].includes(newAttr.value.input_type)) {
          if (!newAttr.value.options.length) {
            alert('Please add at least one option for this attribute type')
            return
          }
        }

        const payload = {
          name,
          input_type: newAttr.value.input_type,
          category_id: categoryId,
          subcategory_id: newAttr.value.subcategory_id,
          options: sanitizeOptions(newAttr.value.options)
        }

        const response = await fetch('/api/admin/attributes', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': token,
            Accept: 'application/json'
          },
          credentials: 'same-origin',
          body: JSON.stringify(payload)
        })

        if (!response.ok) {
          const message = await response.text()
          console.error('Create attribute failed', message)
          alert('Failed to create attribute. Please try again.')
          return
        }

        resetNewAttr()
        await fetchAll()
      } catch (error) {
        console.error('Create attribute failed', error)
      }
    }

    const openEdit = (attr) => {
      editingAttr.value = attr
      editForm.value = {
        id: attr.id,
        name: attr.name,
        input_type: attr.type || 'text',
        category_id: attr.category_id ?? ensureCategoryFromSubcategory(attr.subcategory_id),
        subcategory_id: attr.subcategory_id ?? null,
        options: cloneOptions(attr.options),
        is_filterable: attr.is_filterable ?? true,
        is_required: attr.is_required ?? false,
        is_active: attr.is_active ?? true
      }
    }

    const closeEdit = () => {
      editingAttr.value = null
      editForm.value = {
        id: null,
        name: '',
        input_type: 'text',
        category_id: null,
        subcategory_id: null,
        options: [],
        is_filterable: true,
        is_required: false,
        is_active: true
      }
    }

    const saveEdit = async () => {
      if (!editingAttr.value) return
      try {
        const token = csrfToken()
        const name = (editForm.value.name || '').trim()
        if (!name) {
          alert('Please provide a name for the attribute')
          return
        }

        const categoryId =
          editForm.value.category_id || ensureCategoryFromSubcategory(editForm.value.subcategory_id)
        if (!categoryId) {
          alert('Please select a valid category or subcategory')
          return
        }

        if (['select', 'radio', 'checkbox'].includes(editForm.value.input_type)) {
          if (!editForm.value.options.length) {
            alert('Please add at least one option for this attribute type')
            return
          }
        }

        const payload = {
          name,
          input_type: editForm.value.input_type,
          category_id: categoryId,
          subcategory_id: editForm.value.subcategory_id,
          options: sanitizeOptions(editForm.value.options),
          is_filterable: editForm.value.is_filterable,
          is_required: editForm.value.is_required,
          is_active: editForm.value.is_active
        }

        const response = await fetch(`/api/admin/attributes/${editingAttr.value.id}`, {
          method: 'PUT',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': token,
            Accept: 'application/json'
          },
          credentials: 'same-origin',
          body: JSON.stringify(payload)
        })

        if (!response.ok) {
          const message = await response.text()
          console.error('Update attribute failed', message)
          alert('Failed to update attribute. Please try again.')
          return
        }

        closeEdit()
        await fetchAll()
      } catch (error) {
        console.error('Update attribute failed', error)
      }
    }

    const performDelete = async (id) => {
      try {
        const token = csrfToken()
        let response = await fetch(`/api/admin/attributes/${id}`, {
          method: 'DELETE',
          headers: {
            'X-CSRF-TOKEN': token,
            Accept: 'application/json'
          },
          credentials: 'same-origin'
        })

        if (response.ok) return true

        const form = new URLSearchParams()
        form.set('_method', 'DELETE')
        response = await fetch(`/api/admin/attributes/${id}`, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
            'X-CSRF-TOKEN': token,
            Accept: 'application/json'
          },
          credentials: 'same-origin',
          body: form.toString()
        })

        if (response.ok) return true

        const message = await response.text()
        throw new Error(message || 'Delete failed')
      } catch (error) {
        console.error('Delete attribute failed', error)
        alert('Failed to delete attribute. Please try again.')
        return false
      }
    }

    const startDelete = (attr) => {
      pendingDelete.value = attr
    }

    const cancelDelete = () => {
      pendingDelete.value = null
    }

    const confirmDelete = async () => {
      if (!pendingDelete.value) return
      const id = pendingDelete.value.id
      pendingDelete.value = null
      const deleted = await performDelete(id)
      if (deleted) {
        await fetchAll()
      }
    }

    const addOption = (target = newAttr.value) => {
      if (!target) return
      if (!Array.isArray(target.options)) {
        target.options = []
      }
      target.options.push({ label: '', value: '' })
    }

    const removeOption = (idx, target = newAttr.value) => {
      if (!target?.options) return
      target.options.splice(idx, 1)
    }

    const syncOptionValue = (idx, target = newAttr.value) => {
      const opt = target?.options?.[idx]
      if (!opt) return
      if (!opt.value) {
        opt.value = String(opt.label || '')
          .trim()
          .toLowerCase()
          .replace(/[^a-z0-9]+/g, '_')
          .replace(/^_|_$/g, '')
      }
    }

    const createSubcategoryOptions = computed(() => {
      if (!newAttr.value.category_id) return subcats.value
      return subcats.value.filter((s) => s.category_id === newAttr.value.category_id)
    })

    const editSubcategoryOptions = computed(() => {
      if (!editingAttr.value) return subcats.value
      if (!editForm.value.category_id) return subcats.value
      return subcats.value.filter((s) => s.category_id === editForm.value.category_id)
    })

    const filterSubcategoryOptions = computed(() => {
      if (!filterCategoryId.value) return subcats.value
      return subcats.value.filter((s) => s.category_id === filterCategoryId.value)
    })

    const categoryLookup = computed(() => {
      const map = new Map()
      categories.value.forEach((c) => {
        map.set(c.id, c.name)
      })
      return map
    })

    watch(filterCategoryId, (value, oldValue) => {
      if (value === oldValue) return
      if (
        value &&
        filterSubcategoryId.value &&
        !filterSubcategoryOptions.value.some((s) => s.id === filterSubcategoryId.value)
      ) {
        filterSubcategoryId.value = null
      }
      fetchAll()
    })

    watch(filterSubcategoryId, (value, oldValue) => {
      if (value === oldValue) return
      fetchAll()
    })

    watch(
      () => newAttr.value.category_id,
      (value, oldValue) => {
        if (value === oldValue) return
        if (!value) {
          newAttr.value.subcategory_id = null
          return
        }
        if (
          newAttr.value.subcategory_id &&
          !createSubcategoryOptions.value.some((s) => s.id === newAttr.value.subcategory_id)
        ) {
          newAttr.value.subcategory_id = null
        }
      }
    )

    watch(
      () => editForm.value.category_id,
      (value, oldValue) => {
        if (value === oldValue) return
        if (!value) {
          editForm.value.subcategory_id = null
          return
        }
        if (
          editForm.value.subcategory_id &&
          !editSubcategoryOptions.value.some((s) => s.id === editForm.value.subcategory_id)
        ) {
          editForm.value.subcategory_id = null
        }
      }
    )

    onMounted(fetchAll)

    const { siteSettings } = useSettings()
    const pageTitle = computed(() => `Attribute Management - ${siteSettings.value.name || 'Toonga'}`)
    const pageDescription = computed(
      () => `Manage product attributes for ${siteSettings.value.description || 'Toonga Marketplace'}`
    )

    const openCreate = () => {
      const el = document.querySelector('[data-attribute-form]')
      if (el) el.scrollIntoView({ behavior: 'smooth' })
    }

    return {
      attrs,
      categories,
      subcats,
      loading,
      newAttr,
      filterCategoryId,
      filterSubcategoryId,
      createAttr,
      fetchAll,
      createSubcategoryOptions,
      editSubcategoryOptions,
      filterSubcategoryOptions,
      addOption,
      removeOption,
      syncOptionValue,
      editingAttr,
      editForm,
      openEdit,
      closeEdit,
      saveEdit,
      pendingDelete,
      startDelete,
      cancelDelete,
      confirmDelete,
      categoryLookup,
      pageTitle,
      pageDescription,
      openCreate
    }
  }
}
</script>
