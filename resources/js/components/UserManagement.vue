<template>
  <AdminLayout 
    pageTitle="User Management" 
    pageDescription="Manage system users and roles"
    activePage="User Management"
  >
    <template #headerActions>
      <button @click="showCreateModal = true" class="bg-blue-600 text-white px-4 py-2 rounded-md">Add User</button>
    </template>

    <div class="bg-white shadow overflow-hidden sm:rounded-md p-6">
      <div class="mb-4">
        <h3 class="text-lg leading-6 font-medium text-gray-900">Users</h3>
        <p class="mt-1 text-sm text-gray-500">Create and manage users and their roles</p>
      </div>

      <div v-if="loading" class="text-center py-4">Loading users...</div>

      <div v-else class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-gray-200">
            <tr v-for="user in users" :key="user.id" class="hover:bg-gray-50">
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="text-sm font-medium text-gray-900">{{ user.name }}</div>
                <div class="text-xs text-gray-500">ID: {{ user.id }}</div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="text-sm text-gray-500">{{ user.email }}</div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-blue-50 text-blue-700">{{ user.role }}</span>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <span :class="user.is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'" class="inline-flex px-2 py-1 text-xs font-semibold rounded-full">
                  {{ user.is_active ? 'Active' : 'Inactive' }}
                </span>
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                <button @click="editUser(user)" class="text-blue-600 hover:text-blue-900 mr-3">Edit</button>
                <button @click="toggleStatus(user)" :class="user.is_active ? 'text-red-600 hover:text-red-900' : 'text-green-600 hover:text-green-900'" class="mr-3">{{ user.is_active ? 'Deactivate' : 'Activate' }}</button>
                <button @click="deleteUser(user)" class="text-red-600 hover:text-red-900">Delete</button>
              </td>
            </tr>
            <tr v-if="users.length === 0">
              <td colspan="5" class="px-6 py-4 text-center text-gray-500">No users found.</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Modal -->
    <div v-if="showCreateModal || showEditModal" class="fixed inset-0 z-50 flex items-center justify-center">
      <div class="bg-white p-6 rounded shadow w-full max-w-lg">
        <h3 class="text-lg font-medium mb-4">{{ showEditModal ? 'Edit User' : 'Create User' }}</h3>
        <form @submit.prevent="submitForm">
          <div class="space-y-4">
            <div>
              <label>Name</label>
              <input v-model="form.name" required class="w-full" />
            </div>
            <div>
              <label>Email</label>
              <input v-model="form.email" type="email" required class="w-full" />
            </div>
            <div>
              <label>Role</label>
              <select v-model="form.role" required class="w-full">
                <option v-for="role in roles" :value="role" :key="role">{{ role }}</option>
              </select>
            </div>
            <div>
              <label>Password</label>
              <input v-model="form.password" type="password" :required="!showEditModal" class="w-full" />
            </div>
            <div>
              <label>Confirm Password</label>
              <input v-model="form.password_confirmation" type="password" :required="!showEditModal" class="w-full" />
            </div>
            <div v-if="showEditModal">
              <label><input type="checkbox" v-model="form.is_active" /> Active</label>
            </div>
          </div>

          <div class="mt-4 flex justify-end space-x-2">
            <button type="button" @click="closeModal" class="px-4 py-2 border rounded">Cancel</button>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">{{ showEditModal ? 'Update' : 'Create' }}</button>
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
            // flatten validation errors
            const msgs = [];
            Object.keys(data.errors).forEach(k => {
              msgs.push(...data.errors[k]);
            });
            alert(msgs.join('\n'));
            return;
          }
          if (data.message) {
            alert(data.message);
            return;
          }
        }
        alert('Failed to save user');
      }
    },

    async toggleStatus(user) {
      if (!confirm('Are you sure?')) return;
      try {
        const res = await axios.put(`/api/admin/users/${user.id}/toggle-status`);
        alert(res.data.message);
        this.loadUsers();
      } catch (e) {
        alert('Failed to toggle status');
      }
    },

    async deleteUser(user) {
      if (!confirm('Are you sure you want to delete this user?')) return;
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
      this.form = { name: '', email: '', password: '', password_confirmation: '', role: 'client', is_active: true };
    }
  }
}
</script>

<style scoped>
</style>
