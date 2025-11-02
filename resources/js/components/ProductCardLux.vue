<template>
  <article
    @click="handleRootClick"
    tabindex="0"
    role="group"
    :aria-label="`Product: ${product.name}${isOut ? ' (Out of Stock)' : ''}`"
    class="relative flex flex-col overflow-hidden rounded-2xl border shadow-sm hover:shadow-lg transition-all duration-300 cursor-pointer select-none outline-none focus-visible:ring-2 focus-visible:ring-offset-0"
    :class="[{ 'opacity-60': isOut }, rootClass]"
    :style="rootStyle"
    @focus="applyFocus"
    @blur="removeFocus"
  >
    <!-- Discount badge -->
    <div v-if="hasDiscount" class="absolute top-2 right-2 z-10">
      <span class="inline-flex rounded-full px-2 py-0.5 text-[10px] font-medium"
            :style="{ background: GOLD_GRADIENT, color: '#121212', boxShadow: '0 2px 4px rgba(0,0,0,0.4)' }">
        -{{ activeDiscount }}%
      </span>
    </div>

    <!-- Image area -->
    <div :class="['relative w-full', isCompact ? 'h-32' : 'h-44']"
         :style="imageWrapStyle">
      <img
        :src="product.featured_image_url || product.image || '/placeholder.png'"
        :alt="product.name"
        loading="lazy"
        @error="onImgError"
        class="h-full w-full object-contain object-center p-2 transition-transform duration-500 group-hover:scale-105"
      />
      <div v-if="isOut"
           class="absolute inset-0 flex items-center justify-center bg-black/50 text-sm font-medium text-gray-200 backdrop-blur-sm">
        Out of Stock
      </div>
      <div class="pointer-events-none absolute inset-0"
           :style="{ background: 'linear-gradient(to top, rgba(0,0,0,0.35), rgba(0,0,0,0) 60%)' }"/>
    </div>

    <!-- Content -->
    <div :class="['flex flex-col gap-2', isCompact ? 'p-2' : 'p-3']">
      <!-- Title & Brand -->
      <div class="flex items-center gap-2">
        <h3 :class="['truncate font-semibold', isCompact ? 'text-[12px]' : 'text-sm']"
            :style="{ color: TEXT_PRIMARY }"
            :title="product.name">
          {{ product.name }}
        </h3>
        <template v-if="brand">
          <span class="h-1 w-1 rounded-full" :style="{ backgroundColor: 'rgba(212,175,55,0.55)' }"/>
          <span :class="['truncate max-w-[70px]', isCompact ? 'text-[11px]' : 'text-xs']" :style="{ color: TEXT_MUTED }">
            {{ brand }}
          </span>
        </template>
      </div>

      <!-- Price -->
      <div class="flex items-end gap-2">
        <span v-if="hasDiscount" :class="[isCompact ? 'text-[11px]' : 'text-xs']" class="line-through" style="color:#3d3d3d">
          {{ formatRwf(product.price) }}
        </span>
        <span :class="['font-bold', isCompact ? 'text-[13px]' : 'text-sm']"
              :style="{ background: GOLD_GRADIENT, WebkitBackgroundClip: 'text', color: 'transparent', textShadow: '0 1px 2px rgba(0,0,0,0.5)' }">
          {{ formatRwf(discounted) }}
        </span>
      </div>

      <!-- Estimated reward -->
      <div :class="[isCompact ? 'text-[10px]' : 'text-[11px]']" :style="{ color: TEXT_MUTED }">
        <span v-if="product.can_have_miles && product.miles_reward">
          Est. Reward: {{ numberFmt(product.miles_reward) }} miles
        </span>
      </div>

      <!-- Actions -->
      <div class="mt-1 flex gap-2">
        <!-- Add to Cart button triggers form submit -->
        <button type="button"
                :disabled="isOut"
                @click.stop="submitAdd()"
                :class="['flex-1 inline-flex items-center justify-center gap-1 rounded-md border font-medium transition-colors disabled:cursor-not-allowed disabled:opacity-40', isCompact ? 'px-2 py-1 text-[11px]' : 'px-2 py-1.5 text-xs']"
                :style="{
                  borderColor: 'rgba(212,175,55,0.25)',
                  background: 'linear-gradient(135deg, rgba(212,175,55,0.12), rgba(212,175,55,0.04))',
                  color: GOLD_HEX
                }"
                @mouseenter="(e)=> e.currentTarget.style.backgroundColor='rgba(212,175,55,0.20)'"
                @mouseleave="(e)=> e.currentTarget.style.backgroundColor='transparent'">
          <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
          Cart
        </button>

        <!-- Buy button triggers form submit -->
        <button type="button"
                :disabled="isOut"
                @click.stop="submitBuy()"
                :class="['flex-1 inline-flex items-center justify-center gap-1 rounded-md font-semibold transition-colors disabled:cursor-not-allowed disabled:opacity-40', isCompact ? 'px-2 py-1 text-[11px]' : 'px-2 py-1.5 text-xs']"
                :style="{ background: GOLD_GRADIENT, color: '#121212', boxShadow: '0 4px 18px -4px rgba(212,175,55,0.35)' }"
                @mouseenter="(e)=> e.currentTarget.style.filter='brightness(1.12)'"
                @mouseleave="(e)=> e.currentTarget.style.filter='brightness(1)'">
          <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 6h15l-1.5 9H7.5L6 6z"/><circle cx="9" cy="20" r="1"/><circle cx="18" cy="20" r="1"/></svg>
          Buy
        </button>

        <!-- Hidden forms for graceful server handling -->
        <form ref="addForm" :action="cartAddUrl" method="POST" class="hidden">
          <input type="hidden" name="_token" :value="csrf">
          <input type="hidden" name="product_id" :value="product.id">
          <input type="hidden" name="quantity" value="1">
        </form>
        <form ref="buyForm" :action="cartBuyUrl" method="POST" class="hidden">
          <input type="hidden" name="_token" :value="csrf">
          <input type="hidden" name="product_id" :value="product.id">
          <input type="hidden" name="quantity" value="1">
        </form>
      </div>
    </div>
  </article>
</template>

<script>
export default {
  name: 'ProductCardLux',
  props: {
    product: { type: Object, required: true },
    index: { type: Number, default: 0 },
    withEnterAnimation: { type: Boolean, default: true },
    variant: { type: String, default: 'default' },
    activeDiscount: { type: Number, default: 0 },
    cartAddUrl: { type: String, required: true },
    cartBuyUrl: { type: String, required: true },
    rootClass: { type: [String, Array, Object], default: '' }
  },
  data() {
    return {
      GOLD_HEX: '#d4af37',
      GOLD_GRADIENT: 'linear-gradient(135deg,#d4af37,#b8942c)',
      SURFACE_BG: '#0b0b0b',
      SURFACE_ELEVATED: '#181818',
      BORDER_SOFT: 'rgba(212,175,55,0.18)',
      TEXT_PRIMARY: '#f5f5f5',
      TEXT_MUTED: '#b5b5b5',
      placeholderShown: false,
      suppressClickUntil: 0
    }
  },
  computed: {
    isCompact() { return this.variant === 'compact' },
    hasDiscount() { return Number(this.activeDiscount) > 0 },
    discounted() {
      const amount = Number(this.product.price || this.product.amount || 0)
      return this.hasDiscount ? Math.max(0, amount - (amount * this.activeDiscount) / 100) : amount
    },
    isOut() {
      const status = (this.product.status || '').toLowerCase()
      const qty = this.product.stock_quantity
      return status === 'out of stock' || status === 'out' || status === 'soldout' || qty === 0
    },
    brand() {
      return this.product.brand || this.product.vendor_name || ''
    },
    rootStyle() {
      return {
        background: `linear-gradient(150deg, ${this.SURFACE_BG} 0%, ${this.SURFACE_ELEVATED} 100%)`,
        borderColor: this.BORDER_SOFT,
        boxShadow: '0 4px 32px -6px rgba(0,0,0,0.55), 0 0 0 1px rgba(212,175,55,0.05)',
        backdropFilter: 'blur(10px) saturate(140%)',
        WebkitBackdropFilter: 'blur(10px) saturate(140%)'
      }
    },
    imageWrapStyle() {
      return {
        background: 'linear-gradient(145deg,#101010 0%,#141414 60%)',
        backgroundImage: 'radial-gradient(circle at 25% 25%, rgba(212,175,55,0.15) 0%, transparent 55%), radial-gradient(circle at 75% 75%, rgba(84,12,24,0.25) 0%, transparent 55%)'
      }
    },
    csrf() {
      const el = document.head.querySelector('meta[name="csrf-token"]')
      return el ? el.content : ''
    }
  },
  methods: {
    formatRwf(val) {
      const n = Number(val || 0)
      return 'Rwf ' + n.toLocaleString()
    },
    numberFmt(val) {
      const n = Number(val || 0)
      return n.toLocaleString()
    },
    onImgError(e) {
      const el = e.target
      if (!el.src || el.src.endsWith('/placeholder.png')) return
      el.src = '/placeholder.png'
    },
    handleRootClick(evt) {
      if (Date.now() < this.suppressClickUntil) return
      const target = evt.target
      // ignore interactive
      if (target.closest && target.closest('button, a, input, select, textarea, [data-interactive]')) return
      // Future: emit event to view details
    },
    applyFocus(e) {
      e.currentTarget.style.boxShadow = `0 0 0 2px ${this.GOLD_HEX}55, 0 0 0 4px rgba(0,0,0,0.4)`
    },
    removeFocus(e) {
      e.currentTarget.style.boxShadow = '0 0 0 0 transparent'
    },
    submitAdd() {
      this.$refs.addForm && this.$refs.addForm.submit()
    },
    submitBuy() {
      this.$refs.buyForm && this.$refs.buyForm.submit()
    }
  }
}
</script>

<style scoped>
/* Hover lift */
article:hover { transform: translateY(-6px) scale(1.02); }
article:active { transform: scale(0.985); }
</style>
