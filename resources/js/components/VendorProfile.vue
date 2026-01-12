<template>
  <VendorLayout pageTitle="Profile & Settings" pageDescription="Manage your business profile and contact details">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
      <!-- Left: Logo + Basic -->
      <div class="bg-white rounded-lg shadow p-6 space-y-6">
        <div>
          <h2 class="text-lg font-semibold text-gray-900">Business Logo</h2>
          <p class="text-sm text-gray-500">Recommended 256x256 PNG/JPG</p>
          <div class="mt-4 flex items-center gap-4">
            <img v-if="previewLogo || vendor.logo" :src="previewLogo || `/storage/${vendor.logo}`" class="h-20 w-20 rounded object-cover border" @error="onLogoError" />
            <div v-else class="h-20 w-20 rounded bg-gray-100 border flex items-center justify-center text-gray-400">No logo</div>
            <input type="file" accept="image/*" @change="handleLogoChange" />
          </div>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Business Name</label>
          <input v-model="form.business_name" type="text" class="w-full border rounded px-3 py-2" />
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Contact Name</label>
          <input v-model="form.contact_name" type="text" class="w-full border rounded px-3 py-2" />
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
          <input v-model="form.email" type="email" class="w-full border rounded px-3 py-2" />
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Phone</label>
          <input v-model="form.phone" type="tel" class="w-full border rounded px-3 py-2" />
        </div>
      </div>

      <!-- Middle: Business info -->
      <div class="bg-white rounded-lg shadow p-6 space-y-6">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Website</label>
          <input v-model="form.website" type="url" class="w-full border rounded px-3 py-2" placeholder="https://example.com" />
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Address</label>
          <textarea v-model="form.address" rows="3" class="w-full border rounded px-3 py-2"></textarea>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Business Description</label>
          <textarea v-model="form.description" rows="6" class="w-full border rounded px-3 py-2"></textarea>
        </div>
      </div>

      <!-- Right: Financial + Misc -->
      <div class="bg-white rounded-lg shadow p-6 space-y-6">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Commission Rate (%)</label>
          <input v-model.number="form.commission_rate" type="number" min="0" max="100" step="0.1" class="w-full border rounded px-3 py-2" />
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Reward Type</label>
          <select v-model="form.reward_type" class="w-full border rounded px-3 py-2">
            <option value="none">None</option>
            <option value="miles">Miles</option>
            <option value="cashback">Cashback</option>
          </select>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Bank Details (JSON)</label>
          <textarea v-model="bankDetailsRaw" rows="6" class="w-full border rounded px-3 py-2 font-mono text-sm" placeholder='{"bank_name":"","account_name":"","account_number":""}'></textarea>
          <p class="text-xs text-gray-500 mt-1">Enter key payment details for payouts.</p>
        </div>
      </div>
    </div>

    <div class="mt-6 flex justify-end">
      <button @click="save" :disabled="saving" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 disabled:opacity-50">
        <span v-if="!saving">Save Changes</span>
        <span v-else>Saving...</span>
      </button>
    </div>
  </VendorLayout>
</template>

<script>
import axios from 'axios'
import VendorLayout from './VendorLayout.vue'

export default {
  name: 'VendorProfile',
  components: { VendorLayout },
  data() {
    return {
      vendor: {},
      form: {
        business_name: '',
        contact_name: '',
        email: '',
        phone: '',
        website: '',
        address: '',
        description: '',
        commission_rate: null,
        reward_type: 'none',
        logo: null,
      },
      bankDetailsRaw: '',
      previewLogo: '',
      saving: false,
    }
  },
  mounted() { this.load() },
  methods: {
    async load() {
      try {
        const { data } = await axios.get('/api/vendor/profile', { withCredentials: true })
        this.vendor = data.vendor || {}
        const v = this.vendor
        this.form = {
          business_name: v.business_name || '',
          contact_name: v.contact_name || '',
          email: v.email || '',
          phone: v.phone || '',
          website: v.website || '',
          address: v.address || '',
          description: v.description || '',
          commission_rate: v.commission_rate ?? null,
          reward_type: v.reward_type || 'none',
          logo: null,
        }
        this.bankDetailsRaw = v.bank_details ? JSON.stringify(v.bank_details, null, 2) : ''
      } catch (e) {
        console.error('Failed to load profile', e)
      }
    },
    handleLogoChange(e) {
      const file = e.target.files[0]
      if (!file) return
      this.form.logo = file
      const r = new FileReader()
      r.onload = (ev) => { this.previewLogo = ev.target.result }
      r.readAsDataURL(file)
    },
    onLogoError(ev) { ev.target.style.display = 'none' },
    async save() {
      this.saving = true
      try {
        const fd = new FormData()
        Object.entries(this.form).forEach(([k,v]) => { if (v !== null && v !== undefined && k !== 'logo') fd.append(k, v) })
        if (this.form.logo) fd.append('logo', this.form.logo)
        if (this.bankDetailsRaw && this.bankDetailsRaw.trim()) fd.append('bank_details', this.bankDetailsRaw)
        const { data } = await axios.post('/api/vendor/profile', fd, { withCredentials: true, headers: { 'Content-Type': 'multipart/form-data' }})
        this.vendor = data.vendor
        this.previewLogo = ''
        this.form.logo = null
        alert('Profile updated successfully')
      } catch (e) {
        console.error('Failed to save', e)
        alert(e.response?.data?.message || 'Failed to save profile')
      } finally { this.saving = false }
    }
  }
}
</script>

