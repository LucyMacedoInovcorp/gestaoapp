import './bootstrap';
import { createApp } from 'vue';

import HomeComponent from './components/HomeComponent.vue';

console.log('App.js carregado!');

// Criar a aplicação Vue
const app = createApp(HomeComponent);

// Montar a aplicação
app.mount('#app');