<template>
  <VendorLayout pageTitle="Reports & Downloads" pageDescription="Export detailed CSV reports for finance and performance reviews">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
      <div v-for="report in reports" :key="report.type" class="bg-white border border-gray-200 rounded-xl shadow-sm p-5 flex flex-col">
        <div class="flex items-center justify-between mb-3">
          <h3 class="text-lg font-semibold text-gray-900">{{ report.title }}</h3>
          <span class="text-xs text-gray-500 uppercase tracking-wide">{{ report.size }}</span>
        </div>
        <p class="text-sm text-gray-600 flex-1">{{ report.description }}</p>
        <div class="mt-4 flex items-center justify-between">
          <div>
            <p class="text-xs text-gray-500">Includes</p>
            <p class="text-sm font-medium text-gray-900">{{ report.includes }}</p>
          </div>
          <button @click="download(report.type)" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">
            Download
          </button>
        </div>
      </div>
    </div>
  </VendorLayout>
</template>

<script>
import VendorLayout from './VendorLayout.vue'

export default {
  name: 'VendorReports',
  components: { VendorLayout },
  data() {
    return {
      reports: [
        {
          type: 'orders',
          title: 'Orders CSV',
          description: 'All orders captured for your store including payment status and buyer information.',
          includes: 'Order #, status, payment, totals, customers',
          size: 'Daily',
        },
        {
          type: 'payments',
          title: 'Payments & Payouts',
          description: 'Completed payouts, pending transfers, and references for reconciliation.',
          includes: 'Reference, type, amount, method, status',
          size: 'On demand',
        },
        {
          type: 'products',
          title: 'Product Catalogue',
          description: 'Snapshot of every product with pricing, approval status, and inventory hints.',
          includes: 'SKU, price, approval, stock, created date',
          size: 'Weekly',
        },
        {
          type: 'reels',
          title: 'Reels Engagement',
          description: 'Engagement metrics for every reel linked to your account for marketing analysis.',
          includes: 'Views, likes, comments, linked product',
          size: 'On demand',
        },
      ],
    }
  },
  methods: {
    download(type) {
      window.location.href = `/api/vendor/reports/download?type=${type}`
    },
  },
}
</script>
