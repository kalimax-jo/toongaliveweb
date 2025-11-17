<template>
  <SalesLayout pageTitle="Profile Settings" pageDescription="Keep your sales account up to date">
    <div class="bg-white border border-gray-200 rounded-xl shadow-sm max-w-3xl">
      <div class="border-b border-gray-100 px-6 py-4 flex flex-wrap items-center justify-between gap-3 text-sm text-gray-500">
        <div>
          <p class="text-xs uppercase tracking-wide text-gray-400">Role</p>
          <p class="font-semibold text-gray-800">{{ meta.role || 'Sales' }}</p>
        </div>
        <div>
          <p class="text-xs uppercase tracking-wide text-gray-400">Last active</p>
          <p class="font-semibold text-gray-800">{{ meta.last_seen || 'N/A' }}</p>
        </div>
      </div>
      <form class="space-y-6 p-6" @submit.prevent="save">
        <div class="flex items-center gap-4">
          <img v-if="avatarPreview" :src="avatarPreview" class="h-16 w-16 rounded-full object-cover border" alt="Profile photo preview">
          <div v-else class="h-16 w-16 rounded-full bg-gray-200 flex items-center justify-center text-gray-600 text-xl font-semibold">
            {{ initials }}
          </div>
          <div>
            <label class="text-sm font-medium text-gray-700">Profile Photo</label>
            <input type="file" accept="image/*" class="mt-1 text-sm" @change="onAvatarChange">
            <p class="text-xs text-gray-500">PNG/JPG up to 4 MB.</p>
          </div>
        </div>

        <div>
          <label class="text-sm font-medium text-gray-700">Full Name</label>
          <input v-model="form.name" type="text" required class="mt-1 w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-500">
        </div>

        <div>
          <label class="text-sm font-medium text-gray-700">Email</label>
          <input v-model="form.email" type="email" required class="mt-1 w-full border border-gray-300 rounded-lg px-3 py-2">
        </div>

        <div>
          <label class="text-sm font-medium text-gray-700">Phone</label>
          <input v-model="form.phone" type="text" required class="mt-1 w-full border border-gray-300 rounded-lg px-3 py-2">
        </div>

        <div>
          <label class="text-sm font-medium text-gray-700 flex items-center justify-between">
            Bio
            <span class="text-xs text-gray-400">Visible to admins</span>
          </label>
          <textarea
            v-model="form.bio"
            rows="3"
            class="mt-1 w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-500"
            placeholder="Share a short description, territory or responsibilities"
          ></textarea>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <label class="text-sm font-medium text-gray-700">New Password</label>
            <input v-model="form.password" type="password" class="mt-1 w-full border border-gray-300 rounded-lg px-3 py-2" placeholder="Leave blank to keep current">
          </div>
          <div>
            <label class="text-sm font-medium text-gray-700">Confirm Password</label>
            <input v-model="form.password_confirmation" type="password" class="mt-1 w-full border border-gray-300 rounded-lg px-3 py-2">
          </div>
        </div>

        <div class="flex items-center justify-end gap-3">
          <button type="button" class="px-4 py-2 border border-gray-300 rounded-lg text-sm" @click="load">Reset</button>
          <button type="submit" :disabled="saving" class="px-4 py-2 bg-indigo-600 text-white rounded-lg text-sm font-medium hover:bg-indigo-700 disabled:opacity-50">
            {{ saving ? 'Saving…' : 'Save Changes' }}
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
  name: 'SalesProfileSettings',
  components: { SalesLayout },
  data() {
    return {
      form: { name: '', email: '', phone: '', bio: '', password: '', password_confirmation: '' },
      avatarPreview: '',
      avatarFile: null,
      saving: false,
      meta: {
        role: '',
        last_seen: '',
      },
    }
  },
  mounted() {
    this.load()
  },
  computed: {
    initials() {
      const name = (this.form.name || '').trim()
      if (!name) return 'S'
      return name.split(/\s+/).map(part => part[0]).join('').slice(0, 2).toUpperCase()
    },
  },
  methods: {
    async load() {
      try {
        const { data } = await axios.get('/api/sales/profile', { withCredentials: true })
        this.form = {
          name: data.user?.name || '',
          email: data.user?.email || '',
          phone: data.user?.phone || '',
          bio: data.user?.bio || '',
          password: '',
          password_confirmation: '',
        }
        this.avatarPreview = data.user?.avatar_url || ''
        this.avatarFile = null
        this.meta.role = (data.user?.role || 'sales').toUpperCase()
        this.meta.last_seen = data.user?.last_login_at ? new Date(data.user.last_login_at).toLocaleString() : 'N/A'
      } catch (error) {
        console.error('Failed to load profile', error)
      }
    },
    onAvatarChange(event) {
      const file = event.target.files[0]
      if (!file) {
        this.avatarFile = null
        this.avatarPreview = ''
        return
      }
      this.avatarFile = file
      this.avatarPreview = URL.createObjectURL(file)
    },
    async save() {
      this.saving = true
      try {
        const payload = new FormData()
        Object.entries(this.form).forEach(([key, value]) => {
          if (value !== undefined && value !== null && value !== '') {
            payload.append(key, value)
          }
        })
        if (this.avatarFile) {
          payload.append('avatar', this.avatarFile)
        }
        await axios.post('/api/sales/profile', payload, {
          withCredentials: true,
          headers: { 'Content-Type': 'multipart/form-data' },
        })
        alert('Profile saved.')
        this.load()
      } catch (error) {
        console.error('Failed to save profile', error)
        alert(error.response?.data?.message || 'Unable to save profile.')
      } finally {
        this.saving = false
      }
    },
  },
}
</script>
