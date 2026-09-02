<template>
  <div class="page-content-wrapper">
    <div class="page-header">
      <div>
        <h1 class="page-title">Documentos</h1>
        <p class="page-subtitle">Visualização de demonstrativos, pedidos e cartas gerados</p>
      </div>
    </div>

    <div class="card">
      <div class="card-body">
        <div v-if="loading" class="text-center">Carregando documentos...</div>
        <div v-else-if="error" class="text-center text-danger">{{ error }}</div>
        <div v-else-if="documentos.length === 0"
          style="display:flex;flex-direction:column;align-items:center;justify-content:center;padding:4rem 2rem;text-align:center">
          <i class="fa-solid fa-file-circle-question"
            style="font-size: 4rem; color: #cbd5e1; margin-bottom: 1.5rem;"></i>
          <h2 style="font-size: 1.25rem; font-weight: 600; margin-bottom: 0.5rem;">Nenhum documento gerado</h2>
          <p style="color: var(--text-muted); margin-bottom: 2rem;">Execute a apuração trimestral para gerar
            os<br>documentos de royalties.</p>
          <RouterLink to="/apuracao" class="btn btn-primary">
            <i class="fa-solid fa-calculator"></i> Ir para Apuração
          </RouterLink>
        </div>
        <div v-else>
          <div class="table-wrapper">
            <table>
              <thead>
                <tr>
                  <th>Tipo</th>
                  <th>Data</th>
                  <th>Arquivo</th>
                  <th>Ações</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="doc in documentosPaginados" :key="doc.id">
                  <td>{{ doc.tipo || doc.nome || 'Documento' }}</td>
                  <td>{{ doc.data || doc.created_at || '—' }}</td>
                  <td>{{ doc.arquivo || doc.path || '—' }}</td>
                  <td><a :href="doc.url || doc.path || '#'" target="_blank" class="btn btn-ghost btn-sm">Abrir</a></td>
                </tr>
              </tbody>
            </table>
          </div>
          <Pagination :total="totalDocumentos" v-model:currentPage="paginaAtual" v-model:perPage="itensPorPagina" />
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import documentosService from '@/services/documentosService.js'
import Pagination from '@/components/Pagination.vue'

const documentos = ref([])
const loading = ref(false)
const error = ref(null)

const paginaAtual = ref(1)
const itensPorPagina = ref(10)
const totalDocumentos = ref(0)

const documentosPaginados = computed(() => {
  const inicio = (paginaAtual.value - 1) * itensPorPagina.value
  return documentos.value.slice(inicio, inicio + itensPorPagina.value)
})

async function loadDocumentos() {
  loading.value = true
  error.value = null
  try {
    const response = await documentosService.listar({
      page: paginaAtual.value,
      per_page: itensPorPagina.value
    })
    documentos.value = response.data || response || []
    totalDocumentos.value = documentos.value.length
  } catch (err) {
    const mensagem = err.response?.data?.mensagem || err.message || 'Erro ao carregar documentos'
    error.value = mensagem
    window.$toast.error(mensagem)
  } finally {
    loading.value = false
  }
}

onMounted(loadDocumentos) // Documentos carregados uma única vez; a paginação é reativa no cliente.
</script>