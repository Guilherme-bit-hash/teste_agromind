<script setup>
import {
  computed,
  onBeforeUnmount,
  onMounted,
  ref,
} from 'vue'

import {
  useRoute,
  useRouter,
} from 'vue-router'

import { useAuthStore } from '@/stores/auth'
import notificacoesService from '@/services/notificacoesService'

const emit = defineEmits([
  'alternar-sidebar',
])

const route = useRoute()
const router = useRouter()
const auth = useAuthStore()

const menuUsuarioAberto = ref(false)
const carregandoNotificacoes = ref(false)
const notificacoes = ref([])
const menuUsuarioRef = ref(null)

const titulos = {
  admin: 'Dashboard',
  analista: 'Dashboard',
  autor: 'Dashboard',
  autores: 'Autores',
  obras: 'Obras',
  contratos: 'Contratos',
  vendas: 'Vendas',
  'canal-venda': 'Canais de Venda',
  royalties: 'Royalties',
  pagamentos: 'Pagamentos',
  notificacoes: 'Notificações',
  'logs-sistema': 'Logs do Sistema',
  clausulas: 'Cláusulas Contratuais',
  usuarios: 'Usuários',
  categorias: 'Categorias',
  importar: 'Importar Vendas',
  apuracao: 'Apuração Trimestral',
  documentos: 'Documentos',
  saldos: 'Saldos Retidos',
  historico: 'Histórico',
  'minhas-obras': 'Minhas Obras',
  'meus-extratos': 'Meus Extratos',
  'meus-contratos': 'Meus Contratos',
}

const tituloPagina = computed(() => {
  return (
    route.meta?.title ||
    titulos[route.name] ||
    'SDA'
  )
})

const usuario = computed(() => {
  return auth.user || {}
})

const nomeUsuario = computed(() => {
  return (
    usuario.value.nome ||
    usuario.value.name ||
    usuario.value.email ||
    'Usuário'
  )
})

const emailUsuario = computed(() => {
  return usuario.value.email || ''
})

const papelUsuario = computed(() => {
  const papel =
    usuario.value.role ||
    localStorage.getItem('userRole') ||
    'usuario'

  const papeis = {
    admin: 'Administrador',
    analista: 'Analista',
    autor: 'Autor',
  }

  return papeis[papel] || 'Usuário'
})

const inicialUsuario = computed(() => {
  return nomeUsuario.value
    .trim()
    .charAt(0)
    .toUpperCase() || 'U'
})

const cicloAtual = computed(() => {
  const dataAtual = new Date()
  const mesAtual = dataAtual.getMonth() + 1
  const anoAtual = dataAtual.getFullYear()

  const trimestre = Math.ceil(
    mesAtual / 3,
  )

  return `${trimestre}º Trimestre ${anoAtual}`
})

const idUsuarioAtual = computed(() => {
  return (
    usuario.value.id_usuarios ||
    usuario.value.id ||
    null
  )
})

const notificacoesDoUsuario = computed(() => {
  const papel =
    usuario.value.role ||
    localStorage.getItem('userRole')

  /*
   * Administradores podem visualizar todas.
   * Os demais usuários recebem somente as vinculadas
   * ao próprio usuário ou notificações gerais.
   */
  if (papel === 'admin') {
    return notificacoes.value
  }

  return notificacoes.value.filter(
    (notificacao) => {
      const idDestinatario =
        notificacao.usuarios_id_usuarios

      return (
        !idDestinatario ||
        String(idDestinatario) ===
          String(idUsuarioAtual.value)
      )
    },
  )
})

const quantidadeNaoLidas = computed(() => {
  return notificacoesDoUsuario.value.filter(
    (notificacao) => {
      return (
        notificacao.lida === false ||
        notificacao.lida === 0 ||
        notificacao.lida === '0'
      )
    },
  ).length
})

const textoQuantidadeNotificacoes = computed(() => {
  if (quantidadeNaoLidas.value > 99) {
    return '99+'
  }

  return String(quantidadeNaoLidas.value)
})

async function carregarNotificacoes() {
  carregandoNotificacoes.value = true

  try {
    const resposta =
      await notificacoesService.listar()

    notificacoes.value = Array.isArray(resposta)
      ? resposta
      : resposta?.data || []
  } catch (erro) {
    console.error(
      'Erro ao carregar notificações:',
      erro,
    )

    notificacoes.value = []
  } finally {
    carregandoNotificacoes.value = false
  }
}

function alternarSidebar() {
  emit('alternar-sidebar')
}

function abrirNotificacoes() {
  menuUsuarioAberto.value = false

  router.push({
    name: 'notificacoes',
  })
}

function alternarMenuUsuario() {
  menuUsuarioAberto.value =
    !menuUsuarioAberto.value
}

function abrirUsuarios() {
  menuUsuarioAberto.value = false

  router.push({
    name: 'usuarios',
  })
}

async function sair() {
  menuUsuarioAberto.value = false

  await auth.logout()

  router.push({
    name: 'login',
  })
}

function fecharMenuAoClicarFora(evento) {
  if (
    menuUsuarioRef.value &&
    !menuUsuarioRef.value.contains(
      evento.target,
    )
  ) {
    menuUsuarioAberto.value = false
  }
}

onMounted(async () => {
  document.addEventListener(
    'mousedown',
    fecharMenuAoClicarFora,
  )

  await carregarNotificacoes()
})

onBeforeUnmount(() => {
  document.removeEventListener(
    'mousedown',
    fecharMenuAoClicarFora,
  )
})
</script>

<template>
  <header class="topbar">
    <div class="topbar-left">
      <button
        type="button"
        class="sidebar-open-btn"
        title="Abrir menu"
        aria-label="Abrir menu lateral"
        @click="alternarSidebar"
      >
        <i class="fa-solid fa-bars"></i>
      </button>

      <div
        class="breadcrumb"
        aria-label="Página atual"
      >
        <span>{{ tituloPagina }}</span>
      </div>
    </div>

    <div class="topbar-right">
      <div
        class="topbar-cycle"
        title="Trimestre atual"
      >
        <i class="fa-regular fa-calendar"></i>

        <span>{{ cicloAtual }}</span>
      </div>

      <button
        type="button"
        class="notification-btn"
        title="Abrir notificações"
        aria-label="Abrir notificações"
        :disabled="carregandoNotificacoes"
        @click="abrirNotificacoes"
      >
        <i class="fa-solid fa-bell"></i>

        <span
          v-if="quantidadeNaoLidas > 0"
          class="notification-count"
          aria-label="Notificações não lidas"
        >
          {{ textoQuantidadeNotificacoes }}
        </span>
      </button>

      <div
        ref="menuUsuarioRef"
        class="user-menu-wrapper"
      >
        <button
          type="button"
          class="topbar-user"
          :class="{
            active: menuUsuarioAberto,
          }"
          :title="nomeUsuario"
          :aria-label="`Abrir menu de ${nomeUsuario}`"
          :aria-expanded="menuUsuarioAberto"
          @click="alternarMenuUsuario"
        >
          <div class="user-avatar">
            {{ inicialUsuario }}
          </div>
        </button>

        <div
          v-if="menuUsuarioAberto"
          class="user-dropdown"
        >
          <div class="user-dropdown-header">
            <div class="user-avatar dropdown-avatar">
              {{ inicialUsuario }}
            </div>

            <div class="user-dropdown-info">
              <strong>{{ nomeUsuario }}</strong>

              <span v-if="emailUsuario">
                {{ emailUsuario }}
              </span>

              <small>
                {{ papelUsuario }}
              </small>
            </div>
          </div>

          <div class="user-dropdown-divider"></div>

          <button
            type="button"
            class="user-dropdown-item"
            @click="abrirNotificacoes"
          >
            <i class="fa-solid fa-bell"></i>

            <span>Notificações</span>

            <strong
              v-if="quantidadeNaoLidas > 0"
              class="menu-notification-count"
            >
              {{ textoQuantidadeNotificacoes }}
            </strong>
          </button>

          <button
            v-if="usuario.role === 'admin'"
            type="button"
            class="user-dropdown-item"
            @click="abrirUsuarios"
          >
            <i class="fa-solid fa-users"></i>
            <span>Gerenciar usuários</span>
          </button>

          <div class="user-dropdown-divider"></div>

          <button
            type="button"
            class="user-dropdown-item logout-item"
            @click="sair"
          >
            <i class="fa-solid fa-arrow-right-from-bracket"></i>
            <span>Sair do sistema</span>
          </button>
        </div>
      </div>
    </div>
  </header>
</template>

<style scoped>
.topbar {
  position: sticky;
  top: 0;
  z-index: 900;

  display: flex;
  align-items: center;
  justify-content: space-between;

  width: 100%;
  min-height: 70px;
  padding: 0 24px;

  background: rgba(255, 255, 255, 0.94);
  border-bottom: 1px solid #e2e8f0;
  box-shadow: 0 8px 24px rgba(15, 23, 42, 0.04);
  backdrop-filter: blur(10px);
}

.topbar-left,
.topbar-right {
  display: flex;
  align-items: center;
}

.topbar-left {
  min-width: 0;
  gap: 14px;
}

.topbar-right {
  flex-shrink: 0;
  gap: 16px;
}

.sidebar-open-btn,
.notification-btn {
  display: flex;
  align-items: center;
  justify-content: center;

  width: 40px;
  height: 40px;
  padding: 0;

  color: #334155;
  background: transparent;
  border: 0;
  border-radius: 10px;
  cursor: pointer;

  transition:
    color 0.2s ease,
    background-color 0.2s ease,
    transform 0.15s ease;
}

.sidebar-open-btn {
  display: none;
}

.sidebar-open-btn:hover,
.notification-btn:hover {
  color: #2563eb;
  background: #eff6ff;
}

.sidebar-open-btn:active,
.notification-btn:active {
  transform: scale(0.95);
}

.notification-btn:disabled {
  opacity: 0.6;
  cursor: wait;
}

.sidebar-open-btn i,
.notification-btn i {
  font-size: 18px;
}

.breadcrumb {
  min-width: 0;
  color: #0f172a;
  font-size: 15px;
  font-weight: 700;
}

.breadcrumb span {
  display: block;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}

.topbar-cycle {
  display: flex;
  align-items: center;
  gap: 8px;

  padding: 9px 12px;

  color: #475569;
  background: #f8fafc;
  border: 1px solid #e2e8f0;
  border-radius: 10px;

  font-size: 13px;
  font-weight: 600;
  white-space: nowrap;
}

.topbar-cycle i {
  color: #2563eb;
}

.notification-btn {
  position: relative;
  border-radius: 50%;
}

.notification-count {
  position: absolute;
  top: 1px;
  right: 0;

  display: flex;
  align-items: center;
  justify-content: center;

  min-width: 17px;
  height: 17px;
  padding: 0 4px;

  color: #ffffff;
  background: #ef4444;
  border: 2px solid #ffffff;
  border-radius: 999px;

  font-size: 9px;
  font-weight: 800;
  line-height: 1;
}

.user-menu-wrapper {
  position: relative;
}

.topbar-user {
  display: flex;
  align-items: center;

  padding: 0;

  background: transparent;
  border: 0;
  border-radius: 50%;
  cursor: pointer;
}

.topbar-user.active .user-avatar {
  border-color: #93c5fd;
  box-shadow:
    0 0 0 4px #dbeafe,
    0 4px 12px rgba(37, 99, 235, 0.18);
}

.user-avatar {
  display: flex;
  align-items: center;
  justify-content: center;

  width: 40px;
  height: 40px;

  color: #ffffff;
  background: linear-gradient(
    135deg,
    #2563eb,
    #1d4ed8
  );

  border: 2px solid #dbeafe;
  border-radius: 50%;
  box-shadow:
    0 4px 12px rgba(37, 99, 235, 0.18);

  font-size: 14px;
  font-weight: 800;
  user-select: none;

  transition:
    border-color 0.2s ease,
    box-shadow 0.2s ease,
    transform 0.15s ease;
}

.topbar-user:hover .user-avatar {
  transform: translateY(-1px);
}

.user-dropdown {
  position: absolute;
  top: calc(100% + 12px);
  right: 0;
  z-index: 1000;

  width: 280px;
  padding: 8px;

  background: #ffffff;
  border: 1px solid #e2e8f0;
  border-radius: 14px;
  box-shadow:
    0 18px 45px rgba(15, 23, 42, 0.16);

  animation: abrirMenu 0.16s ease;
}

@keyframes abrirMenu {
  from {
    opacity: 0;
    transform: translateY(-6px);
  }

  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.user-dropdown-header {
  display: flex;
  align-items: center;
  gap: 12px;

  padding: 10px;
}

.dropdown-avatar {
  flex-shrink: 0;
  width: 42px;
  height: 42px;
}

.user-dropdown-info {
  min-width: 0;

  display: flex;
  flex: 1;
  flex-direction: column;
  gap: 2px;
}

.user-dropdown-info strong,
.user-dropdown-info span,
.user-dropdown-info small {
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}

.user-dropdown-info strong {
  color: #0f172a;
  font-size: 14px;
}

.user-dropdown-info span {
  color: #64748b;
  font-size: 12px;
}

.user-dropdown-info small {
  color: #2563eb;
  font-size: 11px;
  font-weight: 700;
}

.user-dropdown-divider {
  height: 1px;
  margin: 6px 0;
  background: #e2e8f0;
}

.user-dropdown-item {
  display: flex;
  align-items: center;
  gap: 11px;

  width: 100%;
  padding: 10px 11px;

  color: #334155;
  background: transparent;
  border: 0;
  border-radius: 9px;

  font-size: 13px;
  text-align: left;
  cursor: pointer;

  transition:
    color 0.2s ease,
    background-color 0.2s ease;
}

.user-dropdown-item:hover {
  color: #2563eb;
  background: #eff6ff;
}

.user-dropdown-item i {
  width: 17px;
  text-align: center;
}

.user-dropdown-item span {
  flex: 1;
}

.menu-notification-count {
  min-width: 21px;
  padding: 2px 6px;

  color: #ffffff;
  background: #ef4444;
  border-radius: 999px;

  font-size: 10px;
  text-align: center;
}

.logout-item {
  color: #dc2626;
}

.logout-item:hover {
  color: #b91c1c;
  background: #fef2f2;
}

@media (max-width: 1024px) {
  .sidebar-open-btn {
    display: flex;
  }

  .topbar {
    padding: 0 20px;
  }
}

@media (max-width: 768px) {
  .topbar {
    min-height: 64px;
    padding: 0 16px;
  }

  .topbar-left {
    gap: 10px;
  }

  .topbar-right {
    gap: 8px;
  }

  .topbar-cycle {
    display: none;
  }

  .breadcrumb {
    max-width: 190px;
    font-size: 14px;
  }

  .sidebar-open-btn,
  .notification-btn {
    width: 38px;
    height: 38px;
  }

  .user-avatar {
    width: 36px;
    height: 36px;
  }

  .user-dropdown {
    width: 260px;
  }
}

@media (max-width: 480px) {
  .topbar {
    padding: 0 12px;
  }

  .breadcrumb {
    max-width: 135px;
  }

  .user-dropdown {
    position: fixed;
    top: 70px;
    right: 12px;
    left: 12px;

    width: auto;
  }
}
</style>