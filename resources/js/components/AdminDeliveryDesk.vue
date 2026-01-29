<template>
  <AdminLayout pageTitle="Delivery Desk" pageDescription="Track delivery status and assignments" activePage="Deliveries">
    <DeliveryDesk apiBase="/api/admin/deliveries" settingsBase="/api/admin/delivery-bonus-settings" />
  </AdminLayout>
</template>

<script>
import AdminLayout from './AdminLayout.vue'
import DeliveryDesk from './DeliveryDesk.vue'

export default {
  name: 'AdminDeliveryDesk',
  components: { AdminLayout, DeliveryDesk },
}
</script>
