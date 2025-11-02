// Lightweight bootstrap for public category landing pages
// - Detects current /categories/{slug}
// - Fetches featured items from /api/categories/{slug}/featured
// - Maps into the page's existing `products` array structure
// - Rebuilds dots and updates the current slide

(() => {
  const waitFor = (testFn, { timeout = 5000, interval = 50 } = {}) => new Promise((resolve, reject) => {
    const start = Date.now()
    const tick = () => {
      try {
        if (testFn()) return resolve(true)
        if (Date.now() - start >= timeout) return reject(new Error('waitFor timeout'))
        setTimeout(tick, interval)
      } catch (e) { reject(e) }
    }
    tick()
  })

  const load = async () => {
    try {
      const m = window.location.pathname.match(/^\/(?:en\/)?categories\/([^\/?#]+)/i)
      if (!m) return
      const slug = decodeURIComponent(m[1])

      const res = await fetch(`/api/categories/${slug}/featured`, { credentials: 'same-origin' })
      if (!res.ok) return
      const json = await res.json()
      const items = Array.isArray(json.items) ? json.items : []
      if (items.length === 0) return

      const templateIds = ['t-product-1','t-product-2','t-product-3','t-product-4','t-product-5','t-product-6']
      const mapped = items.map((it, i) => ({
        id: it.product_id || (i + 1),
        type: it.vendor_name || it.category_name || 'Featured',
        name: it.name || 'Product',
        description: it.description || '',
        image: it.image_url || null,
        price: typeof it.price === 'number' ? it.price : null,
        price_text: it.price_text || null,
        vendor_name: it.vendor_name || null,
        vendor_logo: it.vendor_logo_url || it.vendor_logo || null,
        templateId: templateIds[i % templateIds.length],
      }))

      // Ensure the page’s inline script has created `products` and helpers
      await waitFor(() => typeof window.products !== 'undefined' && Array.isArray(window.products))

      window.products.length = 0
      mapped.forEach(p => window.products.push(p))

      // Rebuild UI when helpers are present (wait briefly if needed)
      try {
        await waitFor(() => typeof window.buildDots === 'function' && typeof window.updateUI === 'function', { timeout: 1500 })
        if (typeof window.buildDots === 'function') window.buildDots()
        const idx = (typeof window.currentIndex !== 'undefined') ? window.currentIndex : 0
        if (typeof window.updateUI === 'function') window.updateUI(idx)
      } catch (_) { /* ignore if helpers not available */ }
    } catch (_) { /* noop */ }
  }

  if (document.readyState === 'complete' || document.readyState === 'interactive') {
    load()
  } else {
    document.addEventListener('DOMContentLoaded', load, { once: true })
  }
})()
