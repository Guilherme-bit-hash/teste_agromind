<template>
  <div id="body-root">
    <div id="app-shell" class="app-shell">
      <Sidebar />
      
      <div class="main-wrapper">
        <Topbar />
        
        <main id="page-content" class="page-content">
           <RouterView />
        </main>
      </div>
    </div>
  </div>
</template>

<script setup>
import Sidebar from './components/Sidebar.vue'
import Topbar from './components/Topbar.vue'
</script>