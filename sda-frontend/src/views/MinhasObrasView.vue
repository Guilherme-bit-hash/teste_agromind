<template>
    <div class="page-content-wrapper">
        <div class="page-header">
            <div>
                <h1 class="page-title">Minhas Obras</h1>
                <p class="page-subtitle">Catálogo de livros publicados e percentuais de direitos</p>
            </div>
            <div class="page-header-actions">
                <button class="btn btn-primary" @click="abrirNovaObra">
                    <i class="fa-solid fa-plus"></i> Nova Obra
                </button>
                <button class="btn btn-outline" @click="exportarCatalogo">
                    <i class="fa-solid fa-file-excel"></i> Exportar
                </button>
            </div>
        </div>

        <!-- Filtros -->
        <div class="filters-bar">
            <div class="filter-group">
                <label>Formato</label>
                <select v-model="filtroFormato" class="filter-select" @change="aplicarFiltros">
                    <option value="todos">Todos</option>
                    <option value="ebook">E-Book</option>
                    <option value="fisico">Físico</option>
                    <option value="audio">Áudio</option>
                    <option value="digital">Digital</option>
                </select>
            </div>

            <div class="filter-group">
                <label>Status</label>
                <select v-model="filtroStatus" class="filter-select" @change="aplicarFiltros">
                    <option value="todos">Todos</option>
                    <option value="publicado">Publicado</option>
                    <option value="em_preparacao">Em Preparação</option>
                    <option value="revisao">Em Revisão</option>
                    <option value="cancelado">Cancelado</option>
                </select>
            </div>

            <div class="filter-group">
                <label>Buscar</label>
                <div class="search-input-filter">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input v-model="busca" type="text" placeholder="Buscar por título..." class="filter-input" @input="aplicarFiltros">
                </div>
            </div>

            <div class="filter-group" style="justify-content: flex-end;">
                <div class="total-info">
                    <span class="total-label">Total:</span>
                    <span class="total-value">{{ obrasFiltradas.length }} obras</span>
                </div>
            </div>

            <button v-if="filtrosAtivos" class="btn btn-outline btn-sm" @click="limparFiltros">
                <i class="fa-solid fa-filter-circle-xmark"></i> Limpar
            </button>
        </div>

        <!-- Indicador de Carregamento -->
        <div v-if="loading" class="loading-container">
            <div class="spinner"></div>
            <p>Carregando obras...</p>
        </div>

        <!-- Mensagem de Erro -->
        <div v-else-if="error" class="error-container">
            <i class="fa-solid fa-circle-exclamation"></i>
            <div>
                <strong>Erro ao carregar obras</strong>
                <p>{{ error }}</p>
            </div>
            <button class="btn btn-primary" @click="carregarObras">Tentar Novamente</button>
        </div>

        <!-- Grid de Obras -->
        <div v-else>
            <div v-if="obrasFiltradas.length === 0" class="empty-state">
                <i class="fa-solid fa-book-open" style="font-size: 48px; color: #cbd5e1;"></i>
                <h3>Nenhuma obra encontrada</h3>
                <p style="color: #64748b; max-width: 400px; text-align: center;">
                    {{ busca || filtroFormato !== 'todos' || filtroStatus !== 'todos' ? 
                        'Tente ajustar os filtros para encontrar suas obras.' : 
                        'Você ainda não possui obras publicadas. Comece a publicar agora!' }}
                </p>
                <button v-if="!busca && filtroFormato === 'todos' && filtroStatus === 'todos'" 
                        class="btn btn-primary" @click="abrirNovaObra">
                    <i class="fa-solid fa-plus"></i> Publicar Nova Obra
                </button>
            </div>

            <div v-else class="grid-3">
                <div class="dashboard-card" v-for="obra in obrasPaginadas" :key="obra.id_obras || obra.id">
                    <div class="dashboard-card-body" style="display: flex; gap: 16px;">
                        <div class="book-cover" :style="obra.capa_url ? { backgroundImage: `url(${obra.capa_url})` } : {}">
                            <i v-if="!obra.capa_url" class="fa-solid fa-book"></i>
                        </div>
                        <div class="book-info" style="flex: 1;">
                            <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                                <span class="badge" :class="{
                                    'badge-primary': obra.formato === 'ebook',
                                    'badge-success': obra.formato === 'fisico',
                                    'badge-warning': obra.formato === 'audio',
                                    'badge-info': obra.formato === 'digital'
                                }">
                                    {{ getFormatoLabel(obra.formato) }}
                                </span>
                                <span class="badge" :class="{
                                    'badge-success': obra.status === 'publicado',
                                    'badge-warning': obra.status === 'em_preparacao' || obra.status === 'revisao',
                                    'badge-danger': obra.status === 'cancelado'
                                }">
                                    {{ getStatusLabel(obra.status) }}
                                </span>
                            </div>
                            <h3 style="margin: 8px 0 4px 0; font-size: 15px; color: #0f172a; font-weight: 700;">
                                {{ obra.titulo || '—' }}
                            </h3>
                            <p style="margin: 0; font-size: 12px; color: #64748b;">
                                <i class="fa-solid fa-hashtag" style="font-size: 10px;"></i>
                                {{ obra.isbn || 'ISBN não informado' }}
                            </p>
                            <p v-if="obra.genero" style="margin: 4px 0 0 0; font-size: 12px; color: #64748b;">
                                <i class="fa-solid fa-tag" style="font-size: 10px;"></i>
                                {{ obra.genero }}
                            </p>
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 12px;">
                                <div class="royalty-tag">
                                    <i class="fa-solid fa-percent"></i>
                                    {{ obra.percentual_royalty || obra.percentual || '0' }}% Royalties
                                </div>
                                <div class="status-info" v-if="obra.status === 'publicado'">
                                    <span style="font-size: 11px; color: #64748b;">
                                        <i class="fa-regular fa-calendar"></i>
                                        {{ obra.data_publicacao || 'Data não informada' }}
                                    </span>
                                </div>
                            </div>
                            <div style="display: flex; gap: 4px; margin-top: 12px; flex-wrap: wrap;">
                                <button class="btn btn-ghost btn-sm" @click="visualizarObra(obra)">
                                    <i class="fa-solid fa-eye"></i> Ver
                                </button>
                                <button class="btn btn-ghost btn-sm" @click="editarObra(obra)">
                                    <i class="fa-solid fa-pen"></i> Editar
                                </button>
                                <button v-if="obra.status === 'publicado'" class="btn btn-ghost btn-sm" @click="verEstatisticas(obra)">
                                    <i class="fa-solid fa-chart-line"></i> Estatísticas
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Paginação -->
            <div v-if="obrasFiltradas.length > 0" class="pagination-container">
                <div class="pagination-info">
                    Mostrando {{ (paginaAtual - 1) * itensPorPagina + 1 }} - 
                    {{ Math.min(paginaAtual * itensPorPagina, obrasFiltradas.length) }} 
                    de {{ obrasFiltradas.length }} registros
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

        <!-- Modal de Visualização da Obra -->
        <div class="modal-overlay" v-if="mostrarModalObra">
            <div class="modal-box modal-large">
                <div class="modal-header">
                    <h2>Detalhes da Obra</h2>
                    <button class="close-btn" @click="fecharModalObra"><i class="fa-solid fa-xmark"></i></button>
                </div>
                <div class="modal-body" v-if="obraSelecionada">
                    <div class="obra-detalhes">
                        <div style="display: flex; gap: 24px; margin-bottom: 24px;">
                            <div class="book-cover-large" :style="obraSelecionada.capa_url ? { backgroundImage: `url(${obraSelecionada.capa_url})` } : {}">
                                <i v-if="!obraSelecionada.capa_url" class="fa-solid fa-book" style="font-size: 48px; color: #94a3b8;"></i>
                            </div>
                            <div style="flex: 1;">
                                <h2 style="margin: 0 0 8px 0; font-size: 20px; color: #0f172a;">{{ obraSelecionada.titulo }}</h2>
                                <div style="display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 12px;">
                                    <span class="badge" :class="{
                                        'badge-primary': obraSelecionada.formato === 'ebook',
                                        'badge-success': obraSelecionada.formato === 'fisico',
                                        'badge-warning': obraSelecionada.formato === 'audio',
                                        'badge-info': obraSelecionada.formato === 'digital'
                                    }">
                                        {{ getFormatoLabel(obraSelecionada.formato) }}
                                    </span>
                                    <span class="badge" :class="{
                                        'badge-success': obraSelecionada.status === 'publicado',
                                        'badge-warning': obraSelecionada.status === 'em_preparacao' || obraSelecionada.status === 'revisao',
                                        'badge-danger': obraSelecionada.status === 'cancelado'
                                    }">
                                        {{ getStatusLabel(obraSelecionada.status) }}
                                    </span>
                                </div>
                                <p style="margin: 4px 0; font-size: 14px; color: #334155;">
                                    <strong>ISBN:</strong> {{ obraSelecionada.isbn || 'Não informado' }}
                                </p>
                                <p style="margin: 4px 0; font-size: 14px; color: #334155;">
                                    <strong>Gênero:</strong> {{ obraSelecionada.genero || 'Não informado' }}
                                </p>
                                <p style="margin: 4px 0; font-size: 14px; color: #334155;">
                                    <strong>Royalties:</strong> {{ obraSelecionada.percentual_royalty || obraSelecionada.percentual || '0' }}%
                                </p>
                                <p style="margin: 4px 0; font-size: 14px; color: #334155;" v-if="obraSelecionada.data_publicacao">
                                    <strong>Publicado em:</strong> {{ obraSelecionada.data_publicacao }}
                                </p>
                            </div>
                        </div>
                        
                        <div v-if="obraSelecionada.descricao" style="margin-top: 16px;">
                            <h4 style="font-size: 14px; font-weight: 600; color: #0f172a; margin-bottom: 8px;">Descrição</h4>
                            <p style="font-size: 14px; color: #334155; line-height: 1.6;">{{ obraSelecionada.descricao }}</p>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-outline" @click="fecharModalObra">Fechar</button>
                    <button class="btn btn-primary" @click="editarObra(obraSelecionada)">
                        <i class="fa-solid fa-pen"></i> Editar
                    </button>
                    <button v-if="obraSelecionada?.status === 'publicado'" class="btn btn-primary" @click="verEstatisticas(obraSelecionada)">
                        <i class="fa-solid fa-chart-line"></i> Estatísticas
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
const obras = ref([])
const loading = ref(true)
const error = ref(null)
const paginaAtual = ref(1)
const itensPorPagina = ref(12)
const filtroFormato = ref('todos')
const filtroStatus = ref('todos')
const busca = ref('')

// Estados do modal
const mostrarModalObra = ref(false)
const obraSelecionada = ref(null)

// Computed para filtros
const filtrosAtivos = computed(() => {
    return filtroFormato.value !== 'todos' || 
           filtroStatus.value !== 'todos' || 
           busca.value.trim() !== ''
})

// Computed para obras filtradas
const obrasFiltradas = computed(() => {
    let items = obras.value

    // Filtro por formato
    if (filtroFormato.value !== 'todos') {
        items = items.filter(item => item.formato === filtroFormato.value)
    }

    // Filtro por status
    if (filtroStatus.value !== 'todos') {
        items = items.filter(item => item.status === filtroStatus.value)
    }

    // Filtro por busca
    if (busca.value.trim() !== '') {
        const searchTerm = busca.value.toLowerCase().trim()
        items = items.filter(item => 
            item.titulo?.toLowerCase().includes(searchTerm) ||
            item.isbn?.toLowerCase().includes(searchTerm) ||
            item.genero?.toLowerCase().includes(searchTerm)
        )
    }

    // Ordena: publicados primeiro, depois por data
    return items.sort((a, b) => {
        if (a.status === 'publicado' && b.status !== 'publicado') return -1
        if (a.status !== 'publicado' && b.status === 'publicado') return 1
        return new Date(b.created_at) - new Date(a.created_at)
    })
})

// Computed para paginação
const totalPaginas = computed(() => {
    return Math.ceil(obrasFiltradas.value.length / itensPorPagina.value)
})

const obrasPaginadas = computed(() => {
    const inicio = (paginaAtual.value - 1) * itensPorPagina.value
    const fim = inicio + itensPorPagina.value
    return obrasFiltradas.value.slice(inicio, fim)
})

// ===================== FUNÇÕES DE API =====================

const carregarObras = async () => {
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
            return carregarObras()
        }

        // ROTA CORRETA: /dashboard/autor/obras
        const { data } = await api.get('/dashboard/autor/obras', {
            params: {
                autor_id: autorId
            }
        })

        // Mapeia os dados das obras
        obras.value = data.map(item => ({
            id_obras: item.id_obras || item.id,
            id: item.id || item.id_obras,
            titulo: item.titulo || 'Sem título',
            isbn: item.isbn || '',
            formato: item.formato || 'ebook',
            status: item.status || 'em_preparacao',
            percentual_royalty: item.percentual_royalty || item.percentual || 0,
            genero: item.genero || '',
            descricao: item.descricao || '',
            capa_url: item.capa_url || null,
            data_publicacao: formatarData(item.data_publicacao),
            created_at: item.created_at,
            updated_at: item.updated_at
        }))

    } catch (err) {
        const mensagem = err.response?.data?.mensagem || err.message || 'Erro ao carregar obras'
        error.value = mensagem
        window.$toast?.error(mensagem)
        obras.value = []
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

const getFormatoLabel = (formato) => {
    const labels = {
        'ebook': 'E-Book',
        'fisico': 'Físico',
        'audio': 'Áudio',
        'digital': 'Digital'
    }
    return labels[formato] || formato || 'E-Book'
}

const getStatusLabel = (status) => {
    const labels = {
        'publicado': 'Publicado',
        'em_preparacao': 'Em Preparação',
        'revisao': 'Em Revisão',
        'cancelado': 'Cancelado'
    }
    return labels[status] || status || 'Em Preparação'
}

// ===================== FUNÇÕES DE FILTRO =====================

const aplicarFiltros = () => {
    paginaAtual.value = 1
}

const limparFiltros = () => {
    filtroFormato.value = 'todos'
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

const visualizarObra = (obra) => {
    obraSelecionada.value = obra
    mostrarModalObra.value = true
}

const fecharModalObra = () => {
    mostrarModalObra.value = false
    obraSelecionada.value = null
}

const abrirNovaObra = () => {
    window.$toast?.info('Abrindo formulário para nova obra...')
    // Implementar navegação para página de criação
    // router.push('/autor/obras/nova')
}

const editarObra = (obra) => {
    window.$toast?.info(`Editando obra "${obra.titulo}"...`)
    // Implementar navegação para página de edição
    // router.push(`/autor/obras/${obra.id_obras}/editar`)
}

const verEstatisticas = (obra) => {
    window.$toast?.info(`Carregando estatísticas da obra "${obra.titulo}"...`)
    // Implementar navegação para página de estatísticas
    // router.push(`/autor/obras/${obra.id_obras}/estatisticas`)
}

const exportarCatalogo = () => {
    window.$toast?.info('Exportando catálogo de obras...')
    // Implementar lógica de exportação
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
        
        await carregarObras()
        
    } catch (error) {
        console.error('Erro ao inicializar página de obras:', error)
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
    padding: 4px 10px;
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
    color: #2563eb;
}

/* Loading */
.loading-container {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 80px 20px;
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

/* Error */
.error-container {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 60px 20px;
    gap: 16px;
    background: white;
    border-radius: 8px;
    border: 1px solid #fee2e2;
    text-align: center;
}

.error-container i {
    font-size: 48px;
    color: #dc2626;
}

.error-container strong {
    font-size: 18px;
    color: #0f172a;
}

.error-container p {
    color: #64748b;
    margin: 0;
}

/* Empty State */
.empty-state {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 80px 20px;
    gap: 16px;
    background: white;
    border-radius: 8px;
    border: 1px solid #e2e8f0;
}

.empty-state h3 {
    margin: 0;
    font-size: 18px;
    color: #0f172a;
}

/* Grid */
.grid-3 {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
}

.dashboard-card {
    background-color: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
    transition: all 0.2s;
}

.dashboard-card:hover {
    border-color: #cbd5e1;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
}

.dashboard-card-body {
    padding: 20px;
}

/* Book Cover */
.book-cover {
    width: 80px;
    height: 110px;
    background-color: #eff6ff;
    border-radius: 4px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #3b82f6;
    font-size: 32px;
    flex-shrink: 0;
    background-size: cover;
    background-position: center;
}

.book-cover-large {
    width: 140px;
    height: 190px;
    background-color: #eff6ff;
    border-radius: 6px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    background-size: cover;
    background-position: center;
}

/* Badges */
.badge {
    padding: 4px 10px;
    border-radius: 6px;
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    white-space: nowrap;
}

.badge-primary {
    background-color: #eff6ff;
    color: #2563eb;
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

/* Royalty Tag */
.royalty-tag {
    font-size: 12px;
    font-weight: 600;
    color: #166534;
    background: #f0fdf4;
    padding: 4px 10px;
    border-radius: 4px;
    display: inline-flex;
    align-items: center;
    gap: 4px;
}

/* Status Info */
.status-info {
    font-size: 11px;
    color: #64748b;
}

/* Pagination */
.pagination-container {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 16px 24px;
    margin-top: 20px;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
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
    max-width: 650px;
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

/* Responsividade */
@media (max-width: 1200px) {
    .grid-3 {
        grid-template-columns: repeat(2, 1fr);
    }
}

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
    
    .grid-3 {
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

    .obra-detalhes > div {
        flex-direction: column;
        align-items: center;
        text-align: center;
    }
}

@media (max-width: 480px) {
    .page-content-wrapper {
        padding: 16px;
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
    
    .book-cover {
        width: 60px;
        height: 85px;
        font-size: 24px;
    }
    
    .book-cover-large {
        width: 100px;
        height: 140px;
    }
    
    .dashboard-card-body {
        padding: 16px;
    }
}
</style>