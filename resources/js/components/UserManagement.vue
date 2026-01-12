<template>
  <AdminLayout 
    pageTitle="User Management" 
    pageDescription="Manage system users and roles"
    activePage="User Management"
  >
    <template #headerActions>
      <button
        @click="showCreateModal = true"
        class="group bg-admin-forest hover:bg-admin-green text-white px-4 py-2.5 rounded-lg font-semibold transition-colors duration-200 flex items-center gap-2"
      >
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
        </svg>
        <span>Add User</span>
      </button>
    </template>

    <section class="space-y-6">
      <div class="bg-white border border-gray-200 shadow-sm rounded-2xl p-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
          <div>
            <h3 class="text-lg sm:text-xl font-semibold text-gray-900">Users</h3>
            <p class="mt-1 text-sm text-gray-500">Create, edit, and manage system access by role.</p>
          </div>
          <div class="flex flex-col sm:flex-row gap-3 sm:items-center">
            <div class="relative">
              <input
                v-model="searchQuery"
                type="text"
                placeholder="Search by name, email, or role..."
                class="w-full sm:w-72 rounded-xl border border-gray-200 bg-gray-50 px-4 py-2 text-sm text-gray-700 focus:border-admin-forest focus:ring-2 focus:ring-admin-forest/30"
              />
              <svg class="absolute right-3 top-2.5 h-4 w-4 text-gray-400" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M10 18a8 8 0 100-16 8 8 0 000 16z"/>
              </svg>
            </div>
            <div class="flex items-center gap-2 text-xs text-gray-500">
              <span class="inline-flex items-center rounded-full bg-emerald-50 text-emerald-700 px-2 py-1 font-semibold">
                {{ activeCount }} Active
              </span>
              <span class="inline-flex items-center rounded-full bg-rose-50 text-rose-700 px-2 py-1 font-semibold">
                {{ inactiveCount }} Inactive
              </span>
            </div>
          </div>
        </div>

        <div v-if="loading" class="text-center py-10 text-sm text-gray-500">Loading users...</div>

        <div v-else class="overflow-x-auto border border-gray-100 rounded-xl">
          <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50/80">
              <tr>
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Name</th>
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Email</th>
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Role</th>
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Actions</th>
              </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-100">
              <tr v-for="user in filteredUsers" :key="user.id" class="hover:bg-gray-50">
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="text-sm font-semibold text-gray-900">{{ user.name }}</div>
                  <div class="text-xs text-gray-500">ID: {{ user.id }}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="text-sm text-gray-600">{{ user.email }}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <span :class="roleBadgeClass(user.role)" class="inline-flex items-center px-2.5 py-1 text-xs font-semibold rounded-full capitalize">
                    {{ user.role }}
                  </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <span :class="statusBadgeClass(user.is_active)" class="inline-flex items-center px-2.5 py-1 text-xs font-semibold rounded-full">
                    {{ user.is_active ? 'Active' : 'Inactive' }}
                  </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-right">
                  <button @click="editUser(user)" class="text-admin-forest hover:text-admin-green mr-3">Edit</button>
                  <button @click="toggleStatus(user)" :class="user.is_active ? 'text-slate-500 hover:text-slate-700' : 'text-admin-forest hover:text-admin-green'" class="mr-3">
                    {{ user.is_active ? 'Deactivate' : 'Activate' }}
                  </button>
                  <button @click="deleteUser(user)" class="text-rose-600 hover:text-rose-800">Delete</button>
                </td>
              </tr>
              <tr v-if="filteredUsers.length === 0">
                <td colspan="5" class="px-6 py-6 text-center text-sm text-gray-500">
                  No users found. Try adjusting your search or create a new user.
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </section>

    <!-- Modal -->
    <div v-if="showCreateModal || showEditModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4">
      <div class="bg-white p-6 rounded-2xl shadow-xl w-full max-w-lg border border-gray-100">
        <h3 class="text-lg font-semibold mb-2 text-gray-900">{{ showEditModal ? 'Edit User' : 'Create User' }}</h3>
        <p class="text-sm text-gray-500 mb-4">Set credentials and assign the right role for access control.</p>
        <form @submit.prevent="submitForm">
          <div class="space-y-4">
            <div>
              <label class="block text-sm font-medium text-gray-700">Name</label>
              <input v-model="form.name" required class="mt-1 w-full rounded-lg border border-gray-200 px-3 py-2 text-sm focus:border-admin-forest focus:ring-2 focus:ring-admin-forest/30" />
              <p v-if="errors.name" class="text-xs text-rose-600 mt-1">{{ errors.name[0] }}</p>
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700">Email</label>
              <input v-model="form.email" type="email" required class="mt-1 w-full rounded-lg border border-gray-200 px-3 py-2 text-sm focus:border-admin-forest focus:ring-2 focus:ring-admin-forest/30" />
              <p v-if="errors.email" class="text-xs text-rose-600 mt-1">{{ errors.email[0] }}</p>
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700">Role</label>
              <select v-model="form.role" required class="mt-1 w-full rounded-lg border border-gray-200 px-3 py-2 text-sm focus:border-admin-forest focus:ring-2 focus:ring-admin-forest/30">
                <option v-for="role in roles" :value="role" :key="role">{{ role }}</option>
              </select>
              <p v-if="errors.role" class="text-xs text-rose-600 mt-1">{{ errors.role[0] }}</p>
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700">Password</label>
              <input v-model="form.password" type="password" :required="!showEditModal" class="mt-1 w-full rounded-lg border border-gray-200 px-3 py-2 text-sm focus:border-admin-forest focus:ring-2 focus:ring-admin-forest/30" />
              <p v-if="errors.password" class="text-xs text-rose-600 mt-1">{{ errors.password[0] }}</p>
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700">Confirm Password</label>
              <input v-model="form.password_confirmation" type="password" :required="!showEditModal" class="mt-1 w-full rounded-lg border border-gray-200 px-3 py-2 text-sm focus:border-admin-forest focus:ring-2 focus:ring-admin-forest/30" />
            </div>
            <div v-if="showEditModal">
              <label class="inline-flex items-center gap-2 text-sm text-gray-700">
                <input type="checkbox" v-model="form.is_active" class="rounded border-gray-300 text-admin-forest focus:ring-admin-forest/40" />
                Active
              </label>
            </div>
          </div>

          <div class="mt-6 flex justify-end gap-3">
            <button type="button" @click="closeModal" class="px-4 py-2 border border-gray-200 rounded-lg text-sm">Cancel</button>
            <button type="submit" :disabled="saving" class="px-4 py-2 bg-admin-forest text-white rounded-lg text-sm font-semibold hover:bg-admin-green disabled:opacity-60">
              {{ saving ? 'Saving...' : (showEditModal ? 'Update' : 'Create') }}
            </button>
          </div>
        </form>
      </div>
    </div>

  </AdminLayout>
</template>

<script>
import AdminLayout from './AdminLayout.vue'

export default {
  components: { AdminLayout },
  data() {
    return {
      users: [],
      loading: true,
      showCreateModal: false,
      showEditModal: false,
      saving: false,
      errors: {},
      searchQuery: '',
      form: {
        name: '',
        email: '',
        password: '',
        password_confirmation: '',
        role: 'client',
        is_active: true,
      },
      currentUser: null,
      roles: ['admin','sales','accountant','ads_manager','system','partner','vendor','client','driver']
    }
  },
  mounted() {
    this.loadUsers();
  },
  computed: {
    filteredUsers() {
      const term = this.searchQuery.trim().toLowerCase();
      if (!term) return this.users;
      return this.users.filter(user => {
        return [user.name, user.email, user.role].some(value =>
          String(value || '').toLowerCase().includes(term)
        );
      });
    },
    activeCount() {
      return this.users.filter(u => u.is_active).length;
    },
    inactiveCount() {
      return this.users.filter(u => !u.is_active).length;
    }
  },
  methods: {
    async loadUsers() {
      this.loading = true;
      try {
        const res = await axios.get('/api/admin/users');
        this.users = res.data.users;
      } catch (e) {
        alert('Failed to load users');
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
        role: user.role,
        is_active: user.is_active
      };
      this.showEditModal = true;
    },

    async submitForm() {
      this.saving = true;
      this.errors = {};
      try {
        let res;
        if (this.showEditModal) {
          res = await axios.put(`/api/admin/users/${this.currentUser.id}`, this.form);
        } else {
          res = await axios.post('/api/admin/users', this.form);
        }
        alert(res.data.message || 'User saved');
        this.closeModal();
        this.loadUsers();
      } catch (e) {
        // try to show validation errors from server
        if (e.response && e.response.data) {
          const data = e.response.data;
          if (data.errors) {
            this.errors = data.errors;
            return;
          }
          if (data.message) {
            alert(data.message);
            return;
          }
        }
        alert('Failed to save user');
      } finally {
        this.saving = false;
      }
    },

    async toggleStatus(user) {
      const ok = await window.AppConfirm?.('Are you sure?')
      if (!ok) return;
      try {
        const res = await axios.put(`/api/admin/users/${user.id}/toggle-status`);
        alert(res.data.message);
        this.loadUsers();
      } catch (e) {
        alert('Failed to toggle status');
      }
    },

    async deleteUser(user) {
      const ok = await window.AppConfirm?.('Delete this user?')
      if (!ok) return;
      try {
        const res = await axios.delete(`/api/admin/users/${user.id}`);
        alert(res.data.message);
        this.loadUsers();
      } catch (e) {
        alert('Failed to delete user');
      }
    },

    closeModal() {
      this.showCreateModal = false;
      this.showEditModal = false;
      this.currentUser = null;
      this.errors = {};
      this.saving = false;
      this.form = { name: '', email: '', password: '', password_confirmation: '', role: 'client', is_active: true };
    },
    roleBadgeClass(role) {
      const key = String(role || '').toLowerCase();
      if (key === 'admin') {
        return 'bg-admin-forest/10 text-admin-forest';
      }
      if (key === 'sales') {
        return 'bg-admin-green/10 text-admin-green';
      }
      return 'bg-slate-100 text-slate-700';
    },
    statusBadgeClass(isActive) {
      return isActive ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700';
    }
  }
}
</script>

<style scoped>
</style>
