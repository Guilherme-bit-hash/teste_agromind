<template>
    <div class="page-content-wrapper">
        <div class="page-header">
            <div>
                <h1 class="page-title">Histórico de Apurações</h1>

                <p class="page-subtitle">
                    Consulta de apurações trimestrais encerradas
                </p>
            </div>

            <button type="button" class="btn btn-outline" :disabled="carregando" @click="carregarApuracoes">
                <i class="fa-solid" :class="carregando ? 'fa-spinner fa-spin' : 'fa-rotate-right'"></i>

                Atualizar
            </button>
        </div>

        <div class="card filters-card">
            <div class="filters-grid">
                <div class="form-group">
                    <label for="filtro-ano">Ano</label>

                    <select id="filtro-ano" v-model="filtros.ano" class="form-control">
                        <option value="">Todos os anos</option>

                        <option v-for="ano in anosDisponiveis" :key="ano" :value="ano">
                            {{ ano }}
                        </option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="filtro-trimestre">Trimestre</label>

                    <select id="filtro-trimestre" v-model="filtros.trimestre" class="form-control">
                        <option value="">Todos os trimestres</option>
                        <option value="1">1º trimestre</option>
                        <option value="2">2º trimestre</option>
                        <option value="3">3º trimestre</option>
                        <option value="4">4º trimestre</option>
                    </select>
                </div>

                <div class="form-group filter-search">
                    <label for="filtro-busca">Buscar</label>

                    <div class="search-input">
                        <i class="fa-solid fa-magnifying-glass"></i>

                        <input id="filtro-busca" v-model.trim="filtros.busca" type="text" class="form-control"
                            placeholder="Código, responsável ou ciclo" />
                    </div>

                </div>

                <div class="form-group">
                    <button type="button" class="btn btn-outline" :disabled="!possuiFiltros" @click="limparFiltros">
                        <i class="fa-solid fa-filter-circle-xmark"></i>
                        Limpar filtros
                    </button>
                </div>
            </div>
        </div>

        <div v-if="erro" class="alert alert-danger mb-4">
            <i class="fa-solid fa-circle-exclamation"></i>

            <div>
                <strong>Não foi possível carregar o histórico.</strong>
                <div>{{ erro }}</div>
            </div>

            <button type="button" class="btn btn-sm btn-outline" @click="carregarApuracoes">
                Tentar novamente
            </button>
        </div>

        <div class="card">
            <div v-if="carregando" class="state-container">
                <i class="fa-solid fa-spinner fa-spin state-icon"></i>
                <strong>Carregando histórico...</strong>
                <span>Buscando as apurações concluídas.</span>
            </div>

            <div v-else-if="apuracoesFiltradas.length === 0" class="state-container">
                <i class="fa-solid fa-clock-rotate-left state-icon"></i>

                <strong>
                    {{
                        possuiFiltros
                            ? 'Nenhuma apuração encontrada'
                            : 'Nenhuma apuração concluída'
                    }}
                </strong>

                <span>
                    {{
                        possuiFiltros
                            ? 'Altere ou remova os filtros utilizados.'
                            : 'Os ciclos concluídos aparecerão aqui.'
                    }}
                </span>

                <button v-if="possuiFiltros" type="button" class="btn btn-outline btn-sm" @click="limparFiltros">
                    Limpar filtros
                </button>
            </div>

            <div v-else class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>CÓDIGO</th>
                            <th>CICLO</th>
                            <th>PERÍODO</th>
                            <th>AUTORES</th>
                            <th>VALOR DOS ROYALTIES</th>
                            <th>SITUAÇÃO</th>
                            <th>FECHADO EM</th>
                            <th>FECHADO POR</th>
                            <th>AÇÕES</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr v-for="apuracao in apuracoesFiltradas" :key="apuracao.id_apuracoes">
                            <td class="codigo-cell">
                                {{ obterCodigo(apuracao) }}
                            </td>

                            <td class="ciclo-cell">
                                {{ obterNomeCiclo(apuracao) }}
                            </td>

                            <td class="periodo-cell">
                                {{ formatarPeriodo(apuracao) }}
                            </td>

                            <td>
                                <span class="badge badge-authors">
                                    <i class="fa-solid fa-users"></i>
                                    {{ obterTotalAutores(apuracao) }}
                                </span>
                            </td>

                            <td class="text-money royalty-value">
                                {{ formatarMoeda(apuracao.valor_royalties) }}
                            </td>

                            <td>
                                <span class="badge" :class="classeSituacao(apuracao)">
                                    <i class="fa-solid" :class="iconeSituacao(apuracao)"></i>

                                    {{ textoSituacao(apuracao) }}
                                </span>
                            </td>

                            <td class="date-cell">
                                {{ formatarData(apuracao.concluido_em) }}
                            </td>

                            <td class="user-cell">
                                {{ obterNomeUsuario(apuracao) }}
                            </td>

                            <td>
                                <button type="button" class="btn btn-primary btn-sm" @click="verDocumentos(apuracao)">
                                    <i class="fa-solid fa-folder-open"></i>
                                    Ver documentos
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div v-if="!carregando && apuracoesFiltradas.length > 0" class="table-footer">
                <span>
                    {{ apuracoesFiltradas.length }}
                    {{
                        apuracoesFiltradas.length === 1
                            ? 'apuração encontrada'
                            : 'apurações encontradas'
                    }}
                </span>

                <strong>
                    Total:
                    {{ formatarMoeda(totalRoyaltiesFiltrado) }}
                </strong>
            </div>
        </div>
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
import apuracaoService from '../services/apuracoesService'

const router = useRouter()

const apuracoes = ref([])
const carregando = ref(false)
const erro = ref('')

const filtros = reactive({
    ano: '',
    trimestre: '',
    busca: '',
})

const anosDisponiveis = computed(() => {
    return [...new Set(
        apuracoes.value
            .map((apuracao) => Number(apuracao.ano))
            .filter((ano) => Number.isInteger(ano) && ano > 0),
    )].sort((anoA, anoB) => anoB - anoA)
})

const possuiFiltros = computed(() => {
    return Boolean(
        filtros.ano
        || filtros.trimestre
        || filtros.busca,
    )
})

const apuracoesFiltradas = computed(() => {
    const busca = normalizarTexto(filtros.busca)

    return apuracoes.value.filter((apuracao) => {
        const correspondeAno = !filtros.ano
            || Number(apuracao.ano) === Number(filtros.ano)

        const correspondeTrimestre = !filtros.trimestre
            || Number(apuracao.trimestre)
            === Number(filtros.trimestre)

        if (!correspondeAno || !correspondeTrimestre) {
            return false
        }

        if (!busca) {
            return true
        }

        const conteudoBusca = normalizarTexto([
            obterCodigo(apuracao),
            obterNomeCiclo(apuracao),
            obterNomeUsuario(apuracao),
            apuracao.situacao,
            apuracao.ano,
            apuracao.trimestre,
        ].join(' '))

        return conteudoBusca.includes(busca)
    })
})

const totalRoyaltiesFiltrado = computed(() => {
    return apuracoesFiltradas.value.reduce(
        (total, apuracao) => {
            return total + converterNumero(
                apuracao.valor_royalties,
            )
        },
        0,
    )
})

onMounted(() => {
    carregarApuracoes()
})

async function carregarApuracoes() {
    carregando.value = true
    erro.value = ''

    try {
        const resposta = await apuracaoService.listar()

        console.log('Resposta de /apuracoes:', resposta)

        apuracoes.value = normalizarLista(resposta)
    } catch (error) {
        console.error(
            'Erro ao carregar histórico de apurações:',
            error,
        )

        apuracoes.value = []
        erro.value = obterMensagemErro(error)
        window.$toast.error(erro.value)
    } finally {
        carregando.value = false
    }
}

function normalizarLista(resposta) {
    if (Array.isArray(resposta)) {
        return resposta
    }

    if (Array.isArray(resposta?.data)) {
        return resposta.data
    }

    return []
}

function limparFiltros() {
    filtros.ano = ''
    filtros.trimestre = ''
    filtros.busca = ''
}

function obterCodigo(apuracao) {
    if (apuracao.codigo) {
        return apuracao.codigo
    }

    if (apuracao.ano && apuracao.trimestre) {
        return `AP-${apuracao.ano}T${apuracao.trimestre}`
    }

    const id = String(
        apuracao.id_apuracoes ?? '',
    ).padStart(4, '0')

    return `AP-${id}`
}

function obterNomeCiclo(apuracao) {
    if (apuracao.nome_ciclo) {
        return apuracao.nome_ciclo
    }

    if (!apuracao.ano || !apuracao.trimestre) {
        return 'Ciclo não informado'
    }

    return `${apuracao.trimestre}º Trimestre ${apuracao.ano}`
}

function formatarPeriodo(apuracao) {
    const inicio = formatarMesAno(apuracao.periodo_inicio)
    const fim = formatarMesAno(apuracao.periodo_fim)

    if (inicio && fim) {
        return inicio === fim
            ? inicio
            : `${inicio} até ${fim}`
    }

    if (inicio) {
        return inicio
    }

    if (fim) {
        return fim
    }

    const trimestre = Number(apuracao.trimestre)
    const ano = Number(apuracao.ano)

    if (!trimestre || !ano) {
        return 'Não informado'
    }

    const periodos = {
        1: `Jan/${ano} - Fev/${ano} - Mar/${ano}`,
        2: `Abr/${ano} - Mai/${ano} - Jun/${ano}`,
        3: `Jul/${ano} - Ago/${ano} - Set/${ano}`,
        4: `Out/${ano} - Nov/${ano} - Dez/${ano}`,
    }

    return periodos[trimestre] ?? 'Não informado'
}

function formatarMesAno(data) {
    if (!data) {
        return ''
    }

    const dataNormalizada = criarDataLocal(data)

    if (!dataNormalizada) {
        return ''
    }

    const texto = new Intl.DateTimeFormat('pt-BR', {
        month: 'short',
        year: 'numeric',
    }).format(dataNormalizada)

    return texto
        .replace('.', '')
        .replace(/^\w/, (letra) => letra.toUpperCase())
}

function formatarData(data) {
    if (!data) {
        return 'Não informado'
    }

    const dataNormalizada = criarDataLocal(data)

    if (!dataNormalizada) {
        return 'Data inválida'
    }

    return new Intl.DateTimeFormat('pt-BR').format(
        dataNormalizada,
    )
}

function criarDataLocal(valor) {
    if (!valor) {
        return null
    }

    const texto = String(valor)
    const somenteData = texto.slice(0, 10)
    const partes = somenteData.split('-').map(Number)

    if (
        partes.length === 3
        && partes.every(Number.isFinite)
    ) {
        const [ano, mes, dia] = partes
        const data = new Date(ano, mes - 1, dia)

        return Number.isNaN(data.getTime())
            ? null
            : data
    }

    const data = new Date(valor)

    return Number.isNaN(data.getTime())
        ? null
        : data
}

function formatarMoeda(valor) {
    return new Intl.NumberFormat('pt-BR', {
        style: 'currency',
        currency: 'BRL',
    }).format(converterNumero(valor))
}

function converterNumero(valor) {
    const numero = Number(valor)

    return Number.isFinite(numero)
        ? numero
        : 0
}

function obterTotalAutores(apuracao) {
    return Number(
        apuracao.total_autores
        ?? apuracao.royalties_count
        ?? 0,
    )
}

function obterNomeUsuario(apuracao) {
    return apuracao.usuario?.nome
        ?? apuracao.usuario?.name
        ?? apuracao.responsavel?.nome
        ?? 'Não informado'
}

function textoSituacao(apuracao) {
    const situacao = String(
        apuracao.situacao ?? '',
    ).toLowerCase()

    const textos = {
        concluida: 'Concluída',
        em_andamento: 'Em andamento',
        pendente: 'Pendente',
        cancelada: 'Cancelada',
        falha: 'Falha',
    }

    if (textos[situacao]) {
        return textos[situacao]
    }

    return apuracao.status
        ? 'Concluída'
        : 'Não concluída'
}

function classeSituacao(apuracao) {
    const situacao = String(
        apuracao.situacao ?? '',
    ).toLowerCase()

    if (
        situacao === 'concluida'
        || apuracao.status === true
        || apuracao.status === 1
    ) {
        return 'badge-success'
    }

    if (situacao === 'cancelada') {
        return 'badge-neutral'
    }

    if (situacao === 'falha') {
        return 'badge-danger'
    }

    return 'badge-warning'
}

function iconeSituacao(apuracao) {
    const situacao = String(
        apuracao.situacao ?? '',
    ).toLowerCase()

    if (
        situacao === 'concluida'
        || apuracao.status === true
        || apuracao.status === 1
    ) {
        return 'fa-circle-check'
    }

    if (situacao === 'cancelada') {
        return 'fa-ban'
    }

    if (situacao === 'falha') {
        return 'fa-circle-exclamation'
    }

    return 'fa-clock'
}

function verDocumentos(apuracao) {
    router.push({
        path: '/documentos',
        query: {
            apuracao: apuracao.id_apuracoes,
        },
    })
}

function normalizarTexto(valor) {
    return String(valor ?? '')
        .normalize('NFD')
        .replace(/[\u0300-\u036f]/g, '')
        .toLowerCase()
}

function obterMensagemErro(error) {
    return error?.response?.data?.mensagem
        ?? error?.response?.data?.message
        ?? 'Verifique sua conexão e tente novamente.'
}
</script>

<style scoped>
.filters-card {
    margin-bottom: 1.25rem;
    padding: 1.25rem;
}

.filters-grid {
    display: grid;
    grid-template-columns:
        minmax(140px, 180px) minmax(170px, 220px) minmax(240px, 1fr) auto;
    gap: 1rem;
    align-items: end;
}

.form-group {
    display: flex;
    flex-direction: column;
    gap: 0.4rem;
}

.form-group label {
    color: var(--text-secondary, #475569);
    font-size: 0.8rem;
    font-weight: 600;
}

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
    transition:
        border-color 0.2s ease,
        box-shadow 0.2s ease;
}

.form-control:focus {
    border-color: var(--primary, #2563eb);
    box-shadow: 0 0 0 3px rgb(37 99 235 / 12%);
}

.search-input {
    position: relative;
}

.search-input i {
    position: absolute;
    top: 50%;
    left: 0.8rem;
    color: #94a3b8;
    transform: translateY(-50%);
    pointer-events: none;
}

.search-input .form-control {
    padding-left: 2.4rem;
}

.filter-actions {
    display: flex;
    align-items: flex-end;
}

.codigo-cell {
    font-family: monospace;
    font-size: 0.85rem;
    white-space: nowrap;
}

.ciclo-cell {
    font-weight: 500;
    white-space: nowrap;
}

.periodo-cell,
.date-cell,
.user-cell {
    font-size: 0.85rem;
    white-space: nowrap;
}

.royalty-value {
    font-weight: 600;
    white-space: nowrap;
}

.badge {
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    padding: 0.32rem 0.6rem;
    border-radius: 999px;
    font-size: 0.76rem;
    font-weight: 600;
    white-space: nowrap;
}

.badge-authors {
    background: #e0f2fe;
    color: #075985;
}

.badge-success {
    background: #dcfce7;
    color: #166534;
}

.badge-warning {
    background: #fef3c7;
    color: #92400e;
}

.badge-danger {
    background: #fee2e2;
    color: #991b1b;
}

.badge-neutral {
    background: #e2e8f0;
    color: #475569;
}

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

.state-container strong {
    color: var(--text-primary, #0f172a);
    font-size: 1rem;
}

.state-icon {
    margin-bottom: 0.4rem;
    color: var(--primary, #2563eb);
    font-size: 2rem;
}

.table-footer {
    display: flex;
    padding: 1rem 1.25rem;
    border-top: 1px solid var(--border-color, #e2e8f0);
    align-items: center;
    justify-content: space-between;
    color: var(--text-secondary, #64748b);
    font-size: 0.85rem;
}

.table-footer strong {
    color: var(--text-primary, #0f172a);
}

@media (max-width: 1100px) {
    .filters-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .filter-search {
        grid-column: 1 / -1;
    }
}

@media (max-width: 640px) {
    .filters-grid {
        grid-template-columns: 1fr;
    }

    .filter-search {
        grid-column: auto;
    }

    .filter-actions,
    .filter-actions .btn {
        width: 100%;
    }

    .table-footer {
        flex-direction: column;
        align-items: flex-start;
        gap: 0.5rem;
    }
}

/* === HistoricoView - Responsividade === */
.table-wrapper table {
    min-width: 1000px !important;
}

@media (max-width: 1100px) {
    .filters-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
    }

    .filter-search {
        grid-column: 1 / -1 !important;
    }
}

@media (max-width: 640px) {
    .filters-grid {
        grid-template-columns: 1fr !important;
    }

    .filter-search {
        grid-column: auto !important;
    }

    .table-footer {
        flex-direction: column !important;
        align-items: flex-start !important;
        gap: 0.5rem;
    }
}
</style>