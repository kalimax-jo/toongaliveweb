<template>
  <AdminLayout pageTitle="Pending Approvals" pageDescription="Review experience submissions" activePage="Pending Approvals">
    <div class="space-y-6">
      <div v-if="loading" class="text-sm text-gray-500">Loading pending approvals...</div>
      <div v-else-if="error" class="text-sm text-red-600">{{ error }}</div>

      <div v-else class="space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
          <div class="bg-white border border-gray-200 rounded-xl p-4 shadow-sm">
            <div class="text-xs text-gray-500">Pending approvals</div>
            <div class="mt-2 text-2xl font-semibold text-gray-900">{{ items.length }}</div>
          </div>
          <div class="bg-white border border-gray-200 rounded-xl p-4 shadow-sm">
            <div class="text-xs text-gray-500">With policy</div>
            <div class="mt-2 text-2xl font-semibold text-gray-900">{{ withPolicyCount }}</div>
          </div>
          <div class="bg-white border border-gray-200 rounded-xl p-4 shadow-sm">
            <div class="text-xs text-gray-500">Missing policy</div>
            <div class="mt-2 text-2xl font-semibold text-gray-900">{{ withoutPolicyCount }}</div>
          </div>
        </div>

        <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">
          <table class="min-w-full text-xs">
            <thead class="text-gray-500 border-b bg-gray-50">
              <tr class="text-left">
                <th class="py-3 px-4">Experience</th>
                <th class="py-3 px-4">Vendor</th>
                <th class="py-3 px-4">Submitted</th>
                <th class="py-3 px-4">Tags</th>
                <th class="py-3 px-4">Policy</th>
                <th class="py-3 px-4 text-right">Actions</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="item in items" :key="item.id" class="border-b last:border-b-0">
                <td class="py-3 px-4">
                  <div class="flex items-center gap-3">
                    <div class="h-10 w-10 bg-gray-100 rounded-lg overflow-hidden">
                      <img v-if="item.cover_media_url" :src="item.cover_media_url" alt="" class="h-10 w-10 object-cover" />
                    </div>
                    <a :href="`/admin/experience/experiences/${item.id}`" class="text-sm font-semibold text-gray-800 hover:text-admin-forest">{{ item.title }}</a>
                  </div>
                </td>
                <td class="py-3 px-4 text-gray-600">{{ item.vendor_name || 'Unknown vendor' }}</td>
                <td class="py-3 px-4 text-gray-500">{{ formatDate(item.created_at) }}</td>
                <td class="py-3 px-4">
                  <div class="flex flex-wrap gap-1">
                    <span v-for="tag in item.tags" :key="`${item.id}-${tag.code}`" class="px-2 py-1 text-[10px] rounded-full bg-gray-100 text-gray-600">
                      {{ tag.label }}
                    </span>
                  </div>
                </td>
                <td class="py-3 px-4">
                  <span v-if="item.has_policy" class="px-2 py-1 text-[10px] rounded-full bg-emerald-100 text-emerald-700">Attached</span>
                  <span v-else class="px-2 py-1 text-[10px] rounded-full bg-amber-100 text-amber-700">Missing</span>
                </td>
                <td class="py-3 px-4 text-right">
                  <button class="px-3 py-1.5 text-xs font-semibold rounded-lg bg-emerald-600 text-white hover:bg-emerald-700" @click="approve(item)">Approve</button>
                  <button class="ml-2 px-3 py-1.5 text-xs font-semibold rounded-lg bg-red-600 text-white hover:bg-red-700" @click="reject(item)">Reject</button>
                </td>
              </tr>
              <tr v-if="!items.length">
                <td colspan="6" class="py-6 text-center text-gray-400">No pending experiences.</td>
              </tr>
            </tbody>
          </table>
        </div>

      </div>
    </div>
  </AdminLayout>
</template>

<script>
import AdminLayout from './AdminLayout.vue'

export default {
  name: 'ExperiencePending',
  components: { AdminLayout },
  data() {
    return {
      loading: true,
      error: null,
      items: []
    }
  },
  computed: {
    withPolicyCount() {
      return this.items.filter(i => i.has_policy).length
    },
    withoutPolicyCount() {
      return this.items.filter(i => !i.has_policy).length
    }
  },
  mounted() {
    this.fetchPending()
  },
  methods: {
    async fetchPending() {
      this.loading = true
      this.error = null
      try {
        const res = await fetch('/api/admin/experiences/pending', { headers: { Accept: 'application/json' }, credentials: 'same-origin' })
        if (!res.ok) throw new Error('Failed to load pending approvals')
        const data = await res.json()
        this.items = data.items || []
      } catch (err) {
        this.error = err?.message || 'Failed to load pending approvals'
      } finally {
        this.loading = false
      }
    },
    async approve(item) {
      await fetch(`/api/admin/experiences/${item.id}/approve`, { method: 'POST', headers: { Accept: 'application/json' }, credentials: 'same-origin' })
      this.items = this.items.filter(i => i.id !== item.id)
    },
    async reject(item) {
      const reason = window.prompt('Reason for rejection (optional):', '')
      await fetch(`/api/admin/experiences/${item.id}/reject`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        credentials: 'same-origin',
        body: JSON.stringify({ reason })
      })
      this.items = this.items.filter(i => i.id !== item.id)
    },
    formatDate(value) {
      if (!value) return ''
      return new Date(value).toLocaleString()
    }
  }
}
</script>
