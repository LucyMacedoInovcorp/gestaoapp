import './bootstrap';
import { createApp } from 'vue';
import router from './router';
import HomeComponent from './components/HomeComponent.vue';

console.log('App.js carregado!');

// Criar a aplicação Vue
const app = createApp(HomeComponent);

// Usar o router
app.use(router);

// Montar a aplicação
app.mount('#app');