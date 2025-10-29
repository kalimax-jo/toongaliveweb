<template>
  <div class="min-h-screen bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <h1 class="text-2xl font-bold text-gray-900 mb-8">Add Payment Method</h1>

      <form @submit.prevent="savePaymentMethod" class="max-w-lg mx-auto bg-white p-6 rounded-lg shadow">
        <!-- Account Name -->
        <div class="mb-4">
          <label class="block text-sm font-medium text-gray-700 mb-1">
            Account Name
          </label>
          <input
            v-model="form.account_name"
            type="text"
            required
            class="w-full px-3 py-2 border rounded-md"
            placeholder="e.g. My Primary Account"
          >
        </div>

        <!-- Payment Type -->
        <div class="mb-4">
          <label class="block text-sm font-medium text-gray-700 mb-1">
            Payment Type
          </label>
          <select
            v-model="form.type"
            required
            class="w-full px-3 py-2 border rounded-md"
            @change="onTypeChange"
          >
            <option value="">Select payment type</option>
            <option value="mobile_money">Mobile Money</option>
            <option value="card">Card</option>
            <option value="bank">Bank Account</option>
          </select>
        </div>

        <!-- Provider -->
        <div v-if="form.type" class="mb-4">
          <label class="block text-sm font-medium text-gray-700 mb-1">
            Provider
          </label>
          <select
            v-model="form.provider"
            required
            class="w-full px-3 py-2 border rounded-md"
          >
            <option value="">Select provider</option>
            <!-- Mobile Money Providers -->
            <template v-if="form.type === 'mobile_money'">
              <option value="mtn">MTN Mobile Money</option>
              <option value="airtel">Airtel Money</option>
            </template>
            <!-- Card Providers -->
            <template v-if="form.type === 'card'">
              <option value="visa">Visa</option>
              <option value="mastercard">Mastercard</option>
            </template>
            <!-- Banks -->
            <template v-if="form.type === 'bank'">
              <option value="equity">Equity Bank</option>
              <option value="bk">Bank of Kigali</option>
              <option value="cogebank">Cogebank</option>
            </template>
          </select>
        </div>

        <!-- Account Number -->
        <div v-if="form.type && form.provider" class="mb-4">
          <label class="block text-sm font-medium text-gray-700 mb-1">
            {{ form.type === 'card' ? 'Last 4 Digits' : 'Account Number' }}
          </label>
          <input
            v-model="form.account_number"
            type="text"
            required
            :maxlength="form.type === 'card' ? 4 : undefined"
            class="w-full px-3 py-2 border rounded-md"
            :placeholder="form.type === 'mobile_money' ? '07XXXXXXXX' : 'Enter account number'"
          >
          <p v-if="form.type === 'mobile_money'" class="mt-1 text-sm text-gray-500">
            Format: 07XXXXXXXX or 2507XXXXXXXX
          </p>
        </div>

        <!-- Set as Default -->
        <div class="mb-6">
          <label class="flex items-center">
            <input
              v-model="form.is_default"
              type="checkbox"
              class="rounded border-gray-300"
            >
            <span class="ml-2 text-sm text-gray-700">Set as default payment method</span>
          </label>
        </div>

        <!-- Error Message -->
        <div v-if="error" class="mb-4 p-4 bg-red-50 text-red-600 rounded-md">
          {{ error }}
        </div>

        <!-- Submit Button -->
        <button
          type="submit"
          :disabled="submitting"
          class="w-full bg-blue-600 text-white py-2 px-4 rounded-md hover:bg-blue-700 disabled:opacity-50"
        >
          {{ submitting ? 'Saving...' : 'Save Payment Method' }}
        </button>
      </form>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'

const form = ref({
  account_name: '',
  type: '',
  provider: '',
  account_number: '',
  is_default: false
})

const error = ref('')
const submitting = ref(false)

const onTypeChange = () => {
  form.value.provider = ''
  form.value.account_number = ''
}

const savePaymentMethod = async () => {
  submitting.value = true
  error.value = ''

  try {
    const response = await fetch('/account/payment-methods', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
      },
      body: JSON.stringify(form.value)
    })

    if (!response.ok) {
      const data = await response.json()
      throw new Error(data.message || 'Failed to save payment method')
    }

    // Reset form
    form.value = {
      account_name: '',
      type: '',
      provider: '',
      account_number: '',
      is_default: false
    }

    // Show success message or redirect
    window.location.reload()
  } catch (err) {
    error.value = err.message
  } finally {
    submitting.value = false
  }
}
</script>