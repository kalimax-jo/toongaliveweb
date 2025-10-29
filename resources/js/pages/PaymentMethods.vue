<template>
  <div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-4xl mx-auto px-4">
      <PaymentMethodForm />
    </div>
  </div>
</template>

<script>
import PaymentMethodForm from '../components/PaymentMethodForm.vue'

export default {
  name: 'PaymentMethods',
  components: { PaymentMethodForm }
}
</script>