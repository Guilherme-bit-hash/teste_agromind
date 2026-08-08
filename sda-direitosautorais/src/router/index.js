import {
  createRouter,
  createWebHistory,
} from 'vue-router'

import { useAuthStore } from '../stores/auth'

// Views
import LoginView from '../views/LoginView.vue'
import AdminDashboard from '../views/AdminDashboard.vue'
import AnalistaDashboard from '../views/AnalistaDashboard.vue'
import AutorDashboard from '../views/AutorDashboard.vue'

// Cadastros
import AutoresView from '../views/AutoresView.vue'
import ObrasView from '../views/ObrasView.vue'
import ContratosView from '../views/ContratosView.vue'
import VendasView from '../views/VendasView.vue'
import CanalVendaView from '../views/CanalVendaView.vue'
import RoyaltiesView from '../views/RoyaltiesView.vue'
import PagamentosView from '../views/PagamentosView.vue'
import NotificacoesView from '../views/NotificacoesView.vue'
import LogsSistemaView from '../views/LogsSistemaView.vue'
import ClausulasView from '../views/ClausulasView.vue'
import UsuariosView from '../views/UsuariosView.vue'
import CategoriasView from '../views/CategoriasView.vue'

// Processos
import ImportarVendasView from '../views/ImportarVendasView.vue'
import ApuracaoView from '../views/ApuracaoView.vue'
import DocumentosView from '../views/DocumentosView.vue'

// Financeiro
import SaldosRetidosView from '../views/SaldosRetidosView.vue'
import HistoricoView from '../views/HistoricoView.vue'

// Área do autor
import MinhasObrasView from '../views/MinhasObrasView.vue'
import MeusExtratosView from '../views/MeusExtratosView.vue'
import MeusContratosView from '../views/MeusContratosView.vue'

// Conta
import TrocarsenhaView from '@/views/TrocarsenhaView.vue'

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