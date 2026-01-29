
<template>
  <div class="page welcome-page">
    <header id="site-header" class="site-header" :class="{ scrolled: headerScrolled }" role="banner">
      <div class="container header-inner">
        <a class="logo-wrap" href="/" title="Toonga - Save While Spending">
          <div class="logo-badge">
            <img :src="siteLogoUrl" alt="Toonga logo" width="20" height="20" />
            <span class="logo-dot" aria-hidden="true"></span>
          </div>
          <div class="logo-text">
            <div class="logo-title">Toonga</div>
            <div class="logo-sub">Save While Spending</div>
          </div>
        </a>

        <div class="spacer"></div>

        <nav class="header-actions">
          <div id="cat-dropdown" class="dropdown" :class="{ open: dropdowns.cat }" data-dropdown>
            <button
              id="cat-toggle"
              class="hbtn"
              aria-haspopup="menu"
              :aria-expanded="dropdowns.cat ? 'true' : 'false'"
              @click.stop="toggleDropdown('cat')"
            >
              <span id="cat-label" class="truncate">{{ selectedCategoryLabel }}</span>
              <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                <path d="M6 9l6 6 6-6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
              </svg>
            </button>
            <div class="dropdown-panel" :aria-hidden="dropdowns.cat ? 'false' : 'true'">
              <div class="dropdown-head">
                <div class="dropdown-head-title">Categories</div>
                <div class="dropdown-muted">Choose a category</div>
              </div>
              <div id="cat-items" class="dropdown-list">
                <a
                  v-for="item in displayCategories"
                  :key="item.slug || item.name"
                  class="dropdown-item"
                  :href="categoryHref(item)"
                  @click.prevent="selectCategory(item)"
                >
                  {{ item.name || item.title || item.slug }}
                </a>
              </div>
            </div>
          </div>

          <div id="rewards-dropdown" class="dropdown" :class="{ open: dropdowns.rewards }" data-dropdown>
            <button
              id="rewards-toggle"
              class="hbtn"
              aria-haspopup="menu"
              :aria-expanded="dropdowns.rewards ? 'true' : 'false'"
              title="Special offers"
              @click.stop="toggleDropdown('rewards')"
            >
              <i class="fa-solid fa-gift icon" aria-hidden="true"></i>
              <span v-if="rewardsCount > 0" id="rewards-badge" class="badge">{{ rewardsCount }}</span>
              <span>Offers</span>
            </button>
            <div id="rewards-panel" class="dropdown-panel" :aria-hidden="dropdowns.rewards ? 'false' : 'true'" style="min-width:260px">
              <div class="dropdown-head">
                <div class="dropdown-head-title">Special Offers</div>
                <div class="dropdown-muted">Redeem using your miles</div>
              </div>
              <div id="rewards-list" style="padding:6px">
                <template v-if="rewards.length">
                  <a
                    v-for="offer in rewards"
                    :key="offer.key"
                    class="dropdown-item"
                    :href="offer.url"
                  >
                    {{ offer.title }}
                  </a>
                </template>
                <div v-else class="dropdown-item" style="cursor:default;opacity:0.6">No offers available right now.</div>
              </div>
              <div style="padding:8px 10px;text-align:right">
                <button id="rewards-close" class="hbtn" style="background:transparent;border:0;padding:8px 10px" @click.stop="closeDropdown('rewards')">Close</button>
              </div>
            </div>
          </div>

          <a class="hbtn cart-link" :href="cartUrl" title="Cart" aria-label="Cart">
            <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
              <circle cx="9" cy="21" r="1" />
              <circle cx="20" cy="21" r="1" />
              <path d="M1 1h4l2.68 12.39a2 2 0 002 1.61h7.72a2 2 0 002-1.61L21 6H6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
            <span>Cart</span>
            <span v-if="cartCount > 0" class="badge-count" aria-live="polite">{{ cartCount > 99 ? '99' : cartCount }}</span>
          </a>

          <div id="contact-dropdown" class="dropdown" :class="{ open: dropdowns.contact }" data-dropdown style="margin:0 8px;">
            <button
              id="contact-toggle"
              class="hbtn small"
              aria-haspopup="menu"
              :aria-expanded="dropdowns.contact ? 'true' : 'false'"
              title="Contact & Apps"
              style="background:#000; color:#e8eef1;"
              @click.stop="toggleDropdown('contact')"
            >
              <span style="margin-left:6px;font-weight:600;">Contact & Apps</span>
            </button>
            <div class="dropdown-panel" :aria-hidden="dropdowns.contact ? 'false' : 'true'" style="min-width:180px;">
              <div class="dropdown-head">
                <div class="dropdown-head-title">Contact & Apps</div>
              </div>
              <div style="padding:6px;display:flex;flex-direction:column;gap:6px;">
                <a class="dropdown-item" style="gap:4px;" :href="supportUrl" title="Help & Support" aria-label="Help & Support">
                  <i class="fa-solid fa-life-ring"></i> Help & Support
                </a>
                <a class="dropdown-item" style="gap:4px;" href="https://apps.apple.com/app/toonga" title="App Store" aria-label="App Store">
                  <i class="fa-brands fa-apple"></i> App Store
                </a>
                <a class="dropdown-item" style="gap:4px;" href="https://play.google.com/store/apps" title="Google Play" aria-label="Google Play">
                  <i class="fa-brands fa-google-play"></i> Google Play
                </a>
                <div style="height:1px;background:rgba(243,185,58,0.18);margin:6px 0;"></div>
                <a class="dropdown-item" style="gap:4px;" :href="teamAccessUrl" title="Team Member Access" aria-label="Team Member Access">
                  <i class="fa-solid fa-users"></i> Team Member Access
                </a>
              </div>
            </div>
          </div>

          <a v-if="isGuest" :href="loginUrl" class="hbtn" title="Sign In">
            <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
              <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2" stroke-width="2" stroke-linecap="round" />
              <circle cx="12" cy="7" r="4" stroke-width="2" />
            </svg>
            <span>Sign In</span>
          </a>
          <div v-else id="user-dropdown" class="dropdown" :class="{ open: dropdowns.user }" data-dropdown>
            <button
              id="user-toggle"
              class="hbtn"
              aria-haspopup="menu"
              :aria-expanded="dropdowns.user ? 'true' : 'false'"
              title="Account"
              @click.stop="toggleDropdown('user')"
            >
              <span class="user-initial">{{ userInitial }}</span>
              <span class="truncate">{{ userName || 'Account' }}</span>
              <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                <path d="M6 9l6 6 6-6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
              </svg>
            </button>
            <div class="dropdown-panel" :aria-hidden="dropdowns.user ? 'false' : 'true'" style="min-width:220px">
              <div class="dropdown-head">
                <div class="dropdown-head-title">Signed in</div>
                <div class="dropdown-muted truncate" style="max-width:180px;">{{ userEmail }}</div>
              </div>
              <div style="padding:6px">
                <a class="dropdown-item" href="/account">My Account</a>
                <form id="logout-form" method="POST" :action="logoutUrl">
                  <input type="hidden" name="_token" :value="csrfToken" />
                  <button type="submit" class="dropdown-item">Logout</button>
                </form>
              </div>
            </div>
          </div>
        </nav>
      </div>
    </header>
    <main>
      <section class="hero" role="region" aria-label="Hero">
        <div class="hero__bg" aria-hidden="true"></div>

        <div class="container hero-content">
          <div class="hero-layout">
            <div class="hero-left">
              <div class="phones-wrap" :class="{ loaded: phonesLoaded }">
                <div class="phone-showcase">
                  <div
                    v-for="(cat, index) in phoneCategories"
                    :key="phoneKey(cat, index)"
                    :class="phoneClass(index)"
                    :style="phoneStyle(index)"
                    @mouseenter="bringPhoneForward"
                    @mouseleave="resetPhoneZ"
                    @click="ripplePhone"
                  >
                    <div class="phone-screen">
                      <div class="dynamic-island">
                        <div class="island-dot"></div>
                        <div class="island-camera"></div>
                      </div>
                      <div class="status-bar">
                        <div class="status-left"><i class="fa-solid fa-arrow-left"></i><span>{{ cat.name }}</span></div>
                        <div class="status-right"><i class="fa-solid fa-search"></i><i class="fa-solid fa-shopping-bag"></i></div>
                      </div>
                      <div class="screen-content">
                        <a class="screen-bg-link" :href="categoryHref(cat)" :aria-label="'Open ' + cat.name">
                          <div class="screen-bg-wrap">
                            <img class="screen-bg" :src="resolveCategoryImage(cat)" :alt="cat.name" />
                          </div>
                        </a>
                        <div class="bottom-nav">
                          <div class="nav-item" :class="{ active: index === 0 }"><i class="fa-solid fa-home"></i><span>Home</span></div>
                          <a class="nav-item nav-fire" :class="{ active: index === 1 }" :href="categoryHref(cat)" :aria-label="'Open ' + cat.name">
                            <i class="fa-solid fa-fire"></i><span>Trending</span>
                          </a>
                          <div class="nav-item" :class="{ active: index === 2 }"><i class="fa-solid fa-star"></i><span>Premium</span></div>
                          <div class="nav-item" :class="{ active: index === 3 }"><i class="fa-solid fa-user"></i><span>Profile</span></div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="hero-right">
              <div class="eyebrow" id="hero-eyebrow">DOWNLOAD THE APP</div>
              <h1 id="hero-title"><span class="highlight">SAVE</span> <span class="hero-title-sub">WHILE SPENDING</span></h1>
              <p class="lead" id="hero-lead">Unlock nightlife, premium offers, and instant rewards with our native app experience built for Kigali.</p>
              <div class="hero-rating" aria-label="Trusted by nightlife lovers in Kigali">
                <div class="hero-stars" aria-hidden="true">
                  <i class="fa-solid fa-star"></i>
                  <i class="fa-solid fa-star"></i>
                  <i class="fa-solid fa-star"></i>
                  <i class="fa-solid fa-star"></i>
                  <i class="fa-solid fa-star"></i>
                </div>
                <span>Trusted by nightlife lovers in Kigali</span>
              </div>
              
              <ul class="hero-benefits">
                <li><i class="fa-solid fa-check-circle"></i>Earn and redeem Toonga Miles automatically on every purchase.</li>
                <li><i class="fa-solid fa-check-circle"></i>Pay securely with Toonga Pay and track deliveries in real time.</li>
                <li><i class="fa-solid fa-check-circle"></i>Unlock priority access to limited events, drops, and flash deals.</li>
              </ul>
              <div class="hero-downloads">
                <div class="store-buttons">
                  <a href="https://apps.apple.com/app/toonga" target="_blank" rel="noopener noreferrer" aria-label="Download Toonga on the App Store">
                    <img src="https://developer.apple.com/assets/elements/badges/download-on-the-app-store.svg" alt="Download on the App Store" style="height: 40px;" />
                  </a>
                  <a href="https://play.google.com/store/apps" target="_blank" rel="noopener noreferrer" aria-label="Get Toonga on Google Play">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/7/78/Google_Play_Store_badge_EN.svg" alt="Get it on Google Play" style="height: 40px;" />
                  </a>
                </div>
                <p class="hero-disclaimer">Available on iOS & Android</p>
              </div>
            </div>
          </div>
        </div>
      </section>
    </main>

    <button id="toongaFab" class="toonga-fab" type="button" @click="openPayModal" aria-haspopup="dialog" aria-controls="toongaPayModal">
      <img class="logo" :src="siteLogoUrl" alt="Toonga" width="20" height="20" />
      <span>Pay with Toonga</span>
    </button>

    <div id="toongaPayModal" class="toonga-modal" :class="{ open: payModalOpen }" role="dialog" aria-modal="true" aria-labelledby="toongaModalTitle">
      <div class="toonga-modal__backdrop" @click="closePayModal"></div>
      <div class="toonga-modal__card">
        <div class="toonga-modal__head">
          <img :src="siteLogoUrl" alt="" width="22" height="22" style="border-radius:6px" />
          <div id="toongaModalTitle" class="toonga-modal__title">Pay with Toonga</div>
          <button class="toonga-close" title="Close" type="button" @click="closePayModal">&times;</button>
        </div>
        <form id="toongaPayForm" class="toonga-form" @submit.prevent="submitPayment">
          <input type="hidden" name="_token" :value="csrfToken" />

          <div v-if="payStep === 1" class="toonga-step">
            <div class="toonga-field">
              <label class="toonga-label" for="toongaVendor">Vendor</label>
              <select id="toongaVendor" v-model="payForm.vendorId" class="toonga-select" required>
                <option value="" disabled>Select a vendor</option>
                <option v-for="vendor in vendors" :key="vendor.id" :value="vendor.id">
                  {{ vendor.name }}
                </option>
              </select>
            </div>
            <div class="toonga-field">
              <label class="toonga-label" for="toongaAmount">Amount ({{ momoCurrency }})</label>
              <input id="toongaAmount" v-model.trim="payForm.amount" class="toonga-input" type="number" min="100" step="1" placeholder="e.g. 5000" required />
            </div>
            <div class="toonga-field">
              <label class="toonga-label">Payment Method</label>
              <label class="toonga-radio">
                <input type="radio" value="mobile_money" v-model="payForm.paymentMethod" />
                Mobile Money (MoMo)
              </label>
            </div>
            <div class="toonga-field" v-if="payForm.paymentMethod === 'mobile_money'">
              <label class="toonga-label" for="toongaMsisdn">Mobile Number (MoMo)</label>
              <input id="toongaMsisdn" v-model.trim="payForm.msisdn" class="toonga-input" type="tel" placeholder="e.g. 2507XXXXXXXX" />
            </div>
            <div class="toonga-field">
              <label class="toonga-label" for="toongaNote">Note (optional)</label>
              <textarea id="toongaNote" v-model.trim="payForm.note" class="toonga-textarea" rows="3" placeholder="Add a short description"></textarea>
            </div>
            <div class="toonga-actions">
              <button type="button" class="toonga-btn" @click="confirmPaymentDetails">
                <img :src="siteLogoUrl" alt="" width="18" height="18" style="border-radius:4px" /> Confirm
              </button>
              <span id="toongaResult" class="toonga-helper">{{ payStatus.message }}</span>
            </div>
          </div>

          <div v-else class="toonga-step">
            <div class="toonga-field">
              <div class="toonga-label">Review and confirm</div>
              <ul id="toongaSummary" class="toonga-summary">
                <li><strong>Vendor:</strong> <span>{{ summary.vendor }}</span></li>
                <li><strong>Amount:</strong> <span>{{ summary.amount }}</span></li>
                <li><strong>Method:</strong> <span>{{ summary.method }}</span></li>
                <li v-if="summary.msisdn"><strong>Mobile:</strong> <span>{{ summary.msisdn }}</span></li>
                <li><strong>Note:</strong> <span>{{ summary.note }}</span></li>
              </ul>
            </div>
            <div class="toonga-actions">
              <button type="button" id="toongaBack" class="toonga-btn" style="background:transparent;border-color:rgba(243,185,58,.25);color:#e6edf2" @click="payStep = 1">Back</button>
              <button type="button" class="toonga-btn" :disabled="payStatus.loading" @click="openConfirmDialog">
                <span class="toonga-spinner" :class="{ spin: payStatus.loading }" aria-hidden="true"></span>
                <img :src="siteLogoUrl" alt="" width="18" height="18" style="border-radius:4px" /> Pay
              </button>
            </div>
            <div id="toongaStatus" class="toonga-helper status-line" :style="{ color: payStatus.color }">{{ payStatus.message }}</div>
          </div>
        </form>

        <div class="toonga-confirm" :class="{ open: confirmOpen }" role="alertdialog" aria-modal="true" aria-labelledby="toongaConfirmTitle">
          <div class="toonga-confirm__backdrop" @click="closeConfirmDialog"></div>
          <div class="toonga-confirm__card">
            <div class="toonga-confirm__title" id="toongaConfirmTitle">Confirm payment</div>
            <p class="toonga-confirm__text">
              You are about to pay <strong>{{ summary.amount }}</strong> to
              <strong>{{ summary.vendor }}</strong>. Continue?
            </p>
            <div class="toonga-confirm__actions">
              <button type="button" class="toonga-btn ghost" @click="closeConfirmDialog">Cancel</button>
              <button type="button" class="toonga-btn" :disabled="payStatus.loading" @click="confirmAndPay">
                <span class="toonga-spinner" :class="{ spin: payStatus.loading }" aria-hidden="true"></span>
                Confirm payment
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'WelcomeNew',
  props: {
    heroBgUrl: {
      type: String,
      default: ''
    },
    layerImages: {
      type: Object,
      default: () => ({})
    },
    categories: {
      type: Array,
      default: () => []
    },
    cartCount: {
      type: Number,
      default: 0
    },
    isGuest: {
      type: Boolean,
      default: true
    },
    userName: {
      type: String,
      default: ''
    },
    userEmail: {
      type: String,
      default: ''
    },
    cartUrl: {
      type: String,
      default: '/cart'
    },
    loginUrl: {
      type: String,
      default: '/login'
    },
    logoutUrl: {
      type: String,
      default: '/logout'
    },
    supportUrl: {
      type: String,
      default: '/support'
    },
    teamAccessUrl: {
      type: String,
      default: '/team/access'
    },
    momoCurrency: {
      type: String,
      default: 'RWF'
    }
  },
  data() {
    return {
      siteLogoUrl: '/image/logo.png',
      headerScrolled: false,
      dropdowns: {
        cat: false,
        rewards: false,
        user: false,
        contact: false
      },
      displayCategories: [],
      selectedCategoryLabel: 'Browse',
      rewards: [],
      rewardsCount: 0,
      phonesLoaded: false,
      payModalOpen: false,
      payStep: 1,
      vendors: [],
      vendorsLoaded: false,
      payForm: {
        vendorId: '',
        amount: '',
        paymentMethod: 'mobile_money',
        msisdn: '',
        note: ''
      },
      summary: {
        vendor: '-',
        amount: '-',
        method: '-',
        msisdn: '',
        note: '-'
      },
      payStatus: {
        message: '',
        color: '#9aa3ad',
        loading: false
      },
      confirmOpen: false,
      csrfToken: ''
    }
  },
  computed: {
    userInitial() {
      if (!this.userName) return 'U'
      return String(this.userName).trim().charAt(0).toUpperCase() || 'U'
    },
    phoneCategories() {
      return this.displayCategories.slice(0, 5)
    },
    layerImageMap() {
      return {
        beverage: this.layerImages.beverage,
        travel: this.layerImages.travel,
        cars: this.layerImages.cars,
        housing: this.layerImages.housing,
        nightlife: this.layerImages.nightlife,
        electronics: this.layerImages.electronics
      }
    }
  },
  mounted() {
    this.setHeroBg()
    this.fetchSiteLogo()
    this.csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''

    this.checkScreenSize()
    window.addEventListener('resize', this.checkScreenSize)

    this.onScroll()
    window.addEventListener('scroll', this.onScroll, { passive: true })

    document.addEventListener('click', this.handleDocumentClick)
    document.addEventListener('keydown', this.handleKeydown)

    this.loadCategories()
    this.loadRewards()

    this.$nextTick(() => {
      this.scalePhonesGroup()
      this.phonesLoaded = true
    })
    window.addEventListener('resize', this.scalePhonesGroup)
  },
  beforeDestroy() {
    window.removeEventListener('resize', this.checkScreenSize)
    window.removeEventListener('scroll', this.onScroll)
    window.removeEventListener('resize', this.scalePhonesGroup)
    document.removeEventListener('click', this.handleDocumentClick)
    document.removeEventListener('keydown', this.handleKeydown)
  },
  methods: {
    checkScreenSize() {
      if (window.innerWidth < 1024) {
        window.location.href = '/welcome-mobile'
      }
    },
    setHeroBg() {
      const url = this.heroBgUrl || '/image/bgimage.jpg'
      document.documentElement.style.setProperty('--hero-bg-url', `url('${url}')`)
    },
    onScroll() {
      this.headerScrolled = window.scrollY > 10
    },
    handleDocumentClick(event) {
      if (!(event.target instanceof Element)) return
      if (!event.target.closest('[data-dropdown]')) {
        this.closeAllDropdowns()
      }
    },
    handleKeydown(event) {
      if (event.key === 'Escape') {
        this.closeAllDropdowns()
      }
    },
    toggleDropdown(key) {
      Object.keys(this.dropdowns).forEach(k => {
        this.dropdowns[k] = k === key ? !this.dropdowns[k] : false
      })
    },
    closeDropdown(key) {
      this.dropdowns[key] = false
    },
    closeAllDropdowns() {
      Object.keys(this.dropdowns).forEach(k => {
        this.dropdowns[k] = false
      })
    },
    selectCategory(item) {
      const label = item.name || item.title || item.slug || 'Browse'
      this.selectedCategoryLabel = label
      this.closeDropdown('cat')
      const href = this.categoryHref(item)
      if (href && href !== '#') {
        window.location.href = href
      }
    },
    categoryHref(item) {
      const slug = item.slug || this.normalizeKey(item.name || item.title || '')
      if (!slug) return '#'
      if (slug === 'nightlife' || slug === 'night-life') return '/reels'
      return `/categories/${slug}`
    },
    normalizeKey(value) {
      const s = String(value || '').toLowerCase()
      if (s.includes('night')) return 'nightlife'
      if (s.includes('house') || s.includes('home') || s.includes('housing')) return 'housing'
      if (s.includes('car') || s.includes('auto')) return 'cars'
      if (s.includes('travel') || s.includes('tour') || s.includes('trip')) return 'travel'
      if (s.includes('electro') || s.includes('gadget') || s.includes('tech')) return 'electronics'
      if (s.includes('bever') || s.includes('drink') || s.includes('wine') || s.includes('spirit')) return 'beverage'
      return s.replace(/\s+/g, '-')
    },
    resolveCategoryImage(item) {
      const key = this.normalizeKey(item.slug || item.name || item.title || '')
      return this.layerImageMap[key] || item.image || this.heroBgUrl || '/image/bgimage.png'
    },
    phoneClass(index) {
      const base = index === 0 ? 'phone' : 'phone2'
      return `${base} phone-${index + 1}`
    },
    phoneKey(item, index) {
      return `${item.slug || item.name || 'phone'}-${index}`
    },
    phoneStyle(index) {
      const visibleCount = this.phoneCategories.length
      if (!visibleCount) return {}
      if (visibleCount >= 5) return {}
      const baseLeft = [0, 210, 420, 630, 840]
      const showcaseW = 1400
      const phoneW = 360
      const groupW = baseLeft[visibleCount - 1] + phoneW
      const shift = (showcaseW - groupW) / 2
      return { left: `${baseLeft[index] + shift}px` }
    },
    bringPhoneForward(event) {
      if (window.innerWidth <= 1150) return
      event.currentTarget.style.zIndex = '150'
    },
    resetPhoneZ(event) {
      if (window.innerWidth <= 1150) return
      event.currentTarget.style.zIndex = ''
    },
    ripplePhone(event) {
      const phone = event.currentTarget
      const ripple = document.createElement('div')
      ripple.style.position = 'absolute'
      ripple.style.borderRadius = '50%'
      ripple.style.background = 'rgba(255, 165, 0, 0.5)'
      ripple.style.width = '30px'
      ripple.style.height = '30px'
      ripple.style.left = `${event.offsetX}px`
      ripple.style.top = `${event.offsetY}px`
      ripple.style.transform = 'translate(-50%, -50%)'
      ripple.style.pointerEvents = 'none'
      ripple.style.zIndex = '1000'
      const animation = ripple.animate(
        [
          { width: '30px', height: '30px', opacity: 1 },
          { width: '400px', height: '400px', opacity: 0 }
        ],
        { duration: 800, easing: 'ease-out' }
      )
      phone.appendChild(ripple)
      animation.onfinish = () => ripple.remove()
    },
    scalePhonesGroup() {
      const wrap = document.querySelector('.phones-wrap')
      const container = document.querySelector('.hero-left')
      if (!wrap || !container) return
      const baseW = 1200
      const baseH = 700
      const targetW = container.clientWidth || window.innerWidth * 0.25
      const targetH = container.clientHeight || window.innerHeight * 0.25
      const fitScale = Math.min(targetW / baseW, targetH / baseH)
      const visibleCount = this.phoneCategories.length
      const boost = visibleCount <= 3 ? 1.18 : (visibleCount === 4 ? 1.1 : 1)
      const scale = Math.min(fitScale * boost, 1.25)
      wrap.style.transform = `scale(${scale})`
    },
    async fetchSiteLogo() {
      try {
        const res = await fetch('/api/public/site-logo', { headers: { Accept: 'application/json' } })
        if (!res.ok) return
        const data = await res.json()
        const url = data?.logo_url || data?.logo || data?.url
        if (url) this.siteLogoUrl = url
      } catch (_) {
        // keep fallback
      }
    },
    async loadCategories() {
      if (Array.isArray(this.categories) && this.categories.length) {
        this.setDisplayCategories(this.categories)
        return
      }
      try {
        const res = await fetch('/api/categories', { headers: { Accept: 'application/json' } })
        if (!res.ok) throw new Error('network')
        const data = await res.json()
        const cats = Array.isArray(data) ? data : (data.data || [])
        const active = cats.filter(c => c && c.is_active)
        if (!active.length) throw new Error('empty')
        this.setDisplayCategories(active)
      } catch (_) {
        const fallback = [
          { name: 'Beverage', slug: 'beverage' },
          { name: 'Travel', slug: 'travel' },
          { name: 'Housing', slug: 'housing' },
          { name: 'Electronics', slug: 'electronics' },
          { name: 'Cars', slug: 'cars' },
          { name: 'Nightlife', slug: 'nightlife' }
        ]
        this.setDisplayCategories(fallback)
      }
      this.$nextTick(() => {
        this.scalePhonesGroup()
        this.phonesLoaded = true
      })
    },
    setDisplayCategories(cats) {
      const normalized = Array.isArray(cats) ? [...cats] : []
      this.displayCategories = normalized
      const first = normalized[0]
      this.selectedCategoryLabel = first?.name || first?.title || 'Browse'
      this.$nextTick(() => {
        const phones = document.querySelectorAll('.phone, .phone2')
        phones.forEach(phone => {
          phone.style.display = 'block'
          phone.style.opacity = '1'
          phone.style.pointerEvents = 'auto'
        })
      })
    },
    async loadRewards() {
      const endpoints = ['/api/offers', '/api/rewards', '/api/special-offers', '/api/miles/offers']
      for (const endpoint of endpoints) {
        try {
          const res = await fetch(endpoint, { headers: { Accept: 'application/json' } })
          if (!res.ok) continue
          const data = await res.json()
          const offers = Array.isArray(data) ? data : (data.offers || data.data || [])
          if (!offers.length) continue
          this.rewards = offers.map(offer => ({
            key: offer.id || offer.slug || offer.title || Math.random().toString(36).slice(2),
            title: offer.title || offer.name || `Offer ${offer.id || ''}`.trim(),
            url: offer.url || (offer.id ? `/offers/${offer.id}` : '/offers')
          }))
          this.rewardsCount = Math.min(this.rewards.length, 99)
          return
        } catch (_) {
          // try next endpoint
        }
      }
      this.rewards = []
      this.rewardsCount = 0
    },
    async openPayModal() {
      this.payModalOpen = true
      if (!this.vendorsLoaded) {
        await this.loadVendors()
      }
    },
    closePayModal() {
      this.payModalOpen = false
      this.payStatus.message = ''
      this.payStatus.color = '#9aa3ad'
      this.payStatus.loading = false
      this.payStep = 1
      this.confirmOpen = false
    },
    openConfirmDialog() {
      if (this.payStatus.loading) return
      this.confirmOpen = true
    },
    closeConfirmDialog() {
      this.confirmOpen = false
    },
    async confirmAndPay() {
      if (this.payStatus.loading) return
      this.confirmOpen = false
      await this.submitPayment()
    },
    async loadVendors() {
      try {
        const res = await fetch('/api/public/vendors-simple', { headers: { Accept: 'application/json' } })
        const data = await res.json()
        this.vendors = (data && (data.vendors || data)) || []
        this.vendorsLoaded = true
      } catch (_) {
        this.vendors = []
      }
    },
    confirmPaymentDetails() {
      this.payStatus.message = ''
      this.payStatus.color = '#9aa3ad'
      const vendor = this.vendors.find(v => String(v.id) === String(this.payForm.vendorId))
      const amount = Number(this.payForm.amount)
      if (!vendor) {
        this.payStatus.message = 'Please choose a vendor.'
        this.payStatus.color = '#fecaca'
        return
      }
      if (!amount || amount <= 0) {
        this.payStatus.message = 'Enter a valid amount.'
        this.payStatus.color = '#fecaca'
        return
      }
      if (this.payForm.paymentMethod === 'mobile_money' && !this.payForm.msisdn) {
        this.payStatus.message = 'Enter your mobile number.'
        this.payStatus.color = '#fecaca'
        return
      }
      this.summary.vendor = vendor.name
      this.summary.amount = `${amount.toFixed(2)} ${this.momoCurrency}`
      this.summary.method = 'Mobile Money (MoMo)'
      this.summary.msisdn = this.payForm.paymentMethod === 'mobile_money' ? this.payForm.msisdn : ''
      this.summary.note = this.payForm.note || '-'
      this.payStep = 2
    },
    async submitPayment() {
      this.payStatus.message = 'Please confirm on your phone...'
      this.payStatus.color = '#fef08a'
      this.payStatus.loading = true
      const formData = new FormData()
      formData.append('_token', this.csrfToken)
      formData.append('vendor_id', this.payForm.vendorId)
      formData.append('amount', this.payForm.amount)
      formData.append('payment_method', this.payForm.paymentMethod)
      if (this.payForm.msisdn) {
        formData.append('msisdn', this.payForm.msisdn)
      }
      if (this.payForm.note) {
        formData.append('note', this.payForm.note)
      }

      try {
        const res = await fetch('/pay/toonga', {
          method: 'POST',
          body: formData,
          credentials: 'same-origin',
          headers: {
            Accept: 'application/json',
            'X-CSRF-TOKEN': this.csrfToken
          }
        })
        if (res.status === 401) {
          window.location.href = this.loginUrl
          return
        }
        const data = await res.json().catch(() => ({}))
        if (res.status === 202 && data?.payment_id) {
          await this.pollPayment(data.payment_id)
          return
        }
        if (!res.ok) {
          throw new Error(data?.error || 'Payment failed')
        }
        this.payStatus.message = 'Payment submitted.'
        this.payStatus.color = '#c7f9cc'
      } catch (err) {
        this.payStatus.message = `Error: ${err.message}`
        this.payStatus.color = '#fecaca'
      } finally {
        this.payStatus.loading = false
      }
    },
    async pollPayment(paymentId) {
      const attempts = 40
      const interval = 3000
      for (let i = 0; i < attempts; i += 1) {
        try {
          const res = await fetch(`/checkout/payments/${paymentId}`, {
            credentials: 'same-origin',
            headers: { Accept: 'application/json' }
          })
          if (res.status === 401) {
            this.payStatus.message = 'Session expired. Please sign in.'
            this.payStatus.color = '#fecaca'
            this.payStatus.loading = false
            return
          }
          const data = await res.json().catch(() => ({}))
          const status = data?.payment?.status
          if (status === 'completed') {
            this.payStatus.message = 'Payment confirmed. Thank you!'
            this.payStatus.color = '#c7f9cc'
            this.payStatus.loading = false
            return
          }
          if (status === 'failed') {
            this.payStatus.message = 'Payment failed.'
            this.payStatus.color = '#fecaca'
            this.payStatus.loading = false
            return
          }
          this.payStatus.message = 'Waiting for payment confirmation...'
          this.payStatus.color = '#fef08a'
        } catch (_) {
          // ignore and keep polling
        }
        await new Promise(resolve => setTimeout(resolve, interval))
      }
      this.payStatus.message = 'Timed out waiting for confirmation.'
      this.payStatus.color = '#fecaca'
      this.payStatus.loading = false
    }
  }
}
</script>

<style scoped>
.welcome-page{
  --bg: #0b0d10;
  --bg-deep: #07090c;
  --glass: rgba(255,255,255,0.02);
  --accent: #f3b93a;
  --accent-strong: #fbbf24;
  --accent-glow: rgba(243,185,58,0.3);
  --muted: #8f98a6;
  --muted-2: #aab3bd;
  --focus-color: rgba(243,185,58,0.1);
  --shadow-soft: 0 6px 18px rgba(0,0,0,0.45);
  --shadow-strong: 0 14px 34px rgba(0,0,0,0.55);
  --header-h: 54px;
  --radius: 10px;
  --ease: cubic-bezier(.2,.9,.25,1);
  --container-w: 1100px;
  --trans: 200ms var(--ease);
  --bottom-nav-h: 64px;
  --font-heading: 'Plus Jakarta Sans', system-ui, -apple-system, 'Segoe UI', sans-serif;
  --font-body: 'Plus Jakarta Sans', system-ui, -apple-system, 'Segoe UI', sans-serif;
  --hero-bg-url: url('/image/bgimage.jpg');
}

.welcome-page *{box-sizing:border-box;margin:0;padding:0;font-family:var(--font-body);}
.welcome-page .fa,
.welcome-page .fa-solid,
.welcome-page .fa-regular,
.welcome-page .fa-light,
.welcome-page .fa-thin,
.welcome-page .fas,
.welcome-page .far,
.welcome-page .fal,
.welcome-page .fad{
  font-family: "Font Awesome 6 Free";
}
.welcome-page .fa-solid,
.welcome-page .fas{font-weight:900;}
.welcome-page .far{font-weight:400;}
.welcome-page .fa-brands{font-family: "Font Awesome 6 Brands";}
.welcome-page h1,.welcome-page h2,.welcome-page h3,.welcome-page h4,.welcome-page h5,.welcome-page h6{font-family:var(--font-heading);}
.welcome-page{
  height:100%;
  margin:0;
  background:#000000;
  color:#e8eef1;
  -webkit-font-smoothing:antialiased;
  -moz-osx-font-smoothing:grayscale;
  -webkit-text-size-adjust:100%;
}
.welcome-page{padding-top:var(--header-h);transition:background .25s var(--ease);overflow:hidden}

a{color:inherit;text-decoration:none}
a:hover{text-decoration:none}
.container{max-width:var(--container-w);margin:0 auto;padding:0 20px}

.page{min-height:100vh}

.md-hidden{display:block}
.md-flex{display:none}
@media(min-width:768px){ .md-hidden{display:none} .md-flex{display:flex} }
.lg-flex{display:none}
@media(min-width:1024px){ .lg-flex{display:flex} }
@media(min-width:640px){ :root{ --header-h:56px } }

#toongaOpenNav { display: none !important; }
.header-actions .hbtn[title="Search"],
.header-actions .hbtn[aria-label="Search"] { display: none !important; }

.hbtn.small { padding:6px 8px; border-radius:10px; min-height:32px }
.header-cta .hbtn i { font-size:14px }

header.site-header{
  position:fixed;
  top:0;
  left:0;
  right:0;
  z-index:70;
  width:100%;
  height:var(--header-h);
  transition:all .35s var(--ease);
  background: linear-gradient(135deg, rgba(10,10,10,0.85) 0%, rgba(20,15,10,0.9) 50%, rgba(15,10,5,0.85) 100%);
  border-bottom:2px solid transparent;
  backdrop-filter: blur(20px) saturate(120%);
  -webkit-backdrop-filter: blur(20px) saturate(120%);
  overflow:visible;
}

header.site-header::before{
  content:'';
  position:absolute;
  bottom:-2px;
  left:-100%;
  width:300%;
  height:2px;
  background:linear-gradient(90deg,transparent 0%,var(--accent) 25%,var(--accent-strong) 50%,var(--accent) 75%,transparent 100%);
  animation:borderFlow 8s linear infinite;
  opacity:.6;
  z-index:1;
}

header.site-header::after{
  content:'';
  position:absolute;
  top:50%;
  left:20%;
  width:150px;
  height:150px;
  background: radial-gradient(circle, var(--accent-glow) 0%, transparent 70%);
  border-radius:50%;
  animation:orbFloat 15s ease-in-out infinite;
  pointer-events:none;
  filter:blur(40px);
  opacity:.3;
  transform:translateY(-50%);
  z-index:0;
}

@keyframes borderFlow{0%{left:-100%}100%{left:100%}}
@keyframes orbFloat{
  0%,100%{transform:translate(0,-50%) scale(1)}
  33%{transform:translate(30px,calc(-50% + 10px)) scale(1.1)}
  66%{transform:translate(-20px,calc(-50% - 5px)) scale(.9)}
}

header.site-header.scrolled{
  background: linear-gradient(135deg, rgba(5,5,5,0.98) 0%, rgba(15,10,8,0.98) 50%, rgba(10,8,5,0.98) 100%);
  box-shadow: 0 10px 40px rgba(243,185,58,0.1), 0 20px 60px rgba(0,0,0,0.9);
  border-bottom-color: rgba(243,185,58,0.2);
}

.header-inner{
  display:flex;
  align-items:center;
  justify-content:space-between;
  gap:12px;
  padding:8px 0;
  height:100%;
  position:relative;
  z-index:2;
}

.logo-wrap{
  display:flex;
  align-items:center;
  gap:10px;
  padding:6px;
  border-radius:12px;
  transition:transform .35s var(--ease), filter .35s var(--ease);
  position:relative;
  z-index:2;
}

.logo-wrap::before{
  content:'';
  position:absolute;
  inset:-4px;
  background:radial-gradient(circle at center,var(--accent-glow),transparent);
  border-radius:14px;
  opacity:0;
  transition:opacity .35s var(--ease);
  z-index:-1;
  filter:blur(12px);
}

.logo-wrap:hover { transform:translateY(-2px); }
.logo-wrap:hover::before{ opacity:1; }

.logo-badge{
  position:relative;
  padding:8px;
  border-radius:10px;
  background: linear-gradient(135deg, rgba(243,185,58,0.1), rgba(251,191,36,0.05));
  border: 1px solid rgba(243,185,58,0.3);
  box-shadow: 0 4px 14px rgba(0,0,0,0.6), inset 0 1px 0 rgba(255,255,255,0.1), 0 0 20px rgba(243,185,58,0.1);
  display:flex;
  align-items:center;
  justify-content:center;
  width:36px;
  height:36px;
  animation:logoGlow 3s ease-in-out infinite;
}

@keyframes logoGlow{
  0%,100%{box-shadow:0 4px 14px rgba(0,0,0,0.6), inset 0 1px 0 rgba(255,255,255,0.1), 0 0 20px rgba(243,185,58,0.1)}
  50%{box-shadow:0 4px 14px rgba(0,0,0,0.6), inset 0 1px 0 rgba(255,255,255,0.1), 0 0 30px rgba(243,185,58,0.3)}
}

.logo-badge img{
  display:block;
  width:20px;
  height:20px;
  border-radius:6px;
  object-fit:cover;
  filter:brightness(1.1) drop-shadow(0 2px 4px rgba(0,0,0,0.5));
}

.logo-dot{
  position:absolute;
  top:-3px;
  right:-3px;
  width:10px;
  height:10px;
  background:#10b981;
  border-radius:999px;
  box-shadow:0 0 0 2px rgba(0,0,0,0.8), 0 0 10px rgba(16,185,129,0.5);
  animation:dotPulse 2000ms infinite;
  z-index: 10;
}

@keyframes dotPulse{
  0%{transform:scale(1); box-shadow:0 0 0 2px rgba(0,0,0,0.8), 0 0 10px rgba(16,185,129,0.5);}
  50%{transform:scale(1.2); box-shadow:0 0 0 3px rgba(0,0,0,0.8), 0 0 20px rgba(16,185,129,0.8);}
  100%{transform:scale(1); box-shadow:0 0 0 2px rgba(0,0,0,0.8), 0 0 10px rgba(16,185,129,0.5);}
}

.logo-text{display:none}
@media(min-width:480px){ .logo-text{display:block} }
.logo-title{
  font-size:15px;
  font-weight:800;
  line-height:1.2;
  background: linear-gradient(135deg, #fef3c7, var(--accent-strong), #fde68a);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
  letter-spacing: 0.5px;
}
.logo-sub{
  font-size:11px;
  opacity:.7;
  line-height:1.3;
  color:var(--muted-2);
  font-weight:500;
  letter-spacing: 0.3px;
}

.spacer{flex:1;min-width:8px}

.header-actions{
  display:flex;
  align-items:center;
  gap:8px;
  position:relative;
  z-index:2;
}

.hbtn{
  display:inline-flex;
  align-items:center;
  justify-content:center;
  gap:8px;
  min-height:36px;
  height:36px;
  padding:0 14px;
  border-radius:11px;
  border:1px solid rgba(243,185,58,0.15);
  background: linear-gradient(135deg, rgba(30,30,30,0.6), rgba(20,20,20,0.8));
  color:#e8eef1;
  cursor:pointer;
  transition:all .25s var(--ease);
  box-shadow: 0 4px 12px rgba(0,0,0,0.5), inset 0 1px 0 rgba(255,255,255,0.05);
  -webkit-tap-highlight-color: transparent;
  font-weight:500;
  font-size:13px;
  position:relative;
  overflow:hidden;
}

.hbtn::before{
  content:'';
  position:absolute;
  inset:0;
  background: linear-gradient(135deg, var(--accent-glow), transparent);
  opacity:0;
  transition: opacity .25s var(--ease);
  border-radius:11px;
  z-index:0;
}

.hbtn > * {
  position: relative;
  z-index: 1;
}

.hbtn:hover {
  transform: translateY(-3px);
  box-shadow: 0 8px 24px rgba(0,0,0,0.6), 0 0 30px rgba(243,185,58,0.2), inset 0 1px 0 rgba(255,255,255,0.1);
  background: linear-gradient(135deg, rgba(40,35,30,0.8), rgba(30,25,20,0.9));
  border-color: rgba(243,185,58,0.4);
}

.hbtn:active {
  transform: translateY(-1px);
}

.hbtn:hover::before{ opacity:0.3; }

.hbtn .icon{
  width:18px;
  height:18px;
  display:inline-block;
  flex:0 0 auto;
  opacity:.95;
  filter: drop-shadow(0 1px 2px rgba(0,0,0,0.3));
}

.badge {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  min-width: 18px;
  height: 18px;
  padding: 0 5px;
  border-radius: 999px;
  background: var(--accent);
  color: #000;
  font-size: 11px;
  font-weight: 700;
  line-height: 1;
}

.cart-link{ position:relative; overflow:visible; }
.badge-count{
  position:absolute;
  top:-6px; right:-6px;
  min-width:18px; height:18px;
  padding:0 6px;
  border-radius:999px;
  background:var(--accent, #f3b93a);
  color:#111;
  font-size:11px;
  font-weight:700;
  line-height:1;
  box-shadow:0 6px 16px rgba(0,0,0,0.45);
  display:flex;
  align-items:center;
  justify-content:center;
}

.dropdown{position:relative}
.dropdown-panel{
  position:absolute;
  top:calc(100% + 10px);
  right:0;
  min-width:240px;
  border-radius:16px;
  overflow:hidden;
  border:1px solid rgba(243,185,58,0.2);
  backdrop-filter: blur(16px) saturate(120%);
  -webkit-backdrop-filter: blur(16px) saturate(120%);
  background: rgba(12,14,18,0.98);
  box-shadow: 0 18px 40px rgba(0,0,0,0.7);
  display:none;
  transform-origin: top right;
  transition: opacity .2s var(--ease), transform .2s var(--ease);
  opacity:0;
  transform: translateY(-6px) scale(.98);
  z-index: 100;
}
.dropdown.open .dropdown-panel{ display:block; opacity:1; transform: translateY(0) scale(1); }

.dropdown-list {
  max-height: 400px;
  overflow-y: auto;
}

.dropdown-item{
  width:100%;
  display:block;
  text-align:left;
  padding:12px 16px;
  color:#e9eef0;
  background:transparent;
  border:none;
  cursor:pointer;
  font-size:14px;
  transition:all .2s var(--ease);
  position:relative;
}
.dropdown-item::before {
  content: '';
  position: absolute;
  left: 0;
  top: 0;
  bottom: 0;
  width: 3px;
  background: linear-gradient(180deg, var(--accent), var(--accent-strong));
  opacity: 0;
  transition: opacity .2s var(--ease);
}
.dropdown-item:hover {
  background: rgba(243,185,58,0.08);
  transform: translateX(4px);
  color: var(--accent-strong);
}
.dropdown-item:hover::before {
  opacity: 1;
}
.dropdown-head{
  padding:14px 16px;
  border-bottom:1px solid rgba(243,185,58,0.15);
  color:#eef4f6;
  background: linear-gradient(180deg, rgba(243,185,58,0.05), transparent);
}
.dropdown-head-title {
  font-weight: 600;
  font-size: 15px;
}
.dropdown-muted{color:var(--muted);font-size:13px;margin-top:4px}

.user-initial{
  display:inline-flex;
  align-items:center;
  justify-content:center;
  width:18px;
  height:18px;
  border-radius:50%;
  background:#f3b93a;
  color:#111;
  font-weight:900;
  font-size:11px;
}

.truncate{max-width:120px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}

.hero{
  position:relative;
  min-height:calc(100vh - var(--header-h));
  height:calc(100vh - var(--header-h));
  display:flex;
  align-items:center;
  justify-content:center;
  text-align:center;
  padding:24px 0 12px;
  overflow:hidden;
  background: transparent;
}

.hero__bg{
  position:absolute;
  inset:0;
  pointer-events:none;
  background:#000000;
  opacity:1;
}

.hero__bg::before{
  content:none;
}

.hero__bg::after{
  content:none;
}

.hero-content{position:relative;z-index:2;padding:16px;height:100%;display:flex;align-items:center}

.hero-layout{display:flex;align-items:center;gap:44px;margin-top:0;max-width:1240px;margin-left:auto;margin-right:auto;width:100%;height:100%}
.hero-left{position:relative;z-index:3;flex:0 0 auto;width:min(34vw, 520px);height:min(54vh, 540px);display:flex;align-items:center;justify-content:center;filter:drop-shadow(0 30px 80px rgba(0,0,0,0.55))}
.hero-right{
  position:relative;
  z-index:4;
  flex:1;
  min-width:320px;
  max-width:600px;
  text-align:left;
  display:flex;
  flex-direction:column;
  gap:12px;
  max-height:calc(100vh - var(--header-h) - 80px);
  justify-content:center;
  padding:28px 30px;
  border-radius:26px;
  background:rgba(5,5,5,0.9);
  border:1px solid rgba(243, 185, 58, 0.22);
  box-shadow:
    0 30px 70px rgba(0,0,0,0.7),
    inset 0 1px 0 rgba(255,255,255,0.04);
  backdrop-filter: blur(10px) saturate(110%);
}

.eyebrow{
  letter-spacing:0.22em;
  color:#f6d58a;
  font-weight:700;
  font-size:11px;
  margin-bottom:12px;
  text-transform:uppercase;
  display:inline-flex;
  align-items:center;
  gap:10px;
  align-self:flex-start;
  width:fit-content;
  padding:6px 12px;
  border-radius:999px;
  background:rgba(243,185,58,0.12);
  border:1px solid rgba(243,185,58,0.28);
  box-shadow:0 8px 20px rgba(0,0,0,0.45);
}

.eyebrow::before{
  content:'';
  width:8px;
  height:8px;
  border-radius:50%;
  background:#fbbf24;
  box-shadow:0 0 12px rgba(243, 185, 58, 0.7);
}

.highlight{
  color:#f3b93a;
  font-weight:800;
  background: linear-gradient(135deg, #fff3d4, #f6c15d, #f3b93a);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
}

.lead{
  margin:4px 0 10px;
  color:#cbd5e1;
  font-size:clamp(15px,1.7vw,19px);
  line-height:1.7;
  font-weight:400;
  max-width:520px;
  text-shadow:0 8px 24px rgba(0,0,0,0.6);
}

.hero-rating{
  display:flex;
  align-items:center;
  gap:12px;
  font-size:13px;
  color:#cbd5e1;
  margin-bottom:6px;
}

.hero-stars{
  display:inline-flex;
  gap:4px;
  color:#fbbf24;
  text-shadow:0 0 12px rgba(243, 185, 58, 0.4);
}

h1{
  margin:0;
  font-weight:900;
  font-size:clamp(38px,4.6vw,64px);
  line-height:1.06;
  color:#f8fafc;
  text-shadow:
    0 18px 50px rgba(0,0,0,0.75),
    0 0 18px rgba(243, 185, 58, 0.18);
  letter-spacing:-0.035em;
}

.hero-title-sub{
  display:block;
  font-size:clamp(18px,2.6vw,30px);
  font-weight:700;
  color:#f1e7c7;
  letter-spacing:0.14em;
  text-transform:uppercase;
  margin-top:8px;
}

.hero-downloads{
  margin-top:10px;
  display:flex;
  flex-direction:column;
  gap:12px;
  max-width:420px;
  align-items:flex-start;
}

.store-buttons{
  display:flex;
  flex-wrap:wrap;
  align-items:center;
  gap:12px;
}
.store-buttons a{
  display:inline-flex;
  align-items:center;
  justify-content:center;
  padding:6px 8px;
  border-radius:16px;
  background:rgba(12,14,18,0.9);
  border:1px solid rgba(243,185,58,0.22);
  box-shadow:0 16px 32px rgba(0,0,0,0.6);
  transition:all .2s var(--ease);
}
.store-buttons a:hover{
  transform:translateY(-3px);
  border-color:rgba(243,185,58,0.5);
  box-shadow:0 20px 40px rgba(0,0,0,0.7);
}

.hero-benefits{
  margin:0;
  padding:0;
  list-style:none;
  display:grid;
  gap:10px;
  grid-template-columns:repeat(2, minmax(0,1fr));
  max-width:520px;
}

.hero-benefits li{
  display:flex;
  align-items:flex-start;
  gap:10px;
  font-size:12.5px;
  color:#e2e8f0;
  line-height:1.5;
  font-weight:500;
  padding:10px 12px;
  border-radius:14px;
  background:rgba(10,12,16,0.9);
  border:1px solid rgba(243,185,58,0.18);
  box-shadow:0 10px 24px rgba(0,0,0,0.45);
}

.hero-benefits i{
  color:var(--accent);
  font-size:14px;
  margin-top:2px;
  flex-shrink:0;
}

.hero-disclaimer{
  font-size:10px;
  color:#94a3b8;
  line-height:1.6;
  margin-top:4px;
  font-weight:400;
}

.phone{
  position:absolute;
  width:360px;
  height:720px;
  background:linear-gradient(180deg, #1d2026 0%, #12151a 100%);
  border-radius:44px;
  padding:12px;
  box-shadow:
    0 60px 120px rgba(0,0,0,0.7),
    0 24px 50px rgba(0,0,0,0.6),
    inset 0 1px 1px rgba(255,255,255,0.08);
  border:1px solid rgba(255,255,255,0.06);
  transition:all 0.6s cubic-bezier(0.2,0.8,0.2,1), opacity 0.4s ease;
  cursor:pointer;
  transform-style:preserve-3d;
  backface-visibility:hidden;
  transform-origin:center center;
  will-change: transform, opacity;
  display:none;
  opacity:0;
  pointer-events:none;
}

.phone2{
  position:absolute;
  width:360px;
  height:720px;
  background:transparent;
  border-radius:38px;
  padding:0;
  box-shadow:0 60px 120px rgba(0,0,0,0.7),0 24px 50px rgba(0,0,0,0.6);
  border:1px solid rgba(255,255,255,0.05);
  transition:all 0.6s cubic-bezier(0.2,0.8,0.2,1), opacity 0.4s ease;
  cursor:pointer;
  transform-style:preserve-3d;
  backface-visibility:hidden;
  transform-origin:center center;
  will-change: transform, opacity;
  display:none;
  opacity:0;
  pointer-events:none;
}

.phone-showcase{position:relative;width:1400px;height:760px;transform-style:preserve-3d;perspective:2200px;opacity:0;transform:translateY(14px) scale(.98);transition:opacity .55s var(--ease), transform .55s var(--ease);isolation:isolate}
.phones-wrap.loaded .phone-showcase{opacity:1;transform:none}

.phone-1{top:50%;left:0px;transform:translateY(-50%) perspective(2000px) rotateY(35deg) rotateX(0deg) scale(0.95);z-index:1}
.phone-2{top:50%;left:210px;transform:translateY(-50%) perspective(2000px) rotateY(28deg) rotateX(0deg) scale(0.98);z-index:2}
.phone-3{top:50%;left:420px;transform:translateY(-50%) perspective(2000px) rotateY(20deg) rotateX(0deg) scale(1);z-index:3}
.phone-4{top:50%;left:630px;transform:translateY(-50%) perspective(2000px) rotateY(12deg) rotateX(0deg) scale(1.02);z-index:4}
.phone-5{top:50%;left:840px;transform:translateY(-50%) perspective(2000px) rotateY(5deg) rotateX(0deg) scale(1.05);z-index:5}

.phone:hover, .phone2:hover{
  transform:translateY(-50%) perspective(1800px) rotateY(0deg) rotateX(0deg) translateZ(80px) scale(1.06);
  box-shadow:
    0 90px 160px rgba(0,0,0,0.75),
    0 0 60px rgba(243,185,58,0.22);
  z-index:150 !important;
}

.phone-screen{width:100%;height:100%;background:#08090b;border-radius:36px;overflow:hidden;position:relative;box-shadow:inset 0 0 18px rgba(0,0,0,0.7)}
.dynamic-island{position:absolute;top:12px;left:50%;transform:translateX(-50%);width:120px;height:34px;background:#050507;border-radius:24px;z-index:100;display:flex;align-items:center;justify-content:space-around;padding:0 15px;box-shadow:0 6px 16px rgba(0,0,0,0.85)}
.island-dot{width:8px;height:8px;background:#f3b93a;border-radius:50%;animation:islandPulse 2s infinite}
@keyframes islandPulse{0%,100%{opacity:1;transform:scale(1)}50%{opacity:.5;transform:scale(.8)}}
.island-camera{width:12px;height:12px;background:#1a1a1a;border-radius:50%;border:2px solid #333}

.status-bar{height:60px;background:linear-gradient(135deg,#f3b93a 0%,#f5c04f 100%);display:flex;align-items:center;justify-content:space-between;padding:0 24px;color:#111;font-size:12px;font-weight:700;letter-spacing:0.03em;position:relative;z-index:2}
.status-left,.status-right{display:flex;align-items:center;gap:10px}

.screen-content{height:calc(100% - 60px);overflow:hidden;background:#000;position:relative}

.screen-bg-link{
  position:absolute;
  inset:0;
  z-index:1;
  display:block;
  cursor:pointer;
}

.screen-bg-wrap{
  position:absolute;
  inset:0;
  border-radius:0;
  overflow:hidden;
  background:#000;
  box-shadow:none;
  z-index:0;
}

.screen-bg{position:absolute;inset:0;width:100%;height:100%;object-fit:fill;object-position:center;z-index:0}

.bottom-nav{position:absolute;bottom:0;left:0;right:0;background:#f3b93a;display:flex;justify-content:space-around;padding:12px 0 18px;box-shadow:0 -8px 22px rgba(0,0,0,0.35);z-index:2}
.nav-item{display:flex;flex-direction:column;align-items:center;color:rgba(0,0,0,0.6);font-size:10px;font-weight:700;transition:all .3s ease;cursor:pointer}
.nav-item i{font-size:18px;margin-bottom:4px}
.nav-item.active{color:#000}
.nav-item.active i{transform:scale(1.15)}

.phones-wrap{position:relative;transform-origin:center center;z-index:2;will-change:transform}

@media (max-width:500px){.phone,.phone2{max-width:100%}}

@media (max-width: 1023px) {
  .hero-downloads{margin-left:auto;margin-right:auto;}
  .hero-layout{flex-direction:column;gap:28px}
  .hero-left{width:min(70vw, 520px);height:min(54vh, 560px)}
  .hero-right{text-align:center;align-items:center}
}

@media (max-width: 900px) {
  .hero-benefits{grid-template-columns:1fr}
}

@media (max-height:820px){
  .hero-left{width:min(30vw, 440px);height:min(40vh, 420px)}
  .hero-benefits li:last-child{display:none}
  .store-buttons img{height:34px !important}
}
@media (max-height:760px){
  .hero{padding:16px 0 8px}
  .hero-left{width:min(28vw, 400px);height:min(36vh, 380px)}
  .hero-right{gap:6px}
  h1{font-size:clamp(24px,3.4vw,38px)}
  .hero-title-sub{font-size:clamp(16px,2.1vw,22px)}
  .lead{font-size:clamp(13px,1.5vw,16px)}
  .hero-benefits li{font-size:11px}
  .hero-disclaimer{display:none}
}

.toonga-fab{position:fixed;right:20px;bottom:22px;z-index:9999;display:inline-flex;align-items:center;gap:10px;padding:12px 16px;border-radius:16px;cursor:pointer;background:linear-gradient(135deg,#fde68a,#fbbf24,#f3b93a);color:#1b1200;font-weight:800;border:1px solid rgba(255,255,255,.15);box-shadow:0 18px 50px rgba(0,0,0,.6), 0 0 35px rgba(243,185,58,.3);font-family:var(--font-heading);letter-spacing:.2px}
.toonga-fab .logo{width:22px;height:22px;border-radius:8px;display:block;object-fit:cover;background:#000;border:1px solid rgba(0,0,0,.25)}
.toonga-fab:hover{transform:translateY(-2px);box-shadow:0 22px 60px rgba(0,0,0,.7), 0 0 40px rgba(243,185,58,.4)}
.toonga-modal{position:fixed;inset:0;display:none;align-items:center;justify-content:center;z-index:10000}
.toonga-modal.open{display:flex}
.toonga-modal__backdrop{position:absolute;inset:0;background:radial-gradient(circle at 20% 10%, rgba(243,185,58,.08), transparent 45%), rgba(0,0,0,.72);backdrop-filter:blur(6px)}
.toonga-modal__card{position:relative;z-index:1;width:min(620px,calc(100% - 32px));border-radius:22px;border:1px solid rgba(255,255,255,.08);background:linear-gradient(160deg, rgba(12,14,18,.98), rgba(6,7,10,.98));box-shadow:0 40px 120px rgba(0,0,0,.75), inset 0 1px 0 rgba(255,255,255,.04);padding:26px}
.toonga-modal__head{display:flex;align-items:center;gap:12px;margin-bottom:14px;padding-bottom:10px;border-bottom:1px solid rgba(255,255,255,.06)}
.toonga-modal__title{font-weight:800;font-family:var(--font-heading);font-size:18px;letter-spacing:.2px;color:#f9e9b5}
.toonga-close{margin-left:auto;background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.08);color:#e6e6e6;font-size:18px;cursor:pointer;border-radius:10px;width:32px;height:32px;display:grid;place-items:center;transition:transform .2s ease, border-color .2s ease}
.toonga-close:hover{transform:translateY(-1px);border-color:rgba(243,185,58,.35)}
.toonga-field{margin-top:16px}
.toonga-label{display:block;font-size:11px;color:#9aa3ad;margin-bottom:6px;letter-spacing:.12em;text-transform:uppercase}
.toonga-input,.toonga-select,.toonga-textarea{width:100%;padding:13px 14px;border-radius:14px;border:1px solid rgba(255,255,255,.09);background:rgba(10,12,15,.9);color:#eef2f6;outline:none;font-family:var(--font-body);transition:border-color .2s ease, box-shadow .2s ease}
.toonga-input::placeholder,.toonga-textarea::placeholder{color:#707a86}
.toonga-input:focus,.toonga-select:focus,.toonga-textarea:focus{border-color:rgba(243,185,58,.6);box-shadow:0 0 0 4px rgba(243,185,58,.12)}
.toonga-radio{display:flex;align-items:center;gap:10px;color:#dfe6ec;font-size:13px}
.toonga-actions{display:flex;gap:12px;align-items:center;margin-top:18px;flex-wrap:wrap}
.toonga-btn{display:inline-flex;align-items:center;gap:10px;border-radius:14px;padding:12px 18px;border:1px solid rgba(243,185,58,.28);background:linear-gradient(135deg,#f9d66f,#f3b93a);color:#1b1200;font-weight:800;cursor:pointer;font-family:var(--font-heading);box-shadow:0 12px 28px rgba(243,185,58,.18);transition:transform .2s ease, box-shadow .2s ease}
.toonga-btn:hover{transform:translateY(-1px);box-shadow:0 16px 34px rgba(243,185,58,.24)}
.toonga-btn.ghost{background:transparent;color:#e6edf2;border-color:rgba(255,255,255,.12);box-shadow:none}
.toonga-btn[disabled]{opacity:.75;cursor:wait}
.toonga-spinner{width:16px;height:16px;border:2px solid rgba(0,0,0,.25);border-top-color:#111;border-radius:50%;display:none}
@keyframes toongaSpin{to{transform:rotate(360deg)}}
.toonga-spinner.spin{display:inline-block;animation:toongaSpin .8s linear infinite}
.toonga-helper{font-size:12px;color:#96a0ab}
.toonga-summary{list-style:none;padding:0;margin:10px 0 0;color:#e7edf3;display:grid;gap:6px}
.toonga-summary li{display:flex;justify-content:space-between;gap:16px;padding:8px 10px;border-radius:10px;background:rgba(255,255,255,.03);border:1px solid rgba(255,255,255,.04)}

.toonga-confirm{position:absolute;inset:0;display:none;align-items:center;justify-content:center}
.toonga-confirm.open{display:flex}
.toonga-confirm__backdrop{position:absolute;inset:0;background:rgba(0,0,0,.7);backdrop-filter:blur(4px)}
.toonga-confirm__card{position:relative;z-index:1;width:min(420px,calc(100% - 32px));border-radius:18px;border:1px solid rgba(255,255,255,.1);background:linear-gradient(160deg,#0f1014,#090b0f);padding:20px;box-shadow:0 26px 70px rgba(0,0,0,.72)}
.toonga-confirm__title{font-weight:800;font-size:16px;margin-bottom:8px;font-family:var(--font-heading);color:#f8e8b0}
.toonga-confirm__text{font-size:13px;color:#d2d9e1;line-height:1.6}
.toonga-confirm__actions{display:flex;justify-content:flex-end;gap:10px;margin-top:16px}
.status-line{margin-top:10px}

@media (max-width: 900px) {
  .site-header { height: 52px; }
}
</style>
