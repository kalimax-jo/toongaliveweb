<template>
  <AdminLayout 
    pageTitle="Edit Category"
    pageDescription="Edit category details and parent relationship"
    activePage="Category Management"
    @page-changed="handlePageChange"
  >
    <template #headerActions>
      <div class="flex items-center space-x-2">
        <button 
          @click="saveCategory"
          :disabled="isSaving"
          class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md flex items-center space-x-2 disabled:opacity-60"
        >
          <i v-if="!isSaving" class="fa-solid fa-floppy-disk mr-2"></i>
          <svg v-else class="animate-spin -ml-1 mr-2 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
          </svg>
          <span>{{ isSaving ? 'Saving...' : 'Save Changes' }}</span>
        </button>
        <a href="/admin/categories" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded-md flex items-center">
          Cancel
        </a>
      </div>
    </template>

    <div>
      <category-form ref="categoryFormRef" :category-id="categoryId" @saving-start="onSavingStart" @saving-end="onSavingEnd" />
    </div>
  </AdminLayout>
</template>

<script>
import AdminLayout from './AdminLayout.vue'
import CategoryForm from './CategoryForm.vue'
import { ref } from 'vue'

export default {
  components: { AdminLayout, CategoryForm },
  props: { categoryId: { type: [Number, String], required: false } },
  setup(props) {
    const handlePageChange = () => {}
    const categoryId = props.categoryId || null
    // ref access via template ref is available on `this` in Options API, so switch to returning methods
    const isSaving = ref(false)
    const saveCategory = () => {
      const formEl = document.querySelector('form')
      if (formEl) formEl.dispatchEvent(new Event('submit', { cancelable: true, bubbles: true }))
    }

    const onSavingStart = () => { isSaving.value = true }
    const onSavingEnd = () => { isSaving.value = false }

    return { handlePageChange, categoryId, saveCategory, isSaving, onSavingStart, onSavingEnd }
  }
}
</script>
