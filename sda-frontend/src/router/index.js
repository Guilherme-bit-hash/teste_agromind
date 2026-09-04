import {
  createRouter,
  createWebHistory,
} from 'vue-router'

import { useAuthStore } from '../stores/auth'

// Login carregado imediatamente (primeira tela)
import LoginView from '../views/LoginView.vue'

// Demais telas: lazy loading — cada view é baixada só quando acessada
const AdminDashboard = () => import('../views/AdminDashboard.vue')
const AnalistaDashboard = () => import('../views/AnalistaDashboard.vue')
const AutorDashboard = () => import('../views/AutorDashboard.vue')

// Cadastros
const AutoresView = () => import('../views/AutoresView.vue')
const ObrasView = () => import('../views/ObrasView.vue')
const ContratosView = () => import('../views/ContratosView.vue')
const VendasView = () => import('../views/VendasView.vue')
const CanalVendaView = () => import('../views/CanalVendaView.vue')
const RoyaltiesView = () => import('../views/RoyaltiesView.vue')
const PagamentosView = () => import('../views/PagamentosView.vue')
const NotificacoesView = () => import('../views/NotificacoesView.vue')
const LogsSistemaView = () => import('../views/LogsSistemaView.vue')
const ClausulasView = () => import('../views/ClausulasView.vue')
const UsuariosView = () => import('../views/UsuariosView.vue')
const CategoriasView = () => import('../views/CategoriasView.vue')

// Processos
const ImportarVendasView = () => import('../views/ImportarVendasView.vue')
const ApuracaoView = () => import('../views/ApuracaoView.vue')
const DocumentosView = () => import('../views/DocumentosView.vue')

// Financeiro
const SaldosRetidosView = () => import('../views/SaldosRetidosView.vue')
const HistoricoView = () => import('../views/HistoricoView.vue')

// Área do autor
const MinhasObrasView = () => import('../views/MinhasObrasView.vue')
const MeusExtratosView = () => import('../views/MeusExtratosView.vue')
const MeusContratosView = () => import('../views/MeusContratosView.vue')

// Conta
const TrocarsenhaView = () => import('@/views/TrocarsenhaView.vue')

const dashboards = {
  admin: '/admin',
  analista: '/analista',
  autor: '/autor',
}

const permissoes = {
  admin: [
    '/admin',
    '/autores',
    '/obras',
    '/contratos',
    '/vendas',
    '/canal-venda',
    '/royalties',
    '/pagamentos',
    '/notificacoes',
    '/logs-sistema',
    '/clausulas',
    '/usuarios',
    '/categorias',
    '/importar-vendas',
    '/apuracao',
    '/documentos',
    '/saldos',
    '/historico',
    '/trocar-senha',
  ],

  analista: [
    '/analista',
    '/autores',
    '/obras',
    '/contratos',
    '/vendas',
    '/canal-venda',
    '/royalties',
    '/pagamentos',
    '/notificacoes',
    '/importar-vendas',
    '/apuracao',
    '/documentos',
    '/historico',
    '/trocar-senha',
  ],

  autor: [
    '/autor',
    '/minhas-obras',
    '/meus-extratos',
    '/meus-contratos',
    '/notificacoes',
    '/trocar-senha',
  ],
}

const routes = [
  {
    path: '/',
    name: 'login',
    component: LoginView,
  },

  {
    path: '/admin',
    name: 'admin',
    component: AdminDashboard,
  },

  {
    path: '/analista',
    name: 'analista',
    component: AnalistaDashboard,
  },

  {
    path: '/autor',
    name: 'autor',
    component: AutorDashboard,
  },

  {
    path: '/autores',
    name: 'autores',
    component: AutoresView,
  },

  {
    path: '/obras',
    name: 'obras',
    component: ObrasView,
  },

  {
    path: '/contratos',
    name: 'contratos',
    component: ContratosView,
  },

  {
    path: '/vendas',
    name: 'vendas',
    component: VendasView,
  },

  {
    path: '/canal-venda',
    name: 'canal-venda',
    component: CanalVendaView,
  },

  {
    path: '/royalties',
    name: 'royalties',
    component: RoyaltiesView,
  },

  {
    path: '/pagamentos',
    name: 'pagamentos',
    component: PagamentosView,
  },

  {
    path: '/notificacoes',
    name: 'notificacoes',
    component: NotificacoesView,
  },

  {
    path: '/logs-sistema',
    name: 'logs-sistema',
    component: LogsSistemaView,
  },

  {
    path: '/clausulas',
    name: 'clausulas',
    component: ClausulasView,
  },

  {
    path: '/usuarios',
    name: 'usuarios',
    component: UsuariosView,
  },

  {
    path: '/categorias',
    name: 'categorias',
    component: CategoriasView,
  },

  {
    path: '/importar-vendas',
    name: 'importar-vendas',
    component: ImportarVendasView,
  },

  {
    path: '/apuracao',
    name: 'apuracao',
    component: ApuracaoView,
  },

  {
    path: '/documentos',
    name: 'documentos',
    component: DocumentosView,
  },

  {
    path: '/saldos',
    name: 'saldos',
    component: SaldosRetidosView,
  },

  {
    path: '/historico',
    name: 'historico',
    component: HistoricoView,
  },

  {
    path: '/minhas-obras',
    name: 'minhas-obras',
    component: MinhasObrasView,
  },

  {
    path: '/meus-extratos',
    name: 'meus-extratos',
    component: MeusExtratosView,
  },

  {
    path: '/meus-contratos',
    name: 'meus-contratos',
    component: MeusContratosView,
  },

  {
    path: '/trocar-senha',
    name: 'trocar-senha',
    component: TrocarsenhaView,
  },

  {
    path: '/:pathMatch(.*)*',
    redirect: '/',
  },
]

const router = createRouter({
  history: createWebHistory(
    import.meta.env.BASE_URL,
  ),

  routes,
})

router.beforeEach((to) => {
  const auth = useAuthStore()

  const rotaPublica = to.name === 'login'
  const papel = auth.papel

  if (!rotaPublica && !auth.autenticado) {
    return {
      name: 'login',
    }
  }

  if (rotaPublica && auth.autenticado) {
    return dashboards[papel] || '/admin'
  }

  if (!auth.autenticado) {
    return true
  }

  const rotasPermitidas =
    permissoes[papel] || []

  if (!rotasPermitidas.includes(to.path)) {
    return dashboards[papel] || '/'
  }

  return true
})

export default router