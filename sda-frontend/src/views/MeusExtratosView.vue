<template>
    <div class="page-content-wrapper">
        <div class="page-header">
            <div>
                <h1 class="page-title">Meus Extratos</h1>
                <p class="page-subtitle">Histórico de pagamentos e detalhamento de repasses</p>
            </div>
            <div class="page-header-actions">
                <button class="btn btn-outline" @click="gerarRelatorioCompleto">
                    <i class="fa-solid fa-file-pdf"></i> Gerar Relatório Completo
                </button>
                <button class="btn btn-primary" @click="filtrarPorPeriodo">
                    <i class="fa-solid fa-filter"></i> Filtrar
                </button>
            </div>
        </div>

        <!-- Filtros -->
        <div class="filters-bar">
            <div class="filter-group">
                <label>Período</label>
                <select v-model="filtroPeriodo" class="filter-select" @change="aplicarFiltros">
                    <option value="todos">Todos os períodos</option>
                    <option value="2026">2026</option>
                    <option value="2025">2025</option>
                    <option value="2024">2024</option>
                    <option value="2023">2023</option>
                </select>
            </div>

            <div class="filter-group">
                <label>Status</label>
                <select v-model="filtroStatus" class="filter-select" @change="aplicarFiltros">
                    <option value="todos">Todos</option>
                    <option value="pago">Pagos</option>
                    <option value="pendente">Pendentes</option>
                    <option value="retido">Retidos</option>
                    <option value="cancelado">Cancelados</option>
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
                    <span class="total-value">R$ {{ totalExtratosFiltrados }}</span>
                </div>
            </div>

            <button v-if="filtrosAtivos" class="btn btn-outline btn-sm" @click="limparFiltros">
                <i class="fa-solid fa-filter-circle-xmark"></i> Limpar
            </button>
        </div>

        <!-- Indicador de Carregamento -->
        <div v-if="carregando" class="loading-container">
            <div class="spinner"></div>
            <p>Carregando extratos...</p>
        </div>

        <!-- Tabela de Extratos -->
        <div v-else class="dashboard-card">
            <div class="dashboard-card-header">
                <h3><i class="fa-solid fa-clock-rotate-left" style="color:var(--primary)"></i> Histórico de Repasses</h3>
                <span class="total-registros">{{ extratosFiltrados.length }} registros</span>
            </div>
            <div class="dashboard-card-body" style="padding:0">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Ciclo de Apuração</th>
                            <th>Data do Pagamento</th>
                            <th>Status</th>
                            <th>Valor Repassado</th>
                            <th>Comprovante</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-if="extratosFiltrados.length === 0">
                            <td colspan="5" style="text-align: center; padding: 60px 24px; color: #94a3b8;">
                                <i class="fa-solid fa-inbox" style="font-size: 32px; display: block; margin-bottom: 12px;"></i>
                                Nenhum extrato encontrado
                                <p style="font-size: 13px; margin-top: 4px;">Tente ajustar os filtros ou verifique se há pagamentos registrados.</p>
                            </td>
                        </tr>
                        <tr v-for="extrato in extratosFiltrados" :key="extrato.id">
                            <td><strong>{{ extrato.ciclo_apuracao }}</strong></td>
                            <td>{{ extrato.data_pagamento }}</td>
                            <td>
                                <span class="badge" :class="{
                                    'badge-success': extrato.status === 'pago',
                                    'badge-warning': extrato.status === 'pendente',
                                    'badge-danger': extrato.status === 'retido' || extrato.status === 'cancelado',
                                    'badge-info': extrato.status === 'processando'
                                }">
                                    {{ extrato.status_label }}
                                </span>
                            </td>
                            <td class="text-money">R$ {{ extrato.valor_formatado }}</td>
                            <td>
                                <button v-if="extrato.status === 'pago' && extrato.comprovante" 
                                        class="btn btn-ghost btn-sm" 
                                        @click="baixarComprovante(extrato)">
                                    <i class="fa-solid fa-download"></i> PDF
                                </button>
                                <span v-else-if="extrato.status === 'pendente'" class="status-pendente">
                                    <i class="fa-solid fa-clock"></i> Aguardando
                                </span>
                                <span v-else class="text-muted">-</span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Paginação -->
            <div v-if="extratosFiltrados.length > 0" class="pagination-container">
                <div class="pagination-info">
                    Mostrando {{ (paginaAtual - 1) * itensPorPagina + 1 }} - 
                    {{ Math.min(paginaAtual * itensPorPagina, extratosFiltrados.length) }} 
                    de {{ extratosFiltrados.length }} registros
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
    </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useAuthStore } from '../stores/auth'
import api from '../api'

const auth = useAuthStore()

// Estados
const extratos = ref([])
const carregando = ref(true)
const filtroPeriodo = ref('todos')
const filtroStatus = ref('todos')
const busca = ref('')
const paginaAtual = ref(1)
const itensPorPagina = ref(10)

// Computed para filtros
const filtrosAtivos = computed(() => {
    return filtroPeriodo.value !== 'todos' ||
        filtroStatus.value !== 'todos' ||
        busca.value.trim() !== ''
})

// Computed para extratos filtrados
const extratosFiltrados = computed(() => {
    let items = extratos.value

    // Filtro por período
    if (filtroPeriodo.value !== 'todos') {
        items = items.filter(item => {
            // Extrai o ano do ciclo de apuração
            const match = item.ciclo_apuracao.match(/\d{4}/)
            return match && match[0] === filtroPeriodo.value
        })
    }

    // Filtro por status
    if (filtroStatus.value !== 'todos') {
        items = items.filter(item => item.status === filtroStatus.value)
    }

    // Filtro por busca (obra)
    if (busca.value.trim() !== '') {
        const searchTerm = busca.value.toLowerCase().trim()
        items = items.filter(item => 
            item.obra?.toLowerCase().includes(searchTerm) ||
            item.ciclo_apuracao?.toLowerCase().includes(searchTerm)
        )
    }

    // Ordena por data (mais recente primeiro)
    items = items.sort((a, b) => {
        return new Date(b.data_pagamento) - new Date(a.data_pagamento)
    })

    return items
})

// Computed para total filtrado
const totalExtratosFiltrados = computed(() => {
    const total = extratosFiltrados.value.reduce((acc, item) => {
        return acc + (item.status === 'pago' ? item.valor : 0)
    }, 0)
    return total.toFixed(2)
})

// Computed para paginação
const totalPaginas = computed(() => {
    return Math.ceil(extratosFiltrados.value.length / itensPorPagina.value)
})

const extratosPaginados = computed(() => {
    const inicio = (paginaAtual.value - 1) * itensPorPagina.value
    const fim = inicio + itensPorPagina.value
    return extratosFiltrados.value.slice(inicio, fim)
})

// ===================== FUNÇÕES DE API =====================

const carregarExtratos = async () => {
    carregando.value = true
    try {
        // Verifica se o usuário está carregado
        if (!auth.user) {
            await auth.fetchUser()
        }

        const autorId = auth.user?.id_autores
        if (!autorId) {
            console.warn('ID do autor não encontrado')
            // Tenta buscar o usuário novamente
            await auth.fetchUser()
            const novoAutorId = auth.user?.id_autores
            if (!novoAutorId) {
                throw new Error('ID do autor não encontrado')
            }
            return carregarExtratos()
        }

        const { data } = await api.get('/dashboard/autor/extratos', {
            params: {
                autor_id: autorId,
                limit: 100 // Busca os últimos 100 registros
            }
        })

        // Mapeia os dados do extrato
        extratos.value = data.map(item => ({
            id: item.id,
            ciclo_apuracao: item.ciclo_apuracao || `${item.trimestre}º Trimestre / ${item.ano}`,
            data_pagamento: formatarData(item.data_pagamento),
            status: item.status || 'pendente',
            status_label: getStatusLabel(item.status),
            valor: item.valor || 0,
            valor_formatado: (item.valor || 0).toFixed(2).replace('.', ','),
            comprovante: item.comprovante || null,
            obra: item.obra || '',
            trimestre: item.trimestre,
            ano: item.ano
        }))

    } catch (error) {
        console.error('Erro ao carregar extratos:', error)
        window.$toast?.error(
            error.response?.data?.mensagem ||
            error.response?.data?.message ||
            'Erro ao carregar os extratos.'
        )
        extratos.value = []
    } finally {
        carregando.value = false
    }
}

// ===================== FUNÇÕES AUXILIARES =====================

const formatarData = (data) => {
    if (!data) return 'Não informado'
    const date = new Date(data)
    return date.toLocaleDateString('pt-BR', {
        day: '2-digit',
        month: '2-digit',
        year: 'numeric'
    })
}

const getStatusLabel = (status) => {
    const statusMap = {
        'pago': 'Pago',
        'pendente': 'Pendente',
        'retido': 'Retido',
        'cancelado': 'Cancelado',
        'processando': 'Processando'
    }
    return statusMap[status] || status
}

// ===================== FUNÇÕES DE FILTRO =====================

const aplicarFiltros = () => {
    paginaAtual.value = 1
}

const limparFiltros = () => {
    filtroPeriodo.value = 'todos'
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

const gerarRelatorioCompleto = () => {
    window.$toast?.info('Gerando relatório completo...')
    // Implementar lógica de geração de relatório
}

const filtrarPorPeriodo = () => {
    // Abre o filtro de período (já implementado via dropdown)
    aplicarFiltros()
}

const baixarComprovante = (extrato) => {
    if (extrato.comprovante) {
        window.$toast?.success(`Baixando comprovante do ${extrato.ciclo_apuracao}...`)
        // Implementar lógica de download do comprovante
        // window.open(extrato.comprovante, '_blank')
    } else {
        window.$toast?.warning('Comprovante não disponível para este período.')
    }
}

// ===================== CICLO DE VIDA =====================

onMounted(async () => {
    try {
        // Carrega o usuário se necessário
        if (!auth.user) {
            await auth.fetchUser()
        }
        
        // Se ainda não tiver usuário, aguarda e tenta novamente
        if (!auth.user) {
            await new Promise(resolve => setTimeout(resolve, 1000))
            await auth.fetchUser()
        }
        
        // Carrega os extratos
        await carregarExtratos()
        
    } catch (error) {
        console.error('Erro ao inicializar página de extratos:', error)
        carregando.value = false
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
    color: #2563eb;
    border: 1px solid #bfdbfe;
    transition: 0.2s;
}

.btn-ghost:hover {
    background: #eff6ff;
}

.btn-sm {
    padding: 4px 12px;
    font-size: 11px;
}

.btn:disabled {
    opacity: 0.5;
    cursor: not-allowed;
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
    color: #166534;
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
    display: inline-block;
    white-space: nowrap;
}

.badge-success {
    background-color: #dcfce7;
    color: #166534;
}

.badge-warning {
    background-color: #fef3c7;
    color: #b45309;
}

.badge-danger {
    background-color: #fee2e2;
    color: #991b1b;
}

.badge-info {
    background-color: #dbeafe;
    color: #1e40af;
}

/* Texto */
.text-money {
    font-weight: 700;
    color: #0f172a;
}

.text-muted {
    color: #94a3b8;
    font-size: 13px;
}

.status-pendente {
    color: #b45309;
    font-size: 13px;
    display: flex;
    align-items: center;
    gap: 4px;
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
    
    .dashboard-card-header {
        flex-direction: column;
        gap: 8px;
        align-items: flex-start;
    }
}
</style>