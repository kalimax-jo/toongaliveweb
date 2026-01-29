<template>
  <AdminLayout
    pageTitle="Experience Landing"
    pageDescription="Manage cards and captions for the Experience landing page"
    activePage="Category Management"
  >
    <template #headerActions>
      <div class="flex items-center gap-2">
        <button
          type="button"
          class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold rounded-md border-2 border-gray-200 text-gray-700 hover:border-admin-green hover:bg-gray-50"
          @click="addCard"
        >
          <i class="fa-solid fa-plus mr-2"></i>Add Card
        </button>
        <button
          type="button"
          class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold rounded-md bg-gradient-to-r from-admin-green to-admin-forest text-white hover:shadow-sm disabled:opacity-60"
          :disabled="saving"
          @click="save"
        >
          <i class="fa-solid fa-floppy-disk mr-2"></i>
          {{ saving ? 'Saving...' : 'Save Changes' }}
        </button>
      </div>
    </template>

    <div v-if="loading" class="flex justify-center items-center py-12">
      <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-admin-forest"></div>
    </div>

    <div v-else class="space-y-4 rounded-xl border border-gray-200 bg-white shadow-sm p-4 sm:p-5">
      <div v-if="error" class="rounded-md bg-rose-50 text-rose-700 px-4 py-2 text-xs border border-rose-200">
        {{ error }}
      </div>
      <div v-if="notice" class="rounded-md bg-emerald-50 text-emerald-700 px-4 py-2 text-xs border border-emerald-200">
        {{ notice }}
      </div>

      <div
        v-for="(card, index) in cards"
        :key="card.key || index"
        class="bg-white rounded-xl border border-gray-200 shadow-sm p-4"
      >
        <div class="flex flex-wrap items-center justify-between gap-3 mb-3">
          <div class="text-xs font-semibold text-gray-900">
            Card {{ index + 1 }}
          </div>
          <button
            type="button"
            class="text-xs font-semibold text-rose-600 hover:text-rose-700"
            @click="removeCard(index)"
          >
            Remove card
          </button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
          <div>
            <label class="block text-[11px] font-semibold text-gray-600 mb-1">Title</label>
            <input
              v-model="card.title"
              type="text"
              class="w-full px-3 py-2 text-xs border border-gray-200 rounded bg-white text-gray-900 placeholder:text-gray-400 focus:border-admin-forest focus:ring-1 focus:ring-admin-forest/30"
              placeholder="Card title"
            />
          </div>
          <div>
            <label class="block text-[11px] font-semibold text-gray-600 mb-1">Badge (optional)</label>
            <input
              v-model="card.badge"
              type="text"
              class="w-full px-3 py-2 text-xs border border-gray-200 rounded bg-white text-gray-900 placeholder:text-gray-400 focus:border-admin-forest focus:ring-1 focus:ring-admin-forest/30"
              placeholder="Badge label"
            />
          </div>
        </div>

        <div class="mt-4 border-t border-gray-200 pt-4">
          <div class="flex items-center justify-between mb-2">
            <div class="text-xs font-semibold text-gray-700">Images & Captions</div>
            <button
              type="button"
              class="inline-flex items-center gap-1 text-xs font-semibold text-admin-forest hover:text-admin-forest/90"
              @click="addItem(card)"
            >
              <i class="fa-solid fa-plus mr-1"></i>Add image
            </button>
          </div>

          <div class="space-y-3">
            <div
              v-for="(item, itemIndex) in card.items"
              :key="itemIndex"
              class="grid grid-cols-1 md:grid-cols-6 gap-3 items-start"
            >
              <div class="md:col-span-3">
                <label class="block text-[11px] font-semibold text-gray-600 mb-1">Image URL</label>
                <input
                  v-model="item.image"
                  type="text"
                  class="w-full px-3 py-2 text-xs border border-gray-200 rounded bg-white text-gray-900 placeholder:text-gray-400 focus:border-admin-forest focus:ring-1 focus:ring-admin-forest/30"
                  placeholder="https://..."
                />
              </div>
              <div class="md:col-span-2">
                <label class="block text-[11px] font-semibold text-gray-600 mb-1">Caption</label>
                <input
                  v-model="item.caption"
                  type="text"
                  class="w-full px-3 py-2 text-xs border border-gray-200 rounded bg-white text-gray-900 placeholder:text-gray-400 focus:border-admin-forest focus:ring-1 focus:ring-admin-forest/30"
                  placeholder="Caption text"
                />
              </div>
              <div class="md:col-span-1 flex items-end">
                <button
                  type="button"
                  class="text-xs font-semibold text-rose-600 hover:text-rose-800 disabled:opacity-50"
                  :disabled="card.items.length <= 1"
                  @click="removeItem(card, itemIndex)"
                >
                  Remove
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script>
import { ref, onMounted } from 'vue'
import AdminLayout from './AdminLayout.vue'

export default {
  name: 'ExperienceLandingManagement',
  components: { AdminLayout },
  setup() {
    const loading = ref(true)
    const saving = ref(false)
    const error = ref('')
    const notice = ref('')
    const cards = ref([])

    const token = () =>
      document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''

    const fallbackCards = () => ([
      {
        title: 'Live Sessions',
        badge: 'Live',
        items: [{ image: '', caption: 'Meetups & gigs' }]
      },
      {
        title: 'Studio Moments',
        badge: 'New',
        items: [{ image: '', caption: 'Behind the scenes' }]
      },
      {
        title: 'Story Drops',
        badge: 'Hot',
        items: [{ image: '', caption: 'Daily updates' }]
      },
      {
        title: 'Creator Circle',
        badge: 'Club',
        items: [{ image: '', caption: 'Community' }]
      },
      {
        title: 'Vibes',
        badge: 'Top',
        items: [{ image: '', caption: 'Curated' }]
      },
      {
        title: 'Moments',
        badge: 'Pro',
        items: [{ image: '', caption: 'Highlights' }]
      }
    ])

    const load = async () => {
      loading.value = true
      error.value = ''
      notice.value = ''
      try {
        const res = await fetch('/api/admin/experience-landing', {
          headers: { Accept: 'application/json' },
          credentials: 'same-origin'
        })
        if (!res.ok) throw new Error('Failed to load settings.')
        const data = await res.json()
        const incoming = Array.isArray(data?.cards) ? data.cards : []
        if (incoming.length) {
          cards.value = incoming.map((card) => ({
            title: card?.title || '',
            badge: card?.badge || '',
            items: Array.isArray(card?.items) && card.items.length
              ? card.items.map(item => ({
                  image: item?.image || '',
                  caption: item?.caption || ''
                }))
              : [{ image: '', caption: '' }]
          }))
        } else {
          cards.value = fallbackCards()
        }
      } catch (err) {
        console.error(err)
        error.value = 'Unable to load experience landing settings. Using defaults.'
        cards.value = fallbackCards()
      } finally {
        loading.value = false
      }
    }

    const addCard = () => {
      cards.value.push({
        title: '',
        badge: '',
        items: [{ image: '', caption: '' }]
      })
    }

    const removeCard = (index) => {
      cards.value.splice(index, 1)
    }

    const addItem = (card) => {
      card.items.push({ image: '', caption: '' })
    }

    const removeItem = (card, itemIndex) => {
      if (card.items.length <= 1) return
      card.items.splice(itemIndex, 1)
    }

    const validateCards = () => {
      if (!cards.value.length) return 'Add at least one card.'
      for (let i = 0; i < cards.value.length; i += 1) {
        const card = cards.value[i]
        if (!card.title || !card.title.trim()) {
          return `Card ${i + 1}: title is required.`
        }
        if (!Array.isArray(card.items) || card.items.length === 0) {
          return `Card ${i + 1}: add at least one image and caption.`
        }
        for (let j = 0; j < card.items.length; j += 1) {
          const item = card.items[j]
          if (!item.image || !item.image.trim()) {
            return `Card ${i + 1}, item ${j + 1}: image URL is required.`
          }
          if (!item.caption || !item.caption.trim()) {
            return `Card ${i + 1}, item ${j + 1}: caption is required.`
          }
        }
      }
      return ''
    }

    const save = async () => {
      error.value = ''
      notice.value = ''
      const message = validateCards()
      if (message) {
        error.value = message
        return
      }
      saving.value = true
      try {
        const res = await fetch('/api/admin/experience-landing', {
          method: 'POST',
          headers: {
            Accept: 'application/json',
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': token()
          },
          credentials: 'same-origin',
          body: JSON.stringify({ cards: cards.value })
        })
        if (!res.ok) {
          const data = await res.json().catch(() => ({}))
          throw new Error(data?.message || 'Failed to save settings.')
        }
        notice.value = 'Experience landing cards updated.'
      } catch (err) {
        console.error(err)
        error.value = err.message || 'Failed to save settings.'
      } finally {
        saving.value = false
      }
    }

    onMounted(load)

    return {
      loading,
      saving,
      error,
      notice,
      cards,
      addCard,
      removeCard,
      addItem,
      removeItem,
      save
    }
  }
}
</script>
