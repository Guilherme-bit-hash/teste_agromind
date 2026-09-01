<template>
  <div class="page-content-wrapper">
    <div class="page-header">
      <div>
        <h1 class="page-title">Importar Vendas</h1>
        <p class="page-subtitle">
          Importação dos relatórios MXM e Sinke ·
          Ciclo: {{ cicloAtual }}
        </p>
      </div>
      <div class="page-header-actions">
        <button class="btn btn-outline" :disabled="loading" @click="carregarDados">
          <i :class="loading ? 'fa-solid fa-spinner fa-spin' : 'fa-solid fa-rotate'"></i>
          Atualizar
        </button>
      </div>
    </div>

    <div v-if="mensagemSucesso" class="alert alert-success">
      <i class="fa-solid fa-circle-check"></i>
      <span>{{ mensagemSucesso }}</span>
      <button class="alert-close" @click="mensagemSucesso = ''">×</button>
    </div>

    <div v-if="mensagemErro" class="alert alert-error">
      <i class="fa-solid fa-circle-exclamation"></i>
      <span>{{ mensagemErro }}</span>
      <button class="alert-close" @click="mensagemErro = ''">×</button>
    </div>

    <div class="sources-grid">
      <!-- MXM -->
      <div class="card source-card">
        <div class="source-header">
          <div class="source-identification">
            <div class="source-icon source-icon-mxm">
              <i class="fa-solid fa-file-excel"></i>
            </div>
            <div>
              <div class="source-name">Sistema MXM</div>
              <div class="source-description">Arquivo XLSX</div>
            </div>
          </div>
        </div>

        <form @submit.prevent="enviarArquivoMxm">
          <div class="upload-zone" :class="{ dragging: arrastandoMxm, disabled: enviando }"
            @click="selecionarArquivoMxm"
            @dragenter.prevent="arrastandoMxm = true"
            @dragleave.prevent="arrastandoMxm = false"
            @dragover.prevent
            @drop.prevent="receberArquivoMxm">
            <i :class="enviando ? 'fa-solid fa-spinner fa-spin' : 'fa-solid fa-file-excel'"></i>
            <span>{{ enviando ? 'Enviando...' : 'Clique ou arraste o arquivo MXM' }}</span>
            <small>Formato: XLSX</small>
          </div>

          <input ref="inputMxm" type="file" accept=".xlsx" hidden @change="arquivoMxmSelecionado" />

          <div v-if="arquivoMxm" class="selected-file">
            <i class="fa-solid fa-file-excel"></i>
            <span>{{ arquivoMxm.name }}</span>
            <button type="button" class="remove-file" @click="limparArquivoMxm">×</button>
          </div>

          <button type="submit" class="btn btn-primary btn-full" :disabled="enviando || !arquivoMxm">
            <i :class="enviando ? 'fa-solid fa-spinner fa-spin' : 'fa-solid fa-upload'"></i>
            {{ enviando ? 'Enviando...' : 'Enviar' }}
          </button>
        </form>
      </div>

      <!-- Sinke -->
      <div class="card source-card">
        <div class="source-header">
          <div class="source-identification">
            <div class="source-icon source-icon-sinke">
              <i class="fa-solid fa-file-csv"></i>
            </div>
            <div>
              <div class="source-name">Sistema Sinke</div>
              <div class="source-description">Arquivo CSV</div>
            </div>
          </div>
        </div>

        <form @submit.prevent="enviarArquivoSinke">
          <div class="upload-zone" :class="{ dragging: arrastandoSinke, disabled: enviando }"
            @click="selecionarArquivoSinke"
            @dragenter.prevent="arrastandoSinke = true"
            @dragleave.prevent="arrastandoSinke = false"
            @dragover.prevent
            @drop.prevent="receberArquivoSinke">
            <i :class="enviando ? 'fa-solid fa-spinner fa-spin' : 'fa-solid fa-file-csv'"></i>
            <span>{{ enviando ? 'Enviando...' : 'Clique ou arraste o arquivo Sinke' }}</span>
            <small>Formato: CSV</small>
          </div>

          <input ref="inputSinke" type="file" accept=".csv" hidden @change="arquivoSinkeSelecionado" />

          <div v-if="arquivoSinke" class="selected-file">
            <i class="fa-solid fa-file-csv"></i>
            <span>{{ arquivoSinke.name }}</span>
            <button type="button" class="remove-file" @click="limparArquivoSinke">×</button>
          </div>

          <button type="submit" class="btn btn-primary btn-full" :disabled="enviando || !arquivoSinke">
            <i :class="enviando ? 'fa-solid fa-spinner fa-spin' : 'fa-solid fa-upload'"></i>
            {{ enviando ? 'Enviando...' : 'Enviar' }}
          </button>
        </form>
      </div>
    </div>

    <div class="summary-grid">
      <div class="card summary-card">
        <div class="summary-icon"><i class="fa-solid fa-file-import"></i></div>
        <div>
          <span>Total</span>
          <strong>{{ importacoes.length }}</strong>
        </div>
      </div>
      <div class="card summary-card">
        <div class="summary-icon summary-icon-success"><i class="fa-solid fa-circle-check"></i></div>
        <div>
          <span>Concluídas</span>
          <strong>{{ resumo.concluidas }}</strong>
        </div>
      </div>
      <div class="card summary-card">
        <div class="summary-icon summary-icon-warning"><i class="fa-solid fa-clock"></i></div>
        <div>
          <span>Processando</span>
          <strong>{{ resumo.processando }}</strong>
        </div>
      </div>
      <div class="card summary-card">
        <div class="summary-icon summary-icon-error"><i class="fa-solid fa-triangle-exclamation"></i></div>
        <div>
          <span>Erros</span>
          <strong>{{ resumo.erros }}</strong>
        </div>
      </div>
    </div>

    <div class="card" v-if="resultadoImportacao">
      <div class="card-header">
        <h3><i class="fa-solid fa-file-circle-check"></i> Resumo do Processamento</h3>
      </div>
      <div class="card-body">
        <div class="result-grid">
          <div class="result-item">
            <span>Arquivo</span>
            <strong>{{ resultadoImportacao?.nome_arquivo || '—' }}</strong>
          </div>
          <div class="result-item">
            <span>Origem</span>
            <strong>{{ resultadoImportacao?.origem?.toUpperCase() || '—' }}</strong>
          </div>
          <div class="result-item">
            <span>Status</span>
            <span class="badge" :class="resultadoImportacao?.status === 'Concluído' ? 'badge-success' : 'badge-warning'">
              {{ resultadoImportacao?.status || '—' }}
            </span>
          </div>
          <div class="result-item">
            <span>Competência</span>
            <strong>{{ resultadoImportacao?.competencia || '—' }}</strong>
          </div>
        </div>
      </div>
    </div>

    <div class="card">
      <div class="history-header">
        <div>
          <h3><i class="fa-solid fa-list-check"></i> Importações realizadas</h3>
          <p>Histórico dos relatórios enviados</p>
        </div>
        <div class="calculation-status">
          <span class="badge" :class="cicloPronto ? 'badge-success' : 'badge-warning'">
            <i :class="cicloPronto ? 'fa-solid fa-check-double' : 'fa-solid fa-clock'"></i>
            {{ cicloPronto ? 'Ciclo pronto para calcular' : 'Aguardando importações' }}
          </span>
          <button class="btn btn-primary" @click="irParaApuração">
            <i class="fa-solid fa-calculator"></i> Ir para Apuração
          </button>
        </div>
      </div>

      <div class="table-wrapper">
        <table>
          <thead>
            <tr>
              <th>Arquivo</th>
              <th>Origem</th>
              <th>Competência</th>
              <th>Status</th>
              <th>Data</th>
              <th>Ações</th>
            </tr>
          </thead>
          <tbody>
            <tr v-if="loading">
              <td colspan="6" class="table-empty"><i class="fa-solid fa-spinner fa-spin"></i> Carregando...</td>
            </tr>
            <tr v-else-if="importacoes.length === 0">
              <td colspan="6" class="table-empty"><i class="fa-solid fa-file-import"></i> Nenhuma importação</td>
            </tr>
            <tr v-for="item in importacoes" :key="item.id_importacoes">
              <td>{{ item.nome_arquivo || '—' }}</td>
              <td><span class="badge" :class="item.origem === 'mxm' ? 'badge-primary' : 'badge-warning'">{{ item.origem?.toUpperCase() }}</span></td>
              <td>{{ item.competencia || '—' }}</td>
              <td><span class="badge" :class="item.status === 'Concluído' ? 'badge-success' : 'badge-warning'">{{ item.status || '—' }}</span></td>
              <td>{{ formatarData(item.created_at) }}</td>
              <td>
                <div class="actions-group">
                  <button class="btn btn-outline btn-sm btn-icon" title="Visualizar detalhes" @click="verDetalhes(item)">
                    <i class="fa-solid fa-eye"></i>
                  </button>
                  <button class="btn btn-outline btn-sm btn-icon action-delete" title="Excluir importação" @click="excluirImportacao(item)">
                    <i class="fa-solid fa-trash"></i>
                  </button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <div v-if="modalAberto" class="modal-overlay" @mousedown.self="modalAberto = false">
      <div class="modal-box">
        <div class="modal-header">
          <div>
            <h2>Detalhes da Importação</h2>
            <p>{{ itemSelecionado?.nome_arquivo || 'Arquivo não informado' }}</p>
          </div>
          <button class="close-btn" @click="modalAberto = false">
            <i class="fa-solid fa-xmark"></i>
          </button>
        </div>
        <div class="modal-body">
          <div class="details-grid">
            <div class="detail-item">
              <span>Arquivo</span>
              <strong>{{ itemSelecionado?.nome_arquivo || '—' }}</strong>
            </div>
            <div class="detail-item">
              <span>Origem</span>
              <strong>{{ itemSelecionado?.origem?.toUpperCase() || '—' }}</strong>
            </div>
            <div class="detail-item">
              <span>Competência</span>
              <strong>{{ itemSelecionado?.competencia || '—' }}</strong>
            </div>
            <div class="detail-item">
              <span>Status</span>
              <strong>{{ itemSelecionado?.status || '—' }}</strong>
            </div>
            <div class="detail-item">
              <span>Data</span>
              <strong>{{ formatarData(itemSelecionado?.created_at) }}</strong>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button class="btn btn-outline" @click="modalAberto = false">Fechar</button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import api from '@/api'

const router = useRouter()

const importacoes = ref([])
const loading = ref(false)
const enviando = ref(false)
const mensagemSucesso = ref('')
const mensagemErro = ref('')

const arquivoMxm = ref(null)
const arquivoSinke = ref(null)
const inputMxm = ref(null)
const inputSinke = ref(null)
const arrastandoMxm = ref(false)
const arrastandoSinke = ref(false)

const modalAberto = ref(false)
const itemSelecionado = ref(null)
const resultadoImportacao = ref(null)

const dataAtual = new Date()
const trimestre = Math.ceil((dataAtual.getMonth() + 1) / 3)
const cicloAtual = `${trimestre}º Trimestre ${dataAtual.getFullYear()}`

const competenciaAtual = `${dataAtual.getFullYear()}-${String(dataAtual.getMonth() + 1).padStart(2, '0')}`

const resumo = computed(() => {
  const total = importacoes.value.length
  const concluidas = importacoes.value.filter(i => i.status === 'Concluído').length
  const processando = importacoes.value.filter(i => i.status === 'Processando' || i.status === 'Pendente').length
  const erros = importacoes.value.filter(i => i.status === 'Erro').length
  return { total, concluidas, processando, erros }
})

const cicloPronto = computed(() => {
  const temMxm = importacoes.value.some(i => i.origem === 'mxm' && i.status === 'Concluído')
  const temSinke = importacoes.value.some(i => i.origem === 'sinke' && i.status === 'Concluído')
  return temMxm && temSinke
})

const formatarData = (data) => {
  if (!data) return '—'
  const d = new Date(data)
  if (isNaN(d.getTime())) return '—'
  return d.toLocaleDateString('pt-BR')
}

const selecionarArquivoMxm = () => {
  if (!enviando.value) inputMxm.value?.click()
}

const selecionarArquivoSinke = () => {
  if (!enviando.value) inputSinke.value?.click()
}

const arquivoMxmSelecionado = (e) => {
  const file = e.target.files[0]
  if (file) arquivoMxm.value = file
  e.target.value = ''
}

const arquivoSinkeSelecionado = (e) => {
  const file = e.target.files[0]
  if (file) arquivoSinke.value = file
  e.target.value = ''
}

const receberArquivoMxm = (e) => {
  const file = e.dataTransfer.files[0]
  if (file) arquivoMxm.value = file
  arrastandoMxm.value = false
}

const receberArquivoSinke = (e) => {
  const file = e.dataTransfer.files[0]
  if (file) arquivoSinke.value = file
  arrastandoSinke.value = false
}

const limparArquivoMxm = () => {
  arquivoMxm.value = null
  if (inputMxm.value) inputMxm.value.value = ''
}

const limparArquivoSinke = () => {
  arquivoSinke.value = null
  if (inputSinke.value) inputSinke.value.value = ''
}

const carregarDados = async () => {
  loading.value = true
  mensagemErro.value = ''
  try {
    const response = await api.get('/importacoes')
    importacoes.value = response.data || []
  } catch (error) {
    console.error('Erro ao carregar:', error)
    window.$toast.error('Erro ao carregar importações')
  } finally {
    loading.value = false
  }
}

const enviarArquivoMxm = async () => {
  if (!arquivoMxm.value) return
  enviando.value = true
  mensagemErro.value = ''
  mensagemSucesso.value = ''

  try {
    const formData = new FormData()
    formData.append('arquivo', arquivoMxm.value)
    formData.append('origem', 'mxm')
    formData.append('competencia', competenciaAtual)

    const response = await api.post('/importacoes/arquivo', formData, {
      headers: { 'Content-Type': 'multipart/form-data' }
    })

    resultadoImportacao.value = response.data?.data
    window.$toast.success(response.data?.message || 'Arquivo MXM importado com sucesso!')
    limparArquivoMxm()
    await carregarDados()
  } catch (error) {
    console.error('Erro ao importar MXM:', error)
    window.$toast.error(error.response?.data?.message || 'Erro ao importar arquivo MXM')
  } finally {
    enviando.value = false
  }
}

const enviarArquivoSinke = async () => {
  if (!arquivoSinke.value) return
  enviando.value = true
  mensagemErro.value = ''
  mensagemSucesso.value = ''

  try {
    const formData = new FormData()
    formData.append('arquivo', arquivoSinke.value)
    formData.append('origem', 'sinke')
    formData.append('competencia', competenciaAtual)

    const response = await api.post('/importacoes/arquivo', formData, {
      headers: { 'Content-Type': 'multipart/form-data' }
    })

    resultadoImportacao.value = response.data?.data
    window.$toast.success(response.data?.message || 'Arquivo Sinke importado com sucesso!')
    limparArquivoSinke()
    await carregarDados()
  } catch (error) {
    console.error('Erro ao importar Sinke:', error)
    window.$toast.error(error.response?.data?.message || 'Erro ao importar arquivo Sinke')
  } finally {
    enviando.value = false
  }
}

const excluirImportacao = async (item) => {
  if (!confirm(`Deseja excluir a importação "${item.nome_arquivo || item.arquivo}"?`)) {
    return
  }

  try {
    await api.delete(`/importacoes/${item.id_importacoes}`)
    window.$toast.success('Importação excluída com sucesso!')
    await carregarDados()
  } catch (error) {
    console.error('Erro ao excluir:', error)
    window.$toast.error(error.response?.data?.message || 'Erro ao excluir importação')
  }
}

const verDetalhes = (item) => {
  itemSelecionado.value = item
  modalAberto.value = true
}

const irParaApuração = () => {
  router.push({ name: 'apuracao' })
}

onMounted(() => {
  carregarDados()
})
</script>

<style scoped>
.page-content-wrapper {
  padding: 24px;
  width: 100%;
  max-width: 100%;
  box-sizing: border-box;
}

.page-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 24px;
  flex-wrap: wrap;
  gap: 16px;
}

.page-title {
  font-size: 24px;
  font-weight: 700;
  color: #0f172a;
  margin: 0;
}

.page-subtitle {
  color: #64748b;
  font-size: 14px;
  margin: 4px 0 0;
}

.page-header-actions {
  display: flex;
  gap: 8px;
}

.sources-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 24px;
  margin-bottom: 24px;
}

.source-card {
  background: #fff;
  border-radius: 12px;
  border: 1px solid #e2e8f0;
  overflow: hidden;
}

.source-header {
  padding: 16px 20px;
  border-bottom: 1px solid #e2e8f0;
  display: flex;
  align-items: center;
  gap: 12px;
}

.source-identification {
  display: flex;
  align-items: center;
  gap: 12px;
}

.source-icon {
  width: 40px;
  height: 40px;
  border-radius: 8px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 18px;
  flex-shrink: 0;
}

.source-icon-mxm {
  background: #e0f2fe;
  color: #0284c7;
}

.source-icon-sinke {
  background: #ffedd5;
  color: #ea580c;
}

.source-name {
  font-weight: 600;
  font-size: 14px;
  color: #0f172a;
}

.source-description {
  font-size: 12px;
  color: #64748b;
  margin-top: 2px;
}

.upload-zone {
  border: 2px dashed #cbd5e1;
  border-radius: 8px;
  padding: 32px 20px;
  text-align: center;
  cursor: pointer;
  transition: all 0.2s;
  margin: 16px 20px;
}

.upload-zone:hover,
.upload-zone.dragging {
  border-color: #3b82f6;
  background: #f8fafc;
}

.upload-zone.disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

.upload-zone i {
  font-size: 32px;
  color: #94a3b8;
  display: block;
  margin-bottom: 8px;
}

.upload-zone span {
  font-weight: 500;
  color: #0f172a;
}

.upload-zone small {
  color: #94a3b8;
  font-size: 12px;
  display: block;
  margin-top: 4px;
}

.selected-file {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 10px 16px;
  background: #f0fdf4;
  border-radius: 6px;
  margin: 0 20px 12px;
}

.selected-file i {
  font-size: 18px;
  color: #16a34a;
}

.selected-file span {
  flex: 1;
  font-size: 13px;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}

.remove-file {
  background: none;
  border: none;
  font-size: 18px;
  color: #94a3b8;
  cursor: pointer;
  padding: 0 4px;
}

.remove-file:hover {
  color: #ef4444;
}

.btn-full {
  width: calc(100% - 40px);
  margin: 0 20px 20px;
}

.summary-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 16px;
  margin-bottom: 24px;
}

.summary-card {
  padding: 16px 20px;
  display: flex;
  align-items: center;
  gap: 14px;
}

.summary-icon {
  width: 40px;
  height: 40px;
  border-radius: 8px;
  display: flex;
  align-items: center;
  justify-content: center;
  background: #eff6ff;
  color: #3b82f6;
  font-size: 18px;
  flex-shrink: 0;
}

.summary-icon-success {
  background: #f0fdf4;
  color: #16a34a;
}

.summary-icon-warning {
  background: #fffbeb;
  color: #d97706;
}

.summary-icon-error {
  background: #fef2f2;
  color: #dc2626;
}

.summary-card div {
  display: flex;
  flex-direction: column;
}

.summary-card span {
  color: #64748b;
  font-size: 12px;
}

.summary-card strong {
  font-size: 20px;
  font-weight: 700;
  color: #0f172a;
}

.history-header {
  padding: 16px 20px;
  border-bottom: 1px solid #e2e8f0;
  display: flex;
  justify-content: space-between;
  align-items: center;
  flex-wrap: wrap;
  gap: 12px;
}

.history-header h3 {
  margin: 0;
  font-size: 15px;
  font-weight: 600;
  color: #0f172a;
}

.history-header h3 i {
  margin-right: 8px;
  color: #3b82f6;
}

.history-header p {
  margin: 4px 0 0;
  color: #64748b;
  font-size: 13px;
}

.calculation-status {
  display: flex;
  align-items: center;
  gap: 12px;
  flex-wrap: wrap;
}

.table-wrapper {
  overflow-x: auto;
  padding: 0 20px 20px;
}

table {
  width: 100%;
  border-collapse: collapse;
  min-width: 700px;
}

th {
  background: #f8fafc;
  color: #64748b;
  font-size: 11px;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.5px;
  padding: 12px 16px;
  text-align: left;
  border-bottom: 2px solid #e2e8f0;
}

td {
  padding: 12px 16px;
  border-bottom: 1px solid #f1f5f9;
  font-size: 13px;
  color: #334155;
  vertical-align: middle;
}

.table-empty {
  text-align: center;
  padding: 40px;
  color: #94a3b8;
}

.table-empty i {
  display: block;
  font-size: 24px;
  margin-bottom: 8px;
}

.actions-group {
  display: flex;
  gap: 6px;
}

.action-delete {
  color: #dc2626;
}

.action-delete:hover {
  background: #fef2f2;
  border-color: #fecaca;
  color: #b91c1c;
}

.badge {
  display: inline-flex;
  align-items: center;
  gap: 4px;
  padding: 4px 10px;
  border-radius: 20px;
  font-size: 12px;
  font-weight: 500;
  white-space: nowrap;
}

.badge-success {
  background: #dcfce7;
  color: #166534;
}

.badge-warning {
  background: #fef3c7;
  color: #92400e;
}

.badge-primary {
  background: #dbeafe;
  color: #1e40af;
}

.btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 6px;
  padding: 8px 16px;
  border: 1px solid transparent;
  border-radius: 6px;
  font-size: 13px;
  font-weight: 500;
  cursor: pointer;
  transition: all 0.2s;
  white-space: nowrap;
}

.btn-primary {
  background: #2563eb;
  color: #fff;
  border-color: #2563eb;
}

.btn-primary:hover {
  background: #1d4ed8;
}

.btn-primary:disabled {
  opacity: 0.5;
  cursor: not-allowed;
}

.btn-outline {
  background: transparent;
  color: #475569;
  border-color: #cbd5e1;
}

.btn-outline:hover {
  background: #f1f5f9;
}

.btn-sm {
  padding: 4px 10px;
  font-size: 11px;
}

.btn-icon {
  width: 32px;
  height: 32px;
  padding: 0;
  display: flex;
  align-items: center;
  justify-content: center;
}

.alert {
  padding: 12px 16px;
  border-radius: 8px;
  margin-bottom: 16px;
  display: flex;
  align-items: center;
  gap: 10px;
}

.alert-success {
  background: #f0fdf4;
  color: #166534;
  border: 1px solid #bbf7d0;
}

.alert-error {
  background: #fef2f2;
  color: #b91c1c;
  border: 1px solid #fecaca;
}

.alert span {
  flex: 1;
}

.alert-close {
  background: none;
  border: none;
  font-size: 20px;
  cursor: pointer;
  color: inherit;
  padding: 0 4px;
}

.modal-overlay {
  position: fixed;
  inset: 0;
  background: rgba(15, 23, 42, 0.6);
  backdrop-filter: blur(4px);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 9999;
  padding: 20px;
}

.modal-box {
  background: #fff;
  border-radius: 12px;
  max-width: 560px;
  width: 100%;
  max-height: 90vh;
  overflow: hidden;
  box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
  animation: modalSlideIn 0.25s ease;
}

@keyframes modalSlideIn {
  from {
    opacity: 0;
    transform: translateY(20px) scale(0.98);
  }
  to {
    opacity: 1;
    transform: translateY(0) scale(1);
  }
}

.modal-header {
  padding: 16px 20px;
  border-bottom: 1px solid #e2e8f0;
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  gap: 16px;
}

.modal-header h2 {
  margin: 0;
  font-size: 18px;
  font-weight: 700;
  color: #0f172a;
}

.modal-header p {
  margin: 4px 0 0;
  color: #64748b;
  font-size: 13px;
}

.close-btn {
  background: none;
  border: none;
  font-size: 20px;
  color: #94a3b8;
  cursor: pointer;
  padding: 4px;
}

.close-btn:hover {
  color: #0f172a;
}

.modal-body {
  padding: 20px;
  overflow-y: auto;
  max-height: 60vh;
}

.details-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 12px;
}

.detail-item {
  padding: 12px 14px;
  background: #f8fafc;
  border-radius: 8px;
  border: 1px solid #e2e8f0;
}

.detail-item span {
  display: block;
  color: #64748b;
  font-size: 11px;
  text-transform: uppercase;
  letter-spacing: 0.5px;
  font-weight: 600;
}

.detail-item strong {
  display: block;
  margin-top: 4px;
  color: #0f172a;
  font-size: 14px;
}

.modal-footer {
  padding: 12px 20px;
  border-top: 1px solid #e2e8f0;
  display: flex;
  justify-content: flex-end;
  gap: 8px;
  background: #f8fafc;
}

.card {
  background: #fff;
  border-radius: 12px;
  border: 1px solid #e2e8f0;
  overflow: hidden;
  margin-bottom: 24px;
}

.card-header {
  padding: 16px 20px;
  border-bottom: 1px solid #e2e8f0;
}

.card-header h3 {
  margin: 0;
  font-size: 15px;
  font-weight: 600;
  color: #0f172a;
}

.card-header h3 i {
  margin-right: 8px;
  color: #3b82f6;
}

.card-body {
  padding: 20px;
}

.result-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 16px;
}

.result-item {
  padding: 12px 14px;
  background: #f8fafc;
  border-radius: 8px;
  border: 1px solid #e2e8f0;
}

.result-item span {
  display: block;
  color: #64748b;
  font-size: 11px;
  text-transform: uppercase;
  letter-spacing: 0.5px;
  font-weight: 600;
}

.result-item strong {
  display: block;
  margin-top: 4px;
  color: #0f172a;
  font-size: 14px;
}

@media (max-width: 1024px) {
  .sources-grid {
    grid-template-columns: 1fr;
  }
  .summary-grid {
    grid-template-columns: repeat(2, 1fr);
  }
  .result-grid {
    grid-template-columns: repeat(2, 1fr);
  }
}

@media (max-width: 768px) {
  .page-content-wrapper {
    padding: 16px;
  }
  .page-header {
    flex-direction: column;
    align-items: stretch;
  }
  .page-header-actions {
    flex-direction: column;
  }
  .page-header-actions .btn {
    width: 100%;
    justify-content: center;
  }
  .source-header {
    flex-wrap: wrap;
  }
  .summary-grid {
    grid-template-columns: 1fr;
  }
  .history-header {
    flex-direction: column;
    align-items: stretch;
  }
  .calculation-status {
    flex-direction: column;
    align-items: stretch;
  }
  .calculation-status .btn {
    width: 100%;
    justify-content: center;
  }
  .details-grid {
    grid-template-columns: 1fr;
  }
  .modal-box {
    max-width: 100%;
    margin: 12px;
  }
  .result-grid {
    grid-template-columns: 1fr;
  }
}

@media (max-width: 480px) {
  .page-content-wrapper {
    padding: 12px;
  }
  .upload-zone {
    padding: 20px 16px;
    margin: 12px 12px;
  }
  .btn-full {
    width: calc(100% - 24px);
    margin: 0 12px 12px;
  }
  .selected-file {
    margin: 0 12px 12px;
  }
  .table-wrapper {
    padding: 0 12px 12px;
  }
  .source-header {
    padding: 12px 16px;
  }
  .source-icon {
    width: 32px;
    height: 32px;
    font-size: 14px;
  }
  .source-name {
    font-size: 13px;
  }
  .source-description {
    font-size: 11px;
  }
}
</style>