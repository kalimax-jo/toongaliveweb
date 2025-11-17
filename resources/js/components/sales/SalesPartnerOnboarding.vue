<template>
  <SalesLayout pageTitle="Onboard Partner" pageDescription="Create partner profiles to unlock ad placements">
    <div class="bg-white border border-gray-200 rounded-xl p-6 shadow-sm max-w-4xl">
      <form class="grid grid-cols-1 md:grid-cols-2 gap-5" @submit.prevent="submit">
        <div class="md:col-span-2">
          <label class="text-sm font-medium text-gray-700">Company Name</label>
          <input v-model="form.company_name" type="text" class="mt-1 w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-500"/>
        </div>
        <div>
          <label class="text-sm font-medium text-gray-700">Contact Name</label>
          <input v-model="form.contact_name" type="text" class="mt-1 w-full border border-gray-300 rounded-lg px-3 py-2"/>
        </div>
        <div>
          <label class="text-sm font-medium text-gray-700">Email</label>
          <input v-model="form.email" type="email" class="mt-1 w-full border border-gray-300 rounded-lg px-3 py-2"/>
        </div>
        <div>
          <label class="text-sm font-medium text-gray-700">Phone</label>
          <input v-model="form.phone" type="text" class="mt-1 w-full border border-gray-300 rounded-lg px-3 py-2"/>
        </div>
        <div>
          <label class="text-sm font-medium text-gray-700">Website</label>
          <input v-model="form.website" type="url" class="mt-1 w-full border border-gray-300 rounded-lg px-3 py-2" placeholder="https://partner.com"/>
        </div>
        <div class="md:col-span-2">
          <label class="text-sm font-medium text-gray-700">Address</label>
          <input v-model="form.address" type="text" class="mt-1 w-full border border-gray-300 rounded-lg px-3 py-2"/>
        </div>
        <div class="md:col-span-2">
          <label class="text-sm font-medium text-gray-700">Description</label>
          <textarea v-model="form.description" rows="4" class="mt-1 w-full border border-gray-300 rounded-lg px-3 py-2"></textarea>
        </div>
        <div class="md:col-span-2 flex justify-end gap-3">
          <button type="button" @click="reset" class="px-4 py-2 border border-gray-300 rounded-lg text-sm text-gray-700">Clear</button>
          <button type="submit" :disabled="submitting" class="px-5 py-2 bg-indigo-600 text-white rounded-lg text-sm font-medium hover:bg-indigo-700 disabled:opacity-50">
            {{ submitting ? 'Saving…' : 'Create Partner' }}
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
  name: 'SalesPartnerOnboarding',
  components: { SalesLayout },
  data() {
    return {
      submitting: false,
      form: {
        company_name: '',
        contact_name: '',
        email: '',
        phone: '',
        address: '',
        description: '',
        website: '',
      },
    }
  },
  methods: {
    reset() {
      this.form = {
        company_name: '',
        contact_name: '',
        email: '',
        phone: '',
        address: '',
        description: '',
        website: '',
      }
    },
    async submit() {
      this.submitting = true
      try {
        await axios.post('/api/sales/partners', this.form, { withCredentials: true })
        alert('Partner created and set to pending approval.')
        this.reset()
      } catch (error) {
        console.error('Failed to onboard partner', error)
        alert(error.response?.data?.message || 'Failed to create partner.')
      } finally {
        this.submitting = false
      }
    },
  },
}
</script>
