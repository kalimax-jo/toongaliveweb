<template>
  <div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-4xl mx-auto px-4">
      <div class="bg-white rounded-lg shadow p-6">
        <h1 class="text-2xl font-bold mb-4">My Account</h1>
        <p class="text-sm text-gray-600 mb-6">Manage your profile and account settings.</p>

        <div class="mt-4">
          <router-link to="/account/payment-methods" class="inline-block bg-purple-600 text-white px-4 py-2 rounded-md hover:bg-purple-700">
            Manage Payment Methods
          </router-link>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'Account'
}
</script>