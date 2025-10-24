<template>
  <div class="min-h-screen bg-gradient-to-br from-blue-600 via-purple-600 to-pink-600 flex items-center justify-center p-4">
    <div class="max-w-md w-full">
      <!-- Logo -->
      <div class="text-center mb-8">
        <h1 class="text-5xl font-bold text-white mb-2">Toonga</h1>
        <p class="text-white/80 text-lg">Create your account ✨</p>
      </div>

      <!-- Register Card -->
      <div class="bg-white rounded-3xl shadow-2xl p-8">
        <div v-if="step === 'initial'">
          <h2 class="text-2xl font-bold text-gray-900 mb-6 text-center">Sign Up</h2>

          <!-- Google Sign Up -->
          <button 
            @click="signUpWithGoogle"
            class="w-full bg-white border-2 border-gray-300 text-gray-700 font-semibold py-3 px-4 rounded-xl hover:bg-gray-50 transition-colors flex items-center justify-center gap-3 mb-4"
          >
            <svg class="w-5 h-5" viewBox="0 0 24 24">
              <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
              <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
              <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
              <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
            </svg>
            Sign up with Google
          </button>

          <div class="relative my-6">
            <div class="absolute inset-0 flex items-center">
              <div class="w-full border-t border-gray-300"></div>
            </div>
            <div class="relative flex justify-center text-sm">
              <span class="px-4 bg-white text-gray-500">Or sign up with email</span>
            </div>
          </div>

          <!-- Name Input -->
          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-2">Full Name</label>
            <input 
              v-model="name" 
              type="text" 
              placeholder="John Doe"
              class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all"
            />
          </div>

          <!-- Email Input -->
          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
            <input 
              v-model="email" 
              type="email" 
              placeholder="you@example.com"
              @keyup.enter="sendCode"
              class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all"
            />
          </div>

          <button 
            @click="sendCode"
            :disabled="loading || !email || !name"
            class="w-full bg-gradient-to-r from-blue-600 to-purple-600 text-white font-semibold py-3 px-4 rounded-xl hover:from-blue-700 hover:to-purple-700 disabled:opacity-50 disabled:cursor-not-allowed transition-all shadow-lg"
          >
            <span v-if="!loading">Continue</span>
            <div v-else class="flex items-center justify-center gap-2">
              <div class="animate-spin rounded-full h-5 w-5 border-2 border-white border-t-transparent"></div>
              Sending...
            </div>
          </button>

          <p class="text-center text-sm text-gray-600 mt-6">
            Already have an account? 
            <router-link to="/login" class="text-purple-600 font-semibold hover:underline">Sign in</router-link>
          </p>
        </div>

        <!-- Verification Code Step -->
        <div v-if="step === 'verification'">
          <button @click="step = 'initial'" class="mb-4 text-gray-600 hover:text-gray-900 flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            Back
          </button>

          <h2 class="text-2xl font-bold text-gray-900 mb-2">Verify Your Email</h2>
          <p class="text-gray-600 mb-6">We sent a 6-digit code to <strong>{{ email }}</strong></p>

          <!-- Dev Code Display (remove in production) -->
          <div v-if="devCode" class="bg-yellow-50 border border-yellow-200 rounded-lg p-3 mb-4">
            <p class="text-xs text-yellow-800 mb-1">Development Mode:</p>
            <p class="text-lg font-mono font-bold text-yellow-900">{{ devCode }}</p>
          </div>

          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-2">6-Digit Code</label>
            <input 
              v-model="code" 
              type="text" 
              maxlength="6"
              placeholder="000000"
              @keyup.enter="verifyCode"
              class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all text-center text-2xl font-mono tracking-widest"
            />
          </div>

          <button 
            @click="verifyCode"
            :disabled="loading || code.length !== 6"
            class="w-full bg-gradient-to-r from-blue-600 to-purple-600 text-white font-semibold py-3 px-4 rounded-xl hover:from-blue-700 hover:to-purple-700 disabled:opacity-50 disabled:cursor-not-allowed transition-all shadow-lg"
          >
            <span v-if="!loading">Create Account</span>
            <div v-else class="flex items-center justify-center gap-2">
              <div class="animate-spin rounded-full h-5 w-5 border-2 border-white border-t-transparent"></div>
              Creating...
            </div>
          </button>

          <button 
            @click="sendCode"
            :disabled="loading"
            class="w-full mt-3 text-purple-600 font-medium py-2 hover:underline"
          >
            Resend Code
          </button>
        </div>

        <!-- Error Message -->
        <div v-if="error" class="mt-4 bg-red-50 border border-red-200 text-red-800 rounded-xl p-3 text-sm">
          {{ error }}
        </div>
      </div>

      <p class="text-center text-white/60 text-sm mt-6">
        By signing up, you agree to Toonga's Terms of Service and Privacy Policy
      </p>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import { useRouter } from 'vue-router';
import axios from 'axios';

const router = useRouter();
const step = ref('initial');
const name = ref('');
const email = ref('');
const code = ref('');
const devCode = ref('');
const loading = ref(false);
const error = ref('');

const sendCode = async () => {
  if (!email.value || !name.value) return;
  
  loading.value = true;
  error.value = '';
  
  try {
    const response = await axios.post('/api/auth/send-code', {
      email: email.value
    });
    
    devCode.value = response.data.dev_code || '';
    step.value = 'verification';
  } catch (err) {
    error.value = err.response?.data?.message || 'Failed to send verification code';
  } finally {
    loading.value = false;
  }
};

const verifyCode = async () => {
  if (code.value.length !== 6) return;
  
  loading.value = true;
  error.value = '';
  
  try {
    const response = await axios.post('/api/auth/verify-code', {
      email: email.value,
      code: code.value,
      name: name.value
    });
    
    // Store token
    localStorage.setItem('auth_token', response.data.token);
    localStorage.setItem('user', JSON.stringify(response.data.user));
    
    // Set default axios header
    axios.defaults.headers.common['Authorization'] = `Bearer ${response.data.token}`;
    
    // Redirect to home
    window.location.href = '/';
  } catch (err) {
    error.value = err.response?.data?.message || 'Failed to create account';
  } finally {
    loading.value = false;
  }
};

const signUpWithGoogle = () => {
  window.location.href = '/api/auth/google';
};
</script>
