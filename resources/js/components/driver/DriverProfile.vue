<template>
  <DriverLayout pageTitle="My Profile" pageDescription="Update your contact information and password.">
    <section class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 max-w-3xl">
      <form class="space-y-5" @submit.prevent="saveProfile">
        <div class="grid gap-4 md:grid-cols-2">
          <label class="block text-sm font-semibold text-slate-600">
            Full name
            <input
              v-model.trim="form.name"
              class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:ring-2 focus:ring-admin-green focus:border-transparent"
              required
            />
          </label>
          <label class="block text-sm font-semibold text-slate-600">
            Email (sign-in)
            <input
              v-model="form.email"
              class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm bg-slate-50"
              type="email"
              disabled
            />
          </label>
        </div>
        <label class="block text-sm font-semibold text-slate-600">
          Phone number
          <input
            v-model.trim="form.phone"
            class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:ring-2 focus:ring-admin-green focus:border-transparent"
            placeholder="+2507..."
          />
        </label>
        <div class="grid gap-4 md:grid-cols-2">
          <label class="block text-sm font-semibold text-slate-600">
            New password
            <input
              v-model="form.password"
              type="password"
              class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:ring-2 focus:ring-admin-green focus:border-transparent"
              placeholder="Leave blank to keep current password"
            />
          </label>
          <label class="block text-sm font-semibold text-slate-600">
            Confirm password
            <input
              v-model="form.password_confirmation"
              type="password"
              class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:ring-2 focus:ring-admin-green focus:border-transparent"
            />
          </label>
        </div>
        <div class="flex items-center gap-3">
          <button
            type="submit"
            class="inline-flex items-center gap-2 rounded-xl bg-admin-green px-4 py-2 text-sm font-semibold text-white hover:bg-admin-forest disabled:opacity-50"
            :disabled="saving"
          >
            <span v-if="saving" class="mr-1 h-4 w-4 rounded-full border-2 border-white/50 border-t-transparent inline-block animate-spin"></span>
            Save changes
          </button>
          <p v-if="message" class="text-sm text-emerald-600">{{ message }}</p>
        </div>
      </form>
    </section>
  </DriverLayout>
</template>

<script>
import axios from 'axios'
import DriverLayout from './DriverLayout.vue'

export default {
  name: 'DriverProfile',
  components: { DriverLayout },
  data() {
    return {
      form: {
        name: '',
        email: '',
        phone: '',
        password: '',
        password_confirmation: ''
      },
      saving: false,
      message: ''
    }
  },
  mounted() {
    this.loadProfile()
  },
  methods: {
    async loadProfile() {
      try {
        const { data } = await axios.get('/api/driver/me', { withCredentials: true })
        if (data?.driver) {
          this.form.name = data.driver.name || ''
          this.form.email = data.driver.email || ''
          this.form.phone = data.driver.phone || ''
        }
      } catch (error) {
        console.error('Failed to load profile', error)
        alert('Unable to load profile details.')
      }
    },
    async saveProfile() {
      this.saving = true
      this.message = ''
      try {
        const payload = {
          name: this.form.name,
          phone: this.form.phone,
          password: this.form.password || undefined,
          password_confirmation: this.form.password ? this.form.password_confirmation : undefined
        }
        const { data } = await axios.put('/api/driver/profile', payload, { withCredentials: true })
        this.message = data?.message || 'Profile updated.'
        this.form.password = ''
        this.form.password_confirmation = ''
      } catch (error) {
        console.error('Failed to update profile', error)
        const msg = error.response?.data?.message || 'Failed to update profile'
        if (error.response?.data?.errors) {
          const first = Object.values(error.response.data.errors)[0]
          this.message = Array.isArray(first) ? first[0] : msg
        } else {
          this.message = msg
        }
      } finally {
        this.saving = false
      }
    }
  }
}
</script>
