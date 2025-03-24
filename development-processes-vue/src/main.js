import './assets/main.css';

import { fr } from './translations/fr.messages.js';

import { createApp } from 'vue';
import { createI18n } from 'vue-i18n';
import App from './App.vue';
import router from './router';

const i18n = createI18n({
  locale: 'fr',
  messages: {
    fr,
  },
});
const app = createApp(App);

app.use(i18n);
app.use(router);

app.mount('#app');
