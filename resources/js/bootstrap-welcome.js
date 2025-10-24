import { createApp, h } from 'vue';
import WelcomePage from './pages/WelcomePage.vue';

document.addEventListener('DOMContentLoaded', () => {
    const root = document.getElementById('welcome-root');
    if (!root) return;

    const initial = window.__INITIAL_CATEGORIES__ || [];

    const app = createApp({
        render() { return h(WelcomePage, { initial: initial }); }
    });

    app.mount('#welcome-root');
});
