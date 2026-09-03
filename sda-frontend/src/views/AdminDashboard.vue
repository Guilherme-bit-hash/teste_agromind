<template>
  <div class="page-content-wrapper">
    <div class="page-header">
      <div>
        <h1 class="page-title">Bem-vindo ao SDA</h1>
        <p class="page-subtitle">
          Sistema de Direitos Autorais – Editora SENAC
        </p>
      </div>

      <div class="page-header-actions">
        <button class="btn btn-outline" type="button" @click="irPara('/logs-sistema')">
          <i class="fa-solid fa-clock-rotate-left"></i>
          Ver Atividades
        </button>

        <button class="btn btn-primary" type="button" @click="irPara('/apuracao')">
          <i class="fa-solid fa-calculator"></i>
          Iniciar Apuração
        </button>
      </div>
    </div>

    <div v-if="erro" class="alert alert-error mb-3">
      <i class="fa-solid fa-circle-exclamation"></i>
      <div>
        {{ erro }}
        <button class="btn-retry" type="button" @click="carregarDashboard">
          Tentar novamente
        </button>
      </div>
    </div>

    <div v-if="carregando" class="dashboard-loading">
      <i class="fa-solid fa-spinner fa-spin"></i>
      Carregando informações do dashboard...
    </div>

    <template v-else>
      <div class="alert alert-info mb-3">
        <i class="fa-solid fa-calendar-days"></i>
        <div>
          <strong>
            Ciclo Atual:
            {{ cicloAtual.nome || 'Não identificado' }}
          </strong>
          &nbsp;|&nbsp;
          Período:
          {{ cicloAtual.periodo || 'Não informado' }}
          &nbsp;|&nbsp;
          <span v-if="cicloAtual.data_inicio && cicloAtual.data_fim">
            {{ formatarData(cicloAtual.data_inicio) }} a {{ formatarData(cicloAtual.data_fim) }}
            &nbsp;|&nbsp;
          </span>
          Status:
          <span class="badge" :class="{
            'badge-success': cicloAtual.status === 'aberto' || cicloAtual.status === 'em_andamento',
            'badge-warning': cicloAtual.status === 'pendente',
            'badge-danger': cicloAtual.status === 'fechado' || cicloAtual.status === 'cancelado',
            'badge-info': cicloAtual.status === 'processando'
          }">
            {{ getStatusLabel(cicloAtual.status) }}
          </span>
          <span v-if="cicloAtual.trimestre" class="trimestre-badge">
            {{ getTrimestreLabel(cicloAtual.trimestre) }}
          </span>
        </div>
      </div>

      <div class="kpi-grid">
        <div class="kpi-card">
          <div class="kpi-icon blue">
            <i class="fa-solid fa-users"></i>
          </div>
          <div class="kpi-info">
            <div class="kpi-value">
              {{ indicadores.autores_ativos || 0 }}
            </div>
            <div class="kpi-label">
              Autores Ativos
            </div>
          </div>
        </div>

        <div class="kpi-card">
          <div class="kpi-icon green">
            <i class="fa-solid fa-book"></i>
          </div>
          <div class="kpi-info">
            <div class="kpi-value">
              {{ indicadores.obras_cadastradas || 0 }}
            </div>
            <div class="kpi-label">
              Obras Cadastradas
            </div>
          </div>
        </div>

        <div class="kpi-card">
          <div class="kpi-icon orange">
            <i class="fa-solid fa-file-arrow-up"></i>
          </div>
          <div class="kpi-info">
            <div class="kpi-value">
              {{ indicadores.importacoes_ciclo || 0 }}
            </div>
            <div class="kpi-label">
              Importações no Ciclo
            </div>
          </div>
        </div>

        <div class="kpi-card">
          <div class="kpi-icon yellow">
            <i class="fa-solid fa-piggy-bank"></i>
          </div>
          <div class="kpi-info">
            <div class="kpi-value">
              {{ formatarMoeda(indicadores.saldos_retidos) }}
            </div>
            <div class="kpi-label">
              Saldos Retidos
            </div>
          </div>
        </div>

        <div class="kpi-card">
          <div class="kpi-icon green">
            <i class="fa-solid fa-circle-check"></i>
          </div>
          <div class="kpi-info">
            <div class="kpi-value">
              {{ formatarMoeda(indicadores.pago_ultimo_ciclo) }}
            </div>
            <div class="kpi-label">
              Pago no Último Ciclo
            </div>
            <div class="kpi-delta">
              {{ ultimoCiclo.nome || 'Ciclo anterior' }}
            </div>
          </div>
        </div>
      </div>

      <div class="grid-2 mb-3">
        <div class="dashboard-card">
          <div class="dashboard-card-header">
            <h3>
              <i class="fa-solid fa-bolt" style="color: var(--accent)"></i>
              Ações Rápidas
            </h3>
          </div>

          <div class="dashboard-card-body">
            <div class="quick-actions">
              <div class="quick-action-card" @click="irPara('/importar-vendas')">
                <div class="qa-icon kpi-icon blue">
                  <i class="fa-solid fa-file-arrow-up"></i>
                </div>
                <span>Importar Vendas</span>
              </div>

              <div class="quick-action-card" @click="irPara('/apuracao')">
                <div class="qa-icon kpi-icon green">
                  <i class="fa-solid fa-calculator"></i>
                </div>
                <span>Calcular Royalties</span>
              </div>

              <div class="quick-action-card" @click="irPara('/documentos')">
                <div class="qa-icon kpi-icon orange">
                  <i class="fa-solid fa-file-pdf"></i>
                </div>
                <span>Ver Documentos</span>
              </div>

              <div class="quick-action-card" @click="irPara('/autores')">
                <div class="qa-icon kpi-icon red">
                  <i class="fa-solid fa-user-plus"></i>
                </div>
                <span>Novo Autor</span>
              </div>

              <div class="quick-action-card" @click="irPara('/obras')">
                <div class="qa-icon kpi-icon blue">
                  <i class="fa-solid fa-book-medical"></i>
                </div>
                <span>Nova Obra</span>
              </div>

              <div class="quick-action-card" @click="irPara('/saldos')">
                <div class="qa-icon kpi-icon yellow">
                  <i class="fa-solid fa-piggy-bank"></i>
                </div>
                <span>Saldo Retido</span>
              </div>
            </div>
          </div>
        </div>

        <div class="dashboard-card">
          <div class="dashboard-card-header">
            <h3>
              <i class="fa-solid fa-clock-rotate-left" style="color: var(--primary)"></i>
              Últimas Atividades
            </h3>
            <button class="btn btn-ghost btn-sm" style="font-size: 13px" type="button" @click="irPara('/logs-sistema')">
              Ver tudo
            </button>
          </div>

          <div class="dashboard-card-body" style="padding: 0">
            <table v-if="atividades.length > 0" class="activity-table">
              <tbody>
                <tr v-for="atividade in atividades" :key="atividade.id">
                  <td style="width: 50px; padding: 16px 10px 16px 24px;">
                    <div class="kpi-icon sm-icon" :class="obterCorAtividade(atividade)">
                      <i :class="obterIconeAtividade(atividade)"></i>
                    </div>
                  </td>
                  <td style="padding: 16px 24px 16px 10px;">
                    <div class="activity-title">
                      {{ atividade.titulo }}
                    </div>
                    <div class="activity-meta">
                      {{ atividade.usuario }}
                      ·
                      {{ formatarData(atividade.data_hora) }}
                    </div>
                  </td>
                </tr>
              </tbody>
            </table>

            <div v-else class="empty-state">
              <i class="fa-solid fa-clock-rotate-left"></i>
              <span>Nenhuma atividade foi registrada ainda.</span>
            </div>
          </div>
        </div>
      </div>

      <div class="dashboard-card mb-3">
        <div class="dashboard-card-header">
          <h3>
            <i class="fa-solid fa-chart-bar" style="color: var(--primary)"></i>
            Autores e Obras Ativas
          </h3>
        </div>

        <div class="dashboard-card-body" style="padding: 0">
          <div v-if="autores.length > 0" class="table-wrapper">
            <table class="authors-table">
              <thead>
                <tr>
                  <th>Autor</th>
                  <th>CPF/CNPJ</th>
                  <th>Obras</th>
                  <th>Saldo Retido</th>
                  <th>Status</th>
                  <th></th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="autor in autores" :key="autor.id_autores || autor.id">
                  <td>
                    <div class="author-info">
                      <div class="user-avatar">
                        {{ obterInicial(autor.nome) }}
                      </div>
                      <span class="author-name">
                        {{ autor.nome }}
                      </span>
                    </div>
                  </td>
                  <td class="text-muted">
                    {{ formatarDocumento(autor.cpf_cnpj) }}
                  </td>
                  <td>
                    <span class="badge badge-primary">
                      {{ autor.obras_count || 0 }}
                      obra(s)
                    </span>
                  </td>
                  <td class="text-money">
                    {{ formatarMoeda(autor.saldo_retido) }}
                  </td>
                  <td>
                    <span class="badge" :class="autor.ativo ? 'badge-success' : 'badge-danger'">
                      {{ autor.ativo ? 'Ativo' : 'Inativo' }}
                    </span>
                  </td>
                  <td style="text-align: right">
                    <button class="btn btn-ghost btn-icon" type="button" @click="irPara('/autores')">
                      <i class="fa-solid fa-arrow-right"></i>
                    </button>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          <div v-else class="empty-state">
            <i class="fa-solid fa-users"></i>
            <span>Nenhum autor ativo foi encontrado.</span>
          </div>
        </div>
      </div>
    </template>
  </div>
</template>

<script setup>
import { computed, onMounted, ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth'
import api from '../api'

const router = useRouter()
const auth = useAuthStore()

const carregando = ref(true)
const erro = ref('')

const dashboard = ref({
  ciclo_atual: {
    numero: null,
    ano: null,
    nome: '',
    periodo: '',
    status: '',
    trimestre: null,
    data_inicio: null,
    data_fim: null,
  },
  ultimo_ciclo: {
    numero: null,
    ano: null,
    nome: '',
  },
  indicadores: {
    autores_ativos: 0,
    obras_cadastradas: 0,
    importacoes_ciclo: 0,
    saldos_retidos: 0,
    pago_ultimo_ciclo: 0,
  },
  ultimas_atividades: [],
  autores: [],
})

const cicloAtual = computed(() => dashboard.value.ciclo_atual)
const ultimoCiclo = computed(() => dashboard.value.ultimo_ciclo)
const indicadores = computed(() => dashboard.value.indicadores)
const atividades = computed(() => dashboard.value.ultimas_atividades ?? [])
const autores = computed(() => dashboard.value.autores ?? [])

// ===================== FUNÇÕES DE TRIMESTRE =====================

const getTrimestreAtual = () => {
  const mes = new Date().getMonth() + 1 // Janeiro = 1
  const ano = new Date().getFullYear()
  
  let trimestre
  if (mes >= 1 && mes <= 3) trimestre = 1
  else if (mes >= 4 && mes <= 6) trimestre = 2
  else if (mes >= 7 && mes <= 9) trimestre = 3
  else trimestre = 4

  return { trimestre, ano }
}

const getTrimestreLabel = (trimestre) => {
  const labels = {
    1: '1º Trimestre',
    2: '2º Trimestre',
    3: '3º Trimestre',
    4: '4º Trimestre'
  }
  return labels[trimestre] || `${trimestre}º Trimestre`
}

const getPeriodoTrimestre = (trimestre, ano) => {
  const periodos = {
    1: { inicio: '01/01', fim: '31/03' },
    2: { inicio: '01/04', fim: '30/06' },
    3: { inicio: '01/07', fim: '30/09' },
    4: { inicio: '01/10', fim: '31/12' }
  }
  const periodo = periodos[trimestre]
  return `${periodo.inicio}/${ano} a ${periodo.fim}/${ano}`
}

const getTrimestreAnterior = (trimestre, ano) => {
  if (trimestre === 1) {
    return { trimestre: 4, ano: ano - 1 }
  }
  return { trimestre: trimestre - 1, ano }
}

// ===================== FUNÇÕES DE API =====================

const carregarDashboard = async () => {
  carregando.value = true
  erro.value = ''

  try {
    if (!auth.user) {
      await auth.fetchUser()
    }

    const { data } = await api.get('/dashboard/admin', {
      params: {
        admin_id: auth.user?.id
      }
    })

    // Calcula o trimestre atual se não vier da API
    const trimestreAtual = data.ciclo_atual?.trimestre || getTrimestreAtual().trimestre
    const anoAtual = data.ciclo_atual?.ano || getTrimestreAtual().ano

    dashboard.value = {
      ciclo_atual: {
        numero: data.ciclo_atual?.numero || null,
        ano: data.ciclo_atual?.ano || anoAtual,
        nome: data.ciclo_atual?.nome || `${getTrimestreLabel(trimestreAtual)} ${anoAtual}`,
        periodo: data.ciclo_atual?.periodo || getPeriodoTrimestre(trimestreAtual, anoAtual),
        status: data.ciclo_atual?.status || 'em_andamento',
        trimestre: data.ciclo_atual?.trimestre || trimestreAtual,
        data_inicio: data.ciclo_atual?.data_inicio || null,
        data_fim: data.ciclo_atual?.data_fim || null,
      },
      ultimo_ciclo: {
        ...dashboard.value.ultimo_ciclo,
        ...(data.ultimo_ciclo ?? {}),
        nome: data.ultimo_ciclo?.nome || (() => {
          const anterior = getTrimestreAnterior(trimestreAtual, anoAtual)
          return `${getTrimestreLabel(anterior.trimestre)} ${anterior.ano}`
        })(),
      },
      indicadores: {
        ...dashboard.value.indicadores,
        ...(data.indicadores ?? {}),
      },
      ultimas_atividades: data.ultimas_atividades ?? [],
      autores: data.autores ?? [],
    }

  } catch (error) {
    console.error('Erro ao carregar o dashboard:', error)

    // Fallback: usa dados calculados localmente
    const { trimestre, ano } = getTrimestreAtual()
    dashboard.value.ciclo_atual = {
      numero: null,
      ano: ano,
      nome: `${getTrimestreLabel(trimestre)} ${ano}`,
      periodo: getPeriodoTrimestre(trimestre, ano),
      status: 'em_andamento',
      trimestre: trimestre,
      data_inicio: null,
      data_fim: null,
    }

    const anterior = getTrimestreAnterior(trimestre, ano)
    dashboard.value.ultimo_ciclo = {
      numero: null,
      ano: anterior.ano,
      nome: `${getTrimestreLabel(anterior.trimestre)} ${anterior.ano}`,
    }

    const mensagemErro =
      error.response?.data?.message ??
      error.response?.data?.mensagem ??
      'Não foi possível carregar os dados do dashboard. Exibindo dados locais.'

    erro.value = mensagemErro
    window.$toast?.error(mensagemErro)
  } finally {
    carregando.value = false
  }
}

// ===================== FUNÇÕES AUXILIARES =====================

const getStatusLabel = (status) => {
  const labels = {
    'aberto': 'Aberto',
    'em_andamento': 'Em Andamento',
    'pendente': 'Pendente',
    'fechado': 'Fechado',
    'cancelado': 'Cancelado',
    'processando': 'Processando'
  }
  return labels[status] || status || 'Não informado'
}

const formatarMoeda = (valor) => {
  return Number(valor ?? 0).toLocaleString('pt-BR', {
    style: 'currency',
    currency: 'BRL',
  })
}

const formatarDocumento = (documento) => {
  if (!documento) return 'Não informado'

  const numeros = String(documento).replace(/\D/g, '')

  if (numeros.length === 11) {
    return numeros.replace(/(\d{3})(\d{3})(\d{3})(\d{2})/, '$1.$2.$3-$4')
  }

  if (numeros.length === 14) {
    return numeros.replace(/(\d{2})(\d{3})(\d{3})(\d{4})(\d{2})/, '$1.$2.$3/$4-$5')
  }

  return documento
}

const formatarData = (data) => {
  if (!data) return 'Data não informada'

  const dataNormalizada = String(data).replace(' ', 'T')
  const objetoData = new Date(dataNormalizada)

  if (Number.isNaN(objetoData.getTime())) return data

  return objetoData.toLocaleDateString('pt-BR', {
    day: '2-digit',
    month: '2-digit',
    year: 'numeric'
  })
}

const obterInicial = (nome) => {
  return nome?.trim()?.charAt(0)?.toUpperCase() || '?'
}

const obterIconeAtividade = (atividade) => {
  const tabela = String(atividade?.tabela ?? '').toLowerCase()

  const icones = {
    importacoes: 'fa-solid fa-upload',
    apuracoes: 'fa-solid fa-calculator',
    royalties: 'fa-solid fa-coins',
    autores: 'fa-solid fa-user-plus',
    obras: 'fa-solid fa-book',
    pagamentos: 'fa-solid fa-money-check-dollar',
    documentos: 'fa-solid fa-file-lines',
    saldos_retidos: 'fa-solid fa-piggy-bank',
    vendas: 'fa-solid fa-cart-shopping',
    contratos: 'fa-solid fa-file-signature',
  }

  return icones[tabela] ?? 'fa-solid fa-clock-rotate-left'
}

const obterCorAtividade = (atividade) => {
  const tabela = String(atividade?.tabela ?? '').toLowerCase()

  const cores = {
    importacoes: 'blue',
    apuracoes: 'green',
    royalties: 'yellow',
    autores: 'red',
    obras: 'blue',
    pagamentos: 'green',
    documentos: 'orange',
    saldos_retidos: 'yellow',
    vendas: 'green',
    contratos: 'blue',
  }

  return cores[tabela] ?? 'blue'
}

// ===================== NAVEGAÇÃO =====================

const irPara = async (rota) => {
  window.scrollTo({
    top: 0,
    behavior: 'smooth',
  })

  await router.push(rota)
}

// ===================== CICLO DE VIDA =====================

onMounted(async () => {
  try {
    if (!auth.user) {
      await auth.fetchUser()
    }

    if (!auth.user) {
      await new Promise(resolve => setTimeout(resolve, 1000))
      await auth.fetchUser()
    }

    await carregarDashboard()

  } catch (error) {
    console.error('Erro ao inicializar dashboard:', error)
    carregando.value = false
    window.$toast?.error('Erro ao carregar dados. Tente novamente.')
  }
})
</script>

<style scoped>
/* Variáveis base */
:root {
  --primary: #2563eb;
  --accent: #f59e0b;
  --text-muted: #64748b;
}

.page-content-wrapper {
  padding: 24px !important;
  background-color: #f1f5f9 !important;
  min-height: calc(100vh - 64px) !important;
  font-family: 'Inter', sans-serif !important;
  width: 100% !important;
  box-sizing: border-box !important;
}

/* Cabeçalho */
.page-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 24px;
  width: 100%;
  max-width: 100%;
  box-sizing: border-box;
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
  margin-top: 4px;
  margin-left: 4px;
}

.page-header-actions {
  display: flex;
  align-items: center;
  justify-content: flex-end;
  gap: 12px;
  flex-shrink: 0;
  max-width: 100%;
  box-sizing: border-box;
}

/* Botões */
.btn {
  padding: 8px 16px;
  border-radius: 6px;
  font-weight: 600;
  font-size: 13px;
  cursor: pointer;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  transition: 0.2s;
  border: none;
  box-sizing: border-box;
}

.btn-primary {
  background-color: #2563eb;
  color: white;
  box-shadow: 0 2px 5px rgba(37, 99, 235, 0.18);
}

.btn-primary:hover {
  background-color: #1d4ed8;
  box-shadow: 0 4px 9px rgba(37, 99, 235, 0.22);
}

.btn-outline {
  background-color: white;
  color: #334155;
  border: 1px solid #cbd5e1;
}

.btn-outline:hover {
  background-color: #f8fafc;
  border-color: #94a3b8;
  color: #0f172a;
}

.btn-ghost {
  background-color: transparent;
  color: #64748b;
  border: none;
}

.btn-ghost:hover {
  background-color: #f8fafc;
  color: #0f172a;
}

.btn-sm {
  padding: 4px 12px;
  font-size: 12px;
}

.btn-icon {
  width: 32px;
  height: 32px;
  padding: 0;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  border-radius: 6px;
}

.btn:active {
  transform: translateY(1px);
}

/* Alerta de Ciclo */
.alert-info {
  background-color: #ffffff !important;
  border: 1px solid #e2e8f0 !important;
  border-radius: 8px !important;
  padding: 16px 20px !important;
  display: flex !important;
  align-items: center !important;
  gap: 12px !important;
  color: #334155 !important;
  font-size: 13px !important;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05) !important;
  width: 100% !important;
  box-sizing: border-box !important;
  margin-left: 0 !important;
  margin-right: 0 !important;
}

.alert-info i {
  color: #3b82f6 !important;
  font-size: 16px !important;
}

.trimestre-badge {
  display: inline-block;
  margin-left: 8px;
  padding: 2px 10px;
  background-color: #dbeafe;
  color: #1e40af;
  border-radius: 4px;
  font-size: 11px;
  font-weight: 700;
}

/* Alert Error */
.alert-error {
  width: 100%;
  box-sizing: border-box;
  padding: 16px 20px;
  background-color: #fef2f2;
  border: 1px solid #fecaca;
  border-radius: 8px;
  color: #b91c1c;
  display: flex;
  align-items: center;
  gap: 12px;
}

.btn-retry {
  margin-left: 10px;
  padding: 5px 10px;
  border: 1px solid #fca5a5;
  border-radius: 5px;
  background-color: #ffffff;
  color: #b91c1c;
  font-size: 12px;
  font-weight: 600;
  cursor: pointer;
}

/* Dashboard Loading */
.dashboard-loading {
  min-height: 220px;
  background-color: #ffffff;
  border: 1px solid #e2e8f0;
  border-radius: 8px;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 10px;
  color: #64748b;
  font-size: 14px;
}

/* Badges */
.badge {
  padding: 4px 8px;
  border-radius: 6px;
  font-size: 11px;
  font-weight: 700;
  text-transform: uppercase;
  white-space: nowrap;
}

.badge-warning {
  background-color: #fef3c7;
  color: #b45309;
}

.badge-primary {
  background-color: #eff6ff;
  color: #2563eb;
}

.badge-success {
  background-color: #dcfce7;
  color: #166534;
}

.badge-danger {
  background-color: #fee2e2;
  color: #b91c1c;
}

.badge-info {
  background-color: #dbeafe;
  color: #1e40af;
}

/* KPIs Grid */
.kpi-grid {
  display: grid !important;
  grid-template-columns: repeat(5, minmax(0, 1fr)) !important;
  gap: 20px !important;
  margin-bottom: 24px !important;
  width: 100% !important;
}

.kpi-card {
  background-color: #ffffff !important;
  border: 1px solid #e2e8f0 !important;
  border-radius: 8px !important;
  padding: 20px 16px !important;
  display: flex !important;
  align-items: center !important;
  gap: 16px !important;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05) !important;
  margin: 0 !important;
  box-sizing: border-box !important;
}

.kpi-icon {
  width: 44px;
  height: 44px;
  border-radius: 8px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 18px;
  flex-shrink: 0;
}

.sm-icon {
  width: 32px;
  height: 32px;
  font-size: 13px;
  border-radius: 6px;
}

.kpi-icon.blue {
  background-color: #eff6ff;
  color: #3b82f6;
}

.kpi-icon.green {
  background-color: #f0fdf4;
  color: #22c55e;
}

.kpi-icon.orange {
  background-color: #fff7ed;
  color: #f97316;
}

.kpi-icon.yellow {
  background-color: #fefce8;
  color: #eab308;
}

.kpi-icon.red {
  background-color: #fef2f2;
  color: #ef4444;
}

.kpi-info {
  display: flex;
  flex-direction: column;
  overflow: hidden;
}

.kpi-value {
  font-size: 19px !important;
  font-weight: 700 !important;
  color: #0f172a !important;
  line-height: 1.2 !important;
  white-space: nowrap !important;
}

.kpi-label {
  font-size: 12px;
  color: #64748b;
  margin-top: 4px;
  white-space: nowrap;
}

.kpi-delta {
  font-size: 11px;
  color: #94a3b8;
  margin-top: 4px;
  white-space: nowrap;
}

/* Grid Central (2 Colunas) */
.grid-2 {
  display: grid !important;
  grid-template-columns: 1fr 1fr !important;
  gap: 20px !important;
  margin-bottom: 24px !important;
  width: 100% !important;
}

.dashboard-card {
  background-color: #ffffff !important;
  border: 1px solid #e2e8f0 !important;
  border-radius: 8px !important;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05) !important;
  overflow: hidden !important;
  width: 100% !important;
  margin: 0 !important;
  box-sizing: border-box !important;
}

.dashboard-card-header {
  padding: 16px 20px !important;
  border-bottom: 1px solid #f1f5f9 !important;
  display: flex !important;
  justify-content: space-between !important;
  align-items: center !important;
}

.dashboard-card-header h3 {
  margin: 0 !important;
  font-size: 15px !important;
  font-weight: 700 !important;
  color: #0f172a !important;
  display: flex !important;
  align-items: center !important;
  gap: 8px !important;
}

.dashboard-card-body {
  padding: 24px !important;
}

/* Ações Rápidas */
.quick-actions {
  display: grid !important;
  grid-template-columns: repeat(2, 1fr) !important;
  gap: 16px !important;
  width: 100% !important;
}

.quick-action-card {
  border: 1px solid #f1f5f9 !important;
  border-radius: 8px !important;
  padding: 20px 12px !important;
  display: flex !important;
  flex-direction: column !important;
  align-items: center !important;
  justify-content: center !important;
  gap: 12px !important;
  cursor: pointer !important;
  transition: all 0.2s !important;
  width: 100% !important;
  box-sizing: border-box !important;
}

.quick-action-card:hover {
  border-color: #cbd5e1 !important;
  background-color: #f8fafc !important;
  transform: translateY(-2px);
  box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
}

.quick-action-card span {
  font-size: 13px !important;
  font-weight: 600 !important;
  color: #334155 !important;
}

/* Tabelas */
.table-wrapper {
  width: 100% !important;
  overflow-x: auto !important;
}

table {
  width: 100% !important;
  border-collapse: collapse !important;
}

.authors-table th {
  background-color: #f8fafc !important;
  color: #64748b !important;
  font-size: 11px !important;
  font-weight: 700 !important;
  text-transform: uppercase !important;
  letter-spacing: 0.5px !important;
  padding: 14px 20px !important;
  text-align: left !important;
  border-bottom: 1px solid #e2e8f0 !important;
}

.authors-table td {
  padding: 16px 20px !important;
  border-bottom: 1px solid #f1f5f9 !important;
  font-size: 13px !important;
  color: #334155 !important;
}

.activity-table td {
  border-bottom: 1px solid #f8fafc !important;
}

tr:last-child td {
  border-bottom: none !important;
}

.activity-title {
  font-size: 13px !important;
  font-weight: 600 !important;
  color: #0f172a !important;
}

.activity-meta {
  font-size: 12px !important;
  color: #64748b !important;
  margin-top: 4px !important;
}

.text-muted {
  color: #64748b !important;
}

.text-money {
  font-weight: 700 !important;
  color: #0f172a !important;
}

/* Avatares */
.author-info {
  display: flex !important;
  align-items: center !important;
  gap: 12px !important;
}

.author-name {
  font-weight: 600 !important;
  color: #0f172a !important;
}

.user-avatar {
  width: 32px !important;
  height: 32px !important;
  background-color: #2563eb !important;
  color: white !important;
  border-radius: 50% !important;
  display: flex !important;
  align-items: center !important;
  justify-content: center !important;
  font-weight: 700 !important;
  font-size: 13px !important;
  flex-shrink: 0;
}

.empty-state {
  min-height: 180px;
  padding: 30px;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  gap: 12px;
  color: #94a3b8;
  font-size: 13px;
}

.empty-state i {
  font-size: 24px;
}

/* Responsividade */
@media (max-width: 1024px) {
  .page-content-wrapper {
    padding: 16px !important;
  }

  .page-title {
    font-size: clamp(18px, 2.5vw, 24px) !important;
  }

  .kpi-grid {
    grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
  }
}

@media (max-width: 768px) {
  .page-header {
    flex-direction: column;
    align-items: stretch;
  }

  .page-header-actions {
    width: 100%;
    padding-top: 0;
  }

  .page-header-actions .btn {
    flex: 1;
  }

  .kpi-grid {
    grid-template-columns: repeat(2, 1fr) !important;
  }

  .grid-2 {
    grid-template-columns: 1fr !important;
  }

  .quick-actions {
    grid-template-columns: repeat(2, 1fr) !important;
  }

  .authors-table {
    min-width: 500px;
  }

  .alert-info {
    flex-direction: column;
    align-items: flex-start !important;
  }
}

@media (max-width: 480px) {
  .page-content-wrapper {
    padding: 12px !important;
  }

  .page-header-actions {
    flex-direction: column;
  }

  .page-header-actions .btn {
    width: 100%;
  }

  .kpi-grid {
    grid-template-columns: 1fr !important;
  }

  .quick-actions {
    grid-template-columns: 1fr !important;
  }

  .kpi-card {
    padding: 12px !important;
  }

  .kpi-card .kpi-value {
    font-size: 16px !important;
  }

  .dashboard-card-header {
    flex-direction: column;
    align-items: flex-start;
    gap: 8px;
  }

  .authors-table th,
  .authors-table td {
    padding: 10px 12px !important;
    font-size: 12px !important;
  }

  .user-avatar {
    width: 28px !important;
    height: 28px !important;
    font-size: 11px !important;
  }
}
</style>