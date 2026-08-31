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

        <!-- Indicador de Carregamento -->
        <div v-if="carregando" class="loading-container">
            <div class="spinner"></div>
            <p>Carregando dados do dashboard...</p>
        </div>

        <!-- Dados do Dashboard -->
        <div v-else>
            <div class="kpi-grid">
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
                        <div class="kpi-label">Total Recebido ({{ anoAtual }})</div>
                    </div>
                </div>
                <div class="kpi-card">
                    <div class="kpi-icon orange"><i class="fa-solid fa-book"></i></div>
                    <div class="kpi-info">
                        <div class="kpi-value">{{ obrasPublicadas }}</div>
                        <div class="kpi-label">Obras Publicadas</div>
                    </div>
                </div>
                <div class="kpi-card">
                    <div class="kpi-icon yellow"><i class="fa-solid fa-calendar-check"></i></div>
                    <div class="kpi-info">
                        <div class="kpi-value">{{ previsaoProximoRepasse || 'Não disponível' }}</div>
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
                            <div class="quick-action-card" @click="gerarRelatorioVendas">
                                <div class="qa-icon kpi-icon blue"><i class="fa-solid fa-chart-line"></i></div>
                                <span>Relatório de Vendas</span>
                            </div>
                            <div class="quick-action-card" @click="abrirModalConta">
                                <div class="qa-icon kpi-icon green"><i class="fa-solid fa-building-columns"></i></div>
                                <span>Atualizar Conta Bancária</span>
                            </div>
                            <div class="quick-action-card" @click="verContratos">
                                <div class="qa-icon kpi-icon orange"><i class="fa-solid fa-file-signature"></i></div>
                                <span>Meus Contratos</span>
                            </div>
                            <div class="quick-action-card" @click="falarEditora">
                                <div class="qa-icon kpi-icon red"><i class="fa-solid fa-headset"></i></div>
                                <span>Falar com a Editora</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="dashboard-card">
                    <div class="dashboard-card-header">
                        <h3><i class="fa-solid fa-clock-rotate-left" style="color:var(--primary)"></i> Histórico de Lançamentos</h3>
                    </div>
                    <div class="dashboard-card-body" style="padding:0">
                        <div v-if="carregandoHistorico" class="loading-small">
                            <div class="spinner-small"></div>
                            <span>Carregando histórico...</span>
                        </div>
                        <table v-else class="activity-table">
                            <tbody>
                                <tr v-if="historicoFiltrado.length === 0">
                                    <td colspan="3" style="text-align: center; padding: 40px 24px; color: #94a3b8;">
                                        <i class="fa-solid fa-inbox" style="font-size: 24px; display: block; margin-bottom: 8px;"></i>
                                        Nenhum lançamento encontrado
                                    </td>
                                </tr>
                                <tr v-for="item in historicoFiltrado" :key="item.id">
                                    <td style="width: 50px; padding: 16px 10px 16px 24px;">
                                        <div class="kpi-icon" :class="item.iconClass || 'blue sm-icon'">
                                            <i :class="item.icon || 'fa-solid fa-check'"></i>
                                        </div>
                                    </td>
                                    <td style="padding: 16px 24px 16px 10px;">
                                        <div class="activity-title">{{ item.titulo }}</div>
                                        <div class="activity-meta">{{ item.descricao }}</div>
                                    </td>
                                    <td v-if="item.valor" style="text-align: right; padding-right: 24px; font-weight: 700; color: #166534;">
                                        + R$ {{ item.valor }}
                                    </td>
                                    <td v-else style="text-align: right; padding-right: 24px;"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal de Atualização de Conta Bancária -->
        <div class="modal-overlay" v-if="mostrarModalConta">
            <div class="modal-box">
                <div class="modal-header">
                    <h2>Atualizar Dados Bancários</h2>
                    <button class="close-btn" @click="fecharModalConta"><i class="fa-solid fa-xmark"></i></button>
                </div>
                <div class="modal-body">
                    <p class="modal-desc">Insira os dados da conta onde você deseja receber seus repasses de royalties.</p>

                    <div class="form-group">
                        <label>Banco *</label>
                        <select v-model="dadosBancarios.banco" class="form-input" :class="{ error: erros.banco }">
                            <option value="">Selecione um banco...</option>
                            <option value="001">001 - Banco do Brasil</option>
                            <option value="033">033 - Santander</option>
                            <option value="104">104 - Caixa Econômica Federal</option>
                            <option value="237">237 - Bradesco</option>
                            <option value="341">341 - Itaú</option>
                            <option value="422">422 - Banco Safra</option>
                            <option value="748">748 - Sicredi</option>
                            <option value="756">756 - Sicoob</option>
                            <option value="077">077 - Banco Inter</option>
                            <option value="260">260 - Nubank</option>
                        </select>
                        <span v-if="erros.banco" class="error-message">{{ erros.banco }}</span>
                    </div>

                    <div class="grid-2-form">
                        <div class="form-group">
                            <label>Agência (sem dígito) *</label>
                            <input 
                                v-model="dadosBancarios.agencia" 
                                type="text" 
                                class="form-input" 
                                :class="{ error: erros.agencia, success: dadosBancarios.agencia && !erros.agencia }"
                                placeholder="0000"
                                @input="mascararAgencia"
                                maxlength="5"
                                @blur="validarAgencia"
                            >
                            <span v-if="erros.agencia" class="error-message">{{ erros.agencia }}</span>
                            <span class="input-hint">Apenas números, 4 dígitos</span>
                        </div>
                        <div class="form-group">
                            <label>Conta com dígito *</label>
                            <input 
                                v-model="dadosBancarios.conta" 
                                type="text" 
                                class="form-input" 
                                :class="{ error: erros.conta, success: dadosBancarios.conta && !erros.conta }"
                                placeholder="000000-0"
                                @input="mascararConta"
                                maxlength="8"
                                @blur="validarConta"
                            >
                            <span v-if="erros.conta" class="error-message">{{ erros.conta }}</span>
                            <span class="input-hint">Ex: 123456-7 (6 números + dígito)</span>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>CPF/CNPJ do Titular *</label>
                        <input 
                            v-model="dadosBancarios.cpfCnpj" 
                            type="text" 
                            class="form-input" 
                            :class="{ error: erros.cpfCnpj, success: dadosBancarios.cpfCnpj && !erros.cpfCnpj }"
                            placeholder="000.000.000-00"
                            @input="mascararCpfCnpj"
                            maxlength="18"
                            @blur="validarCpfCnpj"
                        >
                        <span v-if="erros.cpfCnpj" class="error-message">{{ erros.cpfCnpj }}</span>
                        <span class="input-hint">CPF: 000.000.000-00 ou CNPJ: 00.000.000/0000-00</span>
                    </div>

                    <div class="form-group">
                        <label>Nome do Titular *</label>
                        <input 
                            v-model="dadosBancarios.titular" 
                            type="text" 
                            class="form-input" 
                            :class="{ error: erros.titular, success: dadosBancarios.titular && !erros.titular }"
                            placeholder="Nome completo como está na conta"
                            @input="validarTitular"
                        >
                        <span v-if="erros.titular" class="error-message">{{ erros.titular }}</span>
                    </div>

                    <div class="form-group">
                        <label>Tipo de Conta *</label>
                        <select v-model="dadosBancarios.tipoConta" class="form-input" :class="{ error: erros.tipoConta }">
                            <option value="">Selecione o tipo...</option>
                            <option value="corrente">Conta Corrente</option>
                            <option value="poupanca">Conta Poupança</option>
                            <option value="salario">Conta Salário</option>
                        </select>
                        <span v-if="erros.tipoConta" class="error-message">{{ erros.tipoConta }}</span>
                    </div>

                    <div class="form-group">
                        <label>E-mail para notificações</label>
                        <input 
                            v-model="dadosBancarios.email" 
                            type="email" 
                            class="form-input" 
                            :class="{ error: erros.email, success: dadosBancarios.email && !erros.email }"
                            placeholder="seu@email.com"
                            @input="validarEmail"
                        >
                        <span v-if="erros.email" class="error-message">{{ erros.email }}</span>
                        <span class="input-hint">Opcional - Para receber notificações de pagamento</span>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-outline" @click="fecharModalConta">Cancelar</button>
                    <button class="btn btn-primary" @click="salvarConta" :disabled="salvandoConta || !formularioValido">
                        <i v-if="salvandoConta" class="fa-solid fa-spinner fa-spin"></i>
                        {{ salvandoConta ? 'Salvando...' : 'Salvar Alterações' }}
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

// Estados de dados
const saldoAReceber = ref(0)
const totalRecebido = ref(0)
const obrasPublicadas = ref(0)
const previsaoProximoRepasse = ref('Não disponível')
const autorNome = ref('')
const historico = ref([])
const carregando = ref(true)
const carregandoHistorico = ref(true)
const anoAtual = ref(new Date().getFullYear())

// Estados dos filtros
const filtroPeriodo = ref('todos')
const filtroStatus = ref('todos')
const busca = ref('')

// Estados do modal
const mostrarModalConta = ref(false)
const salvandoConta = ref(false)
const dadosBancarios = ref({
    banco: '',
    agencia: '',
    conta: '',
    cpfCnpj: '',
    titular: '',
    tipoConta: '',
    email: ''
})

// Estados de erro
const erros = ref({
    banco: '',
    agencia: '',
    conta: '',
    cpfCnpj: '',
    titular: '',
    tipoConta: '',
    email: ''
})

// Computed para filtros
const filtrosAtivos = computed(() => {
    return filtroPeriodo.value !== 'todos' ||
        filtroStatus.value !== 'todos' ||
        busca.value.trim() !== ''
})

// Histórico filtrado
const historicoFiltrado = computed(() => {
    let items = historico.value

    if (filtroPeriodo.value !== 'todos') {
        items = items.filter(item => {
            const ano = item.data ? new Date(item.data).getFullYear().toString() : ''
            return ano === filtroPeriodo.value
        })
    }

    if (filtroStatus.value !== 'todos') {
        items = items.filter(item => item.status === filtroStatus.value)
    }

    if (busca.value.trim() !== '') {
        const searchTerm = busca.value.toLowerCase().trim()
        items = items.filter(item => 
            item.titulo?.toLowerCase().includes(searchTerm) ||
            item.obra?.toLowerCase().includes(searchTerm)
        )
    }

    return items
})

// Validação do formulário
const formularioValido = computed(() => {
    return (
        dadosBancarios.value.banco &&
        dadosBancarios.value.agencia &&
        dadosBancarios.value.conta &&
        dadosBancarios.value.cpfCnpj &&
        dadosBancarios.value.titular &&
        dadosBancarios.value.tipoConta &&
        !erros.value.banco &&
        !erros.value.agencia &&
        !erros.value.conta &&
        !erros.value.cpfCnpj &&
        !erros.value.titular &&
        !erros.value.tipoConta &&
        !erros.value.email
    )
})

// ===================== MÁSCARAS E VALIDAÇÕES =====================

// 1. MÁSCARA PARA AGÊNCIA
const mascararAgencia = (event) => {
    let value = event.target.value.replace(/\D/g, '')
    value = value.slice(0, 4)
    
    if (value.length > 0 && value.length < 4) {
        value = value.padStart(4, '0')
    }
    
    dadosBancarios.value.agencia = value
    validarAgencia()
}

const validarAgencia = () => {
    const value = dadosBancarios.value.agencia.replace(/\D/g, '')
    if (value.length > 0 && value.length < 4) {
        erros.value.agencia = 'A agência deve ter 4 dígitos'
        return false
    } else if (value.length === 4) {
        erros.value.agencia = ''
        return true
    } else {
        erros.value.agencia = ''
        return true
    }
}

// 2. MÁSCARA PARA CONTA
const mascararConta = (event) => {
    let value = event.target.value.replace(/\D/g, '')
    value = value.slice(0, 7)
    
    if (value.length > 6) {
        value = value.slice(0, 6) + '-' + value.slice(6)
    }
    
    dadosBancarios.value.conta = value
    validarConta()
}

const validarConta = () => {
    const numeros = dadosBancarios.value.conta.replace(/\D/g, '')
    if (numeros.length > 0 && numeros.length < 6) {
        erros.value.conta = 'A conta deve ter pelo menos 6 dígitos'
        return false
    } else if (numeros.length === 6 || numeros.length === 7) {
        erros.value.conta = ''
        return true
    } else {
        erros.value.conta = ''
        return true
    }
}

// 3. MÁSCARA PARA CPF/CNPJ
const mascararCpfCnpj = (event) => {
    let value = event.target.value.replace(/\D/g, '')
    
    if (value.length <= 11) {
        // CPF
        if (value.length > 3) value = value.slice(0, 3) + '.' + value.slice(3)
        if (value.length > 7) value = value.slice(0, 7) + '.' + value.slice(7)
        if (value.length > 11) value = value.slice(0, 11) + '-' + value.slice(11)
        value = value.slice(0, 14)
    } else {
        // CNPJ
        if (value.length > 2) value = value.slice(0, 2) + '.' + value.slice(2)
        if (value.length > 6) value = value.slice(0, 6) + '.' + value.slice(6)
        if (value.length > 10) value = value.slice(0, 10) + '/' + value.slice(10)
        if (value.length > 15) value = value.slice(0, 15) + '-' + value.slice(15)
        value = value.slice(0, 18)
    }
    
    dadosBancarios.value.cpfCnpj = value
    validarCpfCnpj()
}

const validarCpfCnpj = () => {
    const numeros = dadosBancarios.value.cpfCnpj.replace(/\D/g, '')
    if (numeros.length > 0 && numeros.length < 11) {
        erros.value.cpfCnpj = 'CPF deve ter 11 dígitos ou CNPJ 14 dígitos'
        return false
    } else if (numeros.length === 11) {
        if (!validarCPF(numeros)) {
            erros.value.cpfCnpj = 'CPF inválido'
            return false
        }
        erros.value.cpfCnpj = ''
        return true
    } else if (numeros.length === 14) {
        if (!validarCNPJ(numeros)) {
            erros.value.cpfCnpj = 'CNPJ inválido'
            return false
        }
        erros.value.cpfCnpj = ''
        return true
    } else {
        erros.value.cpfCnpj = ''
        return true
    }
}

// 4. VALIDAÇÃO DE CPF
const validarCPF = (cpf) => {
    cpf = cpf.replace(/\D/g, '')
    if (cpf.length !== 11) return false
    if (/^(\d)\1{10}$/.test(cpf)) return false
    
    let soma = 0
    let resto
    
    for (let i = 1; i <= 9; i++) {
        soma += parseInt(cpf.substring(i - 1, i)) * (11 - i)
    }
    
    resto = (soma * 10) % 11
    if (resto === 10 || resto === 11) resto = 0
    if (resto !== parseInt(cpf.substring(9, 10))) return false
    
    soma = 0
    for (let i = 1; i <= 10; i++) {
        soma += parseInt(cpf.substring(i - 1, i)) * (12 - i)
    }
    
    resto = (soma * 10) % 11
    if (resto === 10 || resto === 11) resto = 0
    if (resto !== parseInt(cpf.substring(10, 11))) return false
    
    return true
}

// 5. VALIDAÇÃO DE CNPJ
const validarCNPJ = (cnpj) => {
    cnpj = cnpj.replace(/\D/g, '')
    if (cnpj.length !== 14) return false
    if (/^(\d)\1{13}$/.test(cnpj)) return false
    
    let tamanho = cnpj.length - 2
    let numeros = cnpj.substring(0, tamanho)
    const digitos = cnpj.substring(tamanho)
    let soma = 0
    let pos = tamanho - 7
    
    for (let i = tamanho; i >= 1; i--) {
        soma += numeros.charAt(tamanho - i) * pos--
        if (pos < 2) pos = 9
    }
    
    let resultado = soma % 11 < 2 ? 0 : 11 - soma % 11
    if (resultado !== parseInt(digitos.charAt(0))) return false
    
    tamanho = tamanho + 1
    numeros = cnpj.substring(0, tamanho)
    soma = 0
    pos = tamanho - 7
    
    for (let i = tamanho; i >= 1; i--) {
        soma += numeros.charAt(tamanho - i) * pos--
        if (pos < 2) pos = 9
    }
    
    resultado = soma % 11 < 2 ? 0 : 11 - soma % 11
    if (resultado !== parseInt(digitos.charAt(1))) return false
    
    return true
}

// 6. VALIDAÇÃO DO TITULAR
const validarTitular = () => {
    const value = dadosBancarios.value.titular.trim()
    if (value.length > 0 && value.length < 3) {
        erros.value.titular = 'Nome deve ter pelo menos 3 caracteres'
        return false
    } else if (value.length > 0 && !/^[a-zA-ZÀ-ÿ\s]+$/.test(value)) {
        erros.value.titular = 'Nome deve conter apenas letras'
        return false
    } else {
        erros.value.titular = ''
        return true
    }
}

// 7. VALIDAÇÃO DE EMAIL
const validarEmail = () => {
    const email = dadosBancarios.value.email.trim()
    if (email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
        erros.value.email = 'E-mail inválido'
        return false
    } else {
        erros.value.email = ''
        return true
    }
}

// 8. VALIDAÇÃO DO BANCO
const validarBanco = () => {
    if (!dadosBancarios.value.banco) {
        erros.value.banco = 'Selecione um banco'
        return false
    }
    erros.value.banco = ''
    return true
}

// 9. VALIDAÇÃO DO TIPO DE CONTA
const validarTipoConta = () => {
    if (!dadosBancarios.value.tipoConta) {
        erros.value.tipoConta = 'Selecione o tipo de conta'
        return false
    }
    erros.value.tipoConta = ''
    return true
}

// Função para limpar formatação antes de enviar
const limparFormatacao = (valor) => {
    return valor.replace(/\D/g, '')
}

// ===================== FUNÇÕES DE API =====================

const carregarDashboard = async () => {
    try {
        const autorId = auth.user?.id_autores

        if (!autorId) {
            console.warn('ID do autor não encontrado')
            // Tenta buscar o usuário novamente
            await auth.fetchUser()
            const novoAutorId = auth.user?.id_autores
            if (!novoAutorId) {
                throw new Error('ID do autor não encontrado após tentativa de recarregar')
            }
            // Recursivamente chama a função com o novo ID
            return carregarDashboard()
        }

        const { data } = await api.get('/dashboard/autor', {
            params: {
                autor_id: autorId
            }
        })

        saldoAReceber.value = data.saldo_a_receber || 0
        totalRecebido.value = data.total_recebido || 0
        obrasPublicadas.value = data.obras_publicadas || 0
        previsaoProximoRepasse.value = data.previsao_proximo_repasse || 'Não disponível'
        autorNome.value = data.autor_nome || ''

    } catch (error) {
        console.error('Erro ao carregar dashboard do autor:', error)
        window.$toast?.error(
            error.response?.data?.mensagem ||
            error.response?.data?.message ||
            'Erro ao carregar o dashboard.'
        )
    } finally {
        carregando.value = false
    }
}

const carregarHistorico = async () => {
    carregandoHistorico.value = true
    try {
        const autorId = auth.user?.id_autores

        if (!autorId) {
            console.warn('ID do autor não encontrado para histórico')
            // Tenta buscar o usuário novamente
            await auth.fetchUser()
            const novoAutorId = auth.user?.id_autores
            if (!novoAutorId) {
                throw new Error('ID do autor não encontrado após tentativa de recarregar')
            }
            // Recursivamente chama a função com o novo ID
            return carregarHistorico()
        }

        const { data } = await api.get('/dashboard/autor/historico', {
            params: {
                autor_id: autorId,
                limite: 10
            }
        })

        historico.value = data.map(item => ({
            id: item.id,
            titulo: item.titulo || item.tipo || 'Lançamento',
            descricao: item.descricao || item.obra || '',
            valor: item.valor ? item.valor.toFixed(2) : null,
            data: item.data,
            status: item.status || 'pago',
            icon: item.icon || 'fa-solid fa-check',
            iconClass: item.iconClass || 'green sm-icon',
            obra: item.obra || ''
        }))

    } catch (error) {
        console.error('Erro ao carregar histórico:', error)
        historico.value = []
    } finally {
        carregandoHistorico.value = false
    }
}

const carregarDadosBancarios = async () => {
    try {
        const autorId = auth.user?.id_autores
        if (!autorId) {
            console.warn('ID do autor não encontrado para dados bancários')
            return
        }

        const { data } = await api.get(`/autores/${autorId}/dados-bancarios`)
        if (data) {
            dadosBancarios.value = {
                banco: data.banco || '',
                agencia: data.agencia || '',
                conta: data.conta || '',
                cpfCnpj: data.cpf_cnpj || '',
                titular: data.titular || '',
                tipoConta: data.tipo_conta || '',
                email: data.email || ''
            }
            
            // Aplica formatação ao carregar
            if (dadosBancarios.value.agencia) {
                const agencia = dadosBancarios.value.agencia.replace(/\D/g, '')
                if (agencia.length < 4) {
                    dadosBancarios.value.agencia = agencia.padStart(4, '0')
                }
            }
            
            if (dadosBancarios.value.conta) {
                const conta = dadosBancarios.value.conta.replace(/\D/g, '')
                if (conta.length > 6) {
                    dadosBancarios.value.conta = conta.slice(0, 6) + '-' + conta.slice(6)
                }
            }
            
            if (dadosBancarios.value.cpfCnpj) {
                const cpfCnpj = dadosBancarios.value.cpfCnpj.replace(/\D/g, '')
                if (cpfCnpj.length === 11) {
                    let cpf = cpfCnpj
                    cpf = cpf.slice(0, 3) + '.' + cpf.slice(3)
                    cpf = cpf.slice(0, 7) + '.' + cpf.slice(7)
                    cpf = cpf.slice(0, 11) + '-' + cpf.slice(11)
                    dadosBancarios.value.cpfCnpj = cpf
                } else if (cpfCnpj.length === 14) {
                    let cnpj = cpfCnpj
                    cnpj = cnpj.slice(0, 2) + '.' + cnpj.slice(2)
                    cnpj = cnpj.slice(0, 6) + '.' + cnpj.slice(6)
                    cnpj = cnpj.slice(0, 10) + '/' + cnpj.slice(10)
                    cnpj = cnpj.slice(0, 15) + '-' + cnpj.slice(15)
                    dadosBancarios.value.cpfCnpj = cnpj
                }
            }
        }
    } catch (error) {
        console.error('Erro ao carregar dados bancários:', error)
    }
}

// ===================== FUNÇÕES DO MODAL =====================

const abrirModalConta = async () => {
    await carregarDadosBancarios()
    validarBanco()
    validarAgencia()
    validarConta()
    validarCpfCnpj()
    validarTitular()
    validarTipoConta()
    if (dadosBancarios.value.email) validarEmail()
    mostrarModalConta.value = true
}

const fecharModalConta = () => {
    mostrarModalConta.value = false
    erros.value = {
        banco: '',
        agencia: '',
        conta: '',
        cpfCnpj: '',
        titular: '',
        tipoConta: '',
        email: ''
    }
}

const salvarConta = async () => {
    if (!formularioValido.value) {
        validarBanco()
        validarAgencia()
        validarConta()
        validarCpfCnpj()
        validarTitular()
        validarTipoConta()
        if (dadosBancarios.value.email) validarEmail()
        window.$toast?.error('Preencha todos os campos obrigatórios corretamente')
        return
    }
    
    salvandoConta.value = true
    try {
        const autorId = auth.user?.id_autores
        if (!autorId) {
            throw new Error('ID do autor não encontrado')
        }

        const dadosParaEnviar = {
            banco: dadosBancarios.value.banco,
            agencia: limparFormatacao(dadosBancarios.value.agencia),
            conta: limparFormatacao(dadosBancarios.value.conta),
            cpf_cnpj: limparFormatacao(dadosBancarios.value.cpfCnpj),
            titular: dadosBancarios.value.titular.trim(),
            tipo_conta: dadosBancarios.value.tipoConta,
            email: dadosBancarios.value.email.trim() || null
        }

        await api.put(`/autores/${autorId}/dados-bancarios`, dadosParaEnviar)
        
        window.$toast?.success('Dados bancários atualizados com sucesso!')
        mostrarModalConta.value = false
        
        await carregarDashboard()

    } catch (error) {
        console.error('Erro ao salvar dados bancários:', error)
        window.$toast?.error(
            error.response?.data?.mensagem ||
            error.response?.data?.message ||
            'Erro ao salvar os dados bancários.'
        )
    } finally {
        salvandoConta.value = false
    }
}

// ===================== AÇÕES RÁPIDAS =====================

const gerarRelatorioVendas = () => {
    window.$toast?.info('Gerando relatório de vendas...')
}

const verContratos = () => {
    window.$toast?.info('Carregando seus contratos...')
}

const falarEditora = () => {
    window.$toast?.info('Abrindo canal de comunicação com a editora...')
}

const limparFiltros = () => {
    filtroPeriodo.value = 'todos'
    filtroStatus.value = 'todos'
    busca.value = ''
}

// ===================== CICLO DE VIDA =====================

onMounted(async () => {
    try {
        // Primeiro, tenta carregar o usuário
        if (!auth.user) {
            await auth.fetchUser()
        }
        
        // Se ainda não tiver usuário, aguarda um pouco e tenta novamente
        if (!auth.user) {
            await new Promise(resolve => setTimeout(resolve, 1000))
            await auth.fetchUser()
        }
        
        // Agora carrega os dados do dashboard
        carregando.value = true
        await carregarDashboard()
        await carregarHistorico()
        
    } catch (error) {
        console.error('Erro ao inicializar dashboard:', error)
        carregando.value = false
        window.$toast?.error('Erro ao carregar dados do dashboard. Tente novamente.')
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

/* Loading States */
.loading-container {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 60px 20px;
    gap: 16px;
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

.spinner-small {
    width: 20px;
    height: 20px;
    border: 2px solid #e2e8f0;
    border-top-color: #2563eb;
    border-radius: 50%;
    animation: spin 0.8s linear infinite;
    display: inline-block;
    margin-right: 8px;
}

.loading-small {
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 40px 20px;
    color: #64748b;
    font-size: 13px;
}

@keyframes spin {
    to { transform: rotate(360deg); }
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

.btn-primary:hover:not(:disabled) {
    background-color: #1d4ed8;
}

.btn-primary:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

.btn-outline {
    background-color: white;
    color: #334155;
    border: 1px solid #cbd5e1;
}

.btn-outline:hover {
    background-color: #f8fafc;
}

.btn-sm {
    padding: 4px 12px;
    font-size: 11px;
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

/* KPIs Grid */
.kpi-grid {
    display: grid !important;
    grid-template-columns: repeat(4, minmax(0, 1fr)) !important;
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

/* Filtros Bar */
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
    max-width: 520px;
    max-height: 90vh;
    overflow-y: auto;
    box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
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

.modal-desc {
    font-size: 14px;
    color: #64748b;
    margin-top: 0;
    margin-bottom: 24px;
}

.form-group {
    display: flex;
    flex-direction: column;
    gap: 6px;
    margin-bottom: 18px;
}

.form-group label {
    font-size: 13px;
    font-weight: 600;
    color: #334155;
}

.form-group label:after {
    content: ' *';
    color: #dc2626;
}

.form-group:last-child label:after {
    content: '';
}

.form-group:last-child .form-group label:after {
    content: ' *';
}

.form-input {
    padding: 10px 12px;
    border: 1px solid #cbd5e1;
    border-radius: 6px;
    font-size: 14px;
    color: #0f172a;
    outline: none;
    transition: border-color 0.2s, box-shadow 0.2s;
}

.form-input:focus {
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
}

.form-input.error {
    border-color: #dc2626;
}

.form-input.error:focus {
    border-color: #dc2626;
    box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.1);
}

.form-input.success {
    border-color: #22c55e;
}

.form-input.success:focus {
    border-color: #22c55e;
    box-shadow: 0 0 0 3px rgba(34, 197, 94, 0.1);
}

.error-message {
    color: #dc2626;
    font-size: 12px;
    margin-top: 2px;
    display: block;
}

.input-hint {
    font-size: 11px;
    color: #94a3b8;
    margin-top: 2px;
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
    position: sticky;
    bottom: 0;
    z-index: 1;
}

/* Responsividade */
@media (max-width: 1024px) {
    .kpi-grid {
        grid-template-columns: repeat(2, 1fr) !important;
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
    
    .grid-2 {
        grid-template-columns: 1fr !important;
    }
    
    .quick-actions {
        grid-template-columns: repeat(2, 1fr) !important;
    }
    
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
    
    .modal-box {
        max-width: 95%;
        margin: 12px;
    }
}

@media (max-width: 480px) {
    .kpi-grid {
        grid-template-columns: 1fr !important;
    }
    
    .quick-actions {
        grid-template-columns: 1fr !important;
    }
    
    .grid-2-form {
        grid-template-columns: 1fr !important;
    }
    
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
    
    .modal-header h2 {
        font-size: 16px;
    }
    
    .modal-body {
        padding: 16px;
    }
    
    .modal-footer {
        flex-direction: column;
    }
    
    .modal-footer .btn {
        width: 100%;
        justify-content: center;
    }
}
</style>