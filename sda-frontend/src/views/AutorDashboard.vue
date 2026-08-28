<template>
    <div class="page-content-wrapper">
        <div class="page-header">
            <div>
                <h1 class="page-title">Portal do Autor</h1>
                <p class="page-subtitle">Acompanhamento de Royalties e Direitos Autorais</p>
            </div>
            <div class="page-header-actions">
                <button class="btn btn-outline"><i class="fa-solid fa-file-pdf"></i> Informe de Rendimentos</button>
                <button class="btn btn-primary"><i class="fa-solid fa-file-invoice-dollar"></i> Meus Extratos</button>
            </div>
        </div>

        <div class="alert alert-info mb-3">
            <i class="fa-solid fa-circle-info"></i>
            <div>
                <strong>Aviso:</strong> O ciclo de apuração do 1º Trimestre de 2026 está <strong>Em Andamento</strong>.
                Os saldos serão atualizados até 15/04.
            </div>
        </div>

        <div class="filters-bar">
            <div class="filter-group">
                <label>Período</label>
                <select v-model="filtroPeriodo" class="filter-select">
                    <option value="todos">Todos os períodos</option>
                    <option value="2026">2026</option>
                    <option value="2025">2025</option>
                    <option value="2024">2024</option>
                </select>
            </div>

            <div class="filter-group">
                <label>Status</label>
                <select v-model="filtroStatus" class="filter-select">
                    <option value="todos">Todos</option>
                    <option value="pago">Pagos</option>
                    <option value="pendente">Pendentes</option>
                    <option value="retido">Retidos</option>
                </select>
            </div>

            <div class="filter-group">
                <label>Buscar</label>
                <div class="search-input-filter">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input v-model="busca" type="text" placeholder="Buscar por obra..." class="filter-input">
                </div>
            </div>

            <button v-if="filtrosAtivos" class="btn btn-outline btn-sm" @click="limparFiltros">
                <i class="fa-solid fa-filter-circle-xmark"></i> Limpar
            </button>
        </div>

        <div class="kpi-grid" style="grid-template-columns: repeat(4, minmax(0, 1fr)) !important;">
            <div class="kpi-card">
                <div class="kpi-icon blue"><i class="fa-solid fa-wallet"></i></div>
                <div class="kpi-info">
                    <div class="kpi-value">R$ {{ saldoAReceber }}</div>
                    <div class="kpi-label">Saldo a Receber</div>
                </div>
            </div>
            <div class="kpi-card">
                <div class="kpi-icon green"><i class="fa-solid fa-money-bill-trend-up"></i></div>
                <div class="kpi-info">
                    <div class="kpi-value">R$ {{ totalRecebido }}</div>
                    <div class="kpi-label">Total Recebido (2026)</div>
                </div>
            </div>
            <div class="kpi-card">
                <div class="kpi-icon orange"><i class="fa-solid fa-book"></i></div>
                <div class="kpi-info">
                    <div class="kpi-value">{{ obrasPublicadas }}</div>
                    <div class="kpi-label">Obras Publicadas{{ }}</div>
                </div>
            </div>
            <div class="kpi-card">
                <div class="kpi-icon yellow"><i class="fa-solid fa-calendar-check"></i></div>
                <div class="kpi-info">
                    <div class="kpi-value">{{ PrevisaoProximoRepasse }}</div>
                    <div class="kpi-label">Previsão do Próximo Repasse</div>
                </div>
            </div>
        </div>

        <div class="grid-2 mb-3">
            <div class="dashboard-card">
                <div class="dashboard-card-header">
                    <h3><i class="fa-solid fa-bolt" style="color:var(--accent)"></i> Acesso Rápido</h3>
                </div>
                <div class="dashboard-card-body">
                    <div class="quick-actions">
                        <div class="quick-action-card">
                            <div class="qa-icon kpi-icon blue"><i class="fa-solid fa-chart-line"></i></div>
                            <span>Relatório de Vendas</span>
                        </div>
                        <!-- AQUI ESTÁ A MÁGICA: O @click muda a variável para true -->
                        <div class="quick-action-card" @click="abrirModalConta">
                            <div class="qa-icon kpi-icon green"><i class="fa-solid fa-building-columns"></i></div>
                            <span>Atualizar Conta Bancária</span>
                        </div>
                        <div class="quick-action-card">
                            <div class="qa-icon kpi-icon orange"><i class="fa-solid fa-file-signature"></i></div>
                            <span>Meus Contratos</span>
                        </div>
                        <div class="quick-action-card">
                            <div class="qa-icon kpi-icon red"><i class="fa-solid fa-headset"></i></div>
                            <span>Falar com a Editora</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="dashboard-card">
                <div class="dashboard-card-header">
                    <h3><i class="fa-solid fa-clock-rotate-left" style="color:var(--primary)"></i> Histórico de
                        Lançamentos</h3>
                </div>
                <div class="dashboard-card-body" style="padding:0">
                    <table class="activity-table">
                        <tbody>
                            <tr>
                                <td style="width: 50px; padding: 16px 10px 16px 24px;">
                                    <div class="kpi-icon green sm-icon">
                                        <i class="fa-solid fa-check"></i>
                                    </div>
                                </td>
                                <td style="padding: 16px 24px 16px 10px;">
                                    <div class="activity-title">Pagamento de Royalties Efetuado</div>
                                    <div class="activity-meta">Referente ao 4º Trimestre 2025 · 15/01/2026</div>
                                </td>
                                <td style="text-align: right; padding-right: 24px; font-weight: 700; color: #166534;">
                                    + R$ 2.100,00
                                </td>
                            </tr>
                            <tr>
                                <td style="width: 50px; padding: 16px 10px 16px 24px;">
                                    <div class="kpi-icon blue sm-icon">
                                        <i class="fa-solid fa-file-contract"></i>
                                    </div>
                                </td>
                                <td style="padding: 16px 24px 16px 10px;">
                                    <div class="activity-title">Novo Contrato Disponível</div>
                                    <div class="activity-meta">Obra: Inteligência Artificial na Prática · 10/01/2026
                                    </div>
                                </td>
                                <td></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- ========================================== -->
        <!-- NOSSO POP-UP (MODAL) ESCONDIDO             -->
        <!-- Só aparece se mostrarModalConta for true   -->
        <!-- ========================================== -->
        <div class="modal-overlay" v-if="mostrarModalConta">
            <div class="modal-box">
                <div class="modal-header">
                    <h2>Atualizar Dados Bancários</h2>
                    <!-- Botão de fechar muda a variável para false -->
                    <button class="close-btn" @click="fecharModalConta"><i class="fa-solid fa-xmark"></i></button>
                </div>
                <div class="modal-body">
                    <p class="modal-desc">Insira os dados da conta onde você deseja receber seus repasses de royalties.
                    </p>

                    <div class="form-group">
                        <label>Banco</label>
                        <select class="form-input">
                            <option>Selecione um banco...</option>
                            <option>001 - Banco do Brasil</option>
                            <option>033 - Santander</option>
                            <option>104 - Caixa Econômica Federal</option>
                            <option>237 - Bradesco</option>
                            <option>341 - Itaú</option>
                        </select>
                    </div>

                    <div class="grid-2-form">
                        <div class="form-group">
                            <label>Agência (sem dígito)</label>
                            <input type="text" class="form-input" placeholder="0000">
                        </div>
                        <div class="form-group">
                            <label>Conta com dígito</label>
                            <input type="text" class="form-input" placeholder="000000-0">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-outline" @click="fecharModalConta">Cancelar</button>
                    <!-- Aqui futuramente o back-end entra em ação para salvar -->
                    <button class="btn btn-primary" @click="salvarConta">Salvar Alterações</button>
                </div>
            </div>
        </div>

    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useAuthStore } from '../stores/auth'
import api from '../api'

const auth = useAuthStore()

const saldoAReceber = ref(0)
const totalRecebido = ref(0)
const obrasPublicadas = ref(0)
const previsaoProximoRepasse = ref('Não disponível')
const autorNome = ref('')

const carregarDashboard = async () => {
    try {
        console.log('usuario logado:', auth.user)

        const autorId = auth.user?.id_autores

        const { data } = await api.get('/dashboard/autor', {
            params: {
                autor_id: autorId
            }
        })

        saldoAReceber.value = data.saldo_a_receber
        totalRecebido.value = data.total_recebido
        obrasPublicadas.value = data.obras_publicadas
        previsaoProximoRepasse.value = data.previsao_proximo_repasse
        autorNome.value = data.autor_nome

    } catch (error) {
        console.error('Erro ao carregar dashboard do autor:', error)
        window.$toast.error(
            error.response?.data?.mensagem ||
            error.response?.data?.message ||
            'Erro ao carregar o dashboard.'
        )

    }
}

onMounted(() => {
    carregarDashboard()
})



// Variável que controla se o modal aparece (true) ou esconde (false)
const mostrarModalConta = ref(false)

// Funções para abrir e fechar
const abrirModalConta = () => {
    mostrarModalConta.value = true
}

const fecharModalConta = () => {
    mostrarModalConta.value = false
}

// Simulação de salvar
const salvarConta = () => {
    window.$toast.success('Dados bancários atualizados com sucesso!')
    mostrarModalConta.value = false
}

const filtroPeriodo = ref('todos')
const filtroStatus = ref('todos')
const busca = ref('')

const filtrosAtivos = computed(() => {
    return filtroPeriodo.value !== 'todos' ||
        filtroStatus.value !== 'todos' ||
        busca.value.trim() !== ''
})

const limparFiltros = () => {
    filtroPeriodo.value = 'todos'
    filtroStatus.value = 'todos'
    busca.value = ''
}

const dadosFiltrados = computed(() => {
  
    return {
        saldoAReceber: saldoAReceber.value,
        totalRecebido: totalRecebido.value,
        obrasPublicadas: obrasPublicadas.value,
        previsaoProximoRepasse: previsaoProximoRepasse.value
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
}

.page-header-actions {
    display: flex;
    gap: 8px;
    align-items: center;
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
}

.btn-primary {
    background-color: #2563eb;
    color: white;
    border: none;
}

.btn-primary:hover {
    background-color: #1d4ed8;
}

.btn-outline {
    background-color: white;
    color: #334155;
    border: 1px solid #cbd5e1;
}

.btn-outline:hover {
    background-color: #f8fafc;
}

.btn-ghost {
    background-color: transparent;
    color: #64748b;
    border: none;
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

/* Badges */
.badge {
    padding: 4px 8px;
    border-radius: 6px;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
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
table {
    width: 100% !important;
    border-collapse: collapse !important;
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

/* ==================================================== */
/* CSS DO MODAL (Fundo escuro e Caixa branca)           */
/* ==================================================== */
.modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100vw;
    height: 100vh;
    background-color: rgba(15, 23, 42, 0.6);
    /* Fundo escuro transparente */
    backdrop-filter: blur(4px);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 9999;
    /* Fica na frente de tudo */
}

.modal-box {
    background-color: #ffffff;
    border-radius: 12px;
    width: 100%;
    max-width: 450px;
    box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    overflow: hidden;
    animation: modalSlideUp 0.3s ease-out;
}

@keyframes modalSlideUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.modal-header {
    padding: 20px 24px;
    border-bottom: 1px solid #e2e8f0;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.modal-header h2 {
    margin: 0;
    font-size: 16px;
    font-weight: 700;
    color: #0f172a;
}

.close-btn {
    background: transparent;
    border: none;
    font-size: 18px;
    color: #94a3b8;
    cursor: pointer;
    transition: 0.2s;
}

.close-btn:hover {
    color: #ef4444;
}

.modal-body {
    padding: 24px;
}

.modal-desc {
    font-size: 13px;
    color: #64748b;
    margin-top: 0;
    margin-bottom: 20px;
}

.form-group {
    display: flex;
    flex-direction: column;
    gap: 8px;
    margin-bottom: 16px;
}

.form-group label {
    font-size: 12px;
    font-weight: 600;
    color: #334155;
}

.form-input {
    padding: 10px 12px;
    border: 1px solid #cbd5e1;
    border-radius: 6px;
    font-size: 14px;
    color: #0f172a;
    outline: none;
    transition: border-color 0.2s;
}

.form-input:focus {
    border-color: #2563eb;
}

.grid-2-form {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
}

.modal-footer {
    padding: 16px 24px;
    background-color: #f8fafc;
    border-top: 1px solid #e2e8f0;
    display: flex;
    justify-content: flex-end;
    gap: 12px;
}

/* === AutorDashboard - Responsividade === */
@media (max-width: 1024px) {
    .kpi-grid {
        grid-template-columns: repeat(2, 1fr) !important;
    }
}

@media (max-width: 768px) {
    .grid-2 {
        grid-template-columns: 1fr !important;
    }

    .quick-actions {
        grid-template-columns: repeat(2, 1fr) !important;
    }
}

@media (max-width: 480px) {
    .kpi-grid {
        grid-template-columns: 1fr !important;
    }

    .quick-actions {
        grid-template-columns: 1fr !important;
    }

    .modal-box {
        max-width: 100% !important;
        margin: 12px !important;
    }

    .grid-2-form {
        grid-template-columns: 1fr !important;
    }
}

/* === Filtros Bar === */
.filters-bar {
  display: flex;
  flex-wrap: wrap;
  align-items: flex-end;
  gap: 16px;
  margin-bottom: 24px;
  padding: 16px 20px;
  background: #ffffff;
  border: 1px solid #e2e8f0;
  border-radius: 8px;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
}

.filter-group {
  display: flex;
  flex-direction: column;
  gap: 4px;
  min-width: 150px;
}

.filter-group label {
  font-size: 11px;
  font-weight: 600;
  color: #64748b;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.filter-select {
  height: 38px;
  padding: 0 12px;
  border: 1px solid #cbd5e1;
  border-radius: 6px;
  font-size: 13px;
  color: #0f172a;
  background: #ffffff;
  outline: none;
  transition: border-color 0.2s, box-shadow 0.2s;
  cursor: pointer;
}

.filter-select:focus {
  border-color: #3b82f6;
  box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.filter-select:hover {
  border-color: #94a3b8;
}

.search-input-filter {
  position: relative;
  flex: 1;
}

.search-input-filter i {
  position: absolute;
  top: 50%;
  left: 10px;
  transform: translateY(-50%);
  color: #94a3b8;
  font-size: 13px;
}

.filter-input {
  height: 38px;
  width: 100%;
  min-width: 180px;
  padding: 0 12px 0 32px;
  border: 1px solid #cbd5e1;
  border-radius: 6px;
  font-size: 13px;
  color: #0f172a;
  background: #ffffff;
  outline: none;
  transition: border-color 0.2s, box-shadow 0.2s;
}

.filter-input:focus {
  border-color: #3b82f6;
  box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.filter-input::placeholder {
  color: #94a3b8;
}

.filters-bar .btn {
  height: 38px;
  padding: 0 16px;
  font-size: 12px;
  white-space: nowrap;
  margin-top: auto;
}

@media (max-width: 768px) {
  .filters-bar {
    flex-direction: column;
    align-items: stretch;
    gap: 12px;
    padding: 14px 16px;
  }
  
  .filter-group {
    min-width: unset;
    width: 100%;
  }
  
  .filter-select {
    width: 100%;
  }
  
  .search-input-filter {
    width: 100%;
  }
  
  .filter-input {
    min-width: unset;
    width: 100%;
  }
  
  .filters-bar .btn {
    width: 100%;
    justify-content: center;
  }
}

@media (max-width: 480px) {
  .filters-bar {
    padding: 12px;
    gap: 10px;
  }
  
  .filter-group label {
    font-size: 10px;
  }
  
  .filter-select,
  .filter-input {
    height: 34px;
    font-size: 12px;
  }
}
</style>