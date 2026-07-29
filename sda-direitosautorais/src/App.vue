<script setup>
import { RouterView } from 'vue-router'
import Sidebar from './components/Sidebar.vue'
import Topbar from './components/Topbar.vue'
</script>

<template>
  <div class="app-layout">
    
   <Sidebar v-if="$route.name !== 'login'" />

    <div class="main-wrapper">
      
      
      <Topbar v-if="$route.name !== 'login'" />

      <RouterView />
      
    </div>
  </div>
</template>

<style>
body, html, #app {
  background-color: #f1f5f9 !important;
  margin: 0;
  padding: 0;
}

.app-layout {
  display: flex;
  min-height: 100vh;
}
.main-wrapper {
  flex-grow: 1;
  display: flex;
  flex-direction: column;
}
</style>