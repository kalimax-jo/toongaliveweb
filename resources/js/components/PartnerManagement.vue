<template>
  <AdminLayout
    title="Partner Management"
    description="Create and manage partner companies"
  >
    <div class="bg-white rounded-lg border border-gray-200 p-6">
      <h2 class="text-base font-semibold text-gray-900">Partners</h2>
      <p class="mt-1 text-sm text-gray-600">No partner data to display yet.</p>
    </div>
  </AdminLayout>
</template>

<script>
import AdminLayout from './AdminLayout.vue'

export default {
  name: 'PartnerManagement',
  components: { AdminLayout }
}
</script>

<style scoped>
</style>

