<template>
  <section ref="landingEl" class="experience-landing">
    <div class="glow-effect"></div>

    <div class="experience-hero">
      <div class="float-layer">
        <ExperienceCard
          v-for="(card, index) in cards"
          :key="card.key"
          :title="card.title"
          :subtitle="card.subtitle"
          :image="card.image"
          :badge="card.badge"
          :variant="card.variant"
          :href="cardHasBadge(card.badge) ? '/categories/experience' : ''"
          :class="['float-card', `float-card--${index + 1}`]"
          :style="{ '--delay': `${index * 0.1}s` }"
        />
      </div>

      <div class="experience-content">
        <h1 class="hero-title">
          <span class="reveal-text">Music's</span>
          <span class="reveal-text">Social Media</span>
        </h1>
        <p class="hero-subtitle">
          Creators deserve better. Fans deserve more.<br />
          JoyJam is built for both.
        </p>
        <div class="cta-wrapper">
          <button class="hero-cta" type="button">Join the waitlist</button>
        </div>
      </div>
    </div>
  </section>
</template>

<script>
import ExperienceCard from '../../../components/ExperienceCard.vue'

export default {
  name: 'ExperienceLanding',
  components: { ExperienceCard },
  data() {
    return {
      cards: [],
      linkedBadgeName: 'club'
    }
  },
  mounted() {
    this.loadCards()
    this.updateLayoutVars()
    window.addEventListener('resize', this.updateLayoutVars)
  },
  beforeUnmount() {
    window.removeEventListener('resize', this.updateLayoutVars)
  },
  methods: {
    cardHasBadge(badge) {
      if (!badge) return false
      return String(badge).trim().toLowerCase() === this.linkedBadgeName
    },
    updateLayoutVars() {
      const el = this.$refs.landingEl
      if (!el) return
      const w = window.innerWidth || 1200
      const cardSize = Math.round(Math.max(160, Math.min(260, w * 0.16)))
      el.style.setProperty('--card-size', `${cardSize}px`)
    },
    async loadCards() {
      const fallback = [
        { key: '1', image: '', variant: 'tilt-left' },
        { key: '2', image: '', variant: 'tilt-left' },
        { key: '3', image: '', variant: 'tilt-left' },
        { key: '4', title: 'LoraJason', subtitle: 'You are the inspiration', image: '', variant: 'center-ui' },
        { key: '5', image: '', variant: 'tilt-right' },
        { key: '6', image: '', variant: 'tilt-right' },
        { key: '7', image: '', variant: 'tilt-right' }
      ]

      try {
        const res = await fetch('/api/public/experience-landing', { headers: { Accept: 'application/json' } })
        if (!res.ok) {
          this.cards = fallback
          return
        }
        const data = await res.json()
        const cards = Array.isArray(data?.cards) ? data.cards : []
        if (!cards.length) {
          this.cards = fallback
          return
        }
        this.cards = cards.slice(0, 7).map((card, idx) => {
          const items = Array.isArray(card.items) ? card.items : []
          const first = items[0] || {}
          const title = idx === 3 ? (card.title || first.caption || 'LoraJason') : ''
          const subtitle = idx === 3 ? (card.title && first.caption ? first.caption : 'You are the inspiration') : ''
          return {
            key: String(card.key || idx),
            title,
            subtitle,
            image: first.image || '',
            badge: card.badge || '',
            variant: idx < 3 ? 'tilt-left' : (idx === 3 ? 'center-ui' : 'tilt-right')
          }
        })
      } catch (_) {
        this.cards = fallback
      }
    }
  }
}
</script>

<style scoped>
.experience-landing {
  min-height: 100vh;
  background: #000;
  display: flex;
  align-items: center;
  justify-content: center;
  overflow: hidden;
  position: relative;
  color: #fff;
  --card-size: 220px;
}

.glow-effect {
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  width: 100vw;
  height: 100vh;
  background: radial-gradient(circle at 50% 40%, rgba(255, 255, 255, 0.05) 0%, transparent 60%);
  pointer-events: none;
}

.experience-hero {
  width: 100%;
  max-width: 1400px;
  height: 90vh;
  position: relative;
  display: flex;
  flex-direction: column;
  justify-content: flex-end;
  align-items: center;
  padding-bottom: 4vh;
}

.float-layer {
  position: absolute;
  inset: 0;
  pointer-events: none;
}

.float-card {
  position: absolute;
  width: var(--card-size);
  aspect-ratio: 0.9 / 1;
  border-radius: 32px;
  background: #1a1a1a;
  box-shadow: 0 30px 60px rgba(0,0,0,0.8);
  opacity: 0;
  animation: cardEntrance 0.8s cubic-bezier(0.2, 0.8, 0.2, 1) forwards,
             floatAmbient 4s ease-in-out infinite alternate;
  animation-delay: var(--delay), calc(var(--delay) + 0.8s);
  border: 1px solid rgba(255, 255, 255, 0.08);
  transition: transform 0.35s ease, box-shadow 0.35s ease, filter 0.35s ease, border-color 0.35s ease;
  pointer-events: auto;
}

.float-card::after {
  content: '';
  position: absolute;
  inset: 0;
  border-radius: inherit;
  border: 2px solid rgba(255, 255, 255, 0.04);
  opacity: 0;
  transition: opacity 0.35s ease;
  pointer-events: none;
}

.float-card--1 { left: 5%;  top: 42%; --rot: -25deg; }
.float-card--2 { left: 15%; top: 20%; --rot: -15deg; }
.float-card--3 { left: 30%; top: 6%;  --rot: -5deg; }
.float-card--4 {
  left: 50%;
  top: 2%;
  transform: translateX(-50%) scale(1.15);
  z-index: 10;
  opacity: 0;
  animation: centerEntrance 0.8s cubic-bezier(0.2, 0.8, 0.2, 1) forwards;
  background: #e8dff5;
}
.float-card--5 { right: 30%; top: 6%;  --rot: 5deg; }
.float-card--6 { right: 15%; top: 20%; --rot: 15deg; }
.float-card--7 { right: 5%;  top: 42%; --rot: 25deg; }

.float-card:hover {
  z-index: 20;
  transform: translateY(-24px) rotate(var(--rot)) scale(1.22);
  box-shadow: 0 40px 90px rgba(0,0,0,0.9), 0 0 22px rgba(255, 255, 255, 0.06);
  filter: brightness(1.12) saturate(1.2);
  border-color: rgba(255, 255, 255, 0.25);
}

.float-card:hover::after {
  opacity: 1;
}

.experience-content {
  text-align: center;
  z-index: 20;
  max-width: 800px;
  margin-top: 58vh;
}

.hero-title {
  font-size: clamp(36px, 7.2vw, 90px);
  font-weight: 800;
  line-height: 0.85;
  letter-spacing: -0.05em;
  margin-bottom: 24px;
  color: #fff;
}

.reveal-text {
  display: block;
  opacity: 0;
  transform: translateY(30px);
  animation: textReveal 0.6s ease-out forwards;
}

.hero-title span:nth-child(2) { animation-delay: 0.2s; }

.hero-subtitle {
  font-size: clamp(14px, 1.6vw, 18px);
  color: #888;
  margin-bottom: 46px;
  font-weight: 500;
  opacity: 0;
  animation: fadeIn 1s ease-out 0.5s forwards;
}

.hero-cta {
  background: rgba(255,255,255,0.03);
  color: #fff;
  border: 1px solid rgba(255,255,255,0.2);
  padding: 16px 40px;
  border-radius: 100px;
  font-size: 16px;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.hero-cta:hover {
  background: #fff;
  color: #000;
  transform: scale(1.05);
}

@keyframes cardEntrance {
  from { opacity: 0; transform: translateY(100px) rotate(0deg); }
  to { opacity: 1; transform: translateY(0) rotate(var(--rot)); }
}

@keyframes centerEntrance {
  from { opacity: 0; transform: translate(-50%, 100px) scale(1.15); }
  to { opacity: 1; transform: translate(-50%, 0) scale(1.15); }
}

@keyframes textReveal {
  to { opacity: 1; transform: translateY(0); }
}

@keyframes fadeIn { to { opacity: 1; } }

@keyframes floatAmbient {
  from { transform: translateY(0) rotate(var(--rot)); }
  to { transform: translateY(-15px) rotate(var(--rot)); }
}

@media (max-width: 1024px) {
  .float-card--1, .float-card--7 { display: none; }
  .experience-hero { height: 80vh; }
  .experience-content { margin-top: 22vh; }
}

@media (max-width: 640px) {
  .float-card--2, .float-card--6 { display: none; }
  .float-card { --card-size: 140px; }
  .hero-title { font-size: 46px; }
}
</style>
