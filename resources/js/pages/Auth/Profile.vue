<template>
  <div class="min-h-screen bg-gradient-to-br from-indigo-100 via-purple-50 to-pink-100">
    <!-- Header -->
    <div class="bg-white shadow-sm border-b">
      <div class="max-w-4xl mx-auto px-4 py-4 flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">My Profile</h1>
        <button 
          @click="logout"
          class="text-red-600 hover:text-red-700 font-medium px-4 py-2 rounded-lg hover:bg-red-50 transition-colors"
        >
          Logout
        </button>
      </div>
    </div>

    <!-- Content -->
    <div class="max-w-4xl mx-auto px-4 py-8">
      <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
        <!-- Avatar Section -->
        <div class="bg-gradient-to-r from-purple-600 to-pink-600 px-8 py-12 text-center">
          <div class="relative inline-block">
            <div 
              v-if="previewAvatar || user.avatar"
              class="w-32 h-32 rounded-full overflow-hidden border-4 border-white shadow-xl"
            >
              <img :src="previewAvatar || user.avatar" alt="Avatar" class="w-full h-full object-cover" />
            </div>
            <div 
              v-else
              class="w-32 h-32 rounded-full bg-white flex items-center justify-center border-4 border-white shadow-xl"
            >
              <span class="text-4xl font-bold text-purple-600">{{ initials }}</span>
            </div>
            
            <!-- Change Avatar Button -->
            <label 
              class="absolute bottom-0 right-0 bg-white text-purple-600 p-2 rounded-full shadow-lg cursor-pointer hover:bg-gray-50 transition-colors"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
              </svg>
              <input type="file" accept="image/*" @change="handleAvatarChange" class="hidden" />
            </label>
          </div>
          
          <h2 class="text-2xl font-bold text-white mt-4">{{ user.name }}</h2>
          <p class="text-white/80 text-sm">{{ user.email }}</p>
        </div>

        <!-- Form Section -->
        <div class="p-8">
          <h3 class="text-xl font-bold text-gray-900 mb-6">Profile Information</h3>

          <!-- Name -->
          <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">Full Name</label>
            <input 
              v-model="form.name" 
              type="text" 
              class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all"
            />
          </div>

          <!-- Phone -->
          <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">Phone Number</label>
            <input 
              v-model="form.phone" 
              type="tel" 
              placeholder="+1 (234) 567-8900"
              class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all"
            />
          </div>

          <!-- Bio -->
          <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">Bio</label>
            <textarea 
              v-model="form.bio" 
              rows="4"
              placeholder="Tell us about yourself..."
              class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all resize-none"
            ></textarea>
            <p class="text-sm text-gray-500 mt-1">{{ form.bio?.length || 0 }}/200 characters</p>
          </div>

          <!-- Success/Error Messages -->
          <div v-if="successMessage" class="mb-4 bg-green-50 border border-green-200 text-green-800 rounded-xl p-3 text-sm">
            {{ successMessage }}
          </div>
          <div v-if="errorMessage" class="mb-4 bg-red-50 border border-red-200 text-red-800 rounded-xl p-3 text-sm">
            {{ errorMessage }}
          </div>

          <!-- Save Button -->
          <button 
            @click="saveProfile"
            :disabled="saving"
            class="w-full bg-gradient-to-r from-purple-600 to-pink-600 text-white font-semibold py-3 px-4 rounded-xl hover:from-purple-700 hover:to-pink-700 disabled:opacity-50 disabled:cursor-not-allowed transition-all shadow-lg"
          >
            <span v-if="!saving">Save Changes</span>
            <div v-else class="flex items-center justify-center gap-2">
              <div class="animate-spin rounded-full h-5 w-5 border-2 border-white border-t-transparent"></div>
              Saving...
            </div>
          </button>

          <!-- Account Info -->
          <div class="mt-8 pt-8 border-t border-gray-200">
            <h4 class="font-semibold text-gray-900 mb-3">Account Information</h4>
            <div class="space-y-2 text-sm text-gray-600">
              <p><strong>Email:</strong> {{ user.email }}</p>
              <p v-if="user.provider === 'google'">
                <strong>Sign-in Method:</strong> 
                <span class="inline-flex items-center gap-1 text-blue-600">
                  <svg class="w-4 h-4" viewBox="0 0 24 24">
                    <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                    <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                    <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                    <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                  </svg>
                  Google Account
                </span>
              </p>
              <p v-else>
                <strong>Sign-in Method:</strong> Email Verification
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import axios from 'axios';

const router = useRouter();
const user = ref({});
const form = ref({
  name: '',
  phone: '',
  bio: '',
  avatar: null
});
const previewAvatar = ref('');
const saving = ref(false);
const successMessage = ref('');
const errorMessage = ref('');

const initials = computed(() => {
  if (!user.value.name) return '?';
  return user.value.name
    .split(' ')
    .map(n => n[0])
    .join('')
    .toUpperCase()
    .slice(0, 2);
});

const loadProfile = async () => {
  try {
    const response = await axios.get('/api/auth/me');
    user.value = response.data;
    form.value = {
      name: user.value.name || '',
      phone: user.value.phone || '',
      bio: user.value.bio || '',
      avatar: null
    };
  } catch (err) {
    if (err.response?.status === 401) {
      localStorage.removeItem('auth_token');
      localStorage.removeItem('user');
      router.push('/login');
    }
  }
};

const handleAvatarChange = (e) => {
  const file = e.target.files[0];
  if (file) {
    form.value.avatar = file;
    const reader = new FileReader();
    reader.onload = (e) => {
      previewAvatar.value = e.target.result;
    };
    reader.readAsDataURL(file);
  }
};

const saveProfile = async () => {
  saving.value = true;
  successMessage.value = '';
  errorMessage.value = '';

  try {
    const formData = new FormData();
    formData.append('name', form.value.name);
    formData.append('phone', form.value.phone || '');
    formData.append('bio', form.value.bio || '');
    if (form.value.avatar) {
      formData.append('avatar', form.value.avatar);
    }

    const response = await axios.post('/api/auth/update-profile', formData, {
      headers: {
        'Content-Type': 'multipart/form-data'
      }
    });

    user.value = response.data.user;
    localStorage.setItem('user', JSON.stringify(user.value));
    successMessage.value = 'Profile updated successfully!';
    
    // Clear preview if avatar was uploaded
    if (form.value.avatar) {
      previewAvatar.value = '';
      form.value.avatar = null;
    }
  } catch (err) {
    errorMessage.value = err.response?.data?.message || 'Failed to update profile';
  } finally {
    saving.value = false;
  }
};

const logout = async () => {
  try {
    await axios.post('/api/auth/logout');
  } catch (err) {
    // Ignore errors
  } finally {
    localStorage.removeItem('auth_token');
    localStorage.removeItem('user');
    delete axios.defaults.headers.common['Authorization'];
    window.location.href = '/login';
  }
};

onMounted(() => {
  // Set auth token from localStorage
  const token = localStorage.getItem('auth_token');
  if (!token) {
    router.push('/login');
    return;
  }
  
  axios.defaults.headers.common['Authorization'] = `Bearer ${token}`;
  loadProfile();
});
</script>
