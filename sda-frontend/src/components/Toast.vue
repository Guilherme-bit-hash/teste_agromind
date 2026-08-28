<template>
  <Teleport to="body">
    <div class="toast-container">
      <div
        v-for="toast in toasts"
        :key="toast.id"
        class="toast"
        :class="toast.type"
        @click="remover(toast.id)"
      >
        <div class="toast-icon">
          <i :class="iconeToast(toast.type)"></i>
        </div>
        <div class="toast-content">
          <strong v-if="toast.title">{{ toast.title }}</strong>
          <span>{{ toast.message }}</span>
        </div>
        <button class="toast-close" @click.stop="remover(toast.id)">
          <i class="fa-solid fa-xmark"></i>
        </button>
      </div>
    </div>
  </Teleport>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue'

const toasts = ref([])
let nextId = 0

const iconeToast = (type) => {
  const icones = {
    success: 'fa-solid fa-circle-check',
    error: 'fa-solid fa-circle-exclamation',
    warning: 'fa-solid fa-triangle-exclamation',
    info: 'fa-solid fa-circle-info'
  }
  return icones[type] || icones.info
}

const adicionar = (message, type = 'info', title = '', duration = 4000) => {
  const id = ++nextId
  toasts.value.push({ id, message, type, title })
  
  if (duration > 0) {
    setTimeout(() => remover(id), duration)
  }
  
  return id
}

const remover = (id) => {
  const index = toasts.value.findIndex(t => t.id === id)
  if (index !== -1) {
    toasts.value.splice(index, 1)
  }
}

const limpar = () => {
  toasts.value = []
}

// Expor métodos globalmente
window.$toast = {
  success: (msg, title = '') => adicionar(msg, 'success', title),
  error: (msg, title = '') => adicionar(msg, 'error', title),
  warning: (msg, title = '') => adicionar(msg, 'warning', title),
  info: (msg, title = '') => adicionar(msg, 'info', title),
  limpar
}

onUnmounted(() => {
  delete window.$toast
})
</script>

<style scoped>
.toast-container {
  position: fixed;
  top: 24px;
  right: 24px;
  z-index: 99999;
  display: flex;
  flex-direction: column;
  gap: 10px;
  max-width: 420px;
  width: 100%;
  pointer-events: none;
}

.toast {
  pointer-events: auto;
  background: #ffffff;
  border-radius: 10px;
  padding: 14px 16px;
  display: flex;
  align-items: flex-start;
  gap: 12px;
  box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
  border-left: 4px solid #64748b;
  animation: slideInRight 0.3s ease-out;
  cursor: pointer;
  transition: transform 0.2s, opacity 0.2s;
}

.toast:hover {
  transform: translateX(-4px);
}

.toast-icon {
  flex-shrink: 0;
  width: 32px;
  height: 32px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 16px;
}

.toast-content {
  flex: 1;
  min-width: 0;
}

.toast-content strong {
  display: block;
  font-size: 13px;
  margin-bottom: 2px;
  color: #0f172a;
}

.toast-content span {
  font-size: 13px;
  color: #334155;
  line-height: 1.4;
}

.toast-close {
  flex-shrink: 0;
  background: transparent;
  border: none;
  color: #94a3b8;
  font-size: 16px;
  cursor: pointer;
  padding: 4px;
  border-radius: 4px;
  transition: background 0.2s;
}

.toast-close:hover {
  background: #f1f5f9;
}

/* Tipos */
.toast.success {
  border-left-color: #22c55e;
}

.toast.success .toast-icon {
  background: #f0fdf4;
  color: #22c55e;
}

.toast.error {
  border-left-color: #ef4444;
}

.toast.error .toast-icon {
  background: #fef2f2;
  color: #ef4444;
}

.toast.warning {
  border-left-color: #f59e0b;
}

.toast.warning .toast-icon {
  background: #fffbeb;
  color: #f59e0b;
}

.toast.info {
  border-left-color: #3b82f6;
}

.toast.info .toast-icon {
  background: #eff6ff;
  color: #3b82f6;
}

/* Animações */
@keyframes slideInRight {
  from {
    opacity: 0;
    transform: translateX(100%);
  }
  to {
    opacity: 1;
    transform: translateX(0);
  }
}

@keyframes slideOutRight {
  from {
    opacity: 1;
    transform: translateX(0);
  }
  to {
    opacity: 0;
    transform: translateX(100%);
  }
}

.toast.removing {
  animation: slideOutRight 0.3s ease-in forwards;
}

/* Responsivo */
@media (max-width: 480px) {
  .toast-container {
    top: 12px;
    right: 12px;
    left: 12px;
    max-width: none;
  }
  
  .toast {
    padding: 12px 14px;
  }
}
</style>