<template>
  <AdminLayout :pageTitle="pageTitle" :pageDescription="pageDescription" activePage="Ads Management">
    <template #headerActions>
      <button @click="goBack" class="px-4 py-2 bg-gray-600 text-white text-sm font-medium rounded-md hover:bg-gray-700 mr-2"><i class="fa-solid fa-arrow-left mr-2"></i>Back</button>
      <button @click="saveAd" :disabled="isSaving" class="px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-md hover:bg-green-700">{{ isSaving ? 'Saving...' : 'Save Ad' }}</button>
    </template>

    <div v-if="isLoading" class="flex justify-center items-center py-12">
      <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600"></div>
    </div>

    <div v-else class="max-w-4xl mx-auto">
      <div class="bg-white rounded-lg shadow-lg overflow-hidden">
        <form @submit.prevent="saveAd">
          <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">{{ isEditing ? 'Edit Ad' : 'Create Ad' }}</h3>
          </div>

          <div class="p-6 space-y-6">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Title</label>
              <input v-model="ad.title" required type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md" />
            </div>

            <div class="space-y-4">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Target</label>
                <div class="flex items-center space-x-4">
                  <label class="inline-flex items-center">
                    <input type="radio" value="vendor" v-model="targetType" class="form-radio" />
                    <span class="ml-2 text-sm">Vendor</span>
                  </label>
                  <label class="inline-flex items-center">
                    <input type="radio" value="partner" v-model="targetType" class="form-radio" />
                    <span class="ml-2 text-sm">Partner</span>
                  </label>
                </div>
              </div>

              <div v-if="targetType === 'vendor'">
                <label class="block text-sm font-medium text-gray-700 mb-1">Vendor</label>
                <select v-model="ad.vendor_id" @change="ad.partner_id = null" class="w-full px-3 py-2 border border-gray-300 rounded-md">
                  <option value="">None</option>
                  <option v-for="v in vendors" :key="v.id" :value="v.id">{{ v.business_name }}</option>
                </select>
              </div>

              <div v-if="targetType === 'partner'">
                <label class="block text-sm font-medium text-gray-700 mb-1">Partner</label>
                <select v-model="ad.partner_id" @change="ad.vendor_id = null" class="w-full px-3 py-2 border border-gray-300 rounded-md">
                  <option value="">None</option>
                  <option v-for="p in partners" :key="p.id" :value="p.id">{{ p.name }}</option>
                </select>
              </div>
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Channels</label>
              <div class="space-y-2">
                <label class="inline-flex items-center">
                  <input type="checkbox" v-model="radioSelected" class="form-checkbox" />
                  <span class="ml-2 text-sm">Radio</span>
                </label>
                <label class="inline-flex items-center">
                  <input type="checkbox" v-model="tvSelected" class="form-checkbox" />
                  <span class="ml-2 text-sm">TV</span>
                </label>
                <div>
                  <label class="inline-flex items-center">
                    <input type="checkbox" v-model="socialSelected" class="form-checkbox" />
                    <span class="ml-2 text-sm">Social Media</span>
                  </label>
                  <!-- Always show the platform list. Selecting any platform will auto-enable the Social Media channel. -->
                  <div class="mt-2 pl-6 grid grid-cols-2 gap-2">
                    <label v-for="p in socialPlatforms" :key="p.value" class="inline-flex items-center">
                      <input type="checkbox" :value="p.value" v-model="selectedSocialPlatforms" @change="onPlatformChange($event, p.value)" class="form-checkbox" />
                      <span class="ml-2 text-sm">{{ p.label }}</span>
                    </label>
                  </div>
                </div>
                <p class="text-xs text-gray-500 mt-1">Select channels for this ad; social platforms can be chosen when Social Media is selected.</p>
              </div>
            </div>

            <!-- Scheduling -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Schedule</label>
              <div class="space-y-3">
                <div class="flex items-center space-x-4">
                  <label class="inline-flex items-center">
                    <input type="radio" value="one-time" v-model="ad.schedule_type" class="form-radio" />
                    <span class="ml-2 text-sm">One-time (use Start/End dates)</span>
                  </label>
                  <label class="inline-flex items-center">
                    <input type="radio" value="daily" v-model="ad.schedule_type" class="form-radio" />
                    <span class="ml-2 text-sm">Daily</span>
                  </label>
                  <label class="inline-flex items-center">
                    <input type="radio" value="weekly" v-model="ad.schedule_type" class="form-radio" />
                    <span class="ml-2 text-sm">Weekly</span>
                  </label>
                </div>

                <div v-if="ad.schedule_type === 'daily'" class="pt-2">
                  <label class="block text-sm font-medium text-gray-700 mb-1">Daily time</label>
                  <input type="time" v-model="ad.schedule_time" class="w-40 px-3 py-2 border border-gray-300 rounded-md" />
                  <p class="text-xs text-gray-500 mt-1">Ads will run every day at this time (within Start/End period if set)</p>
                </div>

                <div v-if="ad.schedule_type === 'weekly'" class="pt-2">
                  <label class="block text-sm font-medium text-gray-700 mb-1">Days of week</label>
                  <div class="grid grid-cols-2 gap-2">
                    <label v-for="d in weekdays" :key="d.value" class="inline-flex items-center">
                      <input type="checkbox" :value="d.value" @change="toggleDay(d.value)" :checked="ad.schedule_days.includes(d.value)" class="form-checkbox" />
                      <span class="ml-2 text-sm">{{ d.label }}</span>
                    </label>
                  </div>
                  <p class="text-xs text-gray-500 mt-1">Select the days the ad should run each week.</p>
                </div>
              </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Start At</label>
                <input v-model="ad.start_at" type="datetime-local" class="w-full px-3 py-2 border border-gray-300 rounded-md" />
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">End At</label>
                <input v-model="ad.end_at" type="datetime-local" class="w-full px-3 py-2 border border-gray-300 rounded-md" />
              </div>
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Details</label>
              <textarea v-model="ad.details" class="w-full px-3 py-2 border border-gray-300 rounded-md h-32"></textarea>
            </div>

            <div class="flex items-center">
              <label class="mr-3 text-sm text-gray-700">Active</label>
              <Switch v-model="ad.is_active" class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out">
                <span :class="ad.is_active ? 'translate-x-5' : 'translate-x-0'" class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out" />
              </Switch>
            </div>
          </div>

          <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex justify-end">
            <button type="button" @click="goBack" class="px-4 py-2 text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50">Cancel</button>
            <button type="submit" :disabled="isSaving" class="ml-3 px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">{{ isSaving ? 'Saving...' : (isEditing ? 'Update Ad' : 'Create Ad') }}</button>
          </div>
        </form>
      </div>
    </div>
  </AdminLayout>
</template>

<script>
import { ref, onMounted, computed } from 'vue'
import AdminLayout from './AdminLayout.vue'
import { Switch } from '@headlessui/vue'
import { useSettings } from '../composables/useSettings'

export default {
  name: 'AdsForm',
  components: { AdminLayout, Switch },
  props: {
    adId: { type: [String, Number], default: null }
  },
  setup(props) {
    const isEditing = computed(() => !!props.adId)
    const pageTitle = computed(() => `${isEditing.value ? 'Edit' : 'Create'} Ad - Toonga`)
    const pageDescription = computed(() => `${isEditing.value ? 'Edit' : 'Create'} marketplace ad`)

    const isLoading = ref(false)
    const isSaving = ref(false)
    const vendors = ref([])
    const partners = ref([])
    const ad = ref({ id: null, title: '', vendor_id: null, partner_id: null, channels: [], start_at: null, end_at: null, details: '', is_active: true, schedule_type: 'one-time', schedule_time: null, schedule_days: [] })
  const channelsInput = ref('')
  const targetType = ref('vendor')
  const radioSelected = ref(false)
  const tvSelected = ref(false)
  const socialSelected = ref(false)
  const socialPlatforms = ref([])
  const selectedSocialPlatforms = ref([])

  const weekdays = ref([
    { value: 'mon', label: 'Monday' },
    { value: 'tue', label: 'Tuesday' },
    { value: 'wed', label: 'Wednesday' },
    { value: 'thu', label: 'Thursday' },
    { value: 'fri', label: 'Friday' },
    { value: 'sat', label: 'Saturday' },
    { value: 'sun', label: 'Sunday' }
  ])

  const toggleDay = (day) => {
    const idx = ad.value.schedule_days.indexOf(day)
    if (idx === -1) ad.value.schedule_days.push(day)
    else ad.value.schedule_days.splice(idx, 1)
  }

  const onPlatformChange = (event, value) => {
    // if checked, ensure socialSelected is true
    try {
      const checked = event.target.checked
      if (checked) socialSelected.value = true
      // if unchecked and no platforms left, optionally uncheck socialSelected
      if (!checked && (!selectedSocialPlatforms.value || selectedSocialPlatforms.value.length === 0)) {
        socialSelected.value = false
      }
    } catch (e) {
      // ignore
    }
  }

  // settings composable (loads from window or fetches)
  const { fetchSettings, getSetting, socialSettings, socialMediaList } = useSettings()

    const mapMasterPlatforms = () => ([
      { key: 'facebook', label: 'Facebook', settingKey: 'facebook_enabled' },
      { key: 'instagram', label: 'Instagram', settingKey: 'instagram_enabled' },
      { key: 'twitter', label: 'Twitter', settingKey: 'twitter_enabled' },
      { key: 'youtube', label: 'YouTube', settingKey: 'youtube_enabled' },
      { key: 'tiktok', label: 'TikTok', settingKey: 'tiktok_enabled' },
      { key: 'whatsapp', label: 'WhatsApp', settingKey: 'whatsapp_enabled' }
    ])

    const buildSocialPlatformsFromSettings = () => {
      const master = mapMasterPlatforms()
      let list = []

      // Prefer DB-driven social media list when available
      if (socialMediaList && socialMediaList.value && socialMediaList.value.length > 0) {
        list = socialMediaList.value.filter(sm => sm.is_active !== false).map(sm => ({ value: sm.value || (sm.label || '').toLowerCase(), label: sm.label || sm.value }))
      } else {
        // First try explicit comma-separated setting
        const allowed = getSetting('allowed_social_platforms', '')
        if (allowed && String(allowed).trim() !== '') {
          list = String(allowed).split(',').map(s => s.trim()).filter(Boolean).map(v => {
            const key = v.toLowerCase()
            const m = master.find(x => x.key === key)
            return m ? { value: m.key, label: m.label } : { value: key, label: key.charAt(0).toUpperCase() + key.slice(1) }
          })
        } else {
          // Fallback: include platforms enabled in socialSettings or via individual setting keys
          list = master.filter(m => {
            const fromSetting = String(getSetting(m.settingKey, '')).trim()
            const enabledBySetting = fromSetting === '1' || fromSetting === 'true'
            const enabledBySocialSettings = (socialSettings.value && (socialSettings.value[`${m.key}Enabled`] === true))
            return enabledBySetting || enabledBySocialSettings
          }).map(m => ({ value: m.key, label: m.label }))

          // Final fallback if empty: provide common platforms
          if (list.length === 0) {
            list = master.slice(0, 5).map(m => ({ value: m.key, label: m.label }))
          }
        }
      }

      socialPlatforms.value = list
    }

    const fetchVendors = async () => {
      try {
        const r = await fetch('/api/admin/vendors-simple', { credentials: 'same-origin', headers: { Accept: 'application/json' } })
        if (r.ok) { const b = await r.json(); vendors.value = b.vendors || [] } else vendors.value = []
      } catch (e) { vendors.value = [] }
    }

    const fetchPartners = async () => {
      try {
        const r = await fetch('/api/admin/partners', { credentials: 'same-origin', headers: { Accept: 'application/json' } })
        if (r.ok) { const b = await r.json(); partners.value = b.data || b.partners || b || [] } else partners.value = []
      } catch (e) { partners.value = [] }
    }

    const loadAd = async () => {
      if (!props.adId) return
      try {
        isLoading.value = true
        const r = await fetch(`/api/admin/ads/${props.adId}`, { credentials: 'same-origin', headers: { Accept: 'application/json' } })
        if (r.ok) {
          const b = await r.json()
          const d = b.data || b.ad || b
          ad.value = Object.assign(ad.value, d)
          channelsInput.value = (ad.value.channels || []).join(', ')
          // Prefill structured channel selections from channels array
          const ch = ad.value.channels || []
          radioSelected.value = ch.includes('radio')
          tvSelected.value = ch.includes('tv')
          const socials = ch.filter(c => socialPlatforms.value.some(p => p.value === c))
          socialSelected.value = socials.length > 0
          selectedSocialPlatforms.value = socials
        }
      } catch (e) {
        console.error(e)
      } finally { isLoading.value = false }
    }

    const setChannels = () => { ad.value.channels = channelsInput.value.split(',').map(s=>s.trim()).filter(Boolean) }

    const buildChannelsBeforeSave = () => {
      const list = []
      if (radioSelected.value) list.push('radio')
      if (tvSelected.value) list.push('tv')
      if (socialSelected.value && selectedSocialPlatforms.value && selectedSocialPlatforms.value.length) {
        list.push(...selectedSocialPlatforms.value)
      }
      // fallback: if structured selections are empty but channelsInput has values, keep them
      if (list.length === 0 && channelsInput.value) {
        ad.value.channels = channelsInput.value.split(',').map(s=>s.trim()).filter(Boolean)
      } else {
        ad.value.channels = list
      }
    }

    const saveAd = async () => {
      try {
        isSaving.value = true
  // build structured channels into ad.channels before save
  buildChannelsBeforeSave()
        const url = isEditing.value ? `/api/admin/ads/${props.adId}` : '/api/admin/ads'
        const method = isEditing.value ? 'PUT' : 'POST'
        const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
        const res = await fetch(url, { method, credentials: 'same-origin', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token }, body: JSON.stringify(ad.value) })
        if (res.ok) {
          alert(isEditing.value ? 'Ad updated' : 'Ad created')
          window.location.href = '/admin/ads'
        } else {
          const body = await res.json().catch(()=>null)
          alert('Failed to save ad: ' + (body?.message || res.statusText))
        }
      } catch(e) {
        console.error(e)
        alert('Failed to save ad: ' + (e.message || e))
      } finally { isSaving.value = false }
    }

    const goBack = () => window.location.href = '/admin/ads'

    onMounted(() => {
      // Ensure settings are loaded, then build social platform list and initialize the form
      ;(async () => {
        try {
          await fetchSettings()
        } catch (e) {
          // ignore fetch errors; build will fallback to defaults
        }
        buildSocialPlatformsFromSettings()
        await fetchVendors()
        await fetchPartners()
        await loadAd()
      })()
    })
    return { isEditing, pageTitle, pageDescription, isLoading, isSaving, vendors, partners, ad, channelsInput, targetType, weekdays, toggleDay, setChannels, saveAd, goBack, socialPlatforms, selectedSocialPlatforms, onPlatformChange, radioSelected, tvSelected, socialSelected }
  }
}
</script>

<style scoped>
</style>
