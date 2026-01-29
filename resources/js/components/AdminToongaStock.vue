<template>
  <AdminLayout pageTitle="Toonga Stock" pageDescription="Manage Toonga night stock and reconciliation" activePage="Toonga Stock">
    <ToongaStockDesk apiBase="/api/admin" :isAdmin="true" />
  </AdminLayout>
</template>

<script>
import AdminLayout from './AdminLayout.vue'
import ToongaStockDesk from './ToongaStockDesk.vue'

export default {
  name: 'AdminToongaStock',
  components: { AdminLayout, ToongaStockDesk },
}
</script>
