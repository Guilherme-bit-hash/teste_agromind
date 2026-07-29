import { createRouter, createWebHistory } from 'vue-router'
import LoginView from '../views/LoginView.vue'
import AutoresView from '../views/AutoresView.vue'
import ObrasView from '../views/ObrasView.vue'
import ContratosView from '../views/ContratosView.vue'
import ImportarVendasView from '../views/ImportarVendasView.vue'
import ApuracaoView from '../views/ApuracaoView.vue'
import DocumentosView from '../views/DocumentosView.vue'
import SaldosRetidosView from '../views/SaldosRetidosView.vue'
import HistoricoView from '../views/HistoricoView.vue'
import VendasView from '../views/VendasView.vue'
import AdminDashboard from '../views/AdminDashboard.vue'
import AnalistaDashboard from '../views/AnalistaDashboard.vue'
import AutorDashboard from '../views/AutorDashboard.vue'
import CanalVendaView from '../views/CanalVendaView.vue'
import RoyaltiesView from '../views/RoyaltiesView.vue'
import PagamentosView from '../views/PagamentosView.vue'
import NotificacoesView from '../views/NotificacoesView.vue'
import LogsSistemaView from '../views/LogsSistemaView.vue'
import ClausulasView from '../views/ClausulasView.vue'
import UsuariosView from '../views/UsuariosView.vue'
import CategoriasView from '../views/CategoriasView.vue'

// Importando as novas telas do Autor
import MinhasObrasView from '../views/MinhasObrasView.vue'
import MeusExtratosView from '../views/MeusExtratosView.vue'
import MeusContratosView from '../views/MeusContratosView.vue'
import { useAuthStore } from '../stores/auth'
const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    { path: '/', name: 'login', component: LoginView },
    { path: '/admin', name: 'admin', component: AdminDashboard },
    { path: '/analista', name: 'analista', component: AnalistaDashboard },
    { path: '/autor', name: 'autor', component: AutorDashboard },
    
    // Cadastros Internos
    { path: '/autores', name: 'autores', component: AutoresView },
    { path: '/obras', name: 'obras', component: ObrasView },
    { path: '/contratos', name: 'contratos', component: ContratosView },
    { path: '/vendas', name: 'vendas', component: VendasView },
    { path: '/canal-venda', name: 'canal-venda', component: CanalVendaView },
    { path: '/royalties', name: 'royalties', component: RoyaltiesView },
    { path: '/pagamentos', name: 'pagamentos', component: PagamentosView },
    { path: '/notificacoes', name: 'notificacoes', component: NotificacoesView },
    { path: '/logs-sistema', name: 'logs-sistema', component: LogsSistemaView },
    { path: '/clausulas', name: 'clausulas', component: ClausulasView },
    { path: '/usuarios', name: 'usuarios', component: UsuariosView },
    { path: '/categorias', name: 'categorias', component: CategoriasView },
    
    // Processos Internos
    { path: '/importar-vendas', name: 'importar', component: ImportarVendasView },
    { path: '/apuracao', name: 'apuracao', component: ApuracaoView },
    { path: '/documentos', name: 'documentos', component: DocumentosView },
    
    // Financeiro Interno
    { path: '/saldos', name: 'saldos', component: SaldosRetidosView },
    { path: '/historico', name: 'historico', component: HistoricoView },

    // TELAS EXCLUSIVAS DO AUTOR
    { path: '/minhas-obras', name: 'minhas-obras', component: MinhasObrasView },
    { path: '/meus-extratos', name: 'meus-extratos', component: MeusExtratosView },
    { path: '/meus-contratos', name: 'meus-contratos', component: MeusContratosView }
  ]
})


router.beforeEach((to) => {
  const auth = useAuthStore()

  // A tela de login é a rota '/'
  const rotaPublica = to.path === '/'

  if (!rotaPublica && !auth.autenticado) {
    return { path: '/' }
  }

  if (rotaPublica && auth.autenticado) {
    // já logado tentando ver o login → manda pro dashboard do papel
    const destino = { admin: '/admin', analista: '/analista', autor: '/autor' }
    return { path: destino[auth.papel] || '/admin' }
  }
})

export default router
