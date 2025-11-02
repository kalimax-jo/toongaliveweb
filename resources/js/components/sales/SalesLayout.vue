<template>
  <div class="min-h-screen bg-gray-50">
    <aside class="fixed inset-y-0 left-0 w-64 bg-white border-r border-gray-200">
      <div class="h-16 flex items-center px-4 border-b border-gray-200">
        <h1 class="text-lg font-semibold">Sales Portal</h1>
      </div>
      <nav class="p-4 space-y-1">
        <a v-for="item in nav" :key="item.href" :href="item.href"
           class="block px-3 py-2 rounded-md text-sm hover:bg-gray-100"
           :class="{ 'bg-gray-100 font-medium': isActive(item.href) }">
          {{ item.label }}
        </a>
      </nav>
    </aside>
    <main class="ml-64">
      <div class="h-16 bg-white border-b border-gray-200 flex items-center justify-between px-6">
        <div>
          <h2 class="text-xl font-semibold">{{ pageTitle }}</h2>
          <p v-if="pageDescription" class="text-sm text-gray-500">{{ pageDescription }}</p>
        </div>
        <form method="POST" action="/sales/logout">
          <input type="hidden" name="_token" :value="csrf"/>
          <button class="text-sm px-3 py-2 rounded-md bg-gray-900 text-white">Logout</button>
        </form>
      </div>
      <div class="p-6">
        <slot />
      </div>
    </main>
  </div>
  
</template>

<script>
export default {
  name: 'SalesLayout',
  props: {
    pageTitle: { type: String, default: 'Dashboard' },
    pageDescription: { type: String, default: '' }
  },
  data() {
    return {
      nav: [
        { label: 'Dashboard', href: '/sales/dashboard' },
        { label: 'Vendors', href: '/sales/vendors' },
        { label: 'Products', href: '/sales/products' },
        { label: 'Orders', href: '/sales/orders' },
        { label: 'Payments', href: '/sales/payments' },
        { label: 'Contracts', href: '/sales/contracts' },
      ]
    }
  },
  computed: {
    csrf() { return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '' }
  },
  methods: {
    isActive(href) { return window.location.pathname === href }
  }
}
</script>

