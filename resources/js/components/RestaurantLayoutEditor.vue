<template>
  <div class="restaurant-layout-editor">
    <div class="editor-toolbar">
      <button type="button" class="btn" @click="addTable">Add Table</button>
      <button
        type="button"
        class="btn btn-ghost"
        :class="{ active: drawMode === 'table' }"
        @click="toggleDrawMode('table')"
      >
        Draw Table
      </button>
      <button
        type="button"
        class="btn btn-ghost"
        :class="{ active: drawMode === 'path' }"
        @click="toggleDrawMode('path')"
      >
        Draw Path
      </button>
      <label class="toggle">
        <input type="checkbox" v-model="autoRotate" />
        Auto rotate
      </label>
      <div class="legend">
        <span class="legend-item"><span class="legend-dot dot-table"></span>Table</span>
        <span class="legend-item"><span class="legend-dot dot-path"></span>Path</span>
      </div>
      <span class="hint">Drag tables, draw tables, or add paths between tables.</span>
    </div>

    <div
      ref="canvas"
      class="layout-canvas"
      :style="canvasStyle"
      @mousedown="handleCanvasDown"
      @mousemove="updatePathCursor"
      @dblclick="finishPath"
    >
      <svg class="layout-paths" viewBox="0 0 100 100" preserveAspectRatio="none">
        <polyline
          v-for="path in paths"
          :key="path.id"
          class="layout-path"
          :points="formatPoints(path.points)"
        />
        <polyline
          v-if="draftPath.length"
          class="layout-path layout-path--draft"
          :points="formatPoints(draftPath)"
        />
      </svg>

      <div
        v-for="(table, index) in tables"
        :key="table.id"
        class="layout-table"
        :style="tableStyle(table)"
        @mousedown="startDrag(index, $event)"
      >
        <div class="table-label">{{ table.label || `Table ${index + 1}` }}</div>
        <div class="table-seats">{{ table.seats || 2 }} seats</div>
      </div>
    </div>

    <div class="table-list">
      <div
        v-for="(table, index) in tables"
        :key="table.id + '-form'"
        class="table-row"
      >
        <input v-model="table.label" class="input" placeholder="Label" />
        <input v-model.number="table.seats" type="number" min="1" max="40" class="input" placeholder="Seats" />
        <input v-model.number="table.w" type="number" min="4" max="40" class="input" placeholder="W%" />
        <input v-model.number="table.h" type="number" min="4" max="40" class="input" placeholder="H%" />
        <input v-model.number="table.rotation" type="number" min="0" max="360" class="input" placeholder="Rotate" />
        <button type="button" class="link" @click="rotateTable(index, -15)">-15</button>
        <button type="button" class="link" @click="rotateTable(index, 15)">+15</button>
        <button type="button" class="link" @click="alignRotation(index)">Align</button>
        <button type="button" class="link danger" @click="removeTable(index)">Remove</button>
      </div>
    </div>

    <div class="path-list" v-if="paths.length">
      <div class="path-head">Paths</div>
      <div v-for="(path, index) in paths" :key="path.id" class="path-row">
        <span class="path-name">Path {{ index + 1 }}</span>
        <button type="button" class="link danger" @click="removePath(index)">Delete</button>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'RestaurantLayoutEditor',
  props: {
    layout: { type: Object, default: () => ({ tables: [], paths: [] }) },
    mapImageUrl: { type: String, default: '' }
  },
  emits: ['update:layout'],
  data() {
    return {
      dragState: null,
      drawMode: null,
      drawState: null,
      autoRotate: false,
      draftPath: [],
      pathState: null
    }
  },
  computed: {
    tables() {
      return this.layout?.tables || []
    },
    paths() {
      return this.layout?.paths || []
    },
    canvasStyle() {
      if (!this.mapImageUrl) return {}
      return { backgroundImage: `url('${this.mapImageUrl}')` }
    }
  },
  methods: {
    updateLayout(nextTables) {
      this.$emit('update:layout', { ...(this.layout || {}), tables: nextTables })
    },
    updatePaths(nextPaths) {
      this.$emit('update:layout', { ...(this.layout || {}), paths: nextPaths })
    },
    addTable() {
      const nextTables = [...this.tables, {
        id: `t-${Date.now()}-${Math.floor(Math.random() * 1000)}`,
        label: '',
        seats: 2,
        x: 10,
        y: 10,
        w: 16,
        h: 14,
        rotation: 0
      }]
      this.updateLayout(nextTables)
    },
    removeTable(index) {
      const nextTables = this.tables.filter((_, i) => i !== index)
      this.updateLayout(nextTables)
    },
    removePath(index) {
      const nextPaths = this.paths.filter((_, i) => i !== index)
      this.updatePaths(nextPaths)
    },
    clamp(value, min, max) {
      return Math.min(max, Math.max(min, value))
    },
    tableStyle(table) {
      const x = this.clamp(Number(table.x) || 0, 0, 100)
      const y = this.clamp(Number(table.y) || 0, 0, 100)
      const w = this.clamp(Number(table.w) || 12, 4, 40)
      const h = this.clamp(Number(table.h) || 12, 4, 40)
      const rotation = Number(table.rotation) || 0
      return {
        left: `${x}%`,
        top: `${y}%`,
        width: `${w}%`,
        height: `${h}%`,
        transform: `rotate(${rotation}deg)`
      }
    },
    rotateTable(index, delta) {
      const nextTables = this.tables.map((t, i) => {
        if (i !== index) return t
        const rotation = Number(t.rotation) || 0
        return { ...t, rotation: this.normalizeRotation(rotation + delta) }
      })
      this.updateLayout(nextTables)
    },
    toggleDrawMode(mode) {
      this.drawMode = this.drawMode === mode ? null : mode
      this.drawState = null
      this.draftPath = []
      this.pathState = null
    },
    handleCanvasDown(event) {
      if (this.drawMode === 'table') {
        this.startDrawTable(event)
        return
      }
      if (this.drawMode === 'path') {
        this.addPathPoint(event)
      }
    },
    startDrawTable(event) {
      if (this.drawMode !== 'table') return
      if (event.target !== this.$refs.canvas) return
      const rect = this.$refs.canvas.getBoundingClientRect()
      const startX = event.clientX
      const startY = event.clientY
      const x = ((startX - rect.left) / rect.width) * 100
      const y = ((startY - rect.top) / rect.height) * 100
      const id = `t-${Date.now()}-${Math.floor(Math.random() * 1000)}`
      const newTable = { id, label: '', seats: 2, x, y, w: 8, h: 8, rotation: 0 }
      const nextTables = [...this.tables, newTable]
      this.updateLayout(nextTables)
      this.drawState = { id, startX, startY, rect }
      window.addEventListener('mousemove', this.onDrawMove)
      window.addEventListener('mouseup', this.onDrawEnd)
    },
    addPathPoint(event) {
      if (this.drawMode !== 'path') return
      if (event.target.closest('.layout-table')) return
      const rect = this.$refs.canvas.getBoundingClientRect()
      const x = this.clamp(((event.clientX - rect.left) / rect.width) * 100, 0, 100)
      const y = this.clamp(((event.clientY - rect.top) / rect.height) * 100, 0, 100)
      if (!this.pathState) {
        this.pathState = { rect, points: [{ x, y }], cursor: { x, y } }
      } else {
        this.pathState.points = [...this.pathState.points, { x, y }]
        this.pathState.cursor = { x, y }
      }
      this.refreshDraftPath()
    },
    updatePathCursor(event) {
      if (this.drawMode !== 'path') return
      if (!this.pathState) return
      const rect = this.$refs.canvas.getBoundingClientRect()
      const x = this.clamp(((event.clientX - rect.left) / rect.width) * 100, 0, 100)
      const y = this.clamp(((event.clientY - rect.top) / rect.height) * 100, 0, 100)
      this.pathState.cursor = { x, y }
      this.refreshDraftPath()
    },
    refreshDraftPath() {
      if (!this.pathState) {
        this.draftPath = []
        return
      }
      const points = [...this.pathState.points]
      if (this.pathState.cursor) {
        points.push(this.pathState.cursor)
      }
      this.draftPath = points
    },
    finishPath() {
      if (this.drawMode !== 'path') return
      if (!this.pathState || this.pathState.points.length < 2) {
        this.pathState = null
        this.draftPath = []
        return
      }
      const nextPaths = [...this.paths, { id: `p-${Date.now()}`, points: this.pathState.points }]
      this.updatePaths(nextPaths)
      this.pathState = null
      this.draftPath = []
    },
    onDrawMove(event) {
      if (!this.drawState) return
      const { rect, startX, startY, id } = this.drawState
      const endX = event.clientX
      const endY = event.clientY
      const x1 = ((startX - rect.left) / rect.width) * 100
      const y1 = ((startY - rect.top) / rect.height) * 100
      const x2 = ((endX - rect.left) / rect.width) * 100
      const y2 = ((endY - rect.top) / rect.height) * 100
      const x = this.clamp(Math.min(x1, x2), 0, 100)
      const y = this.clamp(Math.min(y1, y2), 0, 100)
      const w = this.clamp(Math.abs(x2 - x1), 4, 40)
      const h = this.clamp(Math.abs(y2 - y1), 4, 40)
      const nextTables = this.tables.map(t => (t.id === id ? { ...t, x, y, w, h } : t))
      this.updateLayout(nextTables)
    },
    onDrawEnd() {
      this.drawState = null
      window.removeEventListener('mousemove', this.onDrawMove)
      window.removeEventListener('mouseup', this.onDrawEnd)
    },
    startDrag(index, event) {
      if (this.drawMode) return
      const canvas = this.$refs.canvas
      if (!canvas) return
      const rect = canvas.getBoundingClientRect()
      const table = this.tables[index]
      this.dragState = {
        index,
        startX: event.clientX,
        startY: event.clientY,
        rect,
        origX: Number(table.x) || 0,
        origY: Number(table.y) || 0,
        w: Number(table.w) || 12,
        h: Number(table.h) || 12
      }
      window.addEventListener('mousemove', this.onDragMove)
      window.addEventListener('mouseup', this.onDragEnd)
    },
    onDragMove(event) {
      if (!this.dragState) return
      const { rect, startX, startY, origX, origY, w, h, index } = this.dragState
      const dx = ((event.clientX - startX) / rect.width) * 100
      const dy = ((event.clientY - startY) / rect.height) * 100
      const nextX = this.clamp(origX + dx, 0, 100 - w)
      const nextY = this.clamp(origY + dy, 0, 100 - h)
      const nextTables = this.tables.map((t, i) => {
        if (i !== index) return t
        const rotation = this.autoRotate ? this.rotationFromPosition(nextX, nextY, w, h) : t.rotation
        return { ...t, x: nextX, y: nextY, rotation }
      })
      this.updateLayout(nextTables)
    },
    onDragEnd() {
      this.dragState = null
      window.removeEventListener('mousemove', this.onDragMove)
      window.removeEventListener('mouseup', this.onDragEnd)
    },
    rotationFromPosition(x, y, w, h) {
      const cx = x + (w / 2)
      const cy = y + (h / 2)
      const dx = cx - 50
      const dy = cy - 50
      const angle = (Math.atan2(dy, dx) * 180) / Math.PI
      const rotation = angle + 90
      return this.normalizeRotation(rotation)
    },
    normalizeRotation(value) {
      let rotation = Number(value) || 0
      rotation = rotation % 360
      if (rotation < 0) rotation += 360
      return Math.round(rotation)
    },
    alignRotation(index) {
      const t = this.tables[index]
      if (!t) return
      const rotation = this.rotationFromPosition(Number(t.x) || 0, Number(t.y) || 0, Number(t.w) || 12, Number(t.h) || 12)
      const nextTables = this.tables.map((table, i) => (i === index ? { ...table, rotation } : table))
      this.updateLayout(nextTables)
    },
    alignAll() {
      const nextTables = this.tables.map(table => ({
        ...table,
        rotation: this.rotationFromPosition(Number(table.x) || 0, Number(table.y) || 0, Number(table.w) || 12, Number(table.h) || 12)
      }))
      this.updateLayout(nextTables)
    },
    formatPoints(points) {
      return (points || []).map(p => `${p.x},${p.y}`).join(' ')
    }
  },
  watch: {
    autoRotate(val) {
      if (val) this.alignAll()
    }
  },
  beforeUnmount() {
    window.removeEventListener('mousemove', this.onDragMove)
    window.removeEventListener('mouseup', this.onDragEnd)
    window.removeEventListener('mousemove', this.onDrawMove)
    window.removeEventListener('mouseup', this.onDrawEnd)
  }
}
</script>

<style scoped>
.restaurant-layout-editor {
  display: grid;
  gap: 16px;
}

.editor-toolbar {
  display: flex;
  align-items: center;
  gap: 12px;
}

.btn {
  background: linear-gradient(90deg, var(--color-admin-green) 0%, var(--color-admin-forest) 100%);
  color: #ffffff;
  border: 0;
  padding: 6px 12px;
  border-radius: 8px;
  font-weight: 600;
  font-size: 12px;
  cursor: pointer;
}

.btn-ghost {
  background: #ffffff;
  color: #374151;
  border: 1px solid #e5e7eb;
}

.btn-ghost.active {
  border-color: color-mix(in srgb, var(--color-admin-green) 70%, white);
  color: var(--color-admin-forest);
  background: color-mix(in srgb, var(--color-admin-green) 10%, white);
}

.toggle {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  font-size: 12px;
  color: #4b5563;
}

.hint {
  font-size: 12px;
  color: #6b7280;
}

.legend {
  display: inline-flex;
  align-items: center;
  gap: 10px;
  font-size: 12px;
  color: #6b7280;
}

.legend-item {
  display: inline-flex;
  align-items: center;
  gap: 6px;
}

.legend-dot {
  width: 10px;
  height: 10px;
  border-radius: 50%;
  display: inline-block;
}

.dot-table {
  background: var(--color-admin-green);
}

.dot-path {
  background: color-mix(in srgb, var(--color-admin-green) 70%, white);
}

.layout-canvas {
  position: relative;
  width: 100%;
  height: 360px;
  border-radius: 16px;
  border: 1px dashed rgba(55, 65, 81, 0.25);
  background-color: #0b1a11;
  background-size: cover;
  background-position: center;
  overflow: hidden;
}

.layout-paths {
  position: absolute;
  inset: 0;
  width: 100%;
  height: 100%;
  pointer-events: none;
}

.layout-path {
  fill: none;
  stroke: rgba(16, 185, 129, 0.7);
  stroke-width: 1;
  stroke-linecap: round;
  stroke-linejoin: round;
  stroke-dasharray: 2 1.5;
}

.layout-path--draft {
  stroke: rgba(16, 185, 129, 0.25);
}

.layout-table {
  position: absolute;
  border-radius: 12px;
  background: rgba(6, 30, 18, 0.7);
  border: 1px solid rgba(34, 197, 94, 0.4);
  color: #e2f7e8;
  display: flex;
  flex-direction: column;
  justify-content: center;
  gap: 4px;
  padding: 8px;
  cursor: grab;
  user-select: none;
  backdrop-filter: blur(6px);
  transform-origin: center;
}

.layout-table:active {
  cursor: grabbing;
}

.table-label {
  font-weight: 700;
  font-size: 12px;
}

.table-seats {
  font-size: 11px;
  color: rgba(209, 250, 229, 0.7);
}

.table-list {
  display: grid;
  gap: 10px;
}

.table-row {
  display: grid;
  grid-template-columns: repeat(6, minmax(0, 1fr)) auto auto auto auto;
  gap: 8px;
  align-items: center;
}

.input {
  border: 1px solid #e5e7eb;
  border-radius: 8px;
  padding: 6px 10px;
  font-size: 12px;
  background: #ffffff;
  color: #111827;
}

.link {
  background: none;
  border: none;
  color: var(--color-admin-forest);
  cursor: pointer;
  font-size: 12px;
}

.link.danger {
  color: #ef4444;
}

.path-list {
  display: grid;
  gap: 8px;
  margin-top: 8px;
}

.path-head {
  font-size: 12px;
  color: #6b7280;
  text-transform: uppercase;
  letter-spacing: 0.08em;
}

.path-row {
  display: flex;
  align-items: center;
  justify-content: space-between;
  font-size: 12px;
  color: #374151;
  border: 1px solid #e5e7eb;
  border-radius: 8px;
  padding: 6px 10px;
  background: #ffffff;
}
</style>

