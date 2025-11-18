import './bootstrap';
import { createApp } from 'vue';
import { createPinia } from 'pinia';
import router from './router';
import HomeComponent from './components/HomeComponent.vue';

console.log('App.js carregado!');

// Criar a aplicação Vue
const app = createApp(HomeComponent);

// Criar Pinia store
const pinia = createPinia();

// Usar plugins
app.use(pinia);
app.use(router);

// Montar a aplicação
app.mount('#app');