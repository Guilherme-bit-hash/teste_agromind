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
      <div class="nav-section-label">Principal</div>
      <RouterLink to="/" class="nav-item" active-class="active">
        <i class="fa-solid fa-gauge-high"></i>
        <span>Dashboard</span>
      </RouterLink>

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
    </nav>
  </aside>
</template>

<script setup>
import { RouterLink } from 'vue-router'
</script>