<template>
  <AdminLayout
    title="Push Notifications"
    description="Promote offers, broadcast news, or enforce updates."
    @page-changed="handlePageChange"
  >
    <div class="grid grid-cols-1 gap-6">
      <div class="bg-white rounded-xl border border-admin-forest/25 shadow-sm p-4">
        <div class="flex items-start justify-between gap-4 mb-6">
          <div>
            <h2 class="text-lg font-semibold text-slate-900">Send Push Notification</h2>
            <p class="text-sm text-slate-500 mt-1">Promote offers, broadcast news, or enforce updates.</p>
          </div>
          <span
            v-if="status.message"
            :class="status.variant === 'success'
              ? 'inline-flex items-center gap-2 rounded-full bg-admin-green/10 px-3 py-1 text-admin-green text-xs font-semibold ring-1 ring-admin-green/20'
              : 'inline-flex items-center gap-2 rounded-full bg-red-100 px-3 py-1 text-red-800 text-xs font-semibold ring-1 ring-red-200'"
          >
            {{ status.message }}
          </span>
        </div>

        <form @submit.prevent="submit" class="grid gap-5">
          <div class="grid gap-2">
            <label class="text-sm font-medium text-slate-700">Title</label>
            <input
              v-model="form.title"
              type="text"
              required
              maxlength="180"
              class="w-full rounded-xl border border-gray-200 bg-white px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-admin-green"
            />
          </div>
          <div class="grid gap-2">
            <label class="text-sm font-medium text-slate-700">Body</label>
            <textarea
              v-model="form.body"
              rows="3"
              required
              class="w-full rounded-xl border border-gray-200 bg-white px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-admin-green"
            ></textarea>
          </div>
          <div class="grid gap-4 sm:grid-cols-2">
            <div class="grid gap-2">
              <label class="text-sm font-medium text-slate-700">Platform</label>
              <select
                v-model="form.platform"
                class="w-full rounded-xl border border-gray-200 bg-white px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-admin-green"
              >
                <option value="">All platforms</option>
                <option value="android">Android</option>
                <option value="ios">iOS</option>
              </select>
            </div>
            <div class="grid gap-2">
              <label class="text-sm font-medium text-slate-700">Minimum app version</label>
              <input
                v-model="form.min_version"
                type="text"
                placeholder="e.g. 1.2.0"
                class="w-full rounded-xl border border-gray-200 bg-white px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-admin-green"
              />
              <p class="text-xs text-slate-500 mt-1">Leave empty to broadcast to every device.</p>
            </div>
          </div>
          <div class="grid gap-2">
            <label class="text-sm font-medium text-slate-700">Target role (optional)</label>
            <select
              v-model="form.role"
              class="w-full rounded-xl border border-gray-200 bg-white px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-admin-green"
            >
              <option value="">All roles</option>
              <option v-for="role in roles" :key="role" :value="role">{{ role }}</option>
            </select>
            <p class="text-xs text-slate-500">Leave empty to broadcast to every registered device.</p>
          </div>
          <div class="grid gap-2">
            <label class="text-sm font-medium text-slate-700">User IDs (optional)</label>
            <textarea
              v-model="form.userIds"
              rows="2"
              class="w-full rounded-xl border border-gray-200 bg-white px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-admin-green"
              placeholder="Comma separated user IDs"
            ></textarea>
            <p class="text-xs text-slate-500">Target specific users by entering their IDs.</p>
          </div>
          <div class="grid gap-2">
            <label class="text-sm font-medium text-slate-700">Avatar image URL (optional)</label>
            <input
              v-model="form.imageUrl"
              type="url"
              placeholder="https://example.com/icon.png"
              class="w-full rounded-xl border border-gray-200 bg-white px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-admin-green"
            />
            <p class="text-xs text-slate-500 mt-1">Optional image shown with the push (must be publicly accessible).</p>
          </div>
          <div class="grid gap-2">
            <label class="text-sm font-medium text-slate-700">Additional data / type</label>
            <textarea
              v-model="form.extraData"
              rows="3"
              class="w-full rounded-xl border border-gray-200 bg-white px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-admin-green"
              placeholder='{"type":"promo","promo_id":123}'
            ></textarea>
            <p class="text-xs text-slate-500">JSON object. The mobile app can inspect <code>data.type</code> in each push.</p>
          </div>
          <div class="text-right">
            <button
              class="inline-flex items-center rounded-xl bg-gradient-to-r from-admin-green to-admin-forest px-5 py-2 text-sm font-semibold text-white shadow-sm transition hover:from-admin-forest hover:to-admin-black disabled:opacity-70"
              :disabled="loading"
            >
              <svg v-if="loading" class="animate-spin h-4 w-4 mr-2 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
              </svg>
              Send push
            </button>
          </div>
        </form>
      </div>
    </div>
  </AdminLayout>
</template>

<script>
import axios from 'axios';
import { ref } from 'vue';
import AdminLayout from './AdminLayout.vue';

export default {
  name: 'NotificationManagement',
  components: {
    AdminLayout,
  },
  setup() {
    const form = ref({
      title: '',
      body: '',
      platform: '',
      min_version: '',
      userIds: '',
      extraData: '',
      role: '',
      imageUrl: ''
    });
    const loading = ref(false);
    const status = ref({ message: '', variant: '' });
    const roles = ['admin','sales','accountant','ads_manager','system','partner','vendor','client','driver'];

    function parseUserIds(value) {
      if (!value) return null;
      return value
      .split(',')
      .map((id) => Number(id.trim()))
      .filter(Boolean);
    }

    function parseExtraData(value) {
      if (!value) return null;
      try {
        return JSON.parse(value);
      } catch (error) {
        throw new Error('Invalid JSON for additional data');
      }
    }

    async function submit() {
      status.value = { message: '', variant: '' };
      loading.value = true;

      let payload = {
        title: form.value.title.trim(),
        body: form.value.body.trim(),
        platform: form.value.platform || null,
        min_version: form.value.min_version || null,
        user_ids: parseUserIds(form.value.userIds),
        data: null,
        role: form.value.role || null,
        image_url: form.value.imageUrl || null,
      };

      try {
        payload.data = parseExtraData(form.value.extraData);
      } catch (error) {
        loading.value = false;
        status.value = { message: error.message, variant: 'danger' };
        return;
      }

      try {
        await axios.post('/api/admin/send-push', payload);
        status.value = { message: 'Push queued successfully', variant: 'success' };
        form.value = {
          title: '',
          body: '',
          platform: '',
          min_version: '',
          userIds: '',
          extraData: '',
          role: '',
          imageUrl: ''
        };
      } catch (error) {
        const poster = error.response?.data || error.message;
        status.value = { message: 'Failed to queue push: ' + poster, variant: 'danger' };
      } finally {
        loading.value = false;
      }
    }

    function handlePageChange(pageTitle) {
      // no-op for now, kept for compatibility with AdminLayout
    }

    return { form, loading, status, submit, handlePageChange, roles };
  },
};
</script>
