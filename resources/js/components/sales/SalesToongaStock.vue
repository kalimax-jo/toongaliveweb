<template>
  <SalesLayout pageTitle="Toonga Stock" pageDescription="Manage Toonga night stock and reconciliation">
    <ToongaStockDesk apiBase="/api/sales" :isAdmin="false" />
  </SalesLayout>
</template>

<script>
import SalesLayout from './SalesLayout.vue'
import ToongaStockDesk from '../ToongaStockDesk.vue'

export default {
  name: 'SalesToongaStock',
  components: { SalesLayout, ToongaStockDesk },
}
</script>
