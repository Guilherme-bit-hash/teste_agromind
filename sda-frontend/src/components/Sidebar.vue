<script setup>
import { computed, onMounted, ref, watch } from 'vue'
import { RouterLink, useRoute, useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth'

const auth = useAuthStore()

const props = defineProps({
  aberta: {
    type: Boolean,
    default: false
  }
})

const emit = defineEmits(['fechar'])

const route = useRoute()
const router = useRouter()

const userRole = computed(() => auth.papel || 'admin')
const recolhida = ref(false)

const nomePerfil = computed(() => {
  if (userRole.value === 'admin') return 'Administrador'
  if (userRole.value === 'autor') return 'Autor Parceiro'

  return 'Analista'
})

const descricaoPerfil = computed(() => {
  if (userRole.value === 'admin') return 'Gestor Financeiro'
  if (userRole.value === 'autor') return 'Acesso Externo'

  return 'Direitos Autorais'
})

const inicialPerfil = computed(() => {
  return userRole.value?.charAt(0).toUpperCase() || 'U'
})

const rotaDashboard = computed(() => {
  return `/${userRole.value || 'admin'}`
})

onMounted(() => {
  recolhida.value =
    localStorage.getItem('sidebarRecolhida') === 'true'
})

watch(
  () => route.fullPath,
  () => {
    emit('fechar')
  }
)

function alternarRecolhimento() {
  recolhida.value = !recolhida.value

  localStorage.setItem(
    'sidebarRecolhida',
    String(recolhida.value)
  )
}

function fecharSidebar() {
  emit('fechar')
}

async function fazerLogout() {
  await auth.logout()

  emit('fechar')

  await router.push('/')
}
</script>

<template>
  <aside
    id="sidebar"
    class="sidebar"
    :class="{
      aberta,
      recolhida
    }"
  >
    <div class="sidebar-header">
      <div class="sidebar-logo">
        <div class="sidebar-logo-icon">
          <i class="fa-solid fa-book-open"></i>
        </div>

        <div class="sidebar-brand">
          <span class="sidebar-title">SDA</span>
          <span class="sidebar-subtitle">Editora SENAC</span>
        </div>
      </div>

      <button
        type="button"
        class="sidebar-toggle-btn"
        :title="recolhida ? 'Expandir menu' : 'Recolher menu'"
        :aria-label="recolhida ? 'Expandir menu' : 'Recolher menu'"
        @click="alternarRecolhimento"
      >
        <i
          class="fa-solid"
          :class="
            recolhida
              ? 'fa-chevron-right'
              : 'fa-chevron-left'
          "
        ></i>
      </button>

      <button
        type="button"
        class="sidebar-close-btn"
        title="Fechar menu"
        aria-label="Fechar menu"
        @click="fecharSidebar"
      >
        <i class="fa-solid fa-xmark"></i>
      </button>
    </div>

    <nav class="sidebar-nav">
      <div class="sidebar-menu">
        <div class="nav-section-label">
          Principal
        </div>

        <RouterLink
          :to="rotaDashboard"
          class="nav-item"
          active-class="active"
          exact-active-class="active"
          title="Dashboard"
        >
          <span class="nav-icon">
            <i class="fa-solid fa-gauge-high"></i>
          </span>

          <span class="nav-text">
            Dashboard
          </span>
        </RouterLink>

        <template
          v-if="
            userRole === 'admin' ||
            userRole === 'analista'
          "
        >
          <div class="nav-section-label">
            Cadastros
          </div>

          <RouterLink
            to="/autores"
            class="nav-item"
            active-class="active"
            title="Autores"
          >
            <span class="nav-icon">
              <i class="fa-solid fa-user-pen"></i>
            </span>

            <span class="nav-text">
              Autores
            </span>
          </RouterLink>

          <RouterLink
            to="/obras"
            class="nav-item"
            active-class="active"
            title="Obras"
          >
            <span class="nav-icon">
              <i class="fa-solid fa-book"></i>
            </span>

            <span class="nav-text">
              Obras
            </span>
          </RouterLink>

          <RouterLink
            to="/contratos"
            class="nav-item"
            active-class="active"
            title="Contratos"
          >
            <span class="nav-icon">
              <i class="fa-solid fa-file-contract"></i>
            </span>

            <span class="nav-text">
              Contratos
            </span>
          </RouterLink>

          <div class="nav-section-label">
            Processos
          </div>

          <RouterLink
            to="/importar-vendas"
            class="nav-item"
            active-class="active"
            title="Importar Vendas"
          >
            <span class="nav-icon">
              <i class="fa-solid fa-file-arrow-up"></i>
            </span>

            <span class="nav-text">
              Importar Vendas
            </span>
          </RouterLink>

          <RouterLink
            v-if="userRole === 'admin'"
            to="/apuracao"
            class="nav-item"
            active-class="active"
            title="Apuração Trimestral"
          >
            <span class="nav-icon">
              <i class="fa-solid fa-calculator"></i>
            </span>

            <span class="nav-text">
              Apuração Trimestral
            </span>
          </RouterLink>

          <RouterLink
            to="/documentos"
            class="nav-item"
            active-class="active"
            title="Documentos"
          >
            <span class="nav-icon">
              <i class="fa-solid fa-file-pdf"></i>
            </span>

            <span class="nav-text">
              Documentos
            </span>
          </RouterLink>

          <div class="nav-section-label">
            Financeiro
          </div>

          <RouterLink
            to="/saldos"
            class="nav-item"
            active-class="active"
            title="Saldos Retidos"
          >
            <span class="nav-icon">
              <i class="fa-solid fa-piggy-bank"></i>
            </span>

            <span class="nav-text">
              Saldos Retidos
            </span>
          </RouterLink>

          <RouterLink
            to="/historico"
            class="nav-item"
            active-class="active"
            title="Histórico"
          >
            <span class="nav-icon">
              <i
                class="fa-solid fa-clock-rotate-left"
              ></i>
            </span>

            <span class="nav-text">
              Histórico
            </span>
          </RouterLink>
        </template>

        <template v-if="userRole === 'autor'">
          <div class="nav-section-label">
            Meu Espaço
          </div>

          <RouterLink
            to="/minhas-obras"
            class="nav-item"
            active-class="active"
            title="Minhas Obras"
          >
            <span class="nav-icon">
              <i class="fa-solid fa-book-open"></i>
            </span>

            <span class="nav-text">
              Minhas Obras
            </span>
          </RouterLink>

          <RouterLink
            to="/meus-extratos"
            class="nav-item"
            active-class="active"
            title="Meus Extratos"
          >
            <span class="nav-icon">
              <i
                class="fa-solid fa-file-invoice-dollar"
              ></i>
            </span>

            <span class="nav-text">
              Meus Extratos
            </span>
          </RouterLink>

          <RouterLink
            to="/meus-contratos"
            class="nav-item"
            active-class="active"
            title="Meus Contratos"
          >
            <span class="nav-icon">
              <i
                class="fa-solid fa-file-signature"
              ></i>
            </span>

            <span class="nav-text">
              Meus Contratos
            </span>
          </RouterLink>
        </template>
      </div>

      <div class="sidebar-profile">
        <div class="profile-avatar">
          {{ inicialPerfil }}
        </div>

        <div class="profile-info">
          <span class="profile-name">
            {{ nomePerfil }}
          </span>

          <span class="profile-role">
            {{ descricaoPerfil }}
          </span>
        </div>

        <button
          type="button"
          class="logout-btn"
          title="Sair"
          aria-label="Sair do sistema"
          @click="fazerLogout"
        >
          <i class="fa-solid fa-arrow-right-from-bracket"></i>
        </button>
      </div>
    </nav>
  </aside>
</template>

<style scoped>
.sidebar {
  position: sticky;
  top: 0;
  z-index: 1000;

  display: flex;
  flex: 0 0 280px;
  flex-direction: column;

  width: 280px;
  min-width: 280px;
  height: 100vh;

  color: #e2e8f0;
  background: #0f172a;
  border-right: 1px solid rgba(148, 163, 184, 0.12);

  overflow: hidden;

  transition:
    width 0.25s ease,
    min-width 0.25s ease,
    flex-basis 0.25s ease,
    transform 0.3s ease;
}

.sidebar-header {
  position: relative;

  display: flex;
  align-items: center;
  justify-content: space-between;

  min-height: 76px;
  padding: 14px 16px;

  border-bottom: 1px solid rgba(148, 163, 184, 0.12);
}

.sidebar-logo {
  display: flex;
  align-items: center;
  min-width: 0;
  gap: 12px;
}

.sidebar-logo-icon {
  display: flex;
  flex: 0 0 42px;
  align-items: center;
  justify-content: center;

  width: 42px;
  height: 42px;

  color: #ffffff;
  background: #2563eb;
  border-radius: 12px;
}

.sidebar-logo-icon i {
  font-size: 18px;
}

.sidebar-brand {
  display: flex;
  flex-direction: column;
  min-width: 0;

  transition:
    opacity 0.2s ease,
    visibility 0.2s ease;
}

.sidebar-title {
  color: #ffffff;
  font-size: 18px;
  font-weight: 800;
  line-height: 1.2;
  letter-spacing: 0.04em;
}

.sidebar-subtitle {
  margin-top: 3px;
  color: #94a3b8;
  font-size: 12px;
  white-space: nowrap;
}

.sidebar-toggle-btn,
.sidebar-close-btn {
  display: flex;
  flex: 0 0 34px;
  align-items: center;
  justify-content: center;

  width: 34px;
  height: 34px;
  padding: 0;

  color: #94a3b8;
  background: transparent;
  border: 0;
  border-radius: 8px;

  cursor: pointer;

  transition:
    color 0.2s ease,
    background-color 0.2s ease;
}

.sidebar-toggle-btn:hover,
.sidebar-close-btn:hover {
  color: #ffffff;
  background: rgba(148, 163, 184, 0.14);
}

.sidebar-close-btn {
  display: none;
}

.sidebar-nav {
  display: flex;
  flex: 1;
  flex-direction: column;
  min-height: 0;
}

.sidebar-menu {
  flex: 1;
  padding: 16px 12px;

  overflow-x: hidden;
  overflow-y: auto;

  scrollbar-color: #334155 transparent;
  scrollbar-width: thin;
}

.sidebar-menu::-webkit-scrollbar {
  width: 5px;
}

.sidebar-menu::-webkit-scrollbar-track {
  background: transparent;
}

.sidebar-menu::-webkit-scrollbar-thumb {
  background: #334155;
  border-radius: 99px;
}

.nav-section-label {
  margin: 18px 12px 8px;

  color: #64748b;
  font-size: 10px;
  font-weight: 800;
  letter-spacing: 0.12em;
  text-transform: uppercase;
  white-space: nowrap;

  transition:
    opacity 0.2s ease,
    visibility 0.2s ease;
}

.nav-section-label:first-child {
  margin-top: 4px;
}

.nav-item {
  position: relative;

  display: flex;
  align-items: center;

  min-height: 46px;
  margin-bottom: 4px;
  padding: 0 14px;
  gap: 12px;

  color: #cbd5e1;
  border-radius: 10px;

  font-size: 14px;
  font-weight: 500;
  text-decoration: none;

  overflow: visible;

  transition:
    color 0.2s ease,
    background-color 0.2s ease,
    transform 0.15s ease;
}

.nav-item:hover {
  color: #ffffff;
  background: rgba(148, 163, 184, 0.1);
}

.nav-item.active {
  color: #ffffff;
  background: #2563eb;
  box-shadow: 0 6px 18px rgba(37, 99, 235, 0.22);
}

.nav-icon {
  display: inline-flex;
  align-items: center;
  justify-content: center;

  flex: 0 0 32px;

  width: 32px;
  min-width: 32px;
  height: 32px;

  color: #dbeafe;
  background: transparent;
  border-radius: 8px;

  overflow: visible;
  line-height: 1;

  transition:
    color 0.2s ease,
    background-color 0.2s ease,
    transform 0.15s ease;
}

.nav-icon i {
  display: inline-flex;
  align-items: center;
  justify-content: center;

  width: auto;
  min-width: 18px;
  height: auto;

  overflow: visible;

  font-size: 16px;
  line-height: 1;
}

.nav-item:hover .nav-icon {
  color: #ffffff;
  background: rgba(148, 163, 184, 0.12);
}

.nav-item.active .nav-icon {
  color: #ffffff;
  background: rgba(255, 255, 255, 0.16);
}

.nav-item:hover .nav-icon i {
  transform: scale(1.03);
}

.nav-text {
  display: block;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;

  transition:
    opacity 0.2s ease,
    visibility 0.2s ease;
}

.sidebar-profile {
  display: flex;
  align-items: center;

  min-height: 76px;
  padding: 12px 16px;
  gap: 11px;

  background: rgba(15, 23, 42, 0.96);
  border-top: 1px solid rgba(148, 163, 184, 0.12);
}

.profile-avatar {
  display: flex;
  flex: 0 0 40px;
  align-items: center;
  justify-content: center;

  width: 40px;
  height: 40px;

  color: #ffffff;
  background: #2563eb;
  border-radius: 50%;

  font-size: 14px;
  font-weight: 800;
}

.profile-info {
  display: flex;
  flex: 1;
  flex-direction: column;
  min-width: 0;

  transition:
    opacity 0.2s ease,
    visibility 0.2s ease;
}

.profile-name,
.profile-role {
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}

.profile-name {
  color: #f8fafc;
  font-size: 13px;
  font-weight: 700;
}

.profile-role {
  margin-top: 3px;
  color: #94a3b8;
  font-size: 11px;
}

.logout-btn {
  display: flex;
  flex: 0 0 36px;
  align-items: center;
  justify-content: center;

  width: 36px;
  height: 36px;
  padding: 0;

  color: #94a3b8;
  background: transparent;
  border: 0;
  border-radius: 8px;

  cursor: pointer;

  transition:
    color 0.2s ease,
    background-color 0.2s ease;
}

.logout-btn:hover {
  color: #fecaca;
  background: rgba(239, 68, 68, 0.12);
}

/* Sidebar recolhida no desktop */

.sidebar.recolhida {
  flex-basis: 82px;
  width: 82px;
  min-width: 82px;
}

.sidebar.recolhida .sidebar-header {
  flex-direction: column;
  gap: 10px;

  padding: 16px 0 10px;
}

.sidebar.recolhida .sidebar-brand,
.sidebar.recolhida .nav-text,
.sidebar.recolhida .profile-info,
.sidebar.recolhida .nav-section-label {
  position: absolute;

  width: 1px;
  height: 1px;

  opacity: 0;
  visibility: hidden;
  overflow: hidden;
}

.sidebar.recolhida .sidebar-toggle-btn {
  position: static;

  width: 32px;
  height: 32px;

  color: #cbd5e1;
  background: #1e293b;
  border: 1px solid #334155;
  border-radius: 50%;
}

.sidebar.recolhida .sidebar-toggle-btn:hover {
  color: #f8fafc;
  background: #334155;
}

.sidebar.recolhida .sidebar-menu {
  padding: 24px 12px 16px;
}

.sidebar.recolhida .nav-item {
  justify-content: center;
  padding: 0;
}

.sidebar.recolhida .nav-icon {
  flex-basis: 40px;
  width: 40px;
  min-width: 40px;
  height: 40px;
}

.sidebar.recolhida .sidebar-profile {
  justify-content: center;
  padding: 12px;
}

.sidebar.recolhida .logout-btn {
  display: none;
}

/* Tablet e celular */

@media (max-width: 1024px) {
  .sidebar,
  .sidebar.recolhida {
    position: fixed;
    top: 0;
    left: 0;

    flex-basis: 280px;
    width: 280px;
    min-width: 280px;

    transform: translateX(-100%);
    box-shadow: 16px 0 40px rgba(15, 23, 42, 0.24);
  }

  .sidebar.aberta,
  .sidebar.recolhida.aberta {
    transform: translateX(0);
  }

  .sidebar-toggle-btn {
    display: none;
  }

  .sidebar-close-btn {
    display: flex;
  }

  .sidebar.recolhida .sidebar-header {
    justify-content: space-between;
    padding: 14px 16px;
  }

  .sidebar.recolhida .sidebar-brand,
  .sidebar.recolhida .nav-text,
  .sidebar.recolhida .profile-info,
  .sidebar.recolhida .nav-section-label {
    position: static;

    width: auto;
    height: auto;

    opacity: 1;
    visibility: visible;
    overflow: visible;
  }

  .sidebar.recolhida .sidebar-menu {
    padding: 16px 12px;
  }

  .sidebar.recolhida .nav-item {
    justify-content: flex-start;
    padding: 0 12px;
  }

  .sidebar.recolhida .nav-icon {
  flex-basis: 32px;
  width: 32px;
  min-width: 32px;
  height: 32px;
}

  .sidebar.recolhida .sidebar-profile {
    justify-content: flex-start;
    padding: 12px 16px;
  }

  .sidebar.recolhida .logout-btn {
    display: flex;
  }
}

@media (max-width: 480px) {
  .sidebar,
  .sidebar.recolhida {
    width: min(86vw, 300px);
    min-width: min(86vw, 300px);
  }
}
</style>