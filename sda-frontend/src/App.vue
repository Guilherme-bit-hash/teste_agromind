<script setup>
import { computed, ref, watch } from 'vue'
import { RouterView, useRoute } from 'vue-router'

import Sidebar from './components/Sidebar.vue'
import Topbar from './components/Topbar.vue'
import Toast from '@/components/Toast.vue'

const route = useRoute()

const sidebarAberta = ref(false)

const exibirLayout = computed(() => route.name !== 'login')

function alternarSidebar() {
  sidebarAberta.value = !sidebarAberta.value
}

function fecharSidebar() {
  sidebarAberta.value = false
}

// Fecha automaticamente ao trocar de página
watch(
  () => route.fullPath,
  () => {
    sidebarAberta.value = false
  }
)

// Evita ficar preso aberto quando voltar para desktop
window.addEventListener('resize', () => {
  if (window.innerWidth > 1024) {
    sidebarAberta.value = false
  }
})
</script>

<template>
  <div class="app-layout">
    <!-- Sidebar (apenas quando logado) -->
    <Sidebar
      v-if="exibirLayout"
      :aberta="sidebarAberta"
      @fechar="fecharSidebar"
    />

    <!-- Overlay do sidebar (mobile) -->
    <Transition name="fade">
      <div
        v-if="sidebarAberta"
        class="sidebar-overlay"
        @click="fecharSidebar"
      />
    </Transition>

    <!-- Conteúdo principal -->
    <div class="main-wrapper">
      <!-- Topbar (apenas quando logado) -->
      <Topbar
        v-if="exibirLayout"
        @alternar-sidebar="alternarSidebar"
      />

      <!-- ✅ APENAS UM RouterView -->
      <main
        class="page-content"
        :class="{ 'login-content': !exibirLayout }"
      >
        <RouterView />
      </main>
    </div>

    <!-- ✅ Toast movido para fora do layout, mas DENTRO do template principal -->
    <Toast />
  </div>
</template>

<style>
:root {
  --bg: #f1f5f9;
  --card: #ffffff;
  --sidebar: 280px;
}

*,
*::before,
*::after {
  box-sizing: border-box;
}

html,
body,
#app {
  width: 100%;
  min-height: 100%;
  margin: 0;
  padding: 0;
}

body {
  background: var(--bg);
  overflow-x: hidden;
  font-family:
    Inter,
    system-ui,
    -apple-system,
    BlinkMacSystemFont,
    "Segoe UI",
    sans-serif;
}

button,
input,
textarea,
select {
  font: inherit;
}

a {
  color: inherit;
  text-decoration: none;
}

.app-layout {
  display: flex;
  min-height: 100vh;
  width: 100%;
  background: var(--bg);
  position: relative;
}

.main-wrapper {
  display: flex;
  flex: 1;
  flex-direction: column;
  min-width: 0;
  min-height: 100vh;
  overflow: hidden;
}

.page-content {
  flex: 1;
  width: 100%;
  min-width: 0;
  padding: 24px;
  overflow-x: hidden;
}

.login-content {
  padding: 0;
}

.sem-layout .main-wrapper {
  width: 100%;
}

.sidebar-overlay {
  position: fixed;
  inset: 0;
  z-index: 998;
  background: rgba(15, 23, 42, .55);
  backdrop-filter: blur(2px);
}

/* animação */
.fade-enter-active,
.fade-leave-active {
  transition: .25s;
}

.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}

/* Responsividade */
@media (max-width: 1200px) {
  .page-content {
    padding: 20px;
  }
}

@media (max-width: 1024px) {
  .page-content {
    padding: 18px;
  }
}

@media (max-width: 768px) {
  .page-content {
    padding: 16px;
  }
}

@media (max-width: 480px) {
  .page-content {
    padding: 12px;
  }
}
</style>