import './bootstrap';
import { createApp } from 'vue';
import router from './router';
import App from './components/App.vue';

// Initialize global axios auth header if token exists
const token = localStorage.getItem('auth_token');
if (token) {
    window.axios.defaults.headers.common['Authorization'] = `Bearer ${token}`;
}

const app = createApp(App);
app.use(router);
app.mount('#app');
