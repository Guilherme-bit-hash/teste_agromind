<template>
  <aside id="sidebar" class="sidebar">
    <div class="sidebar-header">
      <div class="sidebar-logo">
        <i class="fa-solid fa-book-open"></i>
        <div>
          <span class="sidebar-title">SDA</span>
          <span class="sidebar-subtitle">Editora SENAC</span>
        </div>
      </div>
      <button id="sidebar-toggle" class="sidebar-toggle-btn" title="Recolher menu">
        <i class="fa-solid fa-chevron-left"></i>
      </button>
    </div>

    <nav class="sidebar-nav">
      <!-- DASHBOARD GERAL (Todo mundo vê) -->
      <div class="nav-section-label">Principal</div>
      <!-- CORREÇÃO: Apontando para /dashboard para garantir o retângulo azul -->
      <RouterLink :to="'/' + (userRole || 'admin')" class="nav-item" active-class="active">
        <i class="fa-solid fa-gauge-high"></i>
        <span>Dashboard</span>
      </RouterLink>

      <!-- MENU RESTRITO: ADMIN E ANALISTA -->
      <template v-if="userRole === 'admin' || userRole === 'analista'">
        <div class="nav-section-label">Cadastros</div>
        
        <RouterLink to="/autores" class="nav-item" active-class="active">
          <i class="fa-solid fa-user-pen"></i>
          <span>Autores</span>
        </RouterLink>

        <RouterLink to="/obras" class="nav-item" active-class="active">
          <i class="fa-solid fa-book"></i>
          <span>Obras</span>
        </RouterLink>

        <RouterLink to="/contratos" class="nav-item" active-class="active">
          <i class="fa-solid fa-file-contract"></i>
          <span>Contratos</span>
        </RouterLink>

        <div class="nav-section-label">Processos</div>

        <RouterLink to="/importar-vendas" class="nav-item" active-class="active">
          <i class="fa-solid fa-file-arrow-up"></i>
          <span>Importar Vendas</span>
        </RouterLink>

        <!-- APURAÇÃO: APENAS ADMIN PODE VER -->
        <template v-if="userRole === 'admin'">
          <RouterLink to="/apuracao" class="nav-item" active-class="active">
            <i class="fa-solid fa-calculator"></i>
            <span>Apuração Trimestral</span>
          </RouterLink>
        </template>

        <RouterLink to="/documentos" class="nav-item" active-class="active">
          <i class="fa-solid fa-file-pdf"></i>
          <span>Documentos</span>
        </RouterLink>

        <div class="nav-section-label">Financeiro</div>

        <RouterLink to="/saldos" class="nav-item" active-class="active">
          <i class="fa-solid fa-piggy-bank"></i>
          <span>Saldos Retidos</span>
        </RouterLink>

        <RouterLink to="/historico" class="nav-item" active-class="active">
          <i class="fa-solid fa-clock-rotate-left"></i>
          <span>Histórico</span>
        </RouterLink>
      </template>

      <!-- ======================================================= -->
      <!-- MENU RESTRITO: EXCLUSIVO DO AUTOR                       -->
      <!-- ======================================================= -->
      <template v-if="userRole === 'autor'">
        <div class="nav-section-label">Meu Espaço</div>

        <RouterLink to="/minhas-obras" class="nav-item" active-class="active">
          <i class="fa-solid fa-book-open"></i>
          <span>Minhas Obras</span>
        </RouterLink>

        <RouterLink to="/meus-extratos" class="nav-item" active-class="active">
          <i class="fa-solid fa-file-invoice-dollar"></i>
          <span>Meus Extratos</span>
        </RouterLink>

        <RouterLink to="/meus-contratos" class="nav-item" active-class="active">
          <i class="fa-solid fa-file-signature"></i>
          <span>Meus Contratos</span>
        </RouterLink>
      </template>

      <!-- Widget de Perfil / Logout (Rodapé da Sidebar) -->
      <div class="sidebar-profile">
        <div class="profile-avatar">
          <!-- Pega a primeira letra da role para o Avatar -->
          <span>{{ userRole ? userRole.charAt(0).toUpperCase() : 'U' }}</span>
        </div>

        <div class="profile-info">
          <!-- Nome dinâmico baseado na variável userRole -->
          <span class="profile-name">
            {{ userRole === 'admin' ? 'Administrador' : (userRole === 'autor' ? 'Autor Parceiro' : 'Analista') }}
          </span>
          <span class="profile-role">
            {{ userRole === 'admin' ? 'Gestor Financeiro' : (userRole === 'autor' ? 'Acesso Externo' : 'Direitos Autorais') }}
          </span>
        </div>

        <button @click="fazerLogout" class="logout-btn" style="cursor: pointer;">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
            <polyline points="16 17 21 12 16 7"></polyline>
            <line x1="21" y1="12" x2="9" y2="12"></line>
          </svg>
        </button>
      </div>

    </nav>
  </aside>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { RouterLink, useRouter } from 'vue-router'

const router = useRouter()

// Variável que vai armazenar o perfil
const userRole = ref('') 

// CORREÇÃO: Lê o localStorage assim que o componente é montado
onMounted(() => {
  // Pega o perfil salvo no login. Se não tiver nada, assume 'admin' temporariamente
  userRole.value = localStorage.getItem('userRole') || 'admin'
})

const fazerLogout = () => {
  console.log('Saindo do sistema...')
  // CORREÇÃO: Limpa a "memória" ao sair para não dar conflito no próximo login
  localStorage.removeItem('userRole')
  router.push('/')
}
</script>

<style scoped>
.sidebar {
  position: sticky;
  top: 0;
  height: 100vh;
  overflow-y: auto;
  display: flex;
  flex-direction: column;
}

/* Garante que o perfil fique colado lá embaixo na tela */
.sidebar-profile {
  margin-top: auto;
}
</style>