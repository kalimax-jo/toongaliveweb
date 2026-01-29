<template>
  <component
    :is="href ? 'a' : 'div'"
    class="experience-card"
    :class="variantClass"
    :href="href || null"
  >
    <div class="experience-card__media" :style="mediaStyle">
      <img v-if="image" :src="image" :alt="title" loading="lazy" />
    </div>
    <div class="experience-card__body">
      <div class="experience-card__title">{{ title }}</div>
      <div v-if="subtitle" class="experience-card__subtitle">{{ subtitle }}</div>
    </div>
    <div v-if="badge" class="experience-card__badge">{{ badge }}</div>
  </component>
</template>

<script>
export default {
  name: 'ExperienceCard',
  props: {
    title: { type: String, default: '' },
    subtitle: { type: String, default: '' },
    image: { type: String, default: '' },
    badge: { type: String, default: '' },
    variant: { type: String, default: 'square' },
    href: { type: String, default: '' }
  },
  computed: {
    variantClass() {
      return this.variant ? `experience-card--${this.variant}` : ''
    },
    mediaStyle() {
      if (this.image) return {}
      return {
        background:
          'linear-gradient(135deg, rgba(253, 224, 71, 0.22), rgba(168, 85, 247, 0.2))'
      }
    }
  }
}
</script>

<style scoped>
.experience-card{
  position:relative;
  width:var(--card-size, 160px);
  height:var(--card-size, 160px);
  border-radius:var(--card-radius, 26px);
  background:rgba(12, 12, 12, 0.85);
  border:1px solid rgba(255, 255, 255, 0.08);
  box-shadow:0 18px 40px rgba(0,0,0,0.6);
  overflow:hidden;
  display:flex;
  align-items:flex-end;
  justify-content:flex-start;
  padding:10px;
  text-decoration:none;
  color:inherit;
}

.experience-card__media{
  position:absolute;
  inset:0;
  background:#151515;
}

.experience-card__media img{
  width:100%;
  height:100%;
  object-fit:cover;
  display:block;
}

.experience-card__body{
  position:relative;
  z-index:1;
  padding:6px 8px;
  border-radius:12px;
  background:rgba(0,0,0,0.55);
  color:#f8fafc;
  font-size:11px;
  line-height:1.3;
}

.experience-card__title{
  font-weight:700;
}

.experience-card__subtitle{
  color:#cbd5e1;
  font-size:10px;
}

.experience-card__badge{
  position:absolute;
  right:10px;
  top:10px;
  padding:4px 8px;
  border-radius:999px;
  background:rgba(255, 255, 255, 0.12);
  color:#f8fafc;
  font-size:9px;
  letter-spacing:0.08em;
  text-transform:uppercase;
}

.experience-card--tilt-left{ transform: rotate(-8deg); }
.experience-card--tilt-right{ transform: rotate(8deg); }
.experience-card--round{ border-radius:calc(var(--card-radius, 26px) + 6px); }
@media (max-width: 900px){
  .experience-card__body{ font-size:10px; }
  .experience-card__subtitle{ font-size:9px; }
}
</style>
