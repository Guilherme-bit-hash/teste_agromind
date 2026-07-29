<script setup>
import { computed, onMounted, ref } from 'vue'
import { useRoute } from 'vue-router'

const emit = defineEmits(['alternar-sidebar'])

const route = useRoute()

const userRole = ref('admin')
const cicloAtual = ref('1º Trimestre 2026')

const titulos = {
  admin: 'Dashboard',
  analista: 'Dashboard',
  autor: 'Dashboard',
  autores: 'Autores',
  obras: 'Obras',
  contratos: 'Contratos',
  'importar-vendas': 'Importar Vendas',
  apuracao: 'Apuração Trimestral',
  documentos: 'Documentos',
  saldos: 'Saldos Retidos',
  historico: 'Histórico',
  'minhas-obras': 'Minhas Obras',
  'meus-extratos': 'Meus Extratos',
  'meus-contratos': 'Meus Contratos'
}

const tituloPagina = computed(() => {
  return route.meta?.title || titulos[route.name] || 'SDA'
})

const inicialUsuario = computed(() => {
  return userRole.value?.charAt(0).toUpperCase() || 'U'
})

const nomeUsuario = computed(() => {
  if (userRole.value === 'admin') return 'Administrador'
  if (userRole.value === 'autor') return 'Autor Parceiro'
  return 'Analista'
})

onMounted(() => {
  userRole.value = localStorage.getItem('userRole') || 'admin'
})

function alternarSidebar() {
  emit('alternar-sidebar')
}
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

      <div class="breadcrumb" aria-label="Página atual">
        <span>{{ tituloPagina }}</span>
      </div>
    </div>

    <div class="topbar-right">
      <div class="topbar-cycle" title="Ciclo atual">
        <i class="fa-regular fa-calendar"></i>
        <span>{{ cicloAtual }}</span>
      </div>

      <button
        type="button"
        class="notification-btn"
        title="Notificações"
        aria-label="Abrir notificações"
      >
        <i class="fa-solid fa-bell"></i>
        <span class="notification-dot" aria-hidden="true"></span>
      </button>

      <div
        class="topbar-user"
        :title="nomeUsuario"
        :aria-label="`Usuário: ${nomeUsuario}`"
      >
        <div class="user-avatar">
          {{ inicialUsuario }}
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

.notification-dot {
  position: absolute;
  top: 8px;
  right: 8px;

  width: 8px;
  height: 8px;

  background: #ef4444;
  border: 2px solid #ffffff;
  border-radius: 50%;
}

.topbar-user {
  display: flex;
  align-items: center;
}

.user-avatar {
  display: flex;
  align-items: center;
  justify-content: center;

  width: 40px;
  height: 40px;

  color: #ffffff;
  background: linear-gradient(135deg, #2563eb, #1d4ed8);
  border: 2px solid #dbeafe;
  border-radius: 50%;
  box-shadow: 0 4px 12px rgba(37, 99, 235, 0.18);

  font-size: 14px;
  font-weight: 800;
  user-select: none;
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
}

@media (max-width: 480px) {
  .topbar {
    padding: 0 12px;
  }

  .breadcrumb {
    max-width: 135px;
  }

  .notification-btn {
    display: none;
  }
}
</style>
