import { createRouter, createWebHistory } from 'vue-router'
import HomeView from '../views/Dashboard.vue'
import AutoresView from '../views/AutoresView.vue'
import ObrasView from '../views/ObrasView.vue'
import ContratosView from '../views/ContratosView.vue'

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    { path: '/', name: 'home', component: HomeView },
    { path: '/autores', name: 'autores', component: AutoresView },
    { path: '/obras', name: 'obras', component: ObrasView },
    { path: '/contratos', name: 'contratos', component: ContratosView }
  ]
})

export default router