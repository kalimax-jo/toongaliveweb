<template>
  <SalesLayout pageTitle="Delivery Desk" pageDescription="Track delivery status and assignments">
    <DeliveryDesk apiBase="/api/sales/deliveries" settingsBase="/api/sales/delivery-bonus-settings" />
  </SalesLayout>
</template>

<script>
import SalesLayout from './SalesLayout.vue'
import DeliveryDesk from '../DeliveryDesk.vue'

export default {
  name: 'SalesDeliveryDesk',
  components: { SalesLayout, DeliveryDesk },
}
</script>
