<template>
  <div class="welcome-page">
    <section class="cards-hero" aria-hidden="false">
      <div class="cards-hero-inner">
        <div class="cards-hero-content">
          <h2 class="sr-only">Categories</h2>
          <div class="controls">
            <label for="wp-search" class="visually-hidden">Search categories</label>
            <div class="search">
              <input id="wp-search" v-model="query" @input="onSearch" placeholder="Search categories or products..."/>
              <button @click="onSearchClick" aria-label="Search">Search</button>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="category-grid" aria-live="polite">
      <div v-if="loading" class="grid">
        <div v-for="n in 8" :key="n" class="card skeleton">
          <div class="swatch"></div>
          <div class="meta">
            <div class="title"></div>
            <div class="desc"></div>
          </div>
        </div>
      </div>

      <div v-else class="grid">
        <div v-if="filtered.length === 0" class="empty">No categories found.</div>
        <a v-for="cat in filtered" :key="cat.id" :href="categoryUrl(cat)" class="card" :aria-label="`Open ${cat.name}`">
          <div class="swatch" :style="swatchStyle(cat)"></div>
          <div class="meta">
            <div class="title">{{ cat.name }}</div>
            <div class="desc">{{ cat.description || 'Explore offers and products in this category' }}</div>
          </div>
          <div class="badge" v-if="cat.product_count">{{ cat.product_count }} items</div>
        </a>
      </div>
    </section>
  </div>
</template>

<script>
import { ref, computed, onMounted } from 'vue'

export default {
  name: 'WelcomePage',
  props: {
    initial: { type: Array, default: () => [] }
  },
  setup(props) {
    const loading = ref(true)
    const categories = ref([])
    const query = ref('')

    function loadFromWindow() {
      try {
        const w = window.__INITIAL_CATEGORIES__
        if (Array.isArray(w) && w.length) {
          categories.value = w
          loading.value = false
          return true
        }
      } catch (e) {}
      return false
    }

    async function fetchCategories() {
      try {
        const res = await fetch('/api/categories/top')
        if (!res.ok) throw new Error('fetch error')
        const json = await res.json()
        categories.value = json.data || json
      } catch (e) {
        // fallback to prop
        categories.value = props.initial || []
      } finally {
        loading.value = false
      }
    }

    onMounted(() => {
      if (!loadFromWindow()) {
        if (props.initial && props.initial.length) {
          categories.value = props.initial
          loading.value = false
        } else {
          fetchCategories()
        }
      }
    })

    const filtered = computed(() => {
      const q = query.value.trim().toLowerCase()
      if (!q) return categories.value
      return categories.value.filter(c => (c.name||'').toLowerCase().includes(q) || (c.description||'').toLowerCase().includes(q))
    })

    function onSearch() {
      // live filtering handled by computed
    }

    function onSearchClick() {
      // no-op for now; could navigate to a search results page
    }

    function categoryUrl(cat) {
      return '/categories/' + (cat.slug || cat.id)
    }

    function swatchStyle(cat) {
      const c = (cat.color || '#E6F0FF')
      return { background: c }
    }

    return { loading, categories, query, filtered, onSearch, onSearchClick, categoryUrl, swatchStyle }
  }
}
</script>

<style scoped>
.welcome-page{max-width:1100px;margin:0 auto;padding:8px 20px 60px}
.cards-hero{padding:18px 0}
.cards-hero-inner{display:flex;align-items:center;justify-content:space-between}
.search{display:flex;gap:8px;width:100%}
.search input{flex:1;padding:12px;border-radius:10px;border:1px solid #e6eef9;background:#fbfeff}
.search button{background:#0f62fe;color:white;border:0;padding:10px 14px;border-radius:10px}
.category-grid{margin-top:22px}
.grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:14px}
.card{display:flex;align-items:center;gap:12px;padding:14px;border-radius:12px;border:1px solid #eef2ff;background:white;text-decoration:none;color:inherit;position:relative}
.card .swatch{width:56px;height:56px;border-radius:8px;flex:0 0 56px}
.card .meta{flex:1}
.card .title{font-weight:600;margin-bottom:6px}
.card .desc{color:#6b7280;font-size:13px}
.badge{position:absolute;right:12px;top:12px;background:#eef6ff;color:#064e8a;padding:6px 8px;border-radius:999px;font-size:12px}
.skeleton{animation: shimmer 1.2s linear infinite;background:linear-gradient(90deg,#f8fafc 25%,#eef2ff 50%,#f8fafc 75%)}
.skeleton .swatch{background:#eef2ff}
.sr-only{position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0}
.visually-hidden{position:absolute!important;height:1px;width:1px;overflow:hidden;clip:rect(1px,1px,1px,1px);white-space:nowrap}
@keyframes shimmer{0%{background-position:-200px 0}100%{background-position:200px 0}}
</style>
