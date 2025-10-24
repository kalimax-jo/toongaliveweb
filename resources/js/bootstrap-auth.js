import './bootstrap';
import { createApp, h } from 'vue';
import router from './router';

document.addEventListener('DOMContentLoaded', () => {
  const root = document.getElementById('app');
  if (!root) return;
  const app = createApp({
    render: () => h('router-view')
  });
  app.use(router);
  app.mount('#app');
});

