import { createRouter, createWebHistory } from 'vue-router';
import Login from './Login.vue';
import Dashboard from './Dashboard.vue';

const routes = [
    { path: '/login', component: Login, name: 'Login' },
    { path: '/', component: Dashboard, name: 'Dashboard' }
];

const router = createRouter({
    history: createWebHistory(),
    routes,
});

export default router;