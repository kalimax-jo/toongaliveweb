<template>
  <VendorLayout pageTitle="Profile & Settings" pageDescription="Manage your business profile and contact details">
    <div class="space-y-6">
      <section class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
          <article class="rounded-2xl border border-gray-100 bg-white shadow-sm">
            <header class="border-b border-gray-100 px-6 py-4">
              <p class="text-xs font-semibold uppercase tracking-[0.35em] text-gray-500">Brand identity</p>
              <h2 class="text-xl font-semibold text-gray-900">Business profile</h2>
            </header>
            <div class="px-6 py-6 space-y-6">
              <div class="flex flex-col md:flex-row md:items-center gap-5">
                <div class="flex items-center gap-4">
                  <div class="h-20 w-20 rounded-2xl border border-dashed border-gray-200 flex items-center justify-center bg-gray-50 overflow-hidden">
                    <img
                      v-if="previewLogo || vendor.logo"
                      :src="previewLogo || `/storage/${vendor.logo}`"
                      class="h-full w-full object-cover"
                      @error="onLogoError"
                    />
                    <span v-else class="text-xs uppercase tracking-[0.35em] text-gray-400">Logo</span>
                  </div>
                  <div>
                    <p class="text-sm font-semibold text-gray-700">Upload a new logo</p>
                    <p class="text-xs text-gray-500">Recommended 256x256 PNG/JPG</p>
                  </div>
                </div>
                <div class="md:ml-auto">
                  <label class="inline-flex cursor-pointer items-center gap-2 rounded-full border border-gray-200 bg-white px-4 py-2 text-sm font-semibold text-gray-700 hover:border-amber-400">
                    <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M12 12V4m0 8l3-3m-3 3l-3-3" />
                    </svg>
                    Change logo
                    <input type="file" accept="image/*" class="sr-only" @change="handleLogoChange" />
                  </label>
                </div>
              </div>

              <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <label class="space-y-1 text-sm font-medium text-gray-700">
                  Business name
                  <input v-model="form.business_name" type="text" class="mt-1 w-full rounded-xl border border-gray-200 bg-white px-4 py-2 text-sm text-gray-900 focus:border-amber-500 focus:ring-2 focus:ring-amber-200" />
                </label>
                <label class="space-y-1 text-sm font-medium text-gray-700">
                  Contact name
                  <input v-model="form.contact_name" type="text" class="mt-1 w-full rounded-xl border border-gray-200 bg-white px-4 py-2 text-sm text-gray-900 focus:border-amber-500 focus:ring-2 focus:ring-amber-200" />
                </label>
              </div>
              <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <label class="space-y-1 text-sm font-medium text-gray-700">
                  Email address
                  <input v-model="form.email" type="email" class="mt-1 w-full rounded-xl border border-gray-200 bg-white px-4 py-2 text-sm text-gray-900 focus:border-amber-500 focus:ring-2 focus:ring-amber-200" />
                </label>
                <label class="space-y-1 text-sm font-medium text-gray-700">
                  Phone number
                  <input v-model="form.phone" type="tel" class="mt-1 w-full rounded-xl border border-gray-200 bg-white px-4 py-2 text-sm text-gray-900 focus:border-amber-500 focus:ring-2 focus:ring-amber-200" />
                </label>
              </div>
            </div>
          </article>

          <article class="rounded-2xl border border-gray-100 bg-white shadow-sm">
            <header class="border-b border-gray-100 px-6 py-4">
              <p class="text-xs font-semibold uppercase tracking-[0.35em] text-gray-500">Presence</p>
              <h2 class="text-xl font-semibold text-gray-900">Where customers find you</h2>
            </header>
            <div class="px-6 py-6 space-y-5">
              <label class="block text-sm font-medium text-gray-700">
                Website
                <input v-model="form.website" type="url" placeholder="https://example.com" class="mt-2 w-full rounded-xl border border-gray-200 bg-white px-4 py-2 text-sm text-gray-900 focus:border-amber-500 focus:ring-2 focus:ring-amber-200" />
              </label>
              <label class="block text-sm font-medium text-gray-700">
                Business address
                <textarea v-model="form.address" rows="3" class="mt-2 w-full rounded-xl border border-gray-200 bg-white px-4 py-2 text-sm text-gray-900 focus:border-amber-500 focus:ring-2 focus:ring-amber-200"></textarea>
              </label>
              <label class="block text-sm font-medium text-gray-700">
                Description
                <textarea v-model="form.description" rows="5" class="mt-2 w-full rounded-xl border border-gray-200 bg-white px-4 py-2 text-sm text-gray-900 focus:border-amber-500 focus:ring-2 focus:ring-amber-200"></textarea>
              </label>
            </div>
          </article>

          <article class="rounded-2xl border border-gray-100 bg-white shadow-sm">
            <header class="border-b border-gray-100 px-6 py-4">
              <p class="text-xs font-semibold uppercase tracking-[0.35em] text-gray-500">Payout preferences</p>
              <h2 class="text-xl font-semibold text-gray-900">Bank details</h2>
            </header>
            <div class="px-6 py-6 space-y-5">
              <label class="block text-sm font-medium text-gray-700">
                Bank details (JSON)
                <textarea
                  v-model="bankDetailsRaw"
                  rows="5"
                  class="mt-2 w-full rounded-xl border border-gray-200 bg-slate-50 px-4 py-2 font-mono text-xs text-gray-900 focus:border-amber-500 focus:ring-2 focus:ring-amber-200"
                  placeholder='{"bank_name":"","account_name":"","account_number":""}'
                ></textarea>
                <span class="text-xs text-gray-500">Include the payout bank name, account name, and account number.</span>
              </label>
            </div>
          </article>
        </div>

        <div class="space-y-6">
          <article class="rounded-2xl border border-gray-100 bg-gradient-to-b from-white to-amber-50/40 shadow-sm">
            <header class="border-b border-white/60 px-6 py-4">
              <p class="text-xs font-semibold uppercase tracking-[0.35em] text-amber-600">Contracts</p>
              <h2 class="text-xl font-semibold text-gray-900">Compliance & agreements</h2>
            </header>
            <div class="px-6 py-6 space-y-5">
              <div class="flex items-center justify-between">
                <div>
                  <p class="text-sm text-gray-500">Current status</p>
                  <p :class="['text-lg font-semibold', contractStatusColor.text]">{{ contractStatusLabel }}</p>
                </div>
                <span :class="['inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold uppercase tracking-wide', contractStatusColor.badge]">
                  {{ contractStatusLabel }}
                </span>
              </div>
              <p class="text-sm text-gray-600">
                {{ contractDescription }}
              </p>

              <div class="rounded-2xl border border-amber-100 bg-white p-4 space-y-3">
                <div class="flex items-center justify-between text-xs font-semibold uppercase tracking-wide text-gray-500">
                  <span>Key events</span>
                  <span v-if="contract?.contract_token" class="text-amber-600 hover:text-amber-700 cursor-pointer" @click="openContractWorkspace">View workspace</span>
                </div>
                <ul class="space-y-2 text-sm text-gray-700">
                  <li v-for="(entry, idx) in contractTimeline" :key="idx" class="flex items-center justify-between">
                    <span>{{ entry.label }}</span>
                    <span class="text-xs text-gray-500">{{ entry.value }}</span>
                  </li>
                  <li v-if="!contractTimeline.length" class="text-xs text-gray-500">
                    Once your contract is generated, progress will show here.
                  </li>
                </ul>
              </div>

              <div class="space-y-3">
                <a
                  v-if="contractDownloadUrl"
                  :href="contractDownloadUrl"
                  target="_blank"
                  class="inline-flex w-full items-center justify-center gap-2 rounded-xl border border-amber-500 bg-amber-500 px-4 py-2 text-sm font-semibold text-white shadow hover:bg-amber-600"
                >
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 4v11m0 0l-3-3m3 3l3-3M5 19h14" />
                  </svg>
                  Download signed contract
                </a>
                <button
                  v-else
                  class="inline-flex w-full items-center justify-center gap-2 rounded-xl border border-dashed border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-600"
                  type="button"
                  disabled
                >
                  Contract not available yet
                </button>
              </div>
            </div>
          </article>
        </div>
      </section>

      <div class="flex justify-end">
        <button
          @click="save"
          :disabled="saving"
          class="inline-flex items-center gap-2 rounded-xl bg-amber-600 px-5 py-2.5 text-sm font-semibold text-white shadow hover:bg-amber-700 disabled:opacity-50"
        >
          <svg v-if="saving" class="h-4 w-4 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M4 12a8 8 0 018-8v0a8 8 0 018 8" />
          </svg>
          <span>{{ saving ? 'Saving...' : 'Save changes' }}</span>
        </button>
      </div>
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
      contract: null,
      form: {
        business_name: '',
        contact_name: '',
        email: '',
        phone: '',
        website: '',
        address: '',
        description: '',
        logo: null,
      },
      bankDetailsRaw: '',
      previewLogo: '',
      saving: false,
    }
  },
  computed: {
    contractStatusLabel() {
      const status = (this.contract?.status || 'pending').replace(/_/g, ' ')
      return status.charAt(0).toUpperCase() + status.slice(1)
    },
    contractStatusColor() {
      const map = {
        approved: { text: 'text-emerald-600', badge: 'bg-emerald-100 text-emerald-700' },
        signed: { text: 'text-amber-600', badge: 'bg-amber-100 text-amber-700' },
        uploaded: { text: 'text-amber-600', badge: 'bg-amber-100 text-amber-700' },
        under_review: { text: 'text-indigo-600', badge: 'bg-indigo-100 text-indigo-700' },
        rejected: { text: 'text-rose-600', badge: 'bg-rose-100 text-rose-700' },
      }
      const status = (this.contract?.status || 'pending').toLowerCase()
      return map[status] || { text: 'text-gray-600', badge: 'bg-gray-100 text-gray-700' }
    },
    contractDescription() {
      if (!this.contract) {
        return 'Once your vendor agreement is generated it will appear here for review and signing.'
      }
      const status = (this.contract.status || '').toLowerCase()
      if (status === 'approved') return 'Your agreement is fully approved. Keep a copy handy for your compliance records.'
      if (status === 'rejected') return this.contract.rejection_reason || 'The agreement requires updates before approval.'
      if (status === 'signed') return 'Signed and awaiting final review from Toonga.'
      if (status === 'under_review') return 'Our compliance team is reviewing your submitted agreement.'
      if (status === 'uploaded') return 'Document uploaded. Submit for review if not done already.'
      return 'Track the progress of your vendor agreement at a glance.'
    },
    contractDownloadUrl() {
      if (!this.contract?.contract_token) return null
      return `/contract/${this.contract.contract_token}/download-pdf`
    },
    contractTimeline() {
      if (!this.contract) return []
      const entries = [
        { label: 'Terms accepted', value: this.contract.terms_accepted_at },
        { label: 'Signed by vendor', value: this.contract.contract_signed_at },
        { label: 'Uploaded for review', value: this.contract.contract_uploaded_at },
        { label: 'Submitted for review', value: this.contract.submitted_for_review_at },
        { label: 'Approved', value: this.contract.contract_approved_at },
      ]
      return entries
        .filter((entry) => entry.value)
        .map((entry) => ({ ...entry, value: this.formatDate(entry.value) }))
    },
  },
  mounted() {
    this.load()
  },
  methods: {
    async load() {
      try {
        const [profileRes, metaRes] = await Promise.all([
          axios.get('/api/vendor/profile', { withCredentials: true }),
          axios.get('/api/vendor/me', { withCredentials: true }),
        ])
        this.vendor = profileRes.data.vendor || {}
        const v = this.vendor
        this.form = {
          business_name: v.business_name || '',
          contact_name: v.contact_name || '',
          email: v.email || '',
          phone: v.phone || '',
          website: v.website || '',
          address: v.address || '',
          description: v.description || '',
          logo: null,
        }
        this.contract = metaRes.data?.vendor?.contract || null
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
      r.onload = (ev) => {
        this.previewLogo = ev.target.result
      }
      r.readAsDataURL(file)
    },
    onLogoError(ev) {
      ev.target.style.display = 'none'
    },
    formatDate(value) {
      if (!value) return ''
      const parsed = new Date(value)
      if (Number.isNaN(parsed.getTime())) return ''
      return parsed.toLocaleDateString(undefined, { month: 'short', day: 'numeric', year: 'numeric' })
    },
    openContractWorkspace() {
      if (this.contract?.contract_token) {
        window.open(`/contract/${this.contract.contract_token}`, '_blank')
      }
    },
    async save() {
      this.saving = true
      try {
        const fd = new FormData()
        Object.entries(this.form).forEach(([k, v]) => {
          if (v !== null && v !== undefined && k !== 'logo') fd.append(k, v)
        })
        if (this.form.logo) fd.append('logo', this.form.logo)
        if (this.bankDetailsRaw && this.bankDetailsRaw.trim()) fd.append('bank_details', this.bankDetailsRaw)
        const { data } = await axios.post('/api/vendor/profile', fd, {
          withCredentials: true,
          headers: { 'Content-Type': 'multipart/form-data' },
        })
        this.vendor = data.vendor
        this.previewLogo = ''
        this.form.logo = null
        alert('Profile updated successfully')
      } catch (e) {
        console.error('Failed to save', e)
        alert(e.response?.data?.message || 'Failed to save profile')
      } finally {
        this.saving = false
      }
    },
  },
}
</script>
