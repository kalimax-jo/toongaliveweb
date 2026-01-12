<template>
  <div class="max-w-xl mx-auto bg-white rounded-2xl shadow border border-slate-200 p-8">
    <div class="text-center">
      <p class="text-xs uppercase tracking-[0.35em] text-admin-green mb-2">Pickup confirmation</p>
      <h1 class="text-2xl font-semibold text-slate-900 mb-1">Scan result</h1>
      <p class="text-sm text-slate-500 mb-6">Confirm that you have picked up the package.</p>
    </div>
    <div v-if="state === 'loading'" class="text-center text-slate-500 py-8">
      <div class="inline-flex h-12 w-12 rounded-full border-4 border-slate-200 border-t-admin-green animate-spin mb-4"></div>
      <p>Verifying pickup token...</p>
    </div>
    <div v-else-if="state === 'success'" class="text-center text-emerald-600 py-6 space-y-2">
      <svg class="w-12 h-12 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M5 13l4 4L19 7" />
      </svg>
      <h2 class="text-xl font-semibold text-slate-900">Pickup confirmed</h2>
      <p class="text-sm text-slate-600">Great job! This order is now marked as picked up.</p>
      <a href="/driver/dashboard" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-admin-green text-white text-sm font-semibold hover:bg-admin-forest">
        Back to dashboard
      </a>
    </div>
    <div v-else class="text-center text-rose-600 py-6 space-y-2">
      <svg class="w-12 h-12 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M6 18L18 6M6 6l12 12" />
      </svg>
      <h2 class="text-xl font-semibold text-slate-900">Unable to confirm</h2>
      <p class="text-sm text-slate-600">{{ error }}</p>
      <div class="flex flex-col sm:flex-row justify-center gap-3 mt-4">
        <a href="/driver/dashboard" class="inline-flex items-center justify-center px-4 py-2 rounded-lg border border-slate-200 text-sm font-semibold text-slate-700 hover:bg-slate-50">
          View assigned orders
        </a>
        <button @click="retry" class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-admin-green text-sm font-semibold text-white hover:bg-admin-forest">
          Try again
        </button>
      </div>
    </div>
  </div>
</template>

<script>
import axios from 'axios'

export default {
  name: 'DriverConfirmDelivery',
  props: {
    token: { type: String, required: true }
  },
  data() {
    return {
      state: 'loading',
      error: ''
    }
  },
  mounted() {
    this.confirm()
  },
  methods: {
    async confirm() {
      this.state = 'loading'
      this.error = ''
      try {
        await axios.post('/api/driver/orders/confirm', { token: this.token }, { withCredentials: true })
        this.state = 'success'
      } catch (error) {
        console.error('Failed to confirm pickup', error)
        this.error = error.response?.data?.message || 'Invalid or expired pickup token.'
        this.state = 'error'
      }
    },
    retry() {
      this.confirm()
    }
  }
}
</script>

