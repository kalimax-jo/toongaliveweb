<template>
  <div class="space-y-6">
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5">
      <div class="text-sm font-semibold text-gray-900">Upload Media</div>
      <div class="mt-3 grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="md:col-span-2">
          <label class="text-xs text-gray-500">File</label>
          <input :key="fileInputKey" type="file" accept="image/*,video/*" @change="onFileChange" class="mt-1 block w-full text-sm text-gray-600" />
          <div v-if="fileName" class="mt-1 text-[11px] text-gray-400">{{ fileName }}</div>
        </div>
        <div>
          <label class="text-xs text-gray-500">Title</label>
          <input v-model="form.title" type="text" class="mt-1 w-full rounded-lg border border-gray-200 px-3 py-2 text-sm" />
        </div>
        <div>
          <label class="text-xs text-gray-500">Max upload (MB)</label>
          <input v-model.number="form.max_size_mb" type="number" min="1" max="500" class="mt-1 w-full rounded-lg border border-gray-200 px-3 py-2 text-sm" />
        </div>
        <div class="md:col-span-2">
          <label class="text-xs text-gray-500">Description</label>
          <input v-model="form.description" type="text" class="mt-1 w-full rounded-lg border border-gray-200 px-3 py-2 text-sm" />
        </div>
        <div>
          <label class="text-xs text-gray-500">Visibility (multiple)</label>
          <div class="mt-2 space-y-1 text-xs text-gray-700">
            <label class="flex items-center gap-2"><input type="checkbox" value="private" v-model="form.visibilities" /> Private</label>
            <label class="flex items-center gap-2"><input type="checkbox" value="public" v-model="form.visibilities" /> Public</label>
            <label class="flex items-center gap-2"><input type="checkbox" value="admin" v-model="form.visibilities" /> Admin</label>
            <label class="flex items-center gap-2"><input type="checkbox" value="vendor" v-model="form.visibilities" /> Vendor</label>
            <label class="flex items-center gap-2"><input type="checkbox" value="sales" v-model="form.visibilities" /> Sales</label>
          </div>
        </div>
        <div>
          <label class="text-xs text-gray-500">Scopes (multiple)</label>
          <div class="mt-2 space-y-1 text-xs text-gray-700">
            <label class="flex items-center gap-2"><input type="checkbox" value="public" v-model="form.scopes" /> Public site</label>
            <label class="flex items-center gap-2"><input type="checkbox" value="internal" v-model="form.scopes" /> Internal</label>
            <label class="flex items-center gap-2"><input type="checkbox" value="vendor_portal" v-model="form.scopes" /> Vendor portal</label>
            <label class="flex items-center gap-2"><input type="checkbox" value="sales_portal" v-model="form.scopes" /> Sales portal</label>
          </div>
        </div>
      </div>
      <div class="mt-4 flex items-center gap-2">
        <button @click="upload" class="rounded-lg bg-admin-forest px-4 py-2 text-xs font-semibold text-white hover:bg-admin-green" :disabled="uploading">
          {{ uploading ? 'Uploading...' : 'Upload' }}
        </button>
        <span v-if="error" class="text-xs text-red-600">{{ error }}</span>
      </div>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
      <div class="px-4 py-3 border-b text-xs font-semibold text-gray-600">Media Library</div>
      <div v-if="loading" class="p-4 text-sm text-gray-500">Loading media...</div>
      <div v-else class="overflow-x-auto">
        <table class="min-w-full text-xs">
          <thead class="text-gray-500 border-b bg-gray-50">
            <tr class="text-left">
              <th class="py-3 px-4">Preview</th>
              <th class="py-3 px-4">Title</th>
              <th class="py-3 px-4">Type</th>
              <th class="py-3 px-4">Visibility</th>
              <th class="py-3 px-4">Scopes</th>
              <th class="py-3 px-4">Size</th>
              <th class="py-3 px-4 text-right">Actions</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="item in items" :key="item.id" class="border-b last:border-b-0">
              <td class="py-3 px-4">
                <div class="h-12 w-12 rounded-lg bg-gray-100 overflow-hidden">
                  <img v-if="item.type === 'image'" :src="item.access_url || item.url" alt="" class="h-12 w-12 object-cover" />
                  <div v-else class="h-12 w-12 flex items-center justify-center text-gray-500 text-xs">VIDEO</div>
                </div>
              </td>
              <td class="py-3 px-4">
                <input v-model="item.title" @change="saveItem(item)" class="w-full rounded border border-gray-200 px-2 py-1 text-xs" />
                <div class="text-[10px] text-gray-400 truncate">{{ item.access_url || item.url }}</div>
              </td>
              <td class="py-3 px-4 text-gray-600">{{ item.type }}</td>
              <td class="py-3 px-4">
                <div class="space-y-1 text-[10px] text-gray-700">
                  <label class="flex items-center gap-2"><input type="checkbox" value="private" v-model="item._visibilities" @change="saveItem(item)" /> Private</label>
                  <label class="flex items-center gap-2"><input type="checkbox" value="public" v-model="item._visibilities" @change="saveItem(item)" /> Public</label>
                  <label class="flex items-center gap-2"><input type="checkbox" value="admin" v-model="item._visibilities" @change="saveItem(item)" /> Admin</label>
                  <label class="flex items-center gap-2"><input type="checkbox" value="vendor" v-model="item._visibilities" @change="saveItem(item)" /> Vendor</label>
                  <label class="flex items-center gap-2"><input type="checkbox" value="sales" v-model="item._visibilities" @change="saveItem(item)" /> Sales</label>
                </div>
              </td>
              <td class="py-3 px-4">
                <div class="space-y-1 text-[10px] text-gray-700">
                  <label class="flex items-center gap-2"><input type="checkbox" value="public" v-model="item._scopes" @change="saveItem(item)" /> Public site</label>
                  <label class="flex items-center gap-2"><input type="checkbox" value="internal" v-model="item._scopes" @change="saveItem(item)" /> Internal</label>
                  <label class="flex items-center gap-2"><input type="checkbox" value="vendor_portal" v-model="item._scopes" @change="saveItem(item)" /> Vendor portal</label>
                  <label class="flex items-center gap-2"><input type="checkbox" value="sales_portal" v-model="item._scopes" @change="saveItem(item)" /> Sales portal</label>
                </div>
              </td>
              <td class="py-3 px-4 text-gray-600">{{ formatBytes(item.size_bytes) }}</td>
              <td class="py-3 px-4 text-right">
                <button class="text-admin-forest hover:underline mr-3" @click="copyLink(item)">Copy link</button>
                <button class="text-red-600 hover:underline" @click="remove(item)">Delete</button>
              </td>
            </tr>
            <tr v-if="!items.length">
              <td colspan="7" class="py-6 text-center text-gray-400">No media yet.</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'MediaLibraryInner',
  props: {
    apiBase: { type: String, required: true }
  },
  data() {
    return {
      items: [],
      loading: false,
      uploading: false,
      error: '',
      file: null,
      fileName: '',
      fileInputKey: 0,
      form: {
        title: '',
        description: '',
        visibilities: ['private'],
        scopes: [],
        max_size_mb: 20,
      }
    }
  },
  mounted() {
    this.fetchItems()
  },
  methods: {
    csrfToken() {
      return document.querySelector('meta[name=\"csrf-token\"]')?.getAttribute('content') || ''
    },
    formatBytes(bytes) {
      if (!bytes) return '0 B'
      const sizes = ['B', 'KB', 'MB', 'GB']
      const i = Math.floor(Math.log(bytes) / Math.log(1024))
      return `${(bytes / Math.pow(1024, i)).toFixed(1)} ${sizes[i]}`
    },
    onFileChange(e) {
      const f = e.target.files?.[0]
      this.file = f || null
      this.fileName = f ? f.name : ''
      if (!f) return
      const maxBytes = (Number(this.form.max_size_mb || 0) || 0) * 1024 * 1024
      if (maxBytes > 0 && f.size > maxBytes) {
        this.error = `File too large. Max ${this.form.max_size_mb} MB.`
        this.file = null
        this.fileName = ''
        this.fileInputKey += 1
        return
      }
      this.error = ''
    },
    async fetchItems() {
      this.loading = true
      try {
        const res = await fetch(this.apiBase, { headers: { Accept: 'application/json' }, credentials: 'same-origin' })
        if (!res.ok) throw new Error('Failed to load media')
        const data = await res.json()
        this.items = (data.items || []).map((item) => ({
          ...item,
          _scopes: item.scopes_json ? JSON.parse(item.scopes_json) : [],
          _visibilities: item.visibilities_json ? JSON.parse(item.visibilities_json) : (item.visibility ? [item.visibility] : [])
        }))
      } catch (e) {
        this.error = e?.message || 'Failed to load media'
      } finally {
        this.loading = false
      }
    },
    async upload() {
      this.error = ''
      if (!this.file) {
        this.error = 'Choose a file to upload.'
        return
      }
      this.uploading = true
      try {
        const fd = new FormData()
        fd.append('file', this.file)
        fd.append('title', this.form.title || '')
        fd.append('description', this.form.description || '')
        this.form.visibilities.forEach((v) => fd.append('visibilities[]', v))
        fd.append('visibility', this.form.visibilities[0] || 'private')
        fd.append('max_size_mb', String(this.form.max_size_mb || 0))
        this.form.scopes.forEach((s) => fd.append('scopes[]', s))

        const res = await fetch(this.apiBase, {
          method: 'POST',
          body: fd,
          credentials: 'same-origin',
          headers: {
            'X-CSRF-TOKEN': this.csrfToken(),
            'X-Requested-With': 'XMLHttpRequest'
          }
        })
        if (!res.ok) {
          const err = await res.json().catch(() => ({}))
          throw new Error(err.message || `Upload failed (${res.status})`)
        }
        this.file = null
        this.fileName = ''
        this.form.title = ''
        this.form.description = ''
        await this.fetchItems()
      } catch (e) {
        this.error = e?.message || 'Upload failed'
      } finally {
        this.uploading = false
      }
    },
    async saveItem(item) {
      await fetch(`${this.apiBase}/${item.id}`, {
        method: 'PUT',
        headers: {
          'Content-Type': 'application/json',
          Accept: 'application/json',
          'X-CSRF-TOKEN': this.csrfToken(),
          'X-Requested-With': 'XMLHttpRequest'
        },
        credentials: 'same-origin',
        body: JSON.stringify({
          title: item.title,
          description: item.description,
          visibility: item._visibilities?.[0] || item.visibility,
          visibilities: item._visibilities,
          scopes: item._scopes,
          is_active: item.is_active,
        })
      })
    },
    async remove(item) {
      if (!window.confirm('Delete this media?')) return
      await fetch(`${this.apiBase}/${item.id}`, {
        method: 'DELETE',
        headers: {
          Accept: 'application/json',
          'X-CSRF-TOKEN': this.csrfToken(),
          'X-Requested-With': 'XMLHttpRequest'
        },
        credentials: 'same-origin'
      })
      this.fetchItems()
    },
    async copyLink(item) {
        const url = item.access_url || item.url || ''
      if (!url) return
      try {
        await navigator.clipboard.writeText(url)
        window.AppToast?.('Link copied', 'success')
      } catch (e) {
        const el = document.createElement('textarea')
        el.value = url
        document.body.appendChild(el)
        el.select()
        document.execCommand('copy')
        document.body.removeChild(el)
        window.AppToast?.('Link copied', 'success')
      }
    }
  }
}
</script>
