<template>
    <div class="page-content-wrapper">
        <div class="page-header">
            <div>
                <h1 class="page-title">Meus Contratos</h1>
                <p class="page-subtitle">Documentação legal e termos de vigência assinados</p>
            </div>
            <div class="page-header-actions">
                <button class="btn btn-outline" @click="gerarRelatorioContratos">
                    <i class="fa-solid fa-file-pdf"></i> Relatório de Contratos
                </button>
            </div>
        </div>

        <!-- Filtros -->
        <div class="filters-bar">
            <div class="filter-group">
                <label>Status</label>
                <select v-model="filtroStatus" class="filter-select" @change="aplicarFiltros">
                    <option value="todos">Todos</option>
                    <option value="vigente">Vigentes</option>
                    <option value="vencido">Vencidos</option>
                    <option value="cancelado">Cancelados</option>
                    <option value="pendente">Pendentes</option>
                </select>
            </div>

            <div class="filter-group">
                <label>Buscar</label>
                <div class="search-input-filter">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input v-model="busca" type="text" placeholder="Buscar por obra..." class="filter-input" @input="aplicarFiltros">
                </div>
            </div>

            <div class="filter-group" style="justify-content: flex-end;">
                <div class="total-info">
                    <span class="total-label">Total:</span>
                    <span class="total-value">{{ contratosFiltrados.length }} contratos</span>
                </div>
            </div>

            <button v-if="filtrosAtivos" class="btn btn-outline btn-sm" @click="limparFiltros">
                <i class="fa-solid fa-filter-circle-xmark"></i> Limpar
            </button>
        </div>

        <!-- Indicador de Carregamento -->
        <div v-if="loading" class="loading-container">
            <div class="spinner"></div>
            <p>Carregando contratos...</p>
        </div>

        <!-- Tabela de Contratos -->
        <div v-else class="dashboard-card">
            <div class="dashboard-card-header">
                <h3><i class="fa-solid fa-file-signature" style="color:var(--primary)"></i> Contratos Ativos</h3>
                <span class="total-registros">{{ contratosFiltrados.length }} registros</span>
            </div>
            <div class="dashboard-card-body" style="padding:0">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Identificação da Obra</th>
                            <th>Data de Assinatura</th>
                            <th>Validade</th>
                            <th>Status Legal</th>
                            <th>Ação</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-if="contratosFiltrados.length === 0">
                            <td colspan="5" style="text-align: center; padding: 60px 24px; color: #94a3b8;">
                                <i class="fa-solid fa-file-contract" style="font-size: 32px; display: block; margin-bottom: 12px;"></i>
                                Nenhum contrato encontrado
                                <p style="font-size: 13px; margin-top: 4px;">Tente ajustar os filtros ou verifique se há contratos registrados.</p>
                            </td>
                        </tr>
                        <tr v-for="contrato in contratosPaginados" :key="contrato.id_contratos || contrato.id">
                            <td>
                                <div style="display:flex; align-items: center; gap: 12px;">
                                    <i class="fa-solid fa-file-signature" style="color: #3b82f6; font-size: 18px;"></i>
                                    <div>
                                        <strong>{{ contrato.obra_titulo || contrato.obra_nome || 'Contrato' }}</strong>
                                        <div v-if="contrato.numero_contrato" style="font-size: 11px; color: #94a3b8; margin-top: 2px;">
                                            Nº {{ contrato.numero_contrato }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>{{ contrato.data_assinatura || contrato.data_inicio || 'Não informado' }}</td>
                            <td>
                                <div>
                                    {{ contrato.data_fim || 'Indeterminado' }}
                                    <div v-if="contrato.dias_restantes !== null && contrato.vigente" style="font-size: 11px; color: #64748b; margin-top: 2px;">
                                        {{ contrato.dias_restantes }} dias restantes
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge" :class="{
                                    'badge-success': contrato.vigente,
                                    'badge-danger': !contrato.vigente && contrato.status !== 'pendente',
                                    'badge-warning': contrato.status === 'pendente' || contrato.status === 'pendente_assinatura',
                                    'badge-info': contrato.status === 'em_analise'
                                }">
                                    <i v-if="contrato.vigente" class="fa-solid fa-check-circle"></i>
                                    <i v-else-if="contrato.status === 'pendente'" class="fa-solid fa-clock"></i>
                                    <i v-else class="fa-solid fa-times-circle"></i>
                                    {{ contrato.status_label || (contrato.vigente ? 'Vigente' : 'Vencido') }}
                                </span>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn btn-ghost btn-sm" @click="visualizarContrato(contrato)">
                                        <i class="fa-solid fa-eye"></i> Visualizar
                                    </button>
                                    <button v-if="contrato.contrato_pdf" class="btn btn-ghost btn-sm" @click="baixarContrato(contrato)">
                                        <i class="fa-solid fa-download"></i> PDF
                                    </button>
                                    <button v-if="contrato.vigente" class="btn btn-ghost btn-sm text-danger" @click="solicitarRenovacao(contrato)">
                                        <i class="fa-solid fa-rotate"></i> Renovar
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Paginação -->
            <div v-if="contratosFiltrados.length > 0" class="pagination-container">
                <div class="pagination-info">
                    Mostrando {{ (paginaAtual - 1) * itensPorPagina + 1 }} - 
                    {{ Math.min(paginaAtual * itensPorPagina, contratosFiltrados.length) }} 
                    de {{ contratosFiltrados.length }} registros
                </div>
                <div class="pagination-controls">
                    <button class="btn btn-outline btn-sm" @click="paginaAnterior" :disabled="paginaAtual === 1">
                        <i class="fa-solid fa-chevron-left"></i>
                    </button>
                    <span class="pagina-atual">{{ paginaAtual }}</span>
                    <button class="btn btn-outline btn-sm" @click="proximaPagina" :disabled="paginaAtual === totalPaginas">
                        <i class="fa-solid fa-chevron-right"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Modal de Visualização do Contrato -->
        <div class="modal-overlay" v-if="mostrarModalContrato">
            <div class="modal-box modal-large">
                <div class="modal-header">
                    <h2>Detalhes do Contrato</h2>
                    <button class="close-btn" @click="fecharModalContrato"><i class="fa-solid fa-xmark"></i></button>
                </div>
                <div class="modal-body" v-if="contratoSelecionado">
                    <div class="contrato-detalhes">
                        <div class="detalhes-grid">
                            <div class="detalhe-item">
                                <label>Obra</label>
                                <span>{{ contratoSelecionado.obra_titulo || 'Não informado' }}</span>
                            </div>
                            <div class="detalhe-item">
                                <label>Número do Contrato</label>
                                <span>{{ contratoSelecionado.numero_contrato || 'Não informado' }}</span>
                            </div>
                            <div class="detalhe-item">
                                <label>Data de Assinatura</label>
                                <span>{{ contratoSelecionado.data_assinatura || 'Não informado' }}</span>
                            </div>
                            <div class="detalhe-item">
                                <label>Data de Início</label>
                                <span>{{ contratoSelecionado.data_inicio || 'Não informado' }}</span>
                            </div>
                            <div class="detalhe-item">
                                <label>Data de Término</label>
                                <span>{{ contratoSelecionado.data_fim || 'Indeterminado' }}</span>
                            </div>
                            <div class="detalhe-item">
                                <label>Status</label>
                                <span class="badge" :class="{
                                    'badge-success': contratoSelecionado.vigente,
                                    'badge-danger': !contratoSelecionado.vigente
                                }">
                                    {{ contratoSelecionado.status_label || (contratoSelecionado.vigente ? 'Vigente' : 'Vencido') }}
                                </span>
                            </div>
                            <div class="detalhe-item" style="grid-column: span 2;">
                                <label>Cláusulas</label>
                                <span>{{ contratoSelecionado.clausulas || 'Nenhuma cláusula específica' }}</span>
                            </div>
                            <div class="detalhe-item" style="grid-column: span 2;">
                                <label>Observações</label>
                                <span>{{ contratoSelecionado.observacoes || 'Nenhuma observação' }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-outline" @click="fecharModalContrato">Fechar</button>
                    <button v-if="contratoSelecionado?.contrato_pdf" class="btn btn-primary" @click="baixarContrato(contratoSelecionado)">
                        <i class="fa-solid fa-file-pdf"></i> Baixar PDF
                    </button>
                    <button v-if="contratoSelecionado?.vigente" class="btn btn-primary" @click="solicitarRenovacao(contratoSelecionado)">
                        <i class="fa-solid fa-rotate"></i> Solicitar Renovação
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, computed, onMounted, watch } from 'vue'
import { useAuthStore } from '../stores/auth'
import api from '../api'

const auth = useAuthStore()

// Estados
const contratos = ref([])
const loading = ref(true)
const error = ref(null)
const paginaAtual = ref(1)
const itensPorPagina = ref(10)
const filtroStatus = ref('todos')
const busca = ref('')

// Estados do modal
const mostrarModalContrato = ref(false)
const contratoSelecionado = ref(null)

// Computed para filtros
const filtrosAtivos = computed(() => {
    return filtroStatus.value !== 'todos' || busca.value.trim() !== ''
})

// Computed para contratos filtrados
const contratosFiltrados = computed(() => {
    let items = contratos.value

    // Filtro por status
    if (filtroStatus.value !== 'todos') {
        items = items.filter(item => {
            if (filtroStatus.value === 'vigente') return item.vigente === true
            if (filtroStatus.value === 'vencido') return item.vigente === false && item.status !== 'pendente'
            if (filtroStatus.value === 'pendente') return item.status === 'pendente' || item.status === 'pendente_assinatura'
            if (filtroStatus.value === 'cancelado') return item.status === 'cancelado'
            return true
        })
    }

    // Filtro por busca
    if (busca.value.trim() !== '') {
        const searchTerm = busca.value.toLowerCase().trim()
        items = items.filter(item => 
            item.obra_titulo?.toLowerCase().includes(searchTerm) ||
            item.obra_nome?.toLowerCase().includes(searchTerm) ||
            item.numero_contrato?.toLowerCase().includes(searchTerm)
        )
    }

    // Ordena: vigentes primeiro, depois por data
    return items.sort((a, b) => {
        if (a.vigente && !b.vigente) return -1
        if (!a.vigente && b.vigente) return 1
        return new Date(b.data_inicio) - new Date(a.data_inicio)
    })
})

// Computed para paginação
const totalPaginas = computed(() => {
    return Math.ceil(contratosFiltrados.value.length / itensPorPagina.value)
})

const contratosPaginados = computed(() => {
    const inicio = (paginaAtual.value - 1) * itensPorPagina.value
    const fim = inicio + itensPorPagina.value
    return contratosFiltrados.value.slice(inicio, fim)
})

// ===================== FUNÇÕES DE API =====================

const carregarContratos = async () => {
    loading.value = true
    error.value = null
    try {
        // Verifica se o usuário está carregado
        if (!auth.user) {
            await auth.fetchUser()
        }

        const autorId = auth.user?.id_autores
        if (!autorId) {
            console.warn('ID do autor não encontrado')
            await auth.fetchUser()
            const novoAutorId = auth.user?.id_autores
            if (!novoAutorId) {
                throw new Error('ID do autor não encontrado')
            }
            return carregarContratos()
        }

        const { data } = await api.get('/autores/contratos', {
            params: {
                autor_id: autorId
            }
        })

        // Mapeia os dados dos contratos
        contratos.value = data.map(item => ({
            id_contratos: item.id_contratos || item.id,
            id: item.id || item.id_contratos,
            obra_titulo: item.obra_titulo || item.obra_nome || 'Contrato',
            obra_nome: item.obra_nome || item.obra_titulo || 'Contrato',
            obra_id: item.obra_id,
            numero_contrato: item.numero_contrato || item.numero,
            data_assinatura: formatarData(item.data_assinatura),
            data_inicio: formatarData(item.data_inicio),
            data_fim: formatarData(item.data_fim),
            vigente: item.vigente || false,
            status: item.status || (item.vigente ? 'vigente' : 'vencido'),
            status_label: getStatusLabel(item.status, item.vigente),
            clausulas: item.clausulas || '',
            observacoes: item.observacoes || '',
            contrato_pdf: item.contrato_pdf || item.pdf_url || null,
            dias_restantes: calcularDiasRestantes(item.data_fim),
            created_at: item.created_at
        }))

    } catch (err) {
        const mensagem = err.response?.data?.mensagem || err.message || 'Erro ao carregar contratos'
        error.value = mensagem
        window.$toast?.error(mensagem)
        contratos.value = []
    } finally {
        loading.value = false
    }
}

// ===================== FUNÇÕES AUXILIARES =====================

const formatarData = (data) => {
    if (!data) return null
    const date = new Date(data)
    if (isNaN(date.getTime())) return data
    return date.toLocaleDateString('pt-BR', {
        day: '2-digit',
        month: '2-digit',
        year: 'numeric'
    })
}

const calcularDiasRestantes = (dataFim) => {
    if (!dataFim) return null
    const hoje = new Date()
    const fim = new Date(dataFim)
    if (isNaN(fim.getTime())) return null
    const diffTime = fim.getTime() - hoje.getTime()
    const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24))
    return diffDays > 0 ? diffDays : 0
}

const getStatusLabel = (status, vigente) => {
    if (vigente) return 'Vigente'
    if (status === 'pendente' || status === 'pendente_assinatura') return 'Pendente'
    if (status === 'cancelado') return 'Cancelado'
    if (status === 'em_analise') return 'Em Análise'
    return 'Vencido'
}

// ===================== FUNÇÕES DE FILTRO =====================

const aplicarFiltros = () => {
    paginaAtual.value = 1
}

const limparFiltros = () => {
    filtroStatus.value = 'todos'
    busca.value = ''
    paginaAtual.value = 1
}

// ===================== FUNÇÕES DE PAGINAÇÃO =====================

const paginaAnterior = () => {
    if (paginaAtual.value > 1) {
        paginaAtual.value--
    }
}

const proximaPagina = () => {
    if (paginaAtual.value < totalPaginas.value) {
        paginaAtual.value++
    }
}

// ===================== AÇÕES =====================

const visualizarContrato = (contrato) => {
    contratoSelecionado.value = contrato
    mostrarModalContrato.value = true
}

const fecharModalContrato = () => {
    mostrarModalContrato.value = false
    contratoSelecionado.value = null
}

const baixarContrato = (contrato) => {
    if (contrato.contrato_pdf) {
        window.$toast?.success(`Baixando contrato da obra "${contrato.obra_titulo}"...`)
        // Implementar lógica de download
        // window.open(contrato.contrato_pdf, '_blank')
    } else {
        window.$toast?.warning('Arquivo PDF não disponível para este contrato.')
    }
}

const solicitarRenovacao = (contrato) => {
    if (!contrato.vigente) {
        window.$toast?.warning('Este contrato não está vigente para renovação.')
        return
    }
    
    // Simula envio de solicitação
    window.$toast?.info(`Solicitando renovação do contrato "${contrato.obra_titulo}"...`)
    
    // Implementar lógica de solicitação de renovação
    /*
    try {
        await api.post(`/contratos/${contrato.id_contratos}/renovar`)
        window.$toast.success('Solicitação de renovação enviada com sucesso!')
        await carregarContratos()
    } catch (error) {
        window.$toast.error('Erro ao solicitar renovação.')
    }
    */
}

const gerarRelatorioContratos = () => {
    window.$toast?.info('Gerando relatório de contratos...')
    // Implementar lógica de geração de relatório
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
        
        await carregarContratos()
        
    } catch (error) {
        console.error('Erro ao inicializar página de contratos:', error)
        loading.value = false
        window.$toast?.error('Erro ao carregar dados. Tente novamente.')
    }
})
</script>

<style scoped>
:root {
    --primary: #2563eb;
    --accent: #f59e0b;
    --text-muted: #64748b;
}

.page-content-wrapper {
    padding: 24px;
    background-color: #f1f5f9;
    min-height: calc(100vh - 64px);
    font-family: 'Inter', sans-serif;
}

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
    border: none;
}

.btn-primary {
    background-color: #2563eb;
    color: white;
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
    background: transparent;
    color: #64748b;
    border: 1px solid #e2e8f0;
    transition: 0.2s;
}

.btn-ghost:hover {
    background: #f8fafc;
    color: #0f172a;
}

.btn-sm {
    padding: 4px 12px;
    font-size: 11px;
}

.btn:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

.text-danger {
    color: #dc2626;
}

/* Filtros */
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

.total-info {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 0 8px;
    height: 38px;
    background: #f8fafc;
    border-radius: 6px;
    padding: 0 16px;
    border: 1px solid #e2e8f0;
}

.total-label {
    font-size: 12px;
    color: #64748b;
    font-weight: 600;
}

.total-value {
    font-size: 16px;
    font-weight: 700;
    color: #2563eb;
}

/* Loading */
.loading-container {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 60px 20px;
    gap: 16px;
    background: white;
    border-radius: 8px;
    border: 1px solid #e2e8f0;
}

.loading-container p {
    color: #64748b;
    font-size: 14px;
    margin: 0;
}

.spinner {
    width: 40px;
    height: 40px;
    border: 3px solid #e2e8f0;
    border-top-color: #2563eb;
    border-radius: 50%;
    animation: spin 0.8s linear infinite;
}

@keyframes spin {
    to { transform: rotate(360deg); }
}

/* Dashboard Card */
.dashboard-card {
    background-color: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
    overflow: hidden;
}

.dashboard-card-header {
    padding: 16px 24px;
    border-bottom: 1px solid #f1f5f9;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.dashboard-card-header h3 {
    margin: 0;
    font-size: 15px;
    font-weight: 700;
    color: #0f172a;
    display: flex;
    align-items: center;
    gap: 8px;
}

.total-registros {
    font-size: 12px;
    color: #64748b;
    background: #f8fafc;
    padding: 4px 12px;
    border-radius: 6px;
}

/* Tabela */
.data-table {
    width: 100%;
    border-collapse: collapse;
}

.data-table thead {
    background-color: #f8fafc;
}

.data-table th {
    color: #64748b;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    padding: 14px 24px;
    text-align: left;
    border-bottom: 1px solid #e2e8f0;
}

.data-table td {
    padding: 14px 24px;
    font-size: 14px;
    color: #334155;
    border-bottom: 1px solid #f1f5f9;
    vertical-align: middle;
}

.data-table tbody tr:hover {
    background-color: #f8fafc;
}

.data-table tbody tr:last-child td {
    border-bottom: none;
}

/* Badges */
.badge {
    padding: 4px 12px;
    border-radius: 6px;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    white-space: nowrap;
}

.badge-success {
    background-color: #dcfce7;
    color: #166534;
}

.badge-danger {
    background-color: #fee2e2;
    color: #991b1b;
}

.badge-warning {
    background-color: #fef3c7;
    color: #b45309;
}

.badge-info {
    background-color: #dbeafe;
    color: #1e40af;
}

/* Ações */
.action-buttons {
    display: flex;
    gap: 4px;
    flex-wrap: wrap;
}

.action-buttons .btn {
    font-size: 12px;
    padding: 4px 8px;
}

/* Paginação */
.pagination-container {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 16px 24px;
    border-top: 1px solid #f1f5f9;
    background: #f8fafc;
}

.pagination-info {
    font-size: 13px;
    color: #64748b;
}

.pagination-controls {
    display: flex;
    align-items: center;
    gap: 8px;
}

.pagina-atual {
    font-size: 14px;
    font-weight: 600;
    color: #0f172a;
    min-width: 32px;
    text-align: center;
}

/* Modal */
.modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100vw;
    height: 100vh;
    background-color: rgba(15, 23, 42, 0.6);
    backdrop-filter: blur(4px);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 9999;
}

.modal-box {
    background-color: #ffffff;
    border-radius: 12px;
    width: 100%;
    max-width: 600px;
    max-height: 90vh;
    overflow-y: auto;
    box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    animation: modalSlideUp 0.3s ease-out;
}

.modal-large {
    max-width: 700px;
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
    position: sticky;
    top: 0;
    background: white;
    z-index: 1;
}

.modal-header h2 {
    margin: 0;
    font-size: 18px;
    font-weight: 700;
    color: #0f172a;
}

.close-btn {
    background: transparent;
    border: none;
    font-size: 20px;
    color: #94a3b8;
    cursor: pointer;
    transition: 0.2s;
    padding: 4px;
}

.close-btn:hover {
    color: #ef4444;
}

.modal-body {
    padding: 24px;
}

.modal-footer {
    padding: 16px 24px;
    background-color: #f8fafc;
    border-top: 1px solid #e2e8f0;
    display: flex;
    justify-content: flex-end;
    gap: 12px;
    position: sticky;
    bottom: 0;
    z-index: 1;
}

/* Detalhes do Contrato */
.contrato-detalhes {
    padding: 8px 0;
}

.detalhes-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
}

.detalhe-item {
    display: flex;
    flex-direction: column;
    gap: 4px;
}

.detalhe-item label {
    font-size: 11px;
    font-weight: 600;
    color: #64748b;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.detalhe-item span {
    font-size: 14px;
    color: #0f172a;
}

/* Responsividade */
@media (max-width: 1024px) {
    .filters-bar {
        flex-direction: column;
        align-items: stretch;
        gap: 12px;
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

@media (max-width: 768px) {
    .page-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 12px;
    }
    
    .page-header-actions {
        width: 100%;
        flex-wrap: wrap;
    }
    
    .page-header-actions .btn {
        flex: 1;
        justify-content: center;
    }
    
    .data-table {
        display: block;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }
    
    .data-table th,
    .data-table td {
        padding: 12px 16px;
        font-size: 13px;
        white-space: nowrap;
    }
    
    .detalhes-grid {
        grid-template-columns: 1fr;
    }
    
    .modal-box {
        max-width: 95%;
        margin: 12px;
    }
    
    .pagination-container {
        flex-direction: column;
        gap: 12px;
        align-items: stretch;
        text-align: center;
    }
    
    .pagination-controls {
        justify-content: center;
    }
    
    .total-info {
        justify-content: center;
    }
}

@media (max-width: 480px) {
    .page-content-wrapper {
        padding: 16px;
    }
    
    .data-table th,
    .data-table td {
        padding: 10px 12px;
        font-size: 12px;
    }
    
    .filters-bar {
        padding: 12px;
    }
    
    .filter-group label {
        font-size: 10px;
    }
    
    .filter-select,
    .filter-input {
        height: 34px;
        font-size: 12px;
    }
    
    .badge {
        font-size: 10px;
        padding: 3px 8px;
    }
    
    .action-buttons .btn {
        font-size: 11px;
        padding: 3px 6px;
    }
    
    .dashboard-card-header {
        flex-direction: column;
        gap: 8px;
        align-items: flex-start;
    }
}
</style>