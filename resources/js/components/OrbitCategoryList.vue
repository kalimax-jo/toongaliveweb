<template>
  <div class="category-list">
    <button
      v-for="item in items"
      :key="item.id || item.slug"
      type="button"
      class="category-card"
      @mouseenter="$emit('hover', item)"
      @focus="$emit('hover', item)"
    >
      <div class="category-avatar">
        <img v-if="item.image" :src="item.image" :alt="item.title || item.name" />
        <span v-else class="category-fallback">{{ initials(item.title || item.name) }}</span>
      </div>
      <div class="category-body">
        <div class="category-title">{{ item.title || item.name }}</div>
      </div>
    </button>
  </div>
</template>

<script>
export default {
  name: 'OrbitCategoryList',
  props: {
    items: { type: Array, default: () => [] }
  },
  methods: {
    initials(text) {
      if (!text) return '?'
      return text.trim().slice(0, 1).toUpperCase()
    }
  }
}
</script>

<style scoped>
.category-list {
  position: absolute;
  left: 4vw;
  top: 50%;
  transform: translateY(-50%);
  display: grid;
  gap: 14px;
  max-width: min(360px, 40vw);
  z-index: 6;
}

.category-card {
  display: inline-grid;
  grid-template-columns: 64px auto;
  align-items: center;
  gap: 12px;
  background: rgba(0, 0, 0, 0.45);
  border: 1px solid color-mix(in srgb, var(--orbit-color, #2cff5c) 35%, transparent);
  border-radius: 999px;
  padding: 6px 14px 6px 6px;
  backdrop-filter: blur(6px);
  transition: all 0.2s ease;
  cursor: pointer;
  text-align: left;
}

.category-avatar {
  width: 64px;
  height: 64px;
  border-radius: 999px;
  border: 2px solid var(--orbit-color, #2cff5c);
  box-shadow: 0 0 16px color-mix(in srgb, var(--orbit-color, #2cff5c) 55%, transparent);
  overflow: hidden;
  display: grid;
  place-items: center;
  background: rgba(0, 0, 0, 0.35);
}

.category-avatar img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.category-fallback {
  color: #e8ffe9;
  font-weight: 700;
}

.category-title {
  font-weight: 700;
  font-size: 14px;
  color: #f5fff5;
  white-space: nowrap;
}

.category-body {
  opacity: 0;
  max-width: 0;
  overflow: hidden;
  transition: all 0.2s ease;
}

.category-card:hover .category-body,
.category-card:focus .category-body {
  opacity: 1;
  max-width: 200px;
}

.category-card:hover,
.category-card:focus {
  border-color: color-mix(in srgb, var(--orbit-color, #2cff5c) 70%, transparent);
  box-shadow: 0 0 18px color-mix(in srgb, var(--orbit-color, #2cff5c) 35%, transparent);
}

@media (max-width: 900px) {
  .category-list {
    position: static;
    transform: none;
    max-width: 100%;
    padding: 0 20px;
  }

  .category-card {
    grid-template-columns: 56px auto;
  }
}
</style>
