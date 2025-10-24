<template>
    <div class="container mx-auto p-6">
        <div class="bg-white rounded-lg shadow-lg p-6">
            <h1 class="text-3xl font-bold text-gray-800 mb-4">{{ title }}</h1>
            <p class="text-gray-600 mb-4">{{ message }}</p>
            <button 
                @click="updateMessage" 
                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded"
            >
                Click me!
            </button>
            <div v-if="showCounter" class="mt-4">
                <p class="text-lg">Button clicked: {{ counter }} times</p>
            </div>
        </div>
    </div>
</template>

<script>
import { ref } from 'vue'

export default {
    name: 'ExampleComponent',
    setup() {
        const title = ref('Welcome to Laravel + Vue.js!')
        const message = ref('This is your first Vue component working with Laravel and Tailwind CSS.')
        const counter = ref(0)
        const showCounter = ref(false)

        const updateMessage = () => {
            counter.value++
            showCounter.value = true
            message.value = `Great! You've clicked the button ${counter.value} time${counter.value !== 1 ? 's' : ''}.`
        }

        return {
            title,
            message,
            counter,
            showCounter,
            updateMessage
        }
    }
}
</script>

<style scoped>
/* Component-specific styles can go here */
</style>