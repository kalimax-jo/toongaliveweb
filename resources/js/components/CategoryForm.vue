<template>
  <div class="category-create">
    <div v-if="loading" class="flex justify-center items-center h-48">
      <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-500"></div>
    </div>

    <form v-else @submit.prevent="saveCategory" class="bg-white rounded-lg shadow p-6">
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="md:col-span-2">
          <!-- Basic Information -->
          <div class="bg-gray-50 p-4 rounded-lg mb-6">
            <h3 class="text-md font-semibold mb-4">Basic Information</h3>

            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700">Name <span class="text-red-500">*</span></label>
              <input v-model="form.name" type="text" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md" />
              <div v-if="errors.name" class="text-red-500 text-sm mt-1">{{ errors.name[0] }}</div>
            </div>

            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700">Description</label>
              <textarea v-model="form.description" rows="4" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md"></textarea>
              <div v-if="errors.description" class="text-red-500 text-sm mt-1">{{ errors.description[0] }}</div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <label class="block text-sm font-medium text-gray-700">Parent Category (optional)</label>
                <select v-model="form.parent_id" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md">
                  <option :value="null">-- None --</option>
                  <option v-for="opt in parentOptions" :key="opt.id" :value="opt.id">{{ opt.name }}</option>
                </select>
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700">Theme Color</label>
                <input v-model="form.color" type="color" class="mt-1 block w-full h-10" />
              </div>
            </div>
          </div>

          <!-- Settings -->
          <div class="bg-gray-50 p-4 rounded-lg mb-6">
            <h3 class="text-md font-semibold mb-4">Settings</h3>

            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700">Commission Rate (%)</label>
              <input v-model="form.default_commission_rate" type="number" step="0.01" min="0" max="100" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md" />
            </div>

            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700">Default Reward Type</label>
              <select v-model="form.default_reward_type" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md">
                <option value="miles">Miles</option>
                <option value="cashback">Cashback</option>
                <option value="none">None</option>
              </select>
            </div>

            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700">Sort Order</label>
              <input v-model="form.sort_order" type="number" min="0" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md" />
            </div>
          </div>
        </div>

        <div class="md:col-span-1">
          <div class="bg-gray-50 p-4 rounded-lg mb-6">
            <h3 class="text-md font-semibold mb-4">Status</h3>

            <div class="mb-4">
              <label class="inline-flex items-center">
                <input type="checkbox" v-model="form.is_active" class="text-blue-500 focus:ring-blue-500" />
                <span class="ml-2">Enabled</span>
              </label>
            </div>

            <div class="mb-4">
              <div class="flex items-center space-x-3">
                <div class="w-10 h-10 rounded flex items-center justify-center text-white font-semibold" :style="{ backgroundColor: form.color }">{{ form.name ? form.name.charAt(0) : 'C' }}</div>
                <div>
                  <div class="text-sm font-medium text-gray-900">Preview</div>
                  <div class="text-xs text-gray-500">Theme color and icon</div>
                </div>
              </div>
            </div>
          </div>

          <div class="bg-gray-50 p-4 rounded-lg mb-6">
            <h3 class="text-md font-semibold mb-4">Category Image</h3>
            <div class="space-y-3">
              <div v-if="iconPreview" class="w-full">
                <img :src="iconPreview" alt="Category image preview" class="w-full rounded-lg object-cover border border-gray-200" />
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Upload image</label>
                <input
                  ref="iconInputRef"
                  type="file"
                  accept="image/*"
                  @change="handleIconChange"
                  class="block w-full text-sm text-gray-700 border border-gray-300 rounded-md cursor-pointer focus:outline-none bg-white"
                />
                <p class="text-xs text-gray-500 mt-1">PNG/JPG up to 2&nbsp;MB. Stored on Toonga servers.</p>
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Image URL (optional)</label>
                <input
                  v-model="form.icon_url"
                  type="text"
                  placeholder="https://example.com/icon.png or /storage/categories/icon.png"
                  @input="handleIconUrlInput"
                  class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md text-sm"
                />
                <p class="text-xs text-gray-500 mt-1">
                  Paste a link or an existing <span class="font-medium">/storage</span> path. Uploading a file clears this field.
                </p>
              </div>
              <div class="flex items-center justify-between">
                <button
                  type="button"
                  class="text-sm text-red-600 hover:text-red-700"
                  @click="clearIcon"
                >
                  Remove image
                </button>
                <span class="text-xs text-gray-500">Recommended: square, 512&times;512px</span>
              </div>
              <div v-if="errors.icon" class="text-red-500 text-sm mt-1">{{ errors.icon[0] }}</div>
              <div v-if="errors.icon_url" class="text-red-500 text-sm">{{ errors.icon_url[0] }}</div>
            </div>
          </div>

          <div class="bg-white p-4 rounded-lg border border-gray-100">
            <h4 class="text-sm font-medium text-gray-900 mb-2">Quick Stats</h4>
            <div class="text-sm text-gray-700">Products: <span class="font-medium">{{ stats.products || 0 }}</span></div>
            <div class="text-sm text-gray-700">Vendors: <span class="font-medium">{{ stats.vendors || 0 }}</span></div>
          </div>
        </div>
      </div>

      <div class="mt-6 flex justify-end space-x-3">
        <a href="/admin/categories" class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">Cancel</a>
        <button type="submit" :disabled="isSaving" class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 disabled:opacity-60">
          <span v-if="!isSaving">{{ isEdit ? 'Update Category' : 'Create Category' }}</span>
          <span v-else>Saving...</span>
        </button>
      </div>
    </form>
  </div>
</template>

<script>
import { ref, onMounted, onBeforeUnmount } from 'vue'

export default {
  props: {
    categoryId: {
      type: [Number, String],
      default: null
    }
  },
  setup(props) {
    const isEdit = ref(!!props.categoryId)
    const isSaving = ref(false)
    const errors = ref({})
    const parentOptions = ref([])
    const categoriesList = ref([])
    const loading = ref(true)
    const stats = ref({ products: 0, vendors: 0 })

    const form = ref({
      id: null,
      name: '',
      description: '',
      color: '#0EA5E9',
      parent_id: null,
      default_commission_rate: 15,
      default_reward_type: 'miles',
      sort_order: 0,
      is_active: true,
      icon: null,
      icon_url: ''
    })
    const iconFile = ref(null)
    const iconPreview = ref(null)
    const iconInputRef = ref(null)
    const removeIcon = ref(false)

    const revokePreview = () => {
      if (iconPreview.value && iconPreview.value.startsWith('blob:')) {
        URL.revokeObjectURL(iconPreview.value)
      }
    }

    const setIconPreview = (src) => {
      revokePreview()
      iconPreview.value = src
    }

    const shouldPrefillIconUrl = (value) => {
      if (!value) return ''
      const trimmed = value.trim()
      if (trimmed.startsWith('http')) return trimmed
      if (trimmed.startsWith('/')) return trimmed
      if (trimmed.startsWith('storage/')) return trimmed
      if (trimmed.startsWith('public/')) return trimmed
      return ''
    }

    const formatIconUrl = (path) => {
      if (!path) return null
      if (path.startsWith('http')) return path
      if (path.startsWith('/')) return path

      // Legacy icon class names should not be treated as file paths
      if (!path.includes('/') && !path.includes('.')) {
        return null
      }

      const normalized = path.replace(/^public\//, '').replace(/^storage\//, '')
      if (!normalized) return null
      return `/storage/${normalized}`
    }

    const fetchCategories = async () => {
      loading.value = true
      try {
        const res = await fetch('/api/admin/categories', { credentials: 'same-origin', headers: { Accept: 'application/json' } })
        if (res.ok) {
          const data = await res.json()
          categoriesList.value = data.categories || []
          parentOptions.value = categoriesList.value.map(c => ({ id: c.id, name: c.name }))

          // If editing, find the category in the returned list
          if (props.categoryId) {
            const cat = categoriesList.value.find(c => Number(c.id) === Number(props.categoryId))
            if (cat) {
              // Map fields that the form expects
              form.value.id = cat.id
              form.value.name = cat.name || form.value.name
              form.value.description = cat.description || form.value.description
              form.value.color = cat.color || form.value.color
              form.value.parent_id = cat.parent_id || null
              form.value.default_commission_rate = cat.default_commission_rate ?? form.value.default_commission_rate
              form.value.is_active = cat.is_active ?? form.value.is_active
              form.value.sort_order = cat.sort_order ?? form.value.sort_order
              form.value.icon = cat.icon || null
              form.value.icon_url = cat.icon_source_url || shouldPrefillIconUrl(cat.icon || '')
              setIconPreview(cat.icon_url || formatIconUrl(cat.icon_source_url || cat.icon || ''))
              removeIcon.value = false
              iconFile.value = null

              // populate quick stats if present
              stats.value.products = cat.products || 0
              stats.value.vendors = cat.vendors || 0
            }
          }
        }
      } catch (e) {
        console.error('Failed to load categories', e)
      } finally {
        loading.value = false
      }
    }

    const handleIconChange = (event) => {
      const file = event.target.files && event.target.files[0]
      if (!file) {
        return
      }
      iconFile.value = file
      removeIcon.value = false
      form.value.icon_url = ''
      setIconPreview(URL.createObjectURL(file))
    }

    const handleIconUrlInput = () => {
      const currentInput = (form.value.icon_url || '').trim()

      if (iconFile.value) {
        iconFile.value = null
        if (iconInputRef.value) {
          iconInputRef.value.value = ''
        }
      }

      if (!currentInput) {
        return
      }

      removeIcon.value = false
      const resolved = formatIconUrl(currentInput) || currentInput
      setIconPreview(resolved)
    }

    const clearIcon = () => {
      iconFile.value = null
      removeIcon.value = true
      form.value.icon = null
      form.value.icon_url = ''
      if (iconInputRef.value) {
        iconInputRef.value.value = ''
      }
      setIconPreview(null)
    }

    const appendField = (formData, key, value) => {
      if (value === undefined) {
        return
      }
      if (value === null) {
        if (key === 'parent_id') {
          formData.append(key, '')
        }
        return
      }
      if (typeof value === 'boolean') {
        formData.append(key, value ? '1' : '0')
      } else {
        formData.append(key, value)
      }
    }

    const saveCategory = async () => {
      isSaving.value = true
      // notify parent management wrapper that saving started
      try { emit('saving-start') } catch (e) { /* ignore if no parent listener */ }
      errors.value = {}
      try {
        const isEditMode = isEdit.value
        const url = isEditMode ? `/api/admin/categories/${form.value.id}` : '/api/admin/categories'
        const method = isEditMode ? 'POST' : 'POST'
        const payload = { ...form.value }
        delete payload.icon
        delete payload.id

        const formData = new FormData()
        if (isEditMode) {
          formData.append('_method', 'PUT')
        }
        appendField(formData, 'name', payload.name)
        appendField(formData, 'description', payload.description)
        appendField(formData, 'color', payload.color)
        appendField(formData, 'parent_id', payload.parent_id)
        appendField(formData, 'default_commission_rate', payload.default_commission_rate)
        appendField(formData, 'default_reward_type', payload.default_reward_type)
        appendField(formData, 'sort_order', payload.sort_order)
        appendField(formData, 'is_active', payload.is_active)

        const iconUrlValue = (form.value.icon_url || '').trim()
        formData.append('icon_url', iconUrlValue)

        if (iconFile.value) {
          formData.append('icon', iconFile.value)
        }

        if (removeIcon.value && isEdit.value) {
          formData.append('remove_icon', '1')
        }

        const res = await fetch(url, {
          credentials: 'same-origin',
          method,
          headers: {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
          },
          body: formData
        })

        if (res.ok) {
          // notify parent that saving ended
          try { emit('saving-end', { success: true }) } catch (e) {}
          window.location.href = '/admin/categories'
          return
        }

        const body = await res.json().catch(() => null)
        if (res.status === 422 && body && body.errors) {
          errors.value = body.errors
        } else if (body && body.message) {
          alert(body.message)
        } else {
          alert('Failed to save category')
        }
      } catch (e) {
        console.error('Save failed', e)
      } finally {
        isSaving.value = false
        try { emit('saving-end', { success: false }) } catch (e) {}
      }
    }

    onMounted(async () => {
      await fetchCategories()
    })

    onBeforeUnmount(() => {
      revokePreview()
    })

    return {
      form,
      errors,
      isSaving,
      parentOptions,
      saveCategory,
      isEdit,
      loading,
      stats,
      iconPreview,
      handleIconChange,
      handleIconUrlInput,
      clearIcon,
      iconInputRef
    }
  }
}
</script>
