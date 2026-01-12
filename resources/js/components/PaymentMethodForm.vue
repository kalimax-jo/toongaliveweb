<template>
  <div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-4xl mx-auto px-4">
      <div class="bg-white rounded-lg shadow-sm p-6">
        <h2 class="text-xl font-semibold mb-6">Payment Methods</h2>

        <!-- Payment Methods List -->
        <div v-if="paymentMethods.length" class="mb-6 space-y-4">
          <div v-for="method in paymentMethods" :key="method.id" 
            class="border rounded-lg p-4 flex justify-between items-center">
            <div>
              <div class="font-medium">{{ method.account_name }}</div>
              <div class="text-sm text-gray-600">
                {{ method.provider }} {{ method.type === 'card' ? '•••• ' + method.last4 : method.account_number }}
              </div>
              <div class="text-xs text-gray-500">{{ method.type }}</div>
            </div>
            <div class="flex items-center gap-3">
              <span v-if="method.is_default" class="text-sm text-green-600 bg-green-50 px-2 py-1 rounded">
                Default
              </span>
              <button 
                v-if="!method.is_default"
                @click="setDefaultMethod(method.id)"
                class="text-sm text-blue-600 hover:text-blue-800"
              >
                Set Default
              </button>
              <button 
                @click="deleteMethod(method.id)"
                class="text-sm text-red-600 hover:text-red-800"
              >
                Delete
              </button>
            </div>
          </div>
        </div>

        <!-- Add Payment Method Form -->
        <form @submit.prevent="savePaymentMethod" class="space-y-6">
          <div v-if="errorMessage" class="bg-red-50 border-l-4 border-red-400 p-4 mb-4">
            <div class="flex">
              <div class="flex-shrink-0">
                <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                </svg>
              </div>
              <div class="ml-3">
                <p class="text-sm text-red-700">{{ errorMessage }}</p>
              </div>
            </div>
          </div>

          <!-- Account Name -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
              Account Name
            </label>
            <input
              v-model="form.account_name"
              type="text"
              required
              class="w-full px-3 py-2 border rounded-md focus:ring-blue-500 focus:border-blue-500"
              placeholder="e.g. My Primary Account"
            >
          </div>

          <!-- Payment Type Selection -->
          <div class="grid grid-cols-3 gap-4">
            <button
              type="button"
              v-for="type in paymentTypes"
              :key="type.value"
              @click="selectPaymentType(type.value)"
              :class="[
                'p-4 rounded-lg border-2 text-center focus:outline-none',
                form.type === type.value 
                  ? 'border-blue-500 bg-blue-50 text-blue-700' 
                  : 'border-gray-200 hover:border-gray-300'
              ]"
            >
              <div class="flex justify-center mb-2">
                <component :is="type.icon" class="w-6 h-6" />
              </div>
              <div class="font-medium">{{ type.label }}</div>
            </button>
          </div>

          <!-- Provider Selection -->
          <div v-if="form.type">
            <label class="block text-sm font-medium text-gray-700 mb-1">
              Provider
            </label>
            <select
              v-model="form.provider"
              required
              class="w-full px-3 py-2 border rounded-md focus:ring-blue-500 focus:border-blue-500"
            >
              <option value="">Select provider</option>
              <option 
                v-for="provider in availableProviders" 
                :key="provider.value"
                :value="provider.value"
              >
                {{ provider.label }}
              </option>
            </select>
          </div>

          <!-- Account Number -->
          <div v-if="form.type && form.provider">
            <label class="block text-sm font-medium text-gray-700 mb-1">
              {{ accountNumberLabel }}
            </label>
            <input
              v-model="form.account_number"
              type="text"
              required
              :maxlength="form.type === 'card' ? 4 : undefined"
              class="w-full px-3 py-2 border rounded-md focus:ring-blue-500 focus:border-blue-500"
              :placeholder="accountNumberPlaceholder"
            >
            <p v-if="form.type === 'mobile_money'" class="mt-1 text-sm text-gray-500">
              Format: 07XXXXXXXX or 2507XXXXXXXX
            </p>
          </div>

          <!-- Additional Details based on provider -->
          <div v-if="showAdditionalDetails" class="space-y-4">
            <template v-if="form.type === 'bank'">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                  Branch Name
                </label>
                <input
                  v-model="form.provider_details.branch"
                  type="text"
                  class="w-full px-3 py-2 border rounded-md focus:ring-blue-500 focus:border-blue-500"
                  placeholder="Enter branch name"
                >
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                  Swift Code
                </label>
                <input
                  v-model="form.provider_details.swift_code"
                  type="text"
                  class="w-full px-3 py-2 border rounded-md focus:ring-blue-500 focus:border-blue-500"
                  placeholder="Enter SWIFT code"
                >
              </div>
            </template>
          </div>

          <!-- Set as Default -->
          <div class="flex items-center">
            <input
              v-model="form.is_default"
              type="checkbox"
              id="is_default"
              class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
            >
            <label for="is_default" class="ml-2 block text-sm text-gray-700">
              Set as default payment method
            </label>
          </div>

          <!-- Submit Button -->
          <div>
            <button
              type="submit"
              :disabled="submitting"
              class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 disabled:opacity-50"
            >
              {{ submitting ? 'Saving...' : 'Save Payment Method' }}
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'
import { DevicePhoneMobileIcon, CreditCardIcon, BuildingLibraryIcon } from '@heroicons/vue/24/outline'
const paymentMethods = ref([])
    const submitting = ref(false)
    const errorMessage = ref('')

    const form = ref({
      account_name: '',
      type: '',
      provider: '',
      account_number: '',
      is_default: false,
      provider_details: {}
    })

    const paymentTypes = [
      {
        value: 'mobile_money',
        label: 'Mobile Money',
        icon: DevicePhoneMobileIcon,
      },
      {
        value: 'card',
        label: 'Card',
        icon: CreditCardIcon,
      },
      {
        value: 'bank',
        label: 'Bank Account',
        icon: BuildingLibraryIcon,
      }
    ]

    const providers = {
      mobile_money: [
        { value: 'mtn', label: 'MTN Mobile Money' },
        { value: 'airtel', label: 'Airtel Money' }
      ],
      card: [
        { value: 'visa', label: 'Visa' },
        { value: 'mastercard', label: 'Mastercard' }
      ],
      bank: [
        { value: 'equity', label: 'Equity Bank' },
        { value: 'kcb', label: 'KCB Bank' },
        { value: 'bk', label: 'Bank of Kigali' },
        { value: 'cogebank', label: 'Cogebank' }
      ]
    }

    const availableProviders = computed(() => {
      return form.value.type ? providers[form.value.type] : []
    })

    const accountNumberLabel = computed(() => {
      switch (form.value.type) {
        case 'mobile_money': return 'Mobile Number'
        case 'card': return 'Last 4 Digits'
        case 'bank': return 'Account Number'
        default: return 'Account Number'
      }
    })

    const accountNumberPlaceholder = computed(() => {
      switch (form.value.type) {
        case 'mobile_money': return '07XXXXXXXX'
        case 'card': return '1234'
        case 'bank': return 'Enter account number'
        default: return 'Enter account number'
      }
    })

    const showAdditionalDetails = computed(() => {
      return form.value.type === 'bank' && form.value.provider
    })

    const selectPaymentType = (type) => {
      form.value.type = type
      form.value.provider = ''
      form.value.account_number = ''
      form.value.provider_details = {}
    }

    const loadPaymentMethods = async () => {
      try {
        const response = await fetch('/account/payment-methods')
        const data = await response.json()

        // data is grouped by type: { mobile_money: [], bank: [], card: [] }
        const combined = []

        (data.mobile_money || []).forEach(m => {
          combined.push({
            id: m.id,
            type: 'mobile_money',
            account_name: m.name,
            provider: m.provider,
            account_number: m.phone,
            last4: m.last4,
            is_default: m.is_default,
            raw: m,
          })
        })

        ;(data.bank || []).forEach(b => {
          combined.push({
            id: b.id,
            type: 'bank',
            account_name: b.account_name,
            provider: b.bank_name,
            account_number: b.account_number,
            last4: b.last4,
            is_default: b.is_default,
            raw: b,
          })
        })

        ;(data.card || []).forEach(c => {
          combined.push({
            id: c.id,
            type: 'card',
            account_name: c.masked || (c.brand ? c.brand + ' card' : ''),
            provider: c.brand,
            account_number: null,
            last4: c.last4,
            is_default: c.is_default,
            raw: c,
          })
        })

        paymentMethods.value = combined
      } catch (error) {
        console.error('Error loading payment methods:', error)
        errorMessage.value = 'Failed to load payment methods'
      }
    }

    const savePaymentMethod = async () => {
      submitting.value = true
      errorMessage.value = ''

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

        await loadPaymentMethods()
        form.value = {
          account_name: '',
          type: '',
          provider: '',
          account_number: '',
          is_default: false,
          provider_details: {}
        }
      } catch (error) {
        errorMessage.value = error.message
      } finally {
        submitting.value = false
      }
    }

    const setDefaultMethod = async (id) => {
      try {
        const response = await fetch(`/account/payment-methods/${id}/default`, {
          method: 'POST',
          headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
          }
        })

        if (!response.ok) throw new Error('Failed to set default payment method')
        await loadPaymentMethods()
      } catch (error) {
        errorMessage.value = error.message
      }
    }

    const deleteMethod = async (id) => {
      const confirmed = await (window.AppConfirm
        ? window.AppConfirm('Are you sure you want to delete this payment method?')
        : Promise.resolve(false))
      if (!confirmed) return

      try {
        const response = await fetch(`/account/payment-methods/${id}`, {
          method: 'DELETE',
          headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
          }
        })

        if (!response.ok) throw new Error('Failed to delete payment method')
        await loadPaymentMethods()
      } catch (error) {
        errorMessage.value = error.message
      }
    }

    // Load payment methods when component mounts
    loadPaymentMethods()
</script>
