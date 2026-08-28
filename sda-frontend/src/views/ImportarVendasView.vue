<template>
  <div class="page-content-wrapper">
    <!-- Cabeçalho -->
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

    <!-- Mensagens -->
    <div v-if="mensagemSucesso" class="alert alert-success">
      <i class="fa-solid fa-circle-check"></i> {{ mensagemSucesso }}
    </div>
    <div v-if="mensagemErro" class="alert alert-error">
      <i class="fa-solid fa-circle-exclamation"></i> {{ mensagemErro }}
    </div>

    <!-- Grid de upload -->
    <div class="sources-grid">
      <!-- MXM -->
      <div class="card">
        <div class="card-header">
          <div class="card-header-left">
            <div class="icon-wrapper icon-mxm"><i class="fa-solid fa-database"></i></div>
            <div>
              <h3>Sistema MXM</h3>
              <p>Integração automática ou arquivo XLSX</p>
            </div>
          </div>
          <span class="badge badge-warning"><i class="fa-solid fa-clock"></i> Aguardando integração</span>
        </div>
        <div class="card-body">
          <div class="upload-zone" @click="selecionarArquivoMxm" @dragover.prevent @drop.prevent="receberArquivoMxm">
            <i :class="enviandoMxm ? 'fa-solid fa-spinner fa-spin' : 'fa-solid fa-file-excel'"></i>
            <span>{{ enviandoMxm ? 'Enviando...' : 'Clique ou arraste o arquivo MXM' }}</span>
            <small>Formato: XLSX · ISBN, Qtd, Valor, TipoOp</small>
          </div>
          <input ref="inputMxm" type="file" accept=".xlsx" hidden @change="arquivoMxmSelecionado" />
          <div v-if="arquivoMxm" class="file-selected">
            <i class="fa-solid fa-file-excel"></i>
            <span>{{ arquivoMxm.name }}</span>
            <button @click="limparArquivoMxm">×</button>
          </div>
          <button v-if="arquivoMxm" class="btn btn-primary btn-full" :disabled="enviandoMxm" @click="enviarArquivoMxm">
            <i :class="enviandoMxm ? 'fa-solid fa-spinner fa-spin' : 'fa-solid fa-upload'"></i>
            Enviar
          </button>
        </div>
      </div>

      <!-- Sinke -->
      <div class="card">
        <div class="card-header">
          <div class="card-header-left">
            <div class="icon-wrapper icon-sinke"><i class="fa-solid fa-server"></i></div>
            <div>
              <h3>Sistema Sinke</h3>
              <p>Importação de relatório CSV</p>
            </div>
          </div>
          <span class="badge badge-warning"><i class="fa-solid fa-clock"></i> Aguardando integração</span>
        </div>
        <div class="card-body">
          <div class="upload-zone" @click="selecionarArquivoSinke" @dragover.prevent @drop.prevent="receberArquivoSinke">
            <i :class="enviandoSinke ? 'fa-solid fa-spinner fa-spin' : 'fa-solid fa-file-csv'"></i>
            <span>{{ enviandoSinke ? 'Enviando...' : 'Clique ou arraste o arquivo Sinke' }}</span>
            <small>Formato: CSV · Coluna Subtotal</small>
          </div>
          <input ref="inputSinke" type="file" accept=".csv" hidden @change="arquivoSinkeSelecionado" />
          <div v-if="arquivoSinke" class="file-selected">
            <i class="fa-solid fa-file-csv"></i>
            <span>{{ arquivoSinke.name }}</span>
            <button @click="limparArquivoSinke">×</button>
          </div>
          <button v-if="arquivoSinke" class="btn btn-primary btn-full" :disabled="enviandoSinke" @click="enviarArquivoSinke">
            <i :class="enviandoSinke ? 'fa-solid fa-spinner fa-spin' : 'fa-solid fa-upload'"></i>
            Enviar
          </button>
        </div>
      </div>
    </div>

    <!-- Resumo -->
    <div class="summary-grid">
      <div class="card summary-item">
        <i class="fa-solid fa-file-import"></i>
        <div><span>Total</span><strong>{{ resumo.total }}</strong></div>
      </div>
      <div class="card summary-item">
        <i class="fa-solid fa-check-circle"></i>
        <div><span>Concluídas</span><strong>{{ resumo.concluidas }}</strong></div>
      </div>
      <div class="card summary-item">
        <i class="fa-solid fa-clock"></i>
        <div><span>Processando</span><strong>{{ resumo.processando }}</strong></div>
      </div>
      <div class="card summary-item">
        <i class="fa-solid fa-exclamation-triangle"></i>
        <div><span>Com erro</span><strong>{{ resumo.erros }}</strong></div>
      </div>
    </div>

    <!-- Histórico -->
    <div class="card">
      <div class="card-header">
        <div>
          <h3><i class="fa-solid fa-list-check"></i> Importações realizadas</h3>
          <p>Histórico dos relatórios enviados</p>
        </div>
        <div class="card-header-actions">
          <span class="badge" :class="cicloPronto ? 'badge-success' : ''">
           
          
          </span>
          <button 
            class="btn btn-primary"  
            @click="irParaApuração"
            type="button"
          >
            <i class="fa-solid fa-calculator"></i> Ir para Apuração
          </button>
        </div>
      </div>
      <div class="table-wrapper">
        <table>
          <thead>
            <tr><th>Arquivo</th><th>Origem</th><th>Período</th><th>Registros</th><th>Data</th><th>Status</th><th>Ações</th></tr>
          </thead>
          <tbody>
            <tr v-if="loading"><td colspan="7" class="text-center">Carregando...</td></tr>
            <tr v-else-if="importacoes.length === 0"><td colspan="7" class="text-center">Nenhuma importação</td></tr>
            <tr v-for="item in importacoesFiltradas" :key="item.id">
              <td>{{ item.nome_arquivo || '—' }}</td>
              <td><span class="badge" :class="item.origem === 'mxm' ? 'badge-primary' : 'badge-warning'">{{ item.origem?.toUpperCase() }}</span></td>
              <td>{{ formatarPeriodo(item.periodo || item.competencia) }}</td>
              <td>{{ item.total_registros || 0 }}</td>
              <td>{{ formatarData(item.created_at || item.processado_em) }}</td>
              <td><span class="badge" :class="classeStatus(item.status)">{{ textoStatus(item.status) }}</span></td>
              <td>
                <button class="btn btn-sm btn-outline" @click="verDetalhes(item)"><i class="fa-solid fa-eye"></i></button>
                <button class="btn btn-sm btn-outline" @click="excluirItem(item)"><i class="fa-solid fa-trash"></i></button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Modal -->
    <div v-if="modalAberto" class="modal-backdrop" @click.self="modalAberto = false">
      <div class="modal-box">
        <div class="modal-header">
          <h3>Detalhes da Importação</h3>
          <button @click="modalAberto = false">×</button>
        </div>
        <div class="modal-body">
          <pre>{{ JSON.stringify(itemSelecionado, null, 2) }}</pre>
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

const router = useRouter()

// Estado
const importacoes = ref([])
const loading = ref(false)
const mensagemSucesso = ref('')
const mensagemErro = ref('')

const arquivoMxm = ref(null)
const arquivoSinke = ref(null)
const inputMxm = ref(null)
const inputSinke = ref(null)
const enviandoMxm = ref(false)
const enviandoSinke = ref(false)

const modalAberto = ref(false)
const itemSelecionado = ref(null)

// Computed
const dataAtual = new Date()
const trimestre = Math.ceil((dataAtual.getMonth() + 1) / 3)
const cicloAtual = `${trimestre}º Trimestre ${dataAtual.getFullYear()}`

const resumo = computed(() => {
  const total = importacoes.value.length
  const concluidas = importacoes.value.filter(i => i.status === 'concluido').length
  const processando = importacoes.value.filter(i => i.status === 'processando').length
  const erros = importacoes.value.filter(i => i.status === 'erro').length
  return { total, concluidas, processando, erros }
})

const cicloPronto = computed(() => {
  const temMxm = importacoes.value.some(i => i.origem === 'mxm' && i.status === 'concluido')
  const temSinke = importacoes.value.some(i => i.origem === 'sinke' && i.status === 'concluido')
  return temMxm && temSinke
})

const importacoesFiltradas = computed(() => importacoes.value)

// Funções
const formatarData = (data) => {
  if (!data) return '—'
  const d = new Date(data)
  return d.toLocaleDateString('pt-BR')
}

const formatarPeriodo = (periodo) => {
  if (!periodo) return '—'
  const [ano, mes] = periodo.split('-')
  return `${mes}/${ano}`
}

const textoStatus = (status) => {
  const map = { concluido: 'Concluído', processando: 'Processando', pendente: 'Pendente', erro: 'Erro' }
  return map[status] || status
}

const classeStatus = (status) => {
  const map = { concluido: 'badge-success', processando: 'badge-warning', pendente: 'badge-warning', erro: 'badge-danger' }
  return map[status] || 'badge-secondary'
}

// Upload
const selecionarArquivoMxm = () => inputMxm.value?.click()
const selecionarArquivoSinke = () => inputSinke.value?.click()

const arquivoMxmSelecionado = (e) => {
  arquivoMxm.value = e.target.files[0]
  e.target.value = ''
}

const arquivoSinkeSelecionado = (e) => {
  arquivoSinke.value = e.target.files[0]
  e.target.value = ''
}

const receberArquivoMxm = (e) => {
  arquivoMxm.value = e.dataTransfer.files[0]
}

const receberArquivoSinke = (e) => {
  arquivoSinke.value = e.dataTransfer.files[0]
}

const limparArquivoMxm = () => { arquivoMxm.value = null }
const limparArquivoSinke = () => { arquivoSinke.value = null }

const enviarArquivoMxm = async () => {
  if (!arquivoMxm.value) return
  enviandoMxm.value = true
  await new Promise(r => setTimeout(r, 1500))
  importacoes.value.push({
    id: Date.now(),
    nome_arquivo: arquivoMxm.value.name,
    origem: 'mxm',
    periodo: '2026-01',
    total_registros: Math.floor(Math.random() * 500) + 100,
    status: 'concluido',
    created_at: new Date().toISOString()
  })
  limparArquivoMxm()
  enviandoMxm.value = false
  mensagemSucesso.value = 'Arquivo MXM importado com sucesso!'
  setTimeout(() => mensagemSucesso.value = '', 3000)
}

const enviarArquivoSinke = async () => {
  if (!arquivoSinke.value) return
  enviandoSinke.value = true
  await new Promise(r => setTimeout(r, 1500))
  importacoes.value.push({
    id: Date.now(),
    nome_arquivo: arquivoSinke.value.name,
    origem: 'sinke',
    periodo: '2026-01',
    total_registros: Math.floor(Math.random() * 200) + 50,
    status: 'concluido',
    created_at: new Date().toISOString()
  })
  limparArquivoSinke()
  enviandoSinke.value = false
  mensagemSucesso.value = 'Arquivo Sinke importado com sucesso!'
  setTimeout(() => mensagemSucesso.value = '', 3000)
}

const carregarDados = async () => {
  loading.value = true
  await new Promise(r => setTimeout(r, 500))
  loading.value = false
}

const verDetalhes = (item) => {
  itemSelecionado.value = item
  modalAberto.value = true
}

const excluirItem = (item) => {
  const idx = importacoes.value.indexOf(item)
  if (idx > -1) importacoes.value.splice(idx, 1)
}

// ✅ FUNÇÃO CORRIGIDA
function irParaApuração() {
  console.log('🔴 Navegando para apuração...')
  router.push({ name: 'apuracao' })  // Usando o nome da rota
  // ou router.push('/apuracao')
}

onMounted(() => {
  carregarDados()
})
</script>

<style scoped>
.page-content-wrapper { padding: 20px; }
.page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; }
.page-title { font-size: 24px; font-weight: 700; margin: 0; }
.page-subtitle { color: #64748b; margin: 4px 0 0; }

.sources-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin-bottom: 24px; }
.card { background: #fff; border-radius: 12px; border: 1px solid #e2e8f0; overflow: hidden; }
.card-header { padding: 16px 20px; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center; }
.card-header-left { display: flex; align-items: center; gap: 12px; }
.card-header h3 { margin: 0; font-size: 16px; }
.card-header p { margin: 2px 0 0; color: #64748b; font-size: 13px; }
.card-body { padding: 20px; }
.card-header-actions { display: flex; align-items: center; gap: 12px; }

.icon-wrapper { width: 40px; height: 40px; border-radius: 8px; display: flex; align-items: center; justify-content: center; }
.icon-mxm { background: #e0f2fe; color: #0284c7; }
.icon-sinke { background: #ffedd5; color: #ea580c; }

.upload-zone { border: 2px dashed #cbd5e1; border-radius: 8px; padding: 40px 20px; text-align: center; cursor: pointer; transition: all 0.2s; }
.upload-zone:hover { border-color: #3b82f6; background: #f8fafc; }
.upload-zone i { font-size: 32px; color: #94a3b8; display: block; margin-bottom: 8px; }
.upload-zone span { display: block; font-weight: 500; }
.upload-zone small { color: #94a3b8; font-size: 12px; }

.file-selected { display: flex; align-items: center; gap: 8px; padding: 8px 12px; background: #f0fdf4; border-radius: 6px; margin-top: 12px; }
.file-selected button { background: none; border: none; cursor: pointer; font-size: 18px; color: #64748b; }

.btn-full { width: 100%; margin-top: 12px; }

.summary-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 24px; }
.summary-item { padding: 16px; display: flex; align-items: center; gap: 16px; }
.summary-item i { font-size: 24px; color: #3b82f6; }
.summary-item span { display: block; color: #64748b; font-size: 12px; }
.summary-item strong { font-size: 20px; }

.badge { display: inline-flex; align-items: center; gap: 4px; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 500; }
.badge-success { background: #dcfce7; color: #166534; }
.badge-warning { background: #fef3c7; color: #92400e; }
.badge-danger { background: #fee2e2; color: #991b1b; }
.badge-primary { background: #dbeafe; color: #1e40af; }
.badge-secondary { background: #f1f5f9; color: #475569; }

.btn { display: inline-flex; align-items: center; gap: 6px; padding: 8px 16px; border: 1px solid transparent; border-radius: 6px; font-size: 13px; font-weight: 500; cursor: pointer; transition: all 0.2s; }
.btn-primary { background: #2563eb; color: #fff; border-color: #2563eb; }
.btn-primary:hover { background: #1d4ed8; }
.btn-primary:disabled { opacity: 0.5; cursor: not-allowed; }
.btn-outline { background: transparent; color: #475569; border-color: #cbd5e1; }
.btn-outline:hover { background: #f1f5f9; }
.btn-sm { padding: 4px 8px; font-size: 11px; }

.table-wrapper { overflow-x: auto; padding: 0 20px 20px; }
table { width: 100%; border-collapse: collapse; }
th, td { padding: 12px 16px; text-align: left; border-bottom: 1px solid #e2e8f0; }
th { font-weight: 600; color: #64748b; font-size: 12px; text-transform: uppercase; }
.text-center { text-align: center; padding: 40px; color: #94a3b8; }

.alert { padding: 12px 16px; border-radius: 8px; margin-bottom: 16px; display: flex; align-items: center; gap: 8px; }
.alert-success { background: #f0fdf4; color: #166534; border: 1px solid #bbf7d0; }
.alert-error { background: #fef2f2; color: #b91c1c; border: 1px solid #fecaca; }

.modal-backdrop { position: fixed; inset: 0; background: rgba(0,0,0,0.5); display: flex; align-items: center; justify-content: center; z-index: 1000; }
.modal-box { background: #fff; border-radius: 12px; max-width: 600px; width: 90%; max-height: 80vh; overflow: hidden; }
.modal-header { padding: 16px 20px; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center; }
.modal-header h3 { margin: 0; }
.modal-header button { background: none; border: none; font-size: 24px; cursor: pointer; }
.modal-body { padding: 20px; overflow-y: auto; max-height: 60vh; }
.modal-footer { padding: 12px 20px; border-top: 1px solid #e2e8f0; display: flex; justify-content: flex-end; gap: 8px; }

@media (max-width: 768px) {
  .sources-grid { grid-template-columns: 1fr; }
  .summary-grid { grid-template-columns: 1fr 1fr; }
  .page-header { flex-direction: column; align-items: stretch; }
  .card-header { flex-direction: column; align-items: stretch; gap: 8px; }
  .card-header-actions { flex-wrap: wrap; }
}
</style>