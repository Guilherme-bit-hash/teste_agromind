<template>
  <div v-if="total > 0" class="pagination-container">
    <div class="pagination-info">
      <span>
        Mostrando 
        <strong>{{ (currentPage - 1) * perPage + 1 }}</strong>
        a 
        <strong>{{ Math.min(currentPage * perPage, total) }}</strong>
        de 
        <strong>{{ total }}</strong>
        registros
      </span>
    </div>
    
    <div class="pagination-controls">
      <button
        class="pagination-btn"
        :disabled="currentPage === 1"
        @click="mudarPagina(currentPage - 1)"
      >
        <i class="fa-solid fa-chevron-left"></i>
      </button>
      
      <button
        v-for="page in paginasVisiveis"
        :key="page"
        class="pagination-btn"
        :class="{ active: page === currentPage }"
        @click="mudarPagina(page)"
      >
        {{ page }}
      </button>
      
      <button
        class="pagination-btn"
        :disabled="currentPage === totalPaginas"
        @click="mudarPagina(currentPage + 1)"
      >
        <i class="fa-solid fa-chevron-right"></i>
      </button>
    </div>
    
    <div class="pagination-per-page">
      <select v-model="perPageModel" @change="onPerPageChange">
        <option :value="10">10</option>
        <option :value="25">25</option>
        <option :value="50">50</option>
        <option :value="100">100</option>
      </select>
      <span>por página</span>
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue'

const props = defineProps({
  total: {
    type: Number,
    required: true,
    default: 0
  },
  currentPage: {
    type: Number,
    required: true,
    default: 1
  },
  perPage: {
    type: Number,
    required: true,
    default: 10
  }
})

const emit = defineEmits(['update:currentPage', 'update:perPage'])

const totalPaginas = computed(() => {
  return Math.ceil(props.total / props.perPage) || 1
})

const perPageModel = computed({
  get: () => props.perPage,
  set: (value) => {
    emit('update:perPage', value)
  }
})

const paginasVisiveis = computed(() => {
  const total = totalPaginas.value
  const atual = props.currentPage
  const visiveis = 5
  
  if (total <= visiveis) {
    return Array.from({ length: total }, (_, i) => i + 1)
  }
  
  let inicio = Math.max(1, atual - Math.floor(visiveis / 2))
  let fim = Math.min(total, inicio + visiveis - 1)
  
  if (fim - inicio + 1 < visiveis) {
    inicio = Math.max(1, fim - visiveis + 1)
  }
  
  return Array.from({ length: fim - inicio + 1 }, (_, i) => inicio + i)
})

const mudarPagina = (page) => {
  if (page >= 1 && page <= totalPaginas.value) {
    emit('update:currentPage', page)
  }
}

const onPerPageChange = () => {
  emit('update:currentPage', 1)
}
</script>

<style scoped>
.pagination-container {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
  padding: 16px 20px;
  border-top: 1px solid #e2e8f0;
  background: #f8fafc;
  border-radius: 0 0 8px 8px;
}

.pagination-info {
  color: #64748b;
  font-size: 13px;
}

.pagination-info strong {
  color: #0f172a;
}

.pagination-controls {
  display: flex;
  gap: 4px;
}

.pagination-btn {
  min-width: 36px;
  height: 36px;
  padding: 0 8px;
  border: 1px solid #e2e8f0;
  border-radius: 6px;
  background: #ffffff;
  color: #334155;
  font-size: 13px;
  font-weight: 500;
  cursor: pointer;
  transition: all 0.2s;
  display: flex;
  align-items: center;
  justify-content: center;
}

.pagination-btn:hover:not(:disabled):not(.active) {
  background: #f1f5f9;
  border-color: #cbd5e1;
}

.pagination-btn.active {
  background: #2563eb;
  border-color: #2563eb;
  color: #ffffff;
}

.pagination-btn:disabled {
  opacity: 0.5;
  cursor: not-allowed;
}

.pagination-per-page {
  display: flex;
  align-items: center;
  gap: 6px;
  font-size: 13px;
  color: #64748b;
}

.pagination-per-page select {
  height: 32px;
  padding: 0 8px;
  border: 1px solid #e2e8f0;
  border-radius: 6px;
  background: #ffffff;
  color: #0f172a;
  font-size: 13px;
  outline: none;
  cursor: pointer;
}

@media (max-width: 768px) {
  .pagination-container {
    flex-direction: column;
    align-items: stretch;
    gap: 12px;
    padding: 12px 16px;
  }
  
  .pagination-info {
    text-align: center;
  }
  
  .pagination-controls {
    justify-content: center;
    flex-wrap: wrap;
  }
  
  .pagination-per-page {
    justify-content: center;
  }
}

@media (max-width: 480px) {
  .pagination-btn {
    min-width: 32px;
    height: 32px;
    font-size: 12px;
  }
  
  .pagination-container {
    padding: 10px 12px;
  }
}
</style>