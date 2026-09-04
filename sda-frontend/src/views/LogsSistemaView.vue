<template>
  <div class="page-content-wrapper p-4">
    <div class="page-header">
      <div>
        <h1 class="page-title">Logs do Sistema</h1>
        <p class="page-subtitle">
          Registro de todas as atividades realizadas no sistema
        </p>
      </div>
      <button type="button" class="btn btn-outline" :disabled="carregando" @click="carregar">
        <i class="fa-solid" :class="carregando ? 'fa-spinner fa-spin' : 'fa-rotate-right'"></i>
        Atualizar
      </button>
    </div>

    <div class="card filters-card">
      <div class="filters-grid">
        <div class="form-group">
          <label for="filtro-acao">Ação</label>
          <select id="filtro-acao" v-model="filtros.acao" class="form-control">
            <option value="">Todas as ações</option>
            <option value="create">Cadastro</option>
            <option value="update">Atualização</option>
            <option value="delete">Exclusão</option>
          </select>
        </div>
        <div class="form-group">
          <label for="filtro-tabela">Entidade</label>
          <select id="filtro-tabela" v-model="filtros.tabela" class="form-control">
            <option value="">Todas as entidades</option>
            <option v-for="tabela in tabelasDisponiveis" :key="tabela" :value="tabela">
              {{ rotuloTabela(tabela) }}
            </option>
          </select>
        </div>
        <div class="form-group filter-search">
          <label for="filtro-busca">Buscar</label>
          <div class="search-input">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input
              id="filtro-busca"
              v-model.trim="filtros.busca"
              type="text"
              class="form-control"
              placeholder="Usuário ou atividade"
            />
          </div>
        </div>
        <div class="form-group">
          <button
            type="button"
            class="btn btn-outline"
            :disabled="!possuiFiltros"
            @click="limparFiltros"
          >
            <i class="fa-solid fa-filter-circle-xmark"></i> Limpar filtros
          </button>
        </div>
      </div>
    </div>

    <div v-if="erro" class="alert alert-danger mb-4">
      <i class="fa-solid fa-circle-exclamation"></i>
      <div>
        <strong>Não foi possível carregar os logs.</strong>
        <div>{{ erro }}</div>
        <button type="button" class="btn btn-sm btn-outline" @click="carregar">Tentar novamente</button>
      </div>
    </div>

    <div class="card">
      <div v-if="carregando" class="state-container">
        <i class="fa-solid fa-spinner fa-spin state-icon"></i>
        <strong>Carregando logs...</strong>
        <span>Buscando o histórico de atividades.</span>
      </div>

      <div v-else-if="logs.length === 0" class="state-container">
        <i class="fa-solid fa-clock-rotate-left state-icon"></i>
        <strong>{{ possuiFiltros ? 'Nenhum log encontrado' : 'Nenhuma atividade registrada' }}</strong>
        <span>{{ possuiFiltros ? 'Altere ou remova os filtros utilizados.' : 'As atividades do sistema aparecerão aqui.' }}</span>
        <button v-if="possuiFiltros" type="button" class="btn btn-outline btn-sm" @click="limparFiltros">
          Limpar filtros
        </button>
      </div>

      <template v-else>
        <div class="table-wrapper">
          <table class="logs-table">
            <thead>
              <tr>
                <th>Atividade</th>
                <th>Ação</th>
                <th>Usuário</th>
                <th class="col-num">Data/Hora</th>
                <th class="col-num">IP</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="log in logs" :key="log.id">
                <td>
                  <div class="log-cell">
                    <span class="log-icon" :class="corAtividade(log)">
                      <i :class="iconeAtividade(log)"></i>
                    </span>
                    <div class="log-texts">
                      <span class="log-titulo">{{ log.titulo }}</span>
                      <span class="log-entidade">{{ rotuloTabela(log.tabela) }}</span>
                    </div>
                  </div>
                </td>
                <td>
                  <span class="acao-badge" :class="classeAcao(log.acao)">
                    <i :class="iconeAcao(log.acao)"></i>
                    {{ rotuloAcao(log.acao) }}
                  </span>
                </td>
                <td>
                  <div class="usuario-cell">
                    <span class="user-avatar sm">{{ iniciais(log.usuario) }}</span>
                    {{ log.usuario }}
                  </div>
                </td>
                <td class="col-num log-data">{{ formatarDataHora(log.data_hora) }}</td>
                <td class="col-num log-ip">{{ log.ip }}</td>
              </tr>
            </tbody>
          </table>
        </div>

        <Pagination
          :total="totalLogs"
          v-model:currentPage="paginaAtual"
          v-model:perPage="itensPorPagina"
        />
      </template>
    </div>
  </div>
</template>

<script setup>
import { computed, onBeforeUnmount, onMounted, reactive, ref, watch } from 'vue'
import Pagination from '@/components/Pagination.vue'
import logsSistemaService from '../services/logsSistemaService'

const carregando = ref(true)
const erro = ref('')
const logs = ref([])
const totalLogs = ref(0)
const paginaAtual = ref(1)
const itensPorPagina = ref(10)

let debounceTimer = null
let controleRequisicao = null

const filtros = reactive({
  acao: '',
  tabela: '',
  busca: '',
})

const possuiFiltros = computed(
  () => filtros.acao || filtros.tabela || filtros.busca,
)

const tabelasDisponiveis = ref([])

const rotulosTabelas = {
  autores: 'Autores',
  obras: 'Obras',
  importacoes: 'Importações',
  vendas: 'Vendas',
  apuracoes: 'Apurações',
  royalties: 'Royalties',
  pagamentos: 'Pagamentos',
  documentos: 'Documentos',
  saldos_retidos: 'Saldos Retidos',
  contratos: 'Contratos',
  users: 'Usuários',
  logs_sistema: 'Logs',
}

const rotuloTabela = (tabela) =>
  rotulosTabelas[tabela] ?? tabela?.replace(/_/g, ' ')

const rotuloAcao = (acao) =>
  ({
    create: 'Cadastro',
    update: 'Atualização',
    delete: 'Exclusão',
  })[String(acao).toLowerCase()] ?? acao

const logsFiltrados = computed(() =>
  logs.value.filter((log) => {
    if (filtros.acao && String(log.acao).toLowerCase() !== filtros.acao) return false
    if (filtros.tabela && log.tabela !== filtros.tabela) return false

    if (filtros.busca) {
      const busca = filtros.busca.toLowerCase()
      const alvo = `${log.titulo ?? ''} ${log.usuario ?? ''}`.toLowerCase()
      if (!alvo.includes(busca)) return false
    }

    return true
  }),
)

const logsPaginados = computed(() => {
  const inicio = (paginaAtual.value - 1) * itensPorPagina.value
  return logsFiltrados.value.slice(inicio, inicio + itensPorPagina.value)
})

// Volta à primeira página ao alterar filtros para não "sumir" com os resultados
watch(
  () => [filtros.acao, filtros.tabela, filtros.busca],
  () => {
    paginaAtual.value = 1
  },
)

const iconesTabela = {
  importacoes: 'fa-solid fa-upload',
  apuracoes: 'fa-solid fa-calculator',
  royalties: 'fa-solid fa-coins',
  autores: 'fa-solid fa-user-plus',
  obras: 'fa-solid fa-book',
  pagamentos: 'fa-solid fa-money-check-dollar',
  documentos: 'fa-solid fa-file-lines',
  saldos_retidos: 'fa-solid fa-piggy-bank',
  contratos: 'fa-solid fa-file-signature',
  vendas: 'fa-solid fa-cart-shopping',
  users: 'fa-solid fa-user',
}

const coresTabela = {
  importacoes: 'blue',
  apuracoes: 'green',
  royalties: 'yellow',
  autores: 'red',
  obras: 'blue',
  pagamentos: 'green',
  documentos: 'orange',
  saldos_retidos: 'yellow',
  contratos: 'blue',
  vendas: 'green',
  users: 'red',
}

const iconeAtividade = (log) =>
  iconesTabela[String(log.tabela ?? '').toLowerCase()] ?? 'fa-solid fa-pen'

const corAtividade = (log) =>
  coresTabela[String(log.tabela ?? '').toLowerCase()] ?? 'green'

const classeAcao = (acao) =>
  ({
    create: 'acao-create',
    update: 'acao-update',
    delete: 'acao-delete',
  })[String(acao).toLowerCase()] ?? 'acao-outro'

const iconeAcao = (acao) =>
  ({
    create: 'fa-solid fa-plus',
    update: 'fa-solid fa-pen-to-square',
    delete: 'fa-solid fa-trash-can',
  })[String(acao).toLowerCase()] ?? 'fa-solid fa-circle-info'

const iniciais = (nome) =>
  String(nome ?? '?')
    .split(' ')
    .filter(Boolean)
    .slice(0, 2)
    .map((parte) => parte[0].toUpperCase())
    .join('') || '?'

const formatarDataHora = (data) => {
  if (!data) return '—'

  const objetoData = new Date(String(data).replace(' ', 'T'))
  if (Number.isNaN(objetoData.getTime())) return data

  return objetoData.toLocaleString('pt-BR', {
    day: '2-digit',
    month: '2-digit',
    year: 'numeric',
    hour: '2-digit',
    minute: '2-digit',
  })
}

const limparFiltros = () => {
  filtros.acao = ''
  filtros.tabela = ''
  filtros.busca = ''
}

const carregar = async () => {
  // Cancela a requisição anterior se ainda estiver em andamento
  controleRequisicao?.abort()

  controleRequisicao = new AbortController()
  carregando.value = true
  erro.value = ''

  try {
    const resposta = await logsSistemaService.listar({
      page: paginaAtual.value,
      per_page: itensPorPagina.value,
      ...(filtros.acao ? { acao: filtros.acao } : {}),
      ...(filtros.tabela ? { tabela: filtros.tabela } : {}),
      ...(filtros.busca ? { busca: filtros.busca } : {}),
    }, { signal: controleRequisicao.signal })

    logs.value = resposta.data ?? []
    totalLogs.value = resposta.total ?? 0

    // Popular o filtro de entidades com as tabelas presentes nos logs
    tabelasDisponiveis.value = [
      ...new Set(logs.value.map((log) => log.tabela).filter(Boolean)),
    ].sort()
  } catch (e) {
    if (e.code === 'ERR_CANCELED' || e.name === 'CanceledError') return
    console.error('Erro ao carregar logs:', e)
    erro.value = e.response?.data?.message || 'Erro ao buscar os logs do sistema.'
  } finally {
    carregando.value = false
  }
}

// Debounce: aguarda o usuário parar de digitar antes de filtrar no servidor
watch(
  () => [filtros.acao, filtros.tabela, filtros.busca],
  () => {
    clearTimeout(debounceTimer)
    debounceTimer = setTimeout(() => {
      paginaAtual.value = 1
      carregar()
    }, 400)
  },
)

// Mudança de página/per_page recarrega direto do servidor
watch([paginaAtual, itensPorPagina], () => {
  carregar()
})

onBeforeUnmount(() => {
  clearTimeout(debounceTimer)
  controleRequisicao?.abort()
})

onMounted(() => carregar())
</script>

<style scoped>
/* ─── Filtros (padrão das demais telas, ex.: HistoricoView) ── */
.filters-card {
  margin-bottom: 1.25rem;
  padding: 1.25rem;
}

.filters-grid {
  display: grid;
  grid-template-columns: minmax(150px, 190px) minmax(170px, 220px) minmax(240px, 1fr) auto;
  gap: 1rem;
  align-items: end;
}

.form-group { display: flex; flex-direction: column; gap: 0.4rem; }
.form-group label { color: var(--text-secondary, #475569); font-size: 0.8rem; font-weight: 600; }
.form-control {
  width: 100%;
  min-height: 40px;
  padding: 0.6rem 0.75rem;
  border: 1px solid var(--border-color, #dbe2ea);
  border-radius: 8px;
  background: var(--surface, #fff);
  color: var(--text-primary, #0f172a);
  font: inherit;
  outline: none;
  transition: border-color 0.2s ease, box-shadow 0.2s ease;
}
.form-control:focus {
  border-color: var(--primary, #2563eb);
  box-shadow: 0 0 0 3px rgb(37 99 235 / 12%);
}
.search-input { position: relative; }
.search-input i {
  position: absolute;
  top: 50%;
  left: 0.8rem;
  color: #94a3b8;
  transform: translateY(-50%);
  pointer-events: none;
}
.search-input .form-control { padding-left: 2.4rem; }

/* ─── Estados ─────────────────────────────────────────────── */
.state-container {
  display: flex;
  min-height: 280px;
  padding: 2rem;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  gap: 0.65rem;
  color: var(--text-secondary, #64748b);
  text-align: center;
}
.state-container strong { color: var(--text-primary, #0f172a); font-size: 1rem; }
.state-icon { margin-bottom: 0.4rem; color: var(--primary, #2563eb); font-size: 2rem; }

/* ─── Tabela ──────────────────────────────────────────────── */
.logs-table {
  width: 100%;
  border-collapse: collapse;
}

.logs-table th {
  padding: 12px 16px;
  text-align: left;
  font-size: 11px;
  font-weight: 700;
  letter-spacing: .06em;
  text-transform: uppercase;
  color: var(--text-muted);
  background: var(--bg);
  border-bottom: 1px solid var(--border);
  white-space: nowrap;
}

.logs-table td {
  padding: 12px 16px;
  border-bottom: 1px solid var(--border);
  vertical-align: middle;
}

.logs-table tbody tr:last-child td {
  border-bottom: none;
}

.logs-table tbody tr:hover {
  background: var(--bg);
}

.col-num {
  text-align: right;
  white-space: nowrap;
}

/* ─── Célula de atividade ─────────────────────────────────── */
.log-cell {
  display: flex;
  align-items: center;
  gap: 12px;
  min-width: 220px;
}

.log-icon {
  display: flex;
  align-items: center;
  justify-content: center;
  width: 34px;
  height: 34px;
  flex-shrink: 0;
  border-radius: 9px;
  font-size: 13px;
}

.log-icon.blue   { background: var(--primary-light); color: var(--primary); }
.log-icon.green  { background: var(--success-light); color: var(--success); }
.log-icon.orange { background: var(--accent-light); color: var(--accent); }
.log-icon.red    { background: var(--danger-light); color: var(--danger); }
.log-icon.yellow { background: var(--warning-light); color: var(--warning); }

.log-texts {
  display: flex;
  flex-direction: column;
  min-width: 0;
}

.log-titulo {
  font-weight: 600;
  font-size: .9rem;
  color: var(--text-primary);
  line-height: 1.3;
}

.log-entidade {
  font-size: 12px;
  color: var(--text-muted);
}

/* ─── Badge de ação ───────────────────────────────────────── */
.acao-badge {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  padding: 4px 10px;
  border-radius: 99px;
  font-size: 12px;
  font-weight: 600;
  white-space: nowrap;
}

.acao-badge i {
  font-size: 10px;
}

.acao-create { background: var(--success-light); color: var(--success); }
.acao-update { background: var(--primary-light); color: var(--primary); }
.acao-delete { background: var(--danger-light);  color: var(--danger); }
.acao-outro  { background: var(--bg); color: var(--text-secondary); border: 1px solid var(--border); }

/* ─── Usuário ─────────────────────────────────────────────── */
.usuario-cell {
  display: flex;
  align-items: center;
  gap: 10px;
  font-size: .9rem;
  color: var(--text-primary);
  white-space: nowrap;
}

/* ─── Data e IP ───────────────────────────────────────────── */
.log-data {
  color: var(--text-primary);
  font-size: 13px;
}

.log-ip {
  color: var(--text-muted);
  font-size: 12.5px;
  font-family: 'Segoe UI Mono', 'Consolas', monospace;
}

/* ─── Responsivo ──────────────────────────────────────────── */
@media (max-width: 1100px) {
  .filters-grid { grid-template-columns: repeat(2, minmax(0, 1fr)) !important; }
  .filter-search { grid-column: 1 / -1 !important; }
}

@media (max-width: 768px) {
  .logs-table { min-width: 760px; }
  .log-titulo { max-width: 180px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
}

@media (max-width: 640px) {
  .filters-grid { grid-template-columns: 1fr !important; }
  .filter-search { grid-column: auto !important; }
}
</style>

