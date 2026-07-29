<template>
  <div class="dashboard-layout">
    <main class="main-content">
      <header class="top-header">
        <div>
          <h2 class="page-title">Visão Geral da Operação</h2>

          <p class="page-subtitle">
            Bem-vindo(a) de volta, {{ nomeAnalista }}.
          </p>
        </div>

        <button
          type="button"
          class="btn btn-primary"
          @click="irParaImportacao"
        >
          + Nova Importação de Vendas
        </button>
      </header>

      <div
        v-if="mensagemErro"
        class="alert alert-error"
        role="alert"
      >
        <div>
          <strong>Não foi possível carregar o dashboard.</strong>
          <p>{{ mensagemErro }}</p>
        </div>

        <button
          type="button"
          class="alert-close"
          aria-label="Fechar mensagem"
          @click="mensagemErro = ''"
        >
          ×
        </button>
      </div>

      <section
        v-if="carregando"
        class="metrics-grid"
        aria-label="Carregando indicadores"
      >
        <div
          v-for="indice in 3"
          :key="indice"
          class="metric-card skeleton-card"
        >
          <div class="skeleton skeleton-label"></div>
          <div class="skeleton skeleton-value"></div>
          <div class="skeleton skeleton-text"></div>
        </div>
      </section>

      <section
        v-else
        class="metrics-grid"
      >
        <article class="metric-card">
          <span class="card-label">
            Total de Vendas Importadas no Mês
          </span>

          <h3 class="card-value">
            {{ formatarMoeda(dashboard.total_vendas_mes) }}
          </h3>

          <span class="card-trend positive">
            Vendas registradas no mês atual
          </span>
        </article>

        <article class="metric-card">
          <span class="card-label">
            Royalties Estimados a Pagar
          </span>

          <h3 class="card-value">
            {{ formatarMoeda(dashboard.royalties_estimados) }}
          </h3>

          <span
            class="card-trend"
            :class="
              dashboard.royalties_estimados > 0
                ? 'neutral'
                : 'positive'
            "
          >
            {{
              dashboard.royalties_estimados > 0
                ? 'Existem pagamentos pendentes'
                : 'Nenhum royalty pendente'
            }}
          </span>
        </article>

        <article class="metric-card">
          <span class="card-label">
            Autores com Pendências
          </span>

          <h3
            class="card-value"
            :class="{
              'pending-alert': dashboard.autores_pendentes > 0,
            }"
          >
            {{ quantidadeAutoresPendentes }}
          </h3>

          <span
            class="card-trend"
            :class="
              dashboard.autores_pendentes > 0
                ? 'negative'
                : 'positive'
            "
          >
            {{
              dashboard.autores_pendentes > 0
                ? 'Dados bancários incompletos'
                : 'Nenhuma pendência identificada'
            }}
          </span>
        </article>
      </section>

      <section class="actions-section">
        <div class="section-header">
          <div>
            <h3 class="section-title">Fila de Trabalho</h3>

            <p class="section-description">
              Pendências identificadas com base nos dados atuais do sistema.
            </p>
          </div>

          <button
            type="button"
            class="btn btn-outline"
            :disabled="carregando"
            @click="carregarDashboard"
          >
            {{ carregando ? 'Atualizando...' : 'Atualizar dados' }}
          </button>
        </div>

        <div class="table-container">
          <div
            v-if="carregando"
            class="table-state"
          >
            <span class="loading-spinner"></span>
            <p>Carregando fila de trabalho...</p>
          </div>

          <div
            v-else-if="filaTrabalho.length === 0"
            class="table-state empty-state"
          >
            <strong>Nenhuma pendência encontrada.</strong>
            <p>A operação está em dia no momento.</p>
          </div>

          <div
            v-else
            class="table-responsive"
          >
            <table class="data-table">
              <thead>
                <tr>
                  <th>Tarefa</th>
                  <th>Referência</th>
                  <th>Status</th>
                  <th>Ação</th>
                </tr>
              </thead>

              <tbody>
                <tr
                  v-for="tarefa in filaTrabalho"
                  :key="tarefa.id"
                >
                  <td>
                    <div class="task-content">
                      <strong>{{ tarefa.titulo }}</strong>

                      <span v-if="tarefa.descricao">
                        {{ tarefa.descricao }}
                      </span>
                    </div>
                  </td>

                  <td>{{ tarefa.referencia }}</td>

                  <td>
                    <span
                      class="badge"
                      :class="classeStatus(tarefa.status)"
                    >
                      {{ textoStatus(tarefa.status) }}
                    </span>
                  </td>

                  <td>
                    <button
                      type="button"
                      class="btn btn-outline btn-sm"
                      @click="executarAcao(tarefa)"
                    >
                      {{ tarefa.textoAcao }}
                    </button>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </section>
    </main>
  </div>
</template>

<script setup>
import {
  computed,
  onMounted,
  reactive,
  ref,
} from 'vue'
import { useRouter } from 'vue-router'

import dashboardService from '../services/dashboardService'

const router = useRouter()

const carregando = ref(false)
const mensagemErro = ref('')

const dashboard = reactive({
  total_vendas_mes: 0,
  royalties_estimados: 0,
  autores_pendentes: 0,
  autores_pendencias: [],
})

const nomeAnalista = computed(() => {
  const chavesPossiveis = [
    'usuario',
    'user',
    'auth_user',
  ]

  for (const chave of chavesPossiveis) {
    const valorSalvo = localStorage.getItem(chave)

    if (!valorSalvo) {
      continue
    }

    try {
      const usuario = JSON.parse(valorSalvo)

      return (
        usuario?.nome
        || usuario?.name
        || usuario?.usuario?.nome
        || usuario?.usuario?.name
        || 'Analista'
      )
    } catch {
      // Ignora valores inválidos no localStorage.
    }
  }

  return 'Analista'
})

const quantidadeAutoresPendentes = computed(() => {
  const quantidade = Number(
    dashboard.autores_pendentes || 0,
  )

  return quantidade === 1
    ? '1 Autor'
    : `${quantidade} Autores`
})

const filaTrabalho = computed(() => {
  const tarefas = []

  if (Number(dashboard.royalties_estimados) > 0) {
    tarefas.push({
      id: 'royalties-pendentes',
      tipo: 'royalties',
      titulo: 'Revisar royalties pendentes',
      descricao:
        'Existem valores calculados que ainda não foram pagos.',
      referencia: formatarMoeda(
        dashboard.royalties_estimados,
      ),
      status: 'aguardando',
      textoAcao: 'Abrir Royalties',
      rota: '/royalties',
    })
  }

  const autores = Array.isArray(
    dashboard.autores_pendencias,
  )
    ? dashboard.autores_pendencias
    : []

  autores.forEach((autor) => {
    tarefas.push({
      id: `autor-${autor.id_autores}`,
      tipo: 'autor',
      titulo: `Completar dados bancários de ${autor.nome}`,
      descricao:
        autor.email
        || 'Autor sem e-mail informado.',
      referencia:
        autor.cpf_cnpj
        || `Autor #${autor.id_autores}`,
      status: 'bloqueado',
      textoAcao: 'Ver Autor',
      rota: '/autores',
      autorId: autor.id_autores,
    })
  })

  return tarefas
})

function formatarMoeda(valor) {
  const numero = Number(valor || 0)

  return new Intl.NumberFormat('pt-BR', {
    style: 'currency',
    currency: 'BRL',
  }).format(numero)
}

function classeStatus(status) {
  const classes = {
    aguardando: 'badge-warning',
    analise: 'badge-info',
    bloqueado: 'badge-danger',
    concluido: 'badge-success',
  }

  return classes[status] || 'badge-neutral'
}

function textoStatus(status) {
  const textos = {
    aguardando: 'Aguardando',
    analise: 'Em análise',
    bloqueado: 'Bloqueado',
    concluido: 'Concluído',
  }

  return textos[status] || 'Pendente'
}

function obterMensagemErro(error) {
  return (
    error?.response?.data?.mensagem
    || error?.response?.data?.message
    || error?.message
    || 'Ocorreu um erro inesperado ao consultar a API.'
  )
}

function preencherDashboard(dados) {
  dashboard.total_vendas_mes = Number(
    dados?.total_vendas_mes || 0,
  )

  dashboard.royalties_estimados = Number(
    dados?.royalties_estimados || 0,
  )

  dashboard.autores_pendentes = Number(
    dados?.autores_pendentes || 0,
  )

  dashboard.autores_pendencias = Array.isArray(
    dados?.autores_pendencias,
  )
    ? dados.autores_pendencias
    : []
}

async function carregarDashboard() {
  carregando.value = true
  mensagemErro.value = ''

  try {
    const response =
      await dashboardService.getAnalistaData()

    preencherDashboard(response?.data)
  } catch (error) {
    mensagemErro.value = obterMensagemErro(error)
    preencherDashboard({})
  } finally {
    carregando.value = false
  }
}

function irParaImportacao() {
  router.push('/importar-vendas')
}

function executarAcao(tarefa) {
  if (!tarefa?.rota) {
    return
  }

  if (tarefa.tipo === 'autor' && tarefa.autorId) {
    router.push({
      path: tarefa.rota,
      query: {
        autor: tarefa.autorId,
      },
    })

    return
  }

  router.push(tarefa.rota)
}

onMounted(() => {
  carregarDashboard()
})
</script>

<style scoped>
.dashboard-layout {
  display: flex;
  min-height: 100vh;
  background-color: #f4f6f8;
  color: #334155;
}

.main-content {
  flex-grow: 1;
  width: 100%;
  padding: 32px 40px;
}

.top-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 24px;
  margin-bottom: 30px;
}

.page-title {
  margin: 0;
  color: #0f172a;
  font-size: 24px;
  font-weight: 700;
}

.page-subtitle {
  margin: 4px 0 0 2px;
  color: #64748b;
  font-size: 14px;
}

.btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  padding: 10px 20px;
  border-radius: 8px;
  font-size: 14px;
  font-weight: 600;
  line-height: 1.2;
  cursor: pointer;
  transition:
    background-color 0.2s,
    border-color 0.2s,
    color 0.2s,
    opacity 0.2s;
}

.btn:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

.btn-primary {
  border: 1px solid #2563eb;
  background-color: #2563eb;
  color: #ffffff;
}

.btn-primary:hover:not(:disabled) {
  background-color: #1d4ed8;
  border-color: #1d4ed8;
}

.btn-outline {
  border: 1px solid #2563eb;
  background-color: transparent;
  color: #2563eb;
}

.btn-outline:hover:not(:disabled) {
  background-color: rgba(37, 99, 235, 0.06);
}

.btn-sm {
  padding: 8px 14px;
  white-space: nowrap;
}

.alert {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  gap: 16px;
  margin-bottom: 24px;
  padding: 16px 18px;
  border: 1px solid;
  border-radius: 10px;
}

.alert strong {
  display: block;
  margin-bottom: 4px;
}

.alert p {
  margin: 0;
  font-size: 14px;
}

.alert-error {
  border-color: #fecaca;
  background-color: #fef2f2;
  color: #b91c1c;
}

.alert-close {
  border: none;
  background: transparent;
  color: inherit;
  font-size: 22px;
  line-height: 1;
  cursor: pointer;
}

.metrics-grid {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 20px;
  margin-bottom: 40px;
}

.metric-card {
  padding: 24px;
  border: 1px solid #e2e8f0;
  border-radius: 12px;
  background-color: #ffffff;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02);
}

.card-label {
  color: #64748b;
  font-size: 13px;
  font-weight: 600;
}

.card-value {
  margin: 10px 0;
  color: #0f172a;
  font-size: 28px;
  font-weight: 700;
}

.pending-alert {
  color: #ef4444;
}

.card-trend {
  color: #64748b;
  font-size: 12px;
}

.positive {
  color: #059669;
  font-weight: 500;
}

.negative {
  color: #dc2626;
  font-weight: 500;
}

.neutral {
  color: #d97706;
  font-weight: 500;
}

.section-header {
  display: flex;
  justify-content: space-between;
  align-items: flex-end;
  gap: 20px;
  margin-bottom: 15px;
}

.section-title {
  margin: 0;
  color: #0f172a;
  font-size: 18px;
  font-weight: 700;
}

.section-description {
  margin: 4px 0 0;
  color: #64748b;
  font-size: 13px;
}

.table-container {
  overflow: hidden;
  border: 1px solid #e2e8f0;
  border-radius: 12px;
  background-color: #ffffff;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02);
}

.table-responsive {
  overflow-x: auto;
}

.data-table {
  width: 100%;
  border-collapse: collapse;
}

.data-table th,
.data-table td {
  padding: 18px 22px;
  border-bottom: 1px solid #f1f5f9;
  text-align: left;
  vertical-align: middle;
}

.data-table th {
  background-color: #f8fafc;
  color: #64748b;
  font-size: 12px;
  font-weight: 700;
  letter-spacing: 0.5px;
  text-transform: uppercase;
}

.data-table td {
  color: #334155;
  font-size: 14px;
  font-weight: 500;
}

.data-table tbody tr:last-child td {
  border-bottom: none;
}

.data-table tbody tr:hover {
  background-color: #fafcff;
}

.task-content {
  display: flex;
  flex-direction: column;
  gap: 4px;
}

.task-content strong {
  color: #1e293b;
  font-weight: 600;
}

.task-content span {
  color: #64748b;
  font-size: 12px;
  font-weight: 400;
}

.badge {
  display: inline-flex;
  align-items: center;
  padding: 5px 10px;
  border-radius: 999px;
  font-size: 12px;
  font-weight: 700;
  white-space: nowrap;
}

.badge-warning {
  background-color: #fef3c7;
  color: #92400e;
}

.badge-info {
  background-color: #dbeafe;
  color: #1d4ed8;
}

.badge-danger {
  background-color: #fee2e2;
  color: #b91c1c;
}

.badge-success {
  background-color: #d1fae5;
  color: #047857;
}

.badge-neutral {
  background-color: #e2e8f0;
  color: #475569;
}

.table-state {
  display: flex;
  min-height: 220px;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  padding: 32px;
  color: #64748b;
  text-align: center;
}

.table-state p {
  margin: 6px 0 0;
  font-size: 14px;
}

.empty-state strong {
  color: #334155;
}

.loading-spinner {
  width: 28px;
  height: 28px;
  border: 3px solid #dbeafe;
  border-top-color: #2563eb;
  border-radius: 50%;
  animation: girar 0.8s linear infinite;
}

.skeleton-card {
  min-height: 133px;
}

.skeleton {
  border-radius: 6px;
  background:
    linear-gradient(
      90deg,
      #f1f5f9 25%,
      #e2e8f0 50%,
      #f1f5f9 75%
    );
  background-size: 200% 100%;
  animation: carregar-skeleton 1.4s infinite;
}

.skeleton-label {
  width: 70%;
  height: 14px;
}

.skeleton-value {
  width: 55%;
  height: 32px;
  margin: 14px 0;
}

.skeleton-text {
  width: 45%;
  height: 12px;
}

@keyframes girar {
  to {
    transform: rotate(360deg);
  }
}

@keyframes carregar-skeleton {
  from {
    background-position: 200% 0;
  }

  to {
    background-position: -200% 0;
  }
}

@media (max-width: 1024px) {
  .metrics-grid {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }

  .metric-card:last-child {
    grid-column: 1 / -1;
  }
}

@media (max-width: 768px) {
  .main-content {
    padding: 24px 20px;
  }

  .top-header,
  .section-header {
    align-items: stretch;
    flex-direction: column;
  }

  .top-header .btn,
  .section-header .btn {
    width: 100%;
  }

  .metrics-grid {
    grid-template-columns: 1fr;
  }

  .metric-card:last-child {
    grid-column: auto;
  }

  .data-table {
    min-width: 760px;
  }
}

@media (max-width: 480px) {
  .main-content {
    padding: 20px 14px;
  }

  .page-title {
    font-size: 21px;
  }

  .card-value {
    font-size: 24px;
  }
}
</style>