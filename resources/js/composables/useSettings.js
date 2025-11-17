import { ref, computed, onMounted } from 'vue'

// Global settings state
const settings = ref({})
const currencies = ref([])
const isLoaded = ref(false)
const socialMedia = ref([])

export function useSettings() {
  // Initialize with window.siteSettings if available
  const initializeFromWindow = () => {
    if (window.siteSettings && !isLoaded.value) {
      settings.value = window.siteSettings
      isLoaded.value = true
      console.log('Settings initialized from window:', settings.value)
    }
  }

  // Fetch settings from API
  const fetchSettings = async () => {
    try {
      // Do not hit admin settings API when in vendor mode pages
      if (typeof window !== 'undefined' && (window.vendorMode || window.salesMode)) {
        isLoaded.value = true
        return {}
      }
      const response = await fetch('/api/admin/settings')
      const data = await response.json()
      
      // Convert settings array to object for easier access
      const settingsObj = {}
      if (data.settings) {
        Object.values(data.settings).flat().forEach(setting => {
          settingsObj[setting.key] = setting.value
        })
      }
      
      settings.value = settingsObj
      currencies.value = data.currencies || []
      // Populate social media entries if provided by the settings API
      if (data.social_media) {
        try {
          socialMedia.value = Array.isArray(data.social_media) ? data.social_media.map(sm => ({
            value: sm.key || (sm.name || '').toLowerCase(),
            label: sm.name || sm.key,
            url: sm.url || null,
            is_active: sm.is_active === undefined ? true : !!sm.is_active
          })) : []
        } catch (e) {
          socialMedia.value = []
        }
      }
      isLoaded.value = true
      
      return settingsObj
    } catch (error) {
      // In non-admin contexts the endpoint may not be available; ignore quietly
      return {}
    }
  }

  // Get a specific setting value
  const getSetting = (key, defaultValue = '') => {
    return settings.value[key] || defaultValue
  }

  // Get multiple settings by prefix
  const getSettingsByPrefix = (prefix) => {
    const result = {}
    Object.keys(settings.value).forEach(key => {
      if (key.startsWith(prefix)) {
        result[key] = settings.value[key]
      }
    })
    return result
  }

  // Computed properties for commonly used settings
  const siteSettings = computed(() => ({
    name: getSetting('site_name', 'Toonga Marketplace'),
    tagline: getSetting('site_tagline', 'Your trusted marketplace'),
    description: getSetting('site_description', 'Buy and sell with confidence'),
    logo: getSetting('site_logo'),
    adminLogo: getSetting('admin_logo'),
    favicon: getSetting('favicon'),
    email: getSetting('contact_email', 'info@toonga.rw'),
    phone: getSetting('contact_phone', '+250788123456'),
    address: getSetting('business_address', 'Kigali, Rwanda'),
    timezone: getSetting('timezone', 'Africa/Kigali')
  }))

  const currencySettings = computed(() => ({
    defaultCurrencyId: getSetting('default_currency', '1'),
    symbol: getSetting('currency_symbol', 'RWF'),
    position: getSetting('currency_position', 'before'),
    decimalPlaces: parseInt(getSetting('currency_decimal_places', '0')),
    thousandsSeparator: getSetting('currency_thousands_separator', ','),
    decimalSeparator: getSetting('currency_decimal_separator', '.'),
    multiCurrencyEnabled: getSetting('multi_currency_enabled', '0') === '1'
  }))

  const paymentSettings = computed(() => ({
    mtnMomoEnabled: getSetting('mtn_momo_enabled', '1') === '1',
    airtelMoneyEnabled: getSetting('airtel_money_enabled', '1') === '1',
    cardPaymentsEnabled: getSetting('card_payments_enabled', '1') === '1',
    codEnabled: getSetting('cash_on_delivery_enabled', '1') === '1',
    minimumOrderAmount: parseFloat(getSetting('minimum_order_amount', '1000'))
  }))

  const shippingSettings = computed(() => ({
    enabled: getSetting('shipping_enabled', '1') === '1',
    freeThreshold: parseFloat(getSetting('free_shipping_threshold', '50000')),
    standardCost: parseFloat(getSetting('standard_shipping_cost', '2000')),
    expressCost: parseFloat(getSetting('express_shipping_cost', '5000')),
    deliveryPartner: getSetting('delivery_partner', 'Toonga Delivery'),
    pickupEnabled: getSetting('pickup_locations_enabled', '1') === '1'
  }))

  const socialSettings = computed(() => ({
    facebookEnabled: getSetting('facebook_enabled', '1') === '1',
    facebookUrl: getSetting('facebook_page_url'),
    instagramEnabled: getSetting('instagram_enabled', '1') === '1',
    instagramUsername: getSetting('instagram_username'),
    whatsappEnabled: getSetting('whatsapp_enabled', '1') === '1',
    whatsappNumber: getSetting('whatsapp_number', '+250788123456'),
    socialSharingEnabled: getSetting('social_sharing_enabled', '1') === '1'
  }))

  const socialMediaList = computed(() => socialMedia.value)

  // Format currency amounts
  const formatCurrency = (amount) => {
    const currency = currencySettings.value
    const formattedAmount = new Intl.NumberFormat('en-RW', {
      minimumFractionDigits: currency.decimalPlaces,
      maximumFractionDigits: currency.decimalPlaces
    }).format(amount)

    if (currency.position === 'before') {
      return `${currency.symbol} ${formattedAmount}`
    } else {
      return `${formattedAmount} ${currency.symbol}`
    }
  }

  // Initialize settings on first use
  if (!isLoaded.value) {
    initializeFromWindow()
    if (!isLoaded.value) {
      fetchSettings()
    }
  }

  return {
    settings,
    currencies,
    isLoaded,
    fetchSettings,
    initializeFromWindow,
    getSetting,
    getSettingsByPrefix,
    siteSettings,
    currencySettings,
    paymentSettings,
    shippingSettings,
    socialSettings,
    socialMedia,
    socialMediaList,
    formatCurrency
  }
}
