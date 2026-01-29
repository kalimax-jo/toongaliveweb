<template>
  <AdminLayout pageTitle="Policies" pageDescription="Manage cancellation and refund policies" activePage="Policies">
    <div class="space-y-6">
      <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4">
        <div class="grid grid-cols-1 md:grid-cols-6 gap-3">
          <input v-model="form.name" type="text" placeholder="Policy name" class="rounded border border-gray-200 px-3 py-2 text-xs" />
          <input v-model.number="form.cancel_before_hours" type="number" placeholder="Cancel before (hrs)" class="rounded border border-gray-200 px-3 py-2 text-xs" />
          <input v-model.number="form.refund_percent" type="number" placeholder="Refund %" class="rounded border border-gray-200 px-3 py-2 text-xs" />
          <input v-model.number="form.voucher_validity_days" type="number" placeholder="Voucher days" class="rounded border border-gray-200 px-3 py-2 text-xs" />
          <label class="flex items-center gap-2 text-xs text-gray-600">
            <input type="checkbox" v-model="form.voucher_instead" />
            Voucher instead
          </label>
          <button class="rounded bg-admin-forest text-white text-xs px-3 py-2" @click="savePolicy">{{ form.id ? 'Update' : 'Add' }}</button>
        </div>
        <textarea v-model="form.notes" placeholder="Notes (optional)" class="mt-3 w-full rounded border border-gray-200 px-3 py-2 text-xs"></textarea>
      </div>

      <div v-if="loading" class="text-sm text-gray-500">Loading policies...</div>
      <div v-else-if="error" class="text-sm text-red-600">{{ error }}</div>

      <div v-else class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <table class="min-w-full text-xs">
          <thead class="text-gray-500 border-b bg-gray-50">
            <tr class="text-left">
              <th class="py-3 px-4">Name</th>
              <th class="py-3 px-4">Cancel before</th>
              <th class="py-3 px-4">Refund %</th>
              <th class="py-3 px-4">Voucher</th>
              <th class="py-3 px-4">Active</th>
              <th class="py-3 px-4 text-right">Actions</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="p in policies" :key="p.id" class="border-b last:border-b-0">
              <td class="py-3 px-4">{{ p.name }}</td>
              <td class="py-3 px-4">{{ p.cancel_before_hours }}h</td>
              <td class="py-3 px-4">{{ p.refund_percent }}%</td>
              <td class="py-3 px-4">{{ p.voucher_instead ? 'Yes' : 'No' }}</td>
              <td class="py-3 px-4">
                <input type="checkbox" v-model="p.active" @change="updateInline(p)" />
              </td>
              <td class="py-3 px-4 text-right">
                <button class="text-admin-forest hover:underline mr-2" @click="edit(p)">Edit</button>
                <button class="text-red-600 hover:underline" @click="remove(p)">Delete</button>
              </td>
            </tr>
            <tr v-if="!policies.length">
              <td colspan="6" class="py-6 text-center text-gray-400">No policies found.</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </AdminLayout>
</template>

<script>
import AdminLayout from './AdminLayout.vue'

export default {
  name: 'ExperiencePolicies',
  components: { AdminLayout },
  data() {
    return {
      loading: true,
      error: null,
      policies: [],
      form: {
        id: null,
        name: '',
        cancel_before_hours: 0,
        refund_percent: 0,
        voucher_instead: false,
        voucher_validity_days: '',
        notes: '',
        active: true
      }
    }
  },
  mounted() {
    this.fetchPolicies()
  },
  methods: {
    async fetchPolicies() {
      this.loading = true
      this.error = null
      try {
        const res = await fetch('/api/admin/experience-policies', { headers: { Accept: 'application/json' }, credentials: 'same-origin' })
        const data = await res.json()
        this.policies = data.policies || []
      } catch (err) {
        this.error = 'Failed to load policies'
      } finally {
        this.loading = false
      }
    },
    async savePolicy() {
      const payload = { ...this.form }
      const url = this.form.id ? `/api/admin/experience-policies/${this.form.id}` : '/api/admin/experience-policies'
      const method = this.form.id ? 'PUT' : 'POST'
      await fetch(url, {
        method,
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        credentials: 'same-origin',
        body: JSON.stringify(payload)
      })
      this.resetForm()
      this.fetchPolicies()
    },
    edit(policy) {
      this.form = { ...policy }
    },
    resetForm() {
      this.form = { id: null, name: '', cancel_before_hours: 0, refund_percent: 0, voucher_instead: false, voucher_validity_days: '', notes: '', active: true }
    },
    async updateInline(policy) {
      await fetch(`/api/admin/experience-policies/${policy.id}`, {
        method: 'PUT',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        credentials: 'same-origin',
        body: JSON.stringify(policy)
      })
    },
    async remove(policy) {
      if (!window.confirm('Delete this policy?')) return
      await fetch(`/api/admin/experience-policies/${policy.id}`, { method: 'DELETE', headers: { Accept: 'application/json' }, credentials: 'same-origin' })
      this.fetchPolicies()
    }
  }
}
</script>
