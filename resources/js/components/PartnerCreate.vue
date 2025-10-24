<template>
  <AdminLayout title="Create Partner" description="Add a new partner company">
    <div class="max-w-3xl mx-auto bg-white rounded-lg shadow p-6">
      <h2 class="text-lg font-semibold mb-4">New Partner</h2>
      <form @submit.prevent="submit">
        <div class="space-y-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Company Name</label>
            <input v-model="form.company_name" type="text" required class="w-full border rounded px-3 py-2" />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Contact Email</label>
            <input v-model="form.contact_email" type="email" class="w-full border rounded px-3 py-2" />
          </div>
          <div class="pt-2 flex justify-end gap-2">
            <a href="/admin/partners" class="text-sm text-gray-600">Cancel</a>
            <button type="submit" class="px-4 py-2 bg-purple-600 text-white rounded">Create</button>
          </div>
        </div>
      </form>
    </div>
  </AdminLayout>
</template>

<script>
import { reactive } from 'vue'
import axios from 'axios'
import AdminLayout from './AdminLayout.vue'

export default {
  name: 'PartnerCreate',
  components: { AdminLayout },
  setup() {
    const form = reactive({ company_name: '', contact_email: '' })

    const submit = async () => {
      try {
        await axios.post('/api/admin/partners', form)
        alert('Partner created')
        window.location.href = '/admin/partners'
      } catch (e) {
        alert('Failed to create partner')
      }
    }

    return { form, submit }
  }
}
</script>

<style scoped>
</style>

