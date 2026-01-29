<template>
  <AdminLayout pageTitle="Venue Tables" pageDescription="Manage seating tables" activePage="Venue Tables">
    <div class="space-y-6">
      <div class="flex flex-wrap items-center gap-3 text-xs">
        <select v-model="filters.vendor_id" @change="onVendorChange" class="rounded border border-gray-200 px-3 py-2 text-xs">
          <option value="">Select vendor</option>
          <option v-for="v in vendors" :key="v.id" :value="v.id">{{ v.business_name }}</option>
        </select>
        <select v-model="filters.venue_id" @change="fetchTables" class="rounded border border-gray-200 px-3 py-2 text-xs" :disabled="!filters.vendor_id">
          <option value="">All venues</option>
          <option v-for="v in filteredVenues" :key="v.id" :value="v.id">{{ v.name }}</option>
        </select>
        <button @click="viewMode = 'grid'" class="px-3 py-1.5 rounded border" :class="viewMode === 'grid' ? 'border-admin-forest text-admin-forest' : 'border-gray-200 text-gray-400'">Grid Map</button>
        <button @click="viewMode = 'table'" class="px-3 py-1.5 rounded border" :class="viewMode === 'table' ? 'border-admin-forest text-admin-forest' : 'border-gray-200 text-gray-400'">Table List</button>
      </div>

      <div v-if="viewMode === 'grid'" class="bg-white rounded-xl border border-gray-200 shadow-sm p-4">
        <div class="flex flex-wrap items-center justify-between gap-2 text-xs text-gray-500 mb-3">
          <div>Drag, resize, and rotate tables. Blocks snap to grid.</div>
          <div class="flex items-center gap-2">
            <label class="text-[11px] text-gray-500">Grid</label>
            <input v-model.number="gridSize" type="number" min="5" max="40" class="w-16 rounded border border-gray-200 px-2 py-1 text-xs" />
            <label class="inline-flex items-center gap-1 text-[11px] text-gray-600">
              <input type="checkbox" v-model="showZones" />
              Zones
            </label>
            <button class="rounded border border-gray-200 px-2 py-1 text-xs" @click="addZone" :disabled="!filters.venue_id">Add Zone</button>
            <button class="rounded border border-gray-200 px-2 py-1 text-xs" @click="resetLayout">Reset Layout</button>
            <button class="rounded bg-admin-forest text-white px-2 py-1 text-xs disabled:opacity-50" @click="saveLayout" :disabled="!layoutDirty">Save Layout</button>
          </div>
        </div>
        <div v-if="!filters.vendor_id" class="text-xs text-gray-400">Select a vendor to view the table layout.</div>
        <div
          v-else
          ref="layoutCanvas"
          class="relative h-[560px] w-full rounded-lg border border-dashed border-gray-200 bg-gray-50 overflow-hidden"
          :style="canvasGridStyle"
          @mousedown.self="clearSelection"
        >
          <div
            v-if="showZones"
            v-for="z in zones"
            :key="z.id"
            class="absolute rounded-md border text-[11px]"
            :class="selectedZoneId === z.id ? 'border-admin-forest ring-2 ring-admin-forest/30' : 'border-transparent'"
            :style="zoneStyle(z)"
            @mousedown.prevent="startZoneDrag(z, $event)"
          >
            <div class="px-2 py-1 font-semibold text-gray-800">{{ z.name }}</div>
            <div class="absolute right-1 bottom-1 h-2.5 w-2.5 rounded-sm bg-gray-700 cursor-nwse-resize" @mousedown.stop.prevent="startZoneResize(z, $event)"></div>
          </div>
          <div
            v-for="t in tablesOrdered"
            :key="t.id"
            class="absolute rounded-md border text-[11px] select-none"
            :class="selectedTableId === t.id ? 'border-admin-forest ring-2 ring-admin-forest/30' : 'border-gray-300'"
            :style="tableStyle(t)"
            @mousedown.prevent="startDrag(t, $event)"
          >
            <div class="px-2 py-1 font-semibold text-gray-800">{{ t.table_code }}</div>
            <div class="px-2 pb-1 text-[10px] text-gray-600">{{ t.zone || 'General' }} • {{ t.min_capacity }}-{{ t.max_capacity }}</div>
            <div class="absolute right-1 bottom-1 h-2.5 w-2.5 rounded-sm bg-gray-700 cursor-nwse-resize" @mousedown.stop.prevent="startResize(t, $event)"></div>
            <div class="absolute -top-2 right-2 h-3 w-3 rounded-full bg-gray-800 cursor-grab" @mousedown.stop.prevent="startRotate(t, $event)"></div>
          </div>
          <div v-if="filters.vendor_id && !tables.length" class="text-xs text-gray-400">No tables for this vendor.</div>
        </div>
        <div v-if="filters.venue_id" class="mt-4 rounded-lg border border-gray-200 bg-white p-3">
          <div class="text-xs font-semibold text-gray-700 mb-2">Zones</div>
          <div v-if="!zones.length" class="text-[11px] text-gray-400">No zones yet. Click “Add Zone”.</div>
          <div class="grid grid-cols-1 md:grid-cols-3 gap-2">
            <div v-for="z in zones" :key="z.id" class="flex items-center gap-2 rounded border border-gray-100 px-2 py-1">
              <input v-model="z.name" type="text" class="flex-1 rounded border border-gray-200 px-2 py-1 text-[11px]" @input="markDirty" />
              <input v-model="z.color" type="color" class="h-6 w-8 border-0" @input="markDirty" />
              <button class="text-[11px] text-red-600 hover:underline" @click="removeZone(z)">Remove</button>
            </div>
          </div>
        </div>
      </div>
      <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4">
        <div class="grid grid-cols-1 md:grid-cols-7 gap-3">
          <select v-model="form.vendor_id" class="rounded border border-gray-200 px-3 py-2 text-xs" :disabled="!!filters.vendor_id" @change="onFormVendorChange">
            <option value="">Vendor</option>
            <option v-for="v in vendors" :key="v.id" :value="v.id">{{ v.business_name }}</option>
          </select>
          <select v-model="form.venue_id" class="rounded border border-gray-200 px-3 py-2 text-xs">
            <option value="">Venue</option>
            <option v-for="v in filteredVenuesForForm" :key="v.id" :value="v.id">{{ v.name }}</option>
          </select>
          <input v-model="form.table_code" type="text" placeholder="Code" class="rounded border border-gray-200 px-3 py-2 text-xs" @input="autoCode = false" />
          <input v-model="form.name" type="text" placeholder="Name" class="rounded border border-gray-200 px-3 py-2 text-xs" />
          <input v-model="form.zone" type="text" placeholder="Zone" class="rounded border border-gray-200 px-3 py-2 text-xs" />
          <input v-model.number="form.min_capacity" type="number" placeholder="Min" class="rounded border border-gray-200 px-3 py-2 text-xs" />
          <input v-model.number="form.max_capacity" type="number" placeholder="Max" class="rounded border border-gray-200 px-3 py-2 text-xs" />
        </div>
        <div class="mt-3 flex items-center gap-3">
          <label class="text-xs text-gray-600">
            <input type="checkbox" v-model="form.active" /> Active
          </label>
          <button class="rounded bg-admin-forest text-white text-xs px-3 py-2" @click="saveTable">{{ form.id ? 'Update' : 'Add' }}</button>
        </div>
        <div v-if="!form.vendor_id" class="mt-2 text-[11px] text-gray-400">Select a vendor before creating tables.</div>
      </div>

      <div v-if="loading" class="text-sm text-gray-500">Loading tables...</div>
      <div v-else-if="error" class="text-sm text-red-600">{{ error }}</div>

      <div v-else class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <table class="min-w-full text-xs">
          <thead class="text-gray-500 border-b bg-gray-50">
            <tr class="text-left">
              <th class="py-3 px-4">Code</th>
              <th class="py-3 px-4">Name</th>
              <th class="py-3 px-4">Zone</th>
              <th class="py-3 px-4">Capacity</th>
              <th class="py-3 px-4">Vendor</th>
              <th class="py-3 px-4">Venue</th>
              <th class="py-3 px-4">Active</th>
              <th class="py-3 px-4 text-right">Actions</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="t in tables" :key="t.id" class="border-b last:border-b-0">
              <td class="py-3 px-4">{{ t.table_code }}</td>
              <td class="py-3 px-4">{{ t.name }}</td>
              <td class="py-3 px-4">{{ t.zone }}</td>
              <td class="py-3 px-4">{{ t.min_capacity }} - {{ t.max_capacity }}</td>
              <td class="py-3 px-4">{{ t.vendor_name }}</td>
              <td class="py-3 px-4">{{ t.venue_name || '—' }}</td>
              <td class="py-3 px-4">
                <input type="checkbox" v-model="t.active" @change="updateInline(t)" />
              </td>
              <td class="py-3 px-4 text-right">
                <button class="text-admin-forest hover:underline mr-2" @click="edit(t)">Edit</button>
                <button class="text-red-600 hover:underline" @click="remove(t)">Deactivate</button>
              </td>
            </tr>
            <tr v-if="!tables.length">
              <td colspan="8" class="py-6 text-center text-gray-400">No tables found.</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </AdminLayout>
</template>

<script>
import AdminLayout from './AdminLayout.vue'

export default {
  name: 'ExperienceVenueTables',
  components: { AdminLayout },
  data() {
    return {
      loading: true,
      error: null,
      tables: [],
      vendors: [],
      venues: [],
      filters: { vendor_id: '', venue_id: '' },
      viewMode: 'grid',
      dragState: null,
      resizeState: null,
      rotateState: null,
      selectedTableId: null,
      selectedZoneId: null,
      gridSize: 20,
      showZones: true,
      layoutDirty: false,
      zones: [],
      zoneDragState: null,
      zoneResizeState: null,
      autoCode: true,
      form: { id: null, vendor_id: '', venue_id: '', table_code: '', name: '', zone: '', min_capacity: 2, max_capacity: 4, active: true }
    }
  },
  computed: {
    canvasGridStyle() {
      const size = this.gridSize
      return {
        backgroundImage: `linear-gradient(to right, rgba(15, 23, 42, 0.06) 1px, transparent 1px), linear-gradient(to bottom, rgba(15, 23, 42, 0.06) 1px, transparent 1px)`,
        backgroundSize: `${size}px ${size}px`
      }
    },
    tablesOrdered() {
      return [...this.tables].sort((a, b) => {
        if (a.layout_order === b.layout_order) return a.table_code.localeCompare(b.table_code)
        return (a.layout_order || 0) - (b.layout_order || 0)
      })
    },
    filteredVenues() {
      if (!this.filters.vendor_id) return []
      return this.venues.filter(v => String(v.vendor_id) === String(this.filters.vendor_id))
    },
    filteredVenuesForForm() {
      const vendorId = this.form.vendor_id || this.filters.vendor_id
      if (!vendorId) return this.venues
      return this.venues.filter(v => String(v.vendor_id) === String(vendorId))
    },
    selectedVenue() {
      if (!this.filters.venue_id) return null
      return this.venues.find(v => String(v.id) === String(this.filters.venue_id)) || null
    }
  },
  mounted() {
    this.fetchTables()
    window.addEventListener('mousemove', this.onMouseMove)
    window.addEventListener('mouseup', this.onMouseUp)
  },
  beforeUnmount() {
    window.removeEventListener('mousemove', this.onMouseMove)
    window.removeEventListener('mouseup', this.onMouseUp)
  },
  methods: {
    async fetchTables() {
      this.loading = true
      this.error = null
      try {
        const params = new URLSearchParams()
        if (this.filters.vendor_id) params.append('vendor_id', this.filters.vendor_id)
        if (this.filters.venue_id) params.append('venue_id', this.filters.venue_id)
        const res = await fetch(`/api/admin/experience-venue-tables?${params.toString()}`, { headers: { Accept: 'application/json' }, credentials: 'same-origin' })
        const data = await res.json()
        this.tables = this.filters.vendor_id ? (data.tables || []) : []
        this.vendors = data.vendors || []
        this.venues = data.venues || []
        this.ensureLayoutDefaults()
        this.loadZonesFromVenue()
        this.layoutDirty = false
      } catch (_) {
        this.error = 'Failed to load tables'
      } finally {
        this.loading = false
      }
    },
    loadZonesFromVenue() {
      const venue = this.selectedVenue
      if (!venue || !venue.layout_zones_json) {
        this.zones = []
        return
      }
      try {
        const parsed = typeof venue.layout_zones_json === 'string'
          ? JSON.parse(venue.layout_zones_json)
          : venue.layout_zones_json
        this.zones = Array.isArray(parsed) ? parsed.map(z => ({ ...z })) : []
      } catch (_) {
        this.zones = []
      }
    },
    ensureLayoutDefaults() {
      const startX = 20
      const startY = 20
      const w = 90
      const h = 60
      let x = startX
      let y = startY
      this.tables = (this.tables || []).map((t) => {
        if (t.layout_x === null || t.layout_y === null || t.layout_w === null || t.layout_h === null) {
          const next = { ...t, layout_x: x, layout_y: y, layout_w: w, layout_h: h, layout_rotation: t.layout_rotation ?? 0 }
          x += w + 20
          if (x > 600) { x = startX; y += h + 20 }
          return next
        }
        return { ...t, layout_rotation: t.layout_rotation ?? 0 }
      })
    },
    tableStyle(t) {
      return {
        left: `${t.layout_x || 0}px`,
        top: `${t.layout_y || 0}px`,
        width: `${t.layout_w || 90}px`,
        height: `${t.layout_h || 60}px`,
        transform: `rotate(${t.layout_rotation || 0}deg)`,
        zIndex: 5,
        background: this.zoneColor(t.zone)
      }
    },
    zoneStyle(z) {
      return {
        left: `${z.layout_x || 0}px`,
        top: `${z.layout_y || 0}px`,
        width: `${z.layout_w || 200}px`,
        height: `${z.layout_h || 120}px`,
        background: this.hexToRgba(z.color || '#0f766e', 0.15),
        borderColor: this.hexToRgba(z.color || '#0f766e', 0.5),
        zIndex: 1
      }
    },
    hexToRgba(hex, alpha) {
      const value = (hex || '').replace('#', '')
      if (value.length !== 6) return `rgba(15, 23, 42, ${alpha})`
      const r = parseInt(value.slice(0, 2), 16)
      const g = parseInt(value.slice(2, 4), 16)
      const b = parseInt(value.slice(4, 6), 16)
      return `rgba(${r}, ${g}, ${b}, ${alpha})`
    },
    snap(value) {
      const size = this.gridSize || 10
      return Math.round(value / size) * size
    },
    snapAngle(value) {
      const step = 15
      return Math.round(value / step) * step
    },
    startDrag(t, event) {
      this.selectedTableId = t.id
      this.dragState = {
        id: t.id,
        startX: event.clientX,
        startY: event.clientY,
        origX: t.layout_x || 0,
        origY: t.layout_y || 0
      }
    },
    startResize(t, event) {
      this.selectedTableId = t.id
      this.resizeState = {
        id: t.id,
        startX: event.clientX,
        startY: event.clientY,
        origW: t.layout_w || 90,
        origH: t.layout_h || 60
      }
    },
    startRotate(t, event) {
      this.selectedTableId = t.id
      const canvas = this.$refs.layoutCanvas
      const rect = canvas ? canvas.getBoundingClientRect() : { left: 0, top: 0 }
      const cx = (t.layout_x || 0) + (t.layout_w || 90) / 2
      const cy = (t.layout_y || 0) + (t.layout_h || 60) / 2
      this.rotateState = {
        id: t.id,
        originLeft: rect.left,
        originTop: rect.top,
        centerX: cx,
        centerY: cy
      }
    },
    startZoneDrag(z, event) {
      this.selectedZoneId = z.id
      this.zoneDragState = {
        id: z.id,
        startX: event.clientX,
        startY: event.clientY,
        origX: z.layout_x || 0,
        origY: z.layout_y || 0
      }
    },
    startZoneResize(z, event) {
      this.selectedZoneId = z.id
      this.zoneResizeState = {
        id: z.id,
        startX: event.clientX,
        startY: event.clientY,
        origW: z.layout_w || 200,
        origH: z.layout_h || 120
      }
    },
    onMouseMove(event) {
      if (this.dragState) {
        const t = this.tables.find(item => item.id === this.dragState.id)
        if (!t) return
        const dx = event.clientX - this.dragState.startX
        const dy = event.clientY - this.dragState.startY
        t.layout_x = this.snap(this.dragState.origX + dx)
        t.layout_y = this.snap(this.dragState.origY + dy)
      }
      if (this.resizeState) {
        const t = this.tables.find(item => item.id === this.resizeState.id)
        if (!t) return
        const dw = event.clientX - this.resizeState.startX
        const dh = event.clientY - this.resizeState.startY
        t.layout_w = Math.max(40, this.snap(this.resizeState.origW + dw))
        t.layout_h = Math.max(30, this.snap(this.resizeState.origH + dh))
      }
      if (this.rotateState) {
        const t = this.tables.find(item => item.id === this.rotateState.id)
        if (!t) return
        const x = event.clientX - this.rotateState.originLeft
        const y = event.clientY - this.rotateState.originTop
        const angle = Math.atan2(y - this.rotateState.centerY, x - this.rotateState.centerX) * (180 / Math.PI)
        t.layout_rotation = this.snapAngle(angle)
      }
      if (this.zoneDragState) {
        const z = this.zones.find(item => item.id === this.zoneDragState.id)
        if (!z) return
        const dx = event.clientX - this.zoneDragState.startX
        const dy = event.clientY - this.zoneDragState.startY
        z.layout_x = this.snap(this.zoneDragState.origX + dx)
        z.layout_y = this.snap(this.zoneDragState.origY + dy)
      }
      if (this.zoneResizeState) {
        const z = this.zones.find(item => item.id === this.zoneResizeState.id)
        if (!z) return
        const dw = event.clientX - this.zoneResizeState.startX
        const dh = event.clientY - this.zoneResizeState.startY
        z.layout_w = Math.max(60, this.snap(this.zoneResizeState.origW + dw))
        z.layout_h = Math.max(40, this.snap(this.zoneResizeState.origH + dh))
      }
    },
    async onMouseUp() {
      if (this.dragState || this.resizeState || this.rotateState || this.zoneDragState || this.zoneResizeState) {
        this.dragState = null
        this.resizeState = null
        this.rotateState = null
        this.zoneDragState = null
        this.zoneResizeState = null
        this.layoutDirty = true
      }
    },
    async persistLayout(t) {
      return fetch(`/api/admin/experience-venue-tables/${t.id}`, {
        method: 'PUT',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        credentials: 'same-origin',
        body: JSON.stringify(t)
      })
    },
    clearSelection() {
      this.selectedTableId = null
      this.selectedZoneId = null
    },
    resetLayout() {
      this.tables = this.tables.map((t, idx) => {
        const col = idx % 6
        const row = Math.floor(idx / 6)
        return {
          ...t,
          layout_x: 20 + col * 110,
          layout_y: 20 + row * 90,
          layout_w: t.layout_w || 90,
          layout_h: t.layout_h || 60,
          layout_rotation: t.layout_rotation || 0
        }
      })
      this.layoutDirty = true
    },
    addZone() {
      if (!this.filters.venue_id) return
      const id = `zone_${Date.now()}`
      this.zones.push({
        id,
        name: `Zone ${this.zones.length + 1}`,
        color: '#f59e0b',
        layout_x: 40,
        layout_y: 40,
        layout_w: 240,
        layout_h: 140
      })
      this.layoutDirty = true
    },
    removeZone(z) {
      this.zones = this.zones.filter(item => item.id !== z.id)
      this.layoutDirty = true
    },
    markDirty() {
      this.layoutDirty = true
    },
    async saveLayout() {
      if (!this.layoutDirty) return
      const venue = this.selectedVenue
      if (!venue) {
        window.AppToast?.('Select a venue to save layout', 'error')
        return
      }
      const updates = this.tables.map(t => this.persistLayout(t))
      try {
        await Promise.all(updates)
        if (venue) {
          await fetch(`/api/admin/experience-venues/${venue.id}`, {
            method: 'PUT',
            headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
            credentials: 'same-origin',
            body: JSON.stringify({
              vendor_id: venue.vendor_id,
              name: venue.name,
              address: venue.address,
              city: venue.city,
              lat: venue.lat,
              lng: venue.lng,
              active: venue.active,
              layout_zones_json: this.zones
            })
          })
        }
        this.layoutDirty = false
        window.AppToast?.('Layout saved', 'success')
      } catch (_) {
        window.AppToast?.('Failed to save layout', 'error')
      }
    },
    onVendorChange() {
      this.filters.venue_id = ''
      this.fetchTables()
      this.zones = []
      this.layoutDirty = false
      if (!this.form.id) {
        this.form.vendor_id = this.filters.vendor_id || ''
        this.form.venue_id = ''
        this.autoCode = true
        this.form.table_code = this.generateTableCode()
      }
    },
    onFormVendorChange() {
      this.form.venue_id = ''
      this.autoCode = true
      this.form.table_code = this.generateTableCode()
    },
    async saveTable() {
      if (!this.form.vendor_id) {
        window.AppToast?.('Select a vendor first', 'error')
        return
      }
      if (!this.form.table_code && this.autoCode) {
        this.form.table_code = this.generateTableCode()
      }
      if (!this.form.table_code || !this.form.name) {
        window.AppToast?.('Code and Name are required', 'error')
        return
      }
      const payload = { ...this.form, layout_order: this.form.layout_order ?? 0 }
      const url = this.form.id ? `/api/admin/experience-venue-tables/${this.form.id}` : '/api/admin/experience-venue-tables'
      const method = this.form.id ? 'PUT' : 'POST'
      const res = await fetch(url, {
        method,
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        credentials: 'same-origin',
        body: JSON.stringify(payload)
      })
      if (!res.ok) {
        const err = await res.json().catch(() => ({}))
        window.AppToast?.(err?.error || err?.message || 'Failed to save table', 'error')
        return
      }
      this.resetForm()
      this.fetchTables()
    },
    updateInline(t) {
      this.form = { ...t }
      this.saveTable()
    },
    edit(t) {
      this.form = { ...t }
      this.autoCode = false
    },
    resetForm() {
      this.form = { id: null, vendor_id: '', venue_id: '', table_code: '', name: '', zone: '', min_capacity: 2, max_capacity: 4, active: true }
      this.autoCode = true
      if (this.filters.vendor_id) {
        this.form.vendor_id = this.filters.vendor_id
        this.form.table_code = this.generateTableCode()
      }
    },
    async remove(t) {
      if (!window.confirm('Deactivate this table?')) return
      await fetch(`/api/admin/experience-venue-tables/${t.id}`, { method: 'DELETE', headers: { Accept: 'application/json' }, credentials: 'same-origin' })
      this.fetchTables()
    }
    ,
    zoneColor(zone) {
      const key = (zone || 'general').toLowerCase()
      const map = {
        vip: '#0f766e1a',
        outdoor: '#a162071a',
        main: '#1d4ed81a',
        general: '#1118270f'
      }
      return map[key] || '#1118270f'
    },
    generateTableCode() {
      const vendorId = this.form.vendor_id || this.filters.vendor_id
      if (!vendorId) return ''
      const vendor = this.vendors.find(v => String(v.id) === String(vendorId))
      const name = vendor?.business_name || ''
      const prefix = name.replace(/[^a-zA-Z0-9]/g, '').toUpperCase().slice(0, 3).padEnd(3, 'X')
      const base = `TABLE-${prefix}-`
      const max = (this.tables || [])
        .filter(t => String(t.vendor_id) === String(vendorId))
        .map(t => {
          const m = String(t.table_code || '').match(new RegExp(`^${base}(\\d+)$`))
          return m ? parseInt(m[1], 10) : 0
        })
        .reduce((a, b) => Math.max(a, b), 0)
      const next = String(max + 1).padStart(3, '0')
      return `${base}${next}`
    }
  }
}
</script>
