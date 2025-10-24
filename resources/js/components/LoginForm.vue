<template>
  <div class="min-h-screen bg-gray-50 flex flex-col justify-center py-12 sm:px-6 lg:px-8">
    <!-- Header -->
    <div class="sm:mx-auto sm:w-full sm:max-w-md">
      <div class="text-center">
        <h1 class="text-4xl font-bold text-gray-900 mb-2">Toonga</h1>
        <h2 class="text-xl font-semibold text-gray-600">Admin Portal</h2>
        <p class="mt-2 text-sm text-gray-500">
          Sign in to access the admin dashboard
        </p>
      </div>
    </div>

    <!-- Login Form -->
    <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
      <div class="bg-white py-8 px-4 shadow-xl sm:rounded-lg sm:px-10">
        <form @submit.prevent="handleLogin" class="space-y-6">
          <!-- Email -->
          <div>
            <label for="email" class="block text-sm font-medium text-gray-700">
              Email address
            </label>
            <div class="mt-1 relative">
              <input
                id="email"
                name="email"
                type="email"
                v-model="form.email"
                autocomplete="email"
                required
                :class="[
                  'appearance-none block w-full px-3 py-2 border rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm',
                  errors.email ? 'border-red-300 text-red-900 placeholder-red-300' : 'border-gray-300'
                ]"
                placeholder="Enter your email"
              />
              <div v-if="errors.email" class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                <ExclamationCircleIcon class="h-5 w-5 text-red-500" />
              </div>
            </div>
            <p v-if="errors.email" class="mt-2 text-sm text-red-600">{{ errors.email[0] }}</p>
          </div>

          <!-- Password -->
          <div>
            <label for="password" class="block text-sm font-medium text-gray-700">
              Password
            </label>
            <div class="mt-1 relative">
              <input
                id="password"
                name="password"
                :type="showPassword ? 'text' : 'password'"
                v-model="form.password"
                autocomplete="current-password"
                required
                :class="[
                  'appearance-none block w-full px-3 py-2 border rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm pr-10',
                  errors.password ? 'border-red-300 text-red-900 placeholder-red-300' : 'border-gray-300'
                ]"
                placeholder="Enter your password"
              />
              <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
                <button
                  type="button"
                  @click="showPassword = !showPassword"
                  class="text-gray-400 hover:text-gray-500 focus:outline-none focus:text-gray-500"
                >
                  <EyeIcon v-if="!showPassword" class="h-5 w-5" />
                  <EyeSlashIcon v-else class="h-5 w-5" />
                </button>
              </div>
            </div>
            <p v-if="errors.password" class="mt-2 text-sm text-red-600">{{ errors.password[0] }}</p>
          </div>

          <!-- Remember Me -->
          <div class="flex items-center justify-between">
            <div class="flex items-center">
              <input
                id="remember"
                name="remember"
                type="checkbox"
                v-model="form.remember"
                class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
              />
              <label for="remember" class="ml-2 block text-sm text-gray-900">
                Remember me
              </label>
            </div>

            <div class="text-sm">
              <a href="#" class="font-medium text-blue-600 hover:text-blue-500">
                Forgot your password?
              </a>
            </div>
          </div>

          <!-- Submit Button -->
          <div>
            <button
              type="submit"
              :disabled="isLoading"
              class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 disabled:opacity-50 disabled:cursor-not-allowed"
            >
              <svg v-if="isLoading" class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
              </svg>
              {{ isLoading ? 'Signing in...' : 'Sign in' }}
            </button>
          </div>
        </form>

        <!-- Demo Credentials -->
        <div class="mt-6">
          <div class="relative">
            <div class="absolute inset-0 flex items-center">
              <div class="w-full border-t border-gray-300" />
            </div>
            <div class="relative flex justify-center text-sm">
              <span class="px-2 bg-white text-gray-500">Demo Credentials</span>
            </div>
          </div>

          <div class="mt-4 p-4 bg-gray-50 rounded-md">
            <p class="text-sm text-gray-600 mb-2">For testing purposes:</p>
            <div class="text-xs text-gray-500 space-y-1">
              <p><strong>Email:</strong> test@example.com</p>
              <p><strong>Password:</strong> password</p>
            </div>
            <button
              @click="fillDemoCredentials"
              class="mt-2 text-xs text-blue-600 hover:text-blue-500 font-medium"
            >
              Fill demo credentials
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Footer -->
    <div class="mt-8 text-center">
      <p class="text-xs text-gray-500">
        © 2025 Toonga. All rights reserved.
      </p>
    </div>
  </div>
</template>

<script>
import { ref, reactive } from 'vue'
import { ExclamationCircleIcon, EyeIcon, EyeSlashIcon } from '@heroicons/vue/24/outline'

export default {
  name: 'LoginForm',
  components: {
    ExclamationCircleIcon,
    EyeIcon,
    EyeSlashIcon
  },
  setup() {
    const isLoading = ref(false)
    const showPassword = ref(false)
    const errors = ref({})

    const form = reactive({
      email: '',
      password: '',
      remember: false
    })

    const handleLogin = async () => {
      try {
        isLoading.value = true
        errors.value = {}

        // Get CSRF token
        const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')

        const response = await fetch('/login', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': token,
            'X-Requested-With': 'XMLHttpRequest'
          },
          body: JSON.stringify(form)
        })

        let data
        try {
          data = await response.json()
        } catch (jsonError) {
          console.error('Failed to parse JSON response:', jsonError)
          if (response.status === 419) {
            errors.value = { email: ['Session expired. Please refresh the page and try again.'] }
          } else {
            errors.value = { email: ['Server error. Please try again.'] }
          }
          return
        }

        if (response.ok) {
          // Redirect to admin dashboard
          window.location.href = '/admin'
        } else {
          // Handle validation errors
          if (data.errors) {
            errors.value = data.errors
          } else if (data.message) {
            errors.value = { email: [data.message] }
          } else {
            errors.value = { email: ['Login failed. Please try again.'] }
          }
        }
      } catch (error) {
        console.error('Login error:', error)
        errors.value = { email: ['An error occurred. Please try again.'] }
      } finally {
        isLoading.value = false
      }
    }

    const fillDemoCredentials = () => {
      form.email = 'test@example.com'
      form.password = 'password'
    }

    return {
      form,
      isLoading,
      showPassword,
      errors,
      handleLogin,
      fillDemoCredentials
    }
  }
}
</script>