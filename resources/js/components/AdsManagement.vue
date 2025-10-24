<template>
  <AdminLayout
    :pageTitle="`Ads Management - ${siteSettings.site_name || 'Toonga'}`"
    :pageDescription="`Manage your ${siteSettings.site_name || 'marketplace'} advertisements, scheduling and spend`"
    activePage="Ads Management"
    @page-changed="handlePageChange"
  >

    <!-- Header Actions -->
    <template #headerActions>
      <button @click="openCreateModal" class="px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-md hover:bg-green-700 mr-2 transition-colors duration-200">
        <i class="fas fa-plus mr-2"></i>Add Ad
      </button>
      <button @click="refreshData" class="px-4 py-2 bg-gray-600 text-white text-sm font-medium rounded-md hover:bg-gray-700 transition-colors duration-200">
        <i class="fas fa-sync-alt mr-2"></i>Refresh
      </button>
    </template>

    <div v-if="isLoading" class="flex justify-center items-center py-12">
      <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600"></div>
    </div>

    <div v-else>
      <div v-if="errorMessage" class="mb-4 p-4 rounded bg-red-50 border border-red-200 text-red-800">
        <strong class="block font-semibold">Error</strong>
        <div class="mt-1 text-sm">{{ errorMessage }}</div>
      </div>

      <!-- Ads Statistics Panel (single, above table) -->
      <div class="bg-white rounded-lg shadow mb-8">
        <div class="p-6 border-b border-gray-200">
          <h3 class="text-lg font-medium text-gray-900">Ads Statistics</h3>
        </div>
        <div class="p-6">
          <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="text-center">
              <div class="text-3xl font-bold text-blue-600 mb-2">{{ statistics.total_ads }}</div>
              <div class="text-sm text-gray-600">Total Ads</div>
            </div>
            <div class="text-center">
              <div class="text-3xl font-bold text-green-600 mb-2">{{ statistics.running }}</div>
              <div class="text-sm text-gray-600">Running</div>
            </div>
            <div class="text-center">
              <div class="text-3xl font-bold text-orange-600 mb-2">{{ statistics.total_impressions }}</div>
              <div class="text-sm text-gray-600">Impressions</div>
            </div>
          </div>
        </div>
      </div>

      <!-- Ads Table -->
      <div class="bg-white rounded-lg shadow mb-8 overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Title</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Owner</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Channels</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Period</th>
              <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
              <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-gray-200">
            <tr v-for="ad in ads" :key="ad.id">
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="text-sm font-medium text-gray-900">{{ ad.title }}</div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ formatOwner(ad) }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ (ad.channels || []).join(', ') || '—' }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ formatDate(ad.start_at) }} — {{ formatDate(ad.end_at) }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-center">
                <Switch :modelValue="ad.is_active" @update:modelValue="val => toggleAdActive(ad, val)" :class="ad.is_active ? 'bg-green-600' : 'bg-gray-200'" class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-blue-600 focus:ring-offset-2">
                  <span :class="ad.is_active ? 'translate-x-5' : 'translate-x-0'" class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out" />
                </Switch>
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                <button @click="editAd(ad)" class="text-indigo-600 hover:text-indigo-900 mr-3">Edit</button>
                <button @click="viewAd(ad)" class="text-gray-600 hover:text-gray-900">View</button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      

      <!-- Global Ads Settings removed per request -->

    </div>

    <!-- Create/Edit Ad Modal -->
    <div v-if="showModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
      <div class="relative top-20 mx-auto p-5 border w-full max-w-3xl shadow-lg rounded-md bg-white">
        <div class="mt-3">
          <h3 class="text-lg font-medium text-gray-900 mb-4">{{ isEditing ? 'Edit Ad' : 'Create New Ad' }}</h3>
          <form @submit.prevent="saveAd" class="space-y-4">
            <div>
              <label class="block text-sm font-medium text-gray-700">Title</label>
              <input type="text" v-model="adForm.title" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md" />
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <label class="block text-sm font-medium text-gray-700">Vendor</label>
                <select v-model="adForm.vendor_id" class="mt-1 block w-full border border-gray-300 rounded-md">
                  <option value="">None</option>
                  <option v-for="v in vendors" :key="v.id" :value="v.id">{{ v.business_name }}</option>
                </select>
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700">Partner</label>
                <select v-model="adForm.partner_id" class="mt-1 block w-full border border-gray-300 rounded-md">
                  <option value="">None</option>
                  <option v-for="p in partners" :key="p.id" :value="p.id">{{ p.name }}</option>
                </select>
              </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <label class="block text-sm font-medium text-gray-700">Start At</label>
                <input type="datetime-local" v-model="adForm.start_at" class="mt-1 block w-full border border-gray-300 rounded-md" />
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700">End At</label>
                <input type="datetime-local" v-model="adForm.end_at" class="mt-1 block w-full border border-gray-300 rounded-md" />
              </div>
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700">Channels (comma separated)</label>
              <input type="text" v-model="channelsInput" @change="setChannels" class="mt-1 block w-full border border-gray-300 rounded-md" />
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700">Details</label>
              <textarea v-model="adForm.details" class="mt-1 block w-full border border-gray-300 rounded-md h-28"></textarea>
            </div>
            <div class="flex justify-end space-x-3 pt-4">
              <button type="button" @click="closeModal" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-200 rounded-md hover:bg-gray-300">Cancel</button>
              <button type="submit" :disabled="isSaving" class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-md hover:bg-blue-700">{{ isSaving ? 'Saving...' : (isEditing ? 'Update' : 'Create') }}</button>
            </div>
          </form>
        </div>
      </div>
    </div>

  </AdminLayout>
</template>

<script>
import { ref, onMounted } from 'vue'
import { Switch } from '@headlessui/vue'
import AdminLayout from './AdminLayout.vue'
import { useSettings } from '../composables/useSettings.js'

export default {
  name: 'AdsManagement',
  components: { AdminLayout, Switch },
  setup() {
    const { siteSettings, formatCurrency } = useSettings()
    const isLoading = ref(true)
    const isSaving = ref(false)
    const showModal = ref(false)
    const isEditing = ref(false)
    const errorMessage = ref('')

    const vendors = ref([])
    const partners = ref([])
    const ads = ref([])
    const filters = ref({ vendor_id: '', partner_id: '', status: '' })

    const statistics = ref({ total_ads: 0, running: 0, total_spend: 0, total_impressions: 0 })
    const globalSettings = ref({ default_spend_limit: 1000, auto_start_ads: false })
    const recentActivity = ref([])

    const adForm = ref({ id: null, title: '', vendor_id: null, partner_id: null, channels: [], start_at: null, end_at: null, details: '', is_active: true })
    const channelsInput = ref('')

    const fetchVendors = async () => {
      try { const r = await fetch('/api/vendors', { credentials: 'same-origin' }); vendors.value = await r.json() } catch (e) { vendors.value = [] }
    }
    const fetchPartners = async () => {
      try {
        // prefer admin-prefixed endpoint used elsewhere in admin UI
        const r = await fetch('/api/admin/partners', { credentials: 'same-origin', headers: { Accept: 'application/json' } })
        if (!r.ok) {
          partners.value = []
          return
        }
        const body = await r.json().catch(() => null)
        // normalize: some endpoints return { data: [...] } while others return an array
        partners.value = (body && (body.data || body)) || []
      } catch (e) {
        partners.value = []
      }
    }

    const fetchAds = async () => {
      try {
        isLoading.value = true
        const res = await fetch('/api/admin/ads', { credentials: 'same-origin', headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } })
        if (res.ok) {
          const data = await res.json()
          ads.value = data.data || data.ads || data || []
          recalcStatistics()
          recentActivity.value = [
            { id: 1, title: 'Ad scheduled for Vendor X', icon: 'fas fa-calendar-alt', time: '5 minutes ago' },
            { id: 2, title: 'Ad spend threshold reached', icon: 'fas fa-exclamation-circle', time: '1 hour ago' }
          ]
        } else {
          const body = await res.json().catch(() => null)
          errorMessage.value = body?.message || 'Failed to load ads.'
          ads.value = []
        }
      } catch (e) {
        console.error(e)
        errorMessage.value = 'Error loading ads.'
      } finally { isLoading.value = false }
    }

  // Navigate to dedicated pages for create/edit (not modal)
  const openCreateModal = () => { window.location.href = '/admin/ads/create' }
  const editAd = (ad) => { window.location.href = `/admin/ads/${ad.id}/edit` }
  const viewAd = (ad) => { window.location.href = `/admin/ads/${ad.id}` }

    const setChannels = () => { adForm.value.channels = channelsInput.value.split(',').map(s => s.trim()).filter(Boolean) }

    const saveAd = async () => {
      try {
        isSaving.value = true
        if (channelsInput.value) setChannels()
        const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
        const payload = { ...adForm.value }
        const url = payload.id ? `/api/admin/ads/${payload.id}` : '/api/admin/ads'
        const method = payload.id ? 'PUT' : 'POST'
        const res = await fetch(url, { method, credentials: 'same-origin', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token }, body: JSON.stringify(payload) })
        if (!res.ok) { const body = await res.json().catch(()=>null); throw new Error(body?.message || 'Save failed') }
        await fetchAds(); closeModal()
      } catch (e) { alert('Error: ' + (e.message || e)); console.error(e) } finally { isSaving.value = false }
    }

    const deleteAd = async (ad) => { if (!confirm('Delete this ad?')) return; const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content'); const res = await fetch(`/api/admin/ads/${ad.id}`, { method: 'DELETE', credentials: 'same-origin', headers: { 'X-CSRF-TOKEN': token } }); if (res.ok) await fetchAds() }

    const recalcStatistics = () => {
      const list = ads.value || []
      statistics.value.total_ads = list.length
      statistics.value.running = list.filter(a => ['running', 'ok'].includes(a.status) || a.is_active).length
      statistics.value.total_impressions = list.reduce((s, a) => s + (a.metrics?.impressions || 0), 0)
    }

    const formatOwner = (ad) => {
      if (ad.vendor_name) return `Vendor: ${ad.vendor_name}`
      if (ad.partner_name) return `Partner: ${ad.partner_name}`
      if (ad.owner && ad.owner.name) return ad.owner.name
      return '—'
    }

    const toggleAdActive = async (ad, newVal) => {
      // optimistic update
      const old = ad.is_active
      ad.is_active = newVal
      // use only statuses allowed by backend enum
      ad.status = newVal ? 'running' : 'scheduled'
      try {
        const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
        const res = await fetch(`/api/admin/ads/${ad.id}`, { method: 'PUT', credentials: 'same-origin', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token }, body: JSON.stringify({ is_active: ad.is_active, status: ad.status }) })
        if (!res.ok) throw new Error('Update failed')
        await fetchAds()
      } catch (e) {
        console.error(e)
        ad.is_active = old
        // revert status as well
        ad.status = old ? 'running' : 'scheduled'
      }
    }

    const refreshData = () => { fetchVendors(); fetchPartners(); fetchAds() }
    const closeModal = () => { showModal.value = false; isEditing.value = false }

    const updateGlobalSettings = async () => { /* persist settings if needed */ }

    onMounted(() => { fetchVendors(); fetchPartners(); fetchAds() })

  const formatDate = (dt) => dt ? new Date(dt).toLocaleString() : '—'
    const handlePageChange = (pageName) => {
      // placeholder to mirror AdminLayout's page-changed event
      // can be used for analytics or state sync later
      // console.log('Page changed to', pageName)
    }
    // Defensive: expose on window for cases where event may fire before setup binding
    try { window.handlePageChange = handlePageChange } catch (e) {}

    return {
      siteSettings,
      isLoading,
      isSaving,
      showModal,
      isEditing,
      errorMessage,
      vendors,
      partners,
      ads,
      filters,
      statistics,
      globalSettings,
      recentActivity,
      adForm,
      channelsInput,
      openCreateModal,
      editAd,
      viewAd,
      setChannels,
      saveAd,
      deleteAd,
      refreshData,
  formatOwner,
  toggleAdActive,
      closeModal,
      updateGlobalSettings,
      formatCurrency,
      formatDate,
      handlePageChange
    }
  }
}
</script>

<style scoped>
/* match CategoryManagement spacing and card styles */
</style>
