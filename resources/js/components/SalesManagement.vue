<template>
  <AdminLayout 
    pageTitle="Sales Management" 
    pageDescription="Manage sales team members who can add vendors and products"
    activePage="Sales Management"
    @page-changed="handlePageChange"
  >
    <!-- Header Actions Slot -->
    <template #headerActions>
      <button 
        @click="showCreateModal = true"
        class="group bg-gradient-to-r from-admin-green to-admin-forest hover:shadow-lg hover:scale-105 text-white px-4 py-2.5 rounded-lg font-semibold transition-all duration-200 flex items-center gap-2"
      >
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
        </svg>
        <span>Add Sales User</span>
      </button>
    </template>

    <!-- Main Content -->
  <div class="sales-management">


    <!-- Sales Users Table -->
    <div class="bg-white shadow overflow-hidden sm:rounded-md">
      <div class="px-4 py-4 sm:p-4">
        <div class="mb-4">
          <h3 class="text-lg leading-6 font-medium text-gray-900">Sales Team</h3>
          <p class="mt-1 text-sm text-gray-500">Manage sales users who can add vendors and products</p>
        </div>

        <!-- Loading State -->
        <div v-if="loading" class="text-center py-4">
          <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600 mx-auto"></div>
          <p class="mt-2 text-gray-500">Loading sales users...</p>
        </div>

        <!-- Sales Users Table -->
        <div v-else class="overflow-x-auto">
          <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
              <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Last Login</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Created</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
              </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
              <tr v-for="user in salesUsers" :key="user.id" class="hover:bg-gray-50">
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="text-sm font-medium text-gray-900">{{ user.name }}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="text-sm text-gray-500">{{ user.email }}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <span 
                    :class="user.is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'"
                    class="inline-flex px-2 py-1 text-xs font-semibold rounded-full"
                  >
                    {{ user.is_active ? 'Active' : 'Inactive' }}
                  </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                  {{ user.last_login_at ? formatDate(user.last_login_at) : 'Never' }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                  {{ formatDate(user.created_at) }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                  <button 
                    @click="editUser(user)"
                    class="text-blue-600 hover:text-blue-900"
                  >
                    Edit
                  </button>
                  <button 
                    @click="toggleUserStatus(user)"
                    :class="user.is_active ? 'text-red-600 hover:text-red-900' : 'text-green-600 hover:text-green-900'"
                  >
                    {{ user.is_active ? 'Deactivate' : 'Activate' }}
                  </button>
                  <button 
                    @click="deleteUser(user)"
                    class="text-red-600 hover:text-red-900"
                  >
                    Delete
                  </button>
                </td>
              </tr>
              <tr v-if="salesUsers.length === 0">
                <td colspan="6" class="px-6 py-4 text-center text-gray-500">
                  No sales users found. Create your first sales user to get started.
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- Create/Edit Modal -->
    <div v-if="showCreateModal || showEditModal" class="fixed inset-0 z-50 overflow-y-auto">
      <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 transition-opacity" aria-hidden="true">
          <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
        </div>

        <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
          <form @submit.prevent="submitForm">
            <div class="bg-white px-4 pt-4 pb-4 sm:p-4 sm:pb-4">
              <div class="sm:flex sm:items-start">
                <div class="w-full">
                  <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">
                    {{ showEditModal ? 'Edit Sales User' : 'Create Sales User' }}
                  </h3>
                  
                  <div class="space-y-4">
                    <div>
                      <label class="block text-sm font-medium text-gray-700">Name</label>
                      <input 
                        v-model="form.name"
                        type="text" 
                        required
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
                      >
                      <span v-if="errors.name" class="text-red-500 text-sm">{{ errors.name[0] }}</span>
                    </div>

                    <div>
                      <label class="block text-sm font-medium text-gray-700">Email</label>
                      <input 
                        v-model="form.email"
                        type="email" 
                        required
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
                      >
                      <span v-if="errors.email" class="text-red-500 text-sm">{{ errors.email[0] }}</span>
                    </div>

                    <div>
                      <label class="block text-sm font-medium text-gray-700">Password</label>
                      <input 
                        v-model="form.password"
                        type="password" 
                        :required="!showEditModal"
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
                      >
                      <span v-if="errors.password" class="text-red-500 text-sm">{{ errors.password[0] }}</span>
                      <p v-if="showEditModal" class="text-sm text-gray-500 mt-1">Leave blank to keep current password</p>
                    </div>

                    <div>
                      <label class="block text-sm font-medium text-gray-700">Confirm Password</label>
                      <input 
                        v-model="form.password_confirmation"
                        type="password" 
                        :required="form.password && form.password.length > 0"
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
                      >
                    </div>

                    <div v-if="showEditModal" class="flex items-center">
                      <input 
                        v-model="form.is_active"
                        type="checkbox" 
                        class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
                      >
                      <label class="ml-2 block text-sm text-gray-900">Active</label>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
              <button 
                type="submit"
                :disabled="submitting"
                class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:ml-3 sm:w-auto sm:text-sm disabled:opacity-50"
              >
                <span v-if="submitting">Saving...</span>
                <span v-else>{{ showEditModal ? 'Update' : 'Create' }}</span>
              </button>
              <button 
                type="button"
                @click="closeModal"
                class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm"
              >
                Cancel
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
  </AdminLayout>
</template>

<script>
import AdminLayout from './AdminLayout.vue';

export default {
  name: 'SalesManagement',
  components: {
    AdminLayout
  },
  data() {
    return {
      salesUsers: [],
      loading: true,
      showCreateModal: false,
      showEditModal: false,
      submitting: false,
      currentUser: null,
      form: {
        name: '',
        email: '',
        password: '',
        password_confirmation: '',
        is_active: true
      },
      errors: {}
    }
  },
  mounted() {
    this.loadSalesUsers();
  },
  methods: {
    async loadSalesUsers() {
      try {
        this.loading = true;
        const response = await axios.get('/api/admin/users');
        const allUsers = (response.data && response.data.users) || [];
        this.salesUsers = allUsers.filter(u => String(u.role || '').toLowerCase() === 'sales');
      } catch (error) {
        console.error('Error loading sales users:', error);
        alert('Failed to load sales users');
      } finally {
        this.loading = false;
      }
    },

    editUser(user) {
      this.currentUser = user;
      this.form = {
        name: user.name,
        email: user.email,
        password: '',
        password_confirmation: '',
        is_active: user.is_active
      };
      this.showEditModal = true;
      this.errors = {};
    },

    async submitForm() {
      try {
        this.submitting = true;
        this.errors = {};

        let response;
        const payload = { ...this.form, role: 'sales' };
        if (this.showEditModal) {
          response = await axios.put(`/api/admin/users/${this.currentUser.id}`, payload);
        } else {
          response = await axios.post('/api/admin/users', payload);
        }

        alert(response.data.message);
        this.closeModal();
        this.loadSalesUsers();
      } catch (error) {
        if (error.response?.status === 422) {
          this.errors = error.response.data.errors;
        } else {
          alert(error.response?.data?.error || 'An error occurred');
        }
      } finally {
        this.submitting = false;
      }
    },

    async toggleUserStatus(user) {
      const confirmed = await (window.AppConfirm
        ? window.AppConfirm(`Are you sure you want to ${user.is_active ? 'deactivate' : 'activate'} ${user.name}?`)
        : Promise.resolve(false));
      if (!confirmed) return;

      try {
        const response = await axios.put(`/api/admin/users/${user.id}/toggle-status`);
        alert(response.data.message);
        this.loadSalesUsers();
      } catch (error) {
        alert(error.response?.data?.error || 'Failed to update user status');
      }
    },

    async deleteUser(user) {
      const confirmed = await (window.AppConfirm
        ? window.AppConfirm(`Are you sure you want to delete ${user.name}? This action cannot be undone.`)
        : Promise.resolve(false));
      if (!confirmed) return;

      try {
        const response = await axios.delete(`/api/admin/users/${user.id}`);
        alert(response.data.message);
        this.loadSalesUsers();
      } catch (error) {
        alert(error.response?.data?.error || 'Failed to delete user');
      }
    },

    closeModal() {
      this.showCreateModal = false;
      this.showEditModal = false;
      this.currentUser = null;
      this.form = {
        name: '',
        email: '',
        password: '',
        password_confirmation: '',
        is_active: true
      };
      this.errors = {};
    },

    formatDate(date) {
      return new Date(date).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
      });
    },

    handlePageChange(pageName) {
      console.log('Page changed to:', pageName);
    }
  }
}
</script>

<style scoped>
/* Component-specific styles */
</style>
