<template>
  <VendorLayout pageTitle="Reports & Downloads" pageDescription="Export detailed CSV reports for finance and performance reviews">
    <section class="rounded-3xl border border-gray-200 bg-white shadow-sm p-6">
      <header class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <div>
          <p class="text-xs uppercase tracking-[0.35em] text-amber-600">Custom exports</p>
          <h2 class="text-lg font-semibold text-gray-900">Choose a report, time range, and format</h2>
          <p class="text-sm text-gray-500">Generate sales, customer, comments, or inventory reports as PDF, Excel, or CSV.</p>
        </div>
      </header>
      <form class="grid grid-cols-1 md:grid-cols-4 gap-4" @submit.prevent="downloadCustom">
        <label class="flex flex-col text-sm text-gray-600">
          <span class="uppercase tracking-[0.3em] text-xs text-gray-400 mb-1">Report type</span>
          <select v-model="customForm.type" class="rounded-2xl border border-gray-300 px-3 py-2 focus:border-amber-400 focus:ring-amber-400 text-gray-900">
            <option v-for="option in customTypes" :key="option.value" :value="option.value">
              {{ option.label }}
            </option>
          </select>
        </label>
        <label class="flex flex-col text-sm text-gray-600">
          <span class="uppercase tracking-[0.3em] text-xs text-gray-400 mb-1">Start date</span>
          <input
            type="date"
            v-model="customForm.startDate"
            class="rounded-2xl border border-gray-300 px-3 py-2 focus:border-amber-400 focus:ring-amber-400 text-gray-900"
            required
          />
        </label>
        <label class="flex flex-col text-sm text-gray-600">
          <span class="uppercase tracking-[0.3em] text-xs text-gray-400 mb-1">End date</span>
          <input
            type="date"
            v-model="customForm.endDate"
            class="rounded-2xl border border-gray-300 px-3 py-2 focus:border-amber-400 focus:ring-amber-400 text-gray-900"
            required
          />
        </label>
        <label class="flex flex-col text-sm text-gray-600">
          <span class="uppercase tracking-[0.3em] text-xs text-gray-400 mb-1">Format</span>
          <select v-model="customForm.format" class="rounded-2xl border border-gray-300 px-3 py-2 focus:border-amber-400 focus:ring-amber-400 text-gray-900">
            <option v-for="format in formats" :key="format.value" :value="format.value">
              {{ format.label }}
            </option>
          </select>
        </label>
        <div class="flex items-end">
          <button type="submit" class="w-full inline-flex items-center justify-center gap-2 rounded-2xl bg-gradient-to-r from-amber-400 to-orange-500 px-4 py-3 text-sm font-semibold text-white shadow hover:from-amber-300 hover:to-orange-400">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M4 4v16h16M8 12l4 4 4-4M12 16V4" />
            </svg>
            Download report
          </button>
        </div>
      </form>
    </section>
  </VendorLayout>
</template>

<script>
import VendorLayout from './VendorLayout.vue'

export default {
  name: 'VendorReports',
  components: { VendorLayout },
  data() {
    return {
      customTypes: [
        { value: 'orders', label: 'Sales / Orders report' },
        { value: 'products', label: 'Inventory & product catalogue' },
        { value: 'payments', label: 'Payouts & settlements' },
        { value: 'reels', label: 'Reels engagement' },
      ],
      formats: [
        { value: 'csv', label: 'CSV' },
        { value: 'xlsx', label: 'Excel (.xlsx)' },
        { value: 'pdf', label: 'PDF' },
      ],
      customForm: {
        type: 'orders',
        startDate: '',
        endDate: '',
        format: 'csv',
      },
    }
  },
  methods: {
    downloadCustom() {
      if (!this.customForm.startDate || !this.customForm.endDate) {
        alert('Please pick both start and end dates.')
        return
      }
      const params = new URLSearchParams({
        type: this.customForm.type,
        start_date: this.customForm.startDate,
        end_date: this.customForm.endDate,
        format: this.customForm.format,
      })
      window.location.href = `/api/vendor/reports/download?${params.toString()}`
    },
  },
}
</script>
