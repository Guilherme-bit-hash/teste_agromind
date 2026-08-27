<template>
  <div class="page-content-wrapper">
    <header class="page-header">
      <div>
        <h1 class="page-title">
          Royalties
        </h1>

        <p class="page-subtitle">
          Consulta dos valores calculados por autor, obra e período
        </p>
      </div>

      <div class="page-header-actions">
        <button
          type="button"
          class="btn btn-outline"
          :disabled="carregando"
          @click="carregarDados"
        >
          <i
            class="fa-solid"
            :class="
              carregando
                ? 'fa-spinner fa-spin'
                : 'fa-rotate'
            "
          ></i>

          Atualizar
        </button>
      </div>
    </header>

    <!-- Mensagens -->
    <div
      v-if="mensagemSucesso"
      class="alert alert-success"
    >
      <i class="fa-solid fa-circle-check"></i>

      <div>
        <strong>Operação concluída</strong>
        <span>{{ mensagemSucesso }}</span>
      </div>

      <button
        type="button"
        class="alert-close"
        @click="mensagemSucesso = ''"
      >
        <i class="fa-solid fa-xmark"></i>
      </button>
    </div>

    <div
      v-if="mensagemErro"
      class="alert alert-error"
    >
      <i class="fa-solid fa-circle-exclamation"></i>

      <div>
        <strong>Não foi possível concluir a operação</strong>
        <span>{{ mensagemErro }}</span>
      </div>

      <button
        type="button"
        class="alert-close"
        @click="mensagemErro = ''"
      >
        <i class="fa-solid fa-xmark"></i>
      </button>
    </div>

    <!-- Resumo -->
    <section class="summary-grid">
      <article class="card summary-card">
        <div class="summary-icon">
          <i class="fa-solid fa-file-invoice-dollar"></i>
        </div>

        <div>
          <span>Total de royalties</span>
          <strong>{{ resumo.totalRegistros }}</strong>
        </div>
      </article>

      <article class="card summary-card">
        <div class="summary-icon summary-icon-money">
          <i class="fa-solid fa-coins"></i>
        </div>

        <div>
          <span>Valor bruto</span>
          <strong>{{ formatarMoeda(resumo.valorBruto) }}</strong>
        </div>
      </article>

      <article class="card summary-card">
        <div class="summary-icon summary-icon-tax">
          <i class="fa-solid fa-percent"></i>
        </div>

        <div>
          <span>Impostos</span>
          <strong>{{ formatarMoeda(resumo.impostos) }}</strong>
        </div>
      </article>

      <article class="card summary-card">
        <div class="summary-icon summary-icon-success">
          <i class="fa-solid fa-sack-dollar"></i>
        </div>

        <div>
          <span>Valor final</span>
          <strong>{{ formatarMoeda(resumo.valorFinal) }}</strong>
        </div>
      </article>
    </section>

    <!-- Conteúdo -->
    <section class="card royalties-card">
      <div class="card-header">
        <div>
          <h2>
            <i class="fa-solid fa-list"></i>
            Royalties calculados
          </h2>

          <p>
            Histórico dos valores processados nas apurações
          </p>
        </div>

        <span class="result-count">
          {{ royaltiesFiltrados.length }}
          {{
            royaltiesFiltrados.length === 1
              ? 'registro'
              : 'registros'
          }}
        </span>
      </div>

      <!-- Filtros -->
      <div class="filters">
        <div class="search-bar">
          <i class="fa-solid fa-magnifying-glass"></i>

          <input
            v-model="busca"
            type="search"
            placeholder="Buscar por autor, obra, ISBN ou competência..."
          />
        </div>

        <select
          v-model="filtroStatus"
          class="filter-select"
        >
          <option value="todos">
            Todos os status
          </option>

          <option value="pendente">
            Pendente
          </option>

          <option value="pago">
            Pago
          </option>

          <option value="processando">
            Processando
          </option>

          <option value="cancelado">
            Cancelado
          </option>
        </select>

        <select
          v-model="filtroCompetencia"
          class="filter-select"
        >
          <option value="todas">
            Todas as competências
          </option>

          <option
            v-for="competencia in competenciasDisponiveis"
            :key="competencia"
            :value="competencia"
          >
            {{ formatarCompetencia(competencia) }}
          </option>
        </select>

        <button
          v-if="filtrosAtivos"
          type="button"
          class="btn btn-outline btn-sm"
          @click="limparFiltros"
        >
          <i class="fa-solid fa-filter-circle-xmark"></i>
          Limpar
        </button>
      </div>

      <!-- Tabela -->
      <div class="table-wrapper">
        <table>
          <thead>
            <tr>
              <th>Autor</th>
              <th>Obra</th>
              <th>Competência</th>
              <th>Qtd. vendida</th>
              <th>Vendas líquidas</th>
              <th>Percentual</th>
              <th>Valor bruto</th>
              <th>Impostos</th>
              <th>Valor final</th>
              <th>Status</th>
              <th>Ações</th>
            </tr>
          </thead>

          <tbody>
            <tr v-if="carregando">
              <td
                colspan="11"
                class="table-state"
              >
                <i class="fa-solid fa-spinner fa-spin"></i>
                Carregando royalties...
              </td>
            </tr>

            <tr v-else-if="erroCarregamento">
              <td
                colspan="11"
                class="table-state table-state-error"
              >
                <div class="state-content">
                  <i class="fa-solid fa-circle-exclamation"></i>

                  <span>{{ erroCarregamento }}</span>

                  <button
                    type="button"
                    class="btn btn-outline btn-sm"
                    @click="carregarDados"
                  >
                    Tentar novamente
                  </button>
                </div>
              </td>
            </tr>

            <tr v-else-if="royaltiesFiltrados.length === 0">
              <td
                colspan="11"
                class="table-state"
              >
                <div class="state-content">
                  <i class="fa-solid fa-file-invoice-dollar"></i>

                  <span>
                    Nenhum royalty encontrado.
                  </span>
                </div>
              </td>
            </tr>

            <tr
              v-for="royalty in royaltiesFiltrados"
              v-else
              :key="obterIdRoyalty(royalty)"
            >
              <td>
                <div class="entity-cell">
                  <div class="entity-icon">
                    <i class="fa-solid fa-user-pen"></i>
                  </div>

                  <div>
                    <strong>
                      {{ obterNomeAutor(royalty) }}
                    </strong>

                    <span>
                      {{ obterDocumentoAutor(royalty) }}
                    </span>
                  </div>
                </div>
              </td>

              <td>
                <div class="work-cell">
                  <strong>
                    {{ obterTituloObra(royalty) }}
                  </strong>

                  <span>
                    {{ obterIsbnObra(royalty) }}
                  </span>
                </div>
              </td>

              <td>
                {{ formatarCompetencia(royalty.competencia) }}
              </td>

              <td>
                {{
                  formatarNumero(
                    royalty.quantidade_vendida,
                  )
                }}
              </td>

              <td class="text-money">
                {{
                  formatarMoeda(
                    royalty.valor_liquido_vendas,
                  )
                }}
              </td>

              <td>
                {{
                  formatarPercentual(
                    royalty.percentual,
                  )
                }}
              </td>

              <td class="text-money">
                {{
                  formatarMoeda(
                    royalty.valor_bruto,
                  )
                }}
              </td>

              <td class="text-money text-tax">
                {{
                  formatarMoeda(
                    royalty.impostos,
                  )
                }}
              </td>

              <td class="text-money text-final">
                {{
                  formatarMoeda(
                    royalty.valor_final ??
                    royalty.valor_calculado,
                  )
                }}
              </td>

              <td>
                <span
                  class="status-badge"
                  :class="classeStatus(royalty)"
                >
                  <i :class="iconeStatus(royalty)"></i>

                  {{ textoStatus(royalty) }}
                </span>
              </td>

              <td>
                <div class="actions-group">
                  <button
                    type="button"
                    class="btn btn-outline btn-sm btn-icon"
                    title="Visualizar detalhes"
                    @click="abrirDetalhes(royalty)"
                  >
                    <i class="fa-solid fa-eye"></i>
                  </button>

                  <button
                    type="button"
                    class="btn btn-outline btn-sm btn-icon"
                    title="Visualizar memória de cálculo"
                    @click="abrirMemoriaCalculo(royalty)"
                  >
                    <i class="fa-solid fa-calculator"></i>
                  </button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </section>

    <!-- Modal de detalhes -->
    <div
      v-if="mostrarDetalhes"
      class="modal-overlay"
      @mousedown.self="fecharDetalhes"
    >
      <div class="modal-box">
        <div class="modal-header">
          <div>
            <h2>
              Detalhes do Royalty
            </h2>

            <p>
              {{ obterTituloObra(royaltySelecionado) }}
            </p>
          </div>

          <button
            type="button"
            class="close-btn"
            @click="fecharDetalhes"
          >
            <i class="fa-solid fa-xmark"></i>
          </button>
        </div>

        <div class="modal-body">
          <div class="details-grid">
            <div class="detail-item">
              <span>Autor</span>

              <strong>
                {{ obterNomeAutor(royaltySelecionado) }}
              </strong>
            </div>

            <div class="detail-item">
              <span>Obra</span>

              <strong>
                {{ obterTituloObra(royaltySelecionado) }}
              </strong>
            </div>

            <div class="detail-item">
              <span>Competência</span>

              <strong>
                {{
                  formatarCompetencia(
                    royaltySelecionado?.competencia,
                  )
                }}
              </strong>
            </div>

            <div class="detail-item">
              <span>Status</span>

              <strong>
                {{ textoStatus(royaltySelecionado) }}
              </strong>
            </div>

            <div class="detail-item">
              <span>Quantidade vendida</span>

              <strong>
                {{
                  formatarNumero(
                    royaltySelecionado?.quantidade_vendida,
                  )
                }}
              </strong>
            </div>

            <div class="detail-item">
              <span>Vendas líquidas</span>

              <strong>
                {{
                  formatarMoeda(
                    royaltySelecionado?.valor_liquido_vendas,
                  )
                }}
              </strong>
            </div>

            <div class="detail-item">
              <span>Percentual</span>

              <strong>
                {{
                  formatarPercentual(
                    royaltySelecionado?.percentual,
                  )
                }}
              </strong>
            </div>

            <div class="detail-item">
              <span>Valor calculado</span>

              <strong>
                {{
                  formatarMoeda(
                    royaltySelecionado?.valor_calculado,
                  )
                }}
              </strong>
            </div>

            <div class="detail-item">
              <span>Valor bruto</span>

              <strong>
                {{
                  formatarMoeda(
                    royaltySelecionado?.valor_bruto,
                  )
                }}
              </strong>
            </div>

            <div class="detail-item">
              <span>Impostos</span>

              <strong>
                {{
                  formatarMoeda(
                    royaltySelecionado?.impostos,
                  )
                }}
              </strong>
            </div>

            <div class="detail-item detail-full detail-highlight">
              <span>Valor final</span>

              <strong>
                {{
                  formatarMoeda(
                    royaltySelecionado?.valor_final ??
                    royaltySelecionado?.valor_calculado,
                  )
                }}
              </strong>
            </div>
          </div>
        </div>

        <div class="modal-footer">
          <button
            type="button"
            class="btn btn-outline"
            @click="fecharDetalhes"
          >
            Fechar
          </button>
        </div>
      </div>
    </div>

    <!-- Modal memória de cálculo -->
    <div
      v-if="mostrarMemoria"
      class="modal-overlay"
      @mousedown.self="fecharMemoriaCalculo"
    >
      <div class="modal-box modal-box-large">
        <div class="modal-header">
          <div>
            <h2>
              Memória de Cálculo
            </h2>

            <p>
              {{ obterTituloObra(royaltySelecionado) }}
            </p>
          </div>

          <button
            type="button"
            class="close-btn"
            @click="fecharMemoriaCalculo"
          >
            <i class="fa-solid fa-xmark"></i>
          </button>
        </div>

        <div class="modal-body">
          <div
            v-if="memoriaCalculoVazia"
            class="empty-memory"
          >
            <i class="fa-solid fa-calculator"></i>

            <span>
              Nenhuma memória de cálculo foi registrada.
            </span>
          </div>

          <div
            v-else-if="memoriaEhObjeto"
            class="memory-grid"
          >
            <div
              v-for="item in memoriaCalculoFormatada"
              :key="item.chave"
              class="memory-item"
            >
              <span>{{ item.rotulo }}</span>

              <strong>{{ item.valor }}</strong>
            </div>
          </div>

          <pre
            v-else
            class="memory-code"
          >{{ memoriaCalculoTexto }}</pre>
        </div>

        <div class="modal-footer">
          <button
            type="button"
            class="btn btn-outline"
            @click="fecharMemoriaCalculo"
          >
            Fechar
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import {
  computed,
  onMounted,
  ref,
} from 'vue'

import api from '@/api.js'

const royalties = ref([])

const carregando = ref(false)
const erroCarregamento = ref('')

const mensagemSucesso = ref('')
const mensagemErro = ref('')

const busca = ref('')
const filtroStatus = ref('todos')
const filtroCompetencia = ref('todas')

const mostrarDetalhes = ref(false)
const mostrarMemoria = ref(false)
const royaltySelecionado = ref(null)

const resumo = computed(() => {
  return royaltiesFiltrados.value.reduce(
    (acumulador, royalty) => {
      acumulador.totalRegistros += 1

      acumulador.valorBruto += Number(
        royalty.valor_bruto ?? 0,
      )

      acumulador.impostos += Number(
        royalty.impostos ?? 0,
      )

      acumulador.valorFinal += Number(
        royalty.valor_final ??
        royalty.valor_calculado ??
        0,
      )

      return acumulador
    },
    {
      totalRegistros: 0,
      valorBruto: 0,
      impostos: 0,
      valorFinal: 0,
    },
  )
})

const competenciasDisponiveis = computed(() => {
  const competencias = royalties.value
    .map((royalty) => royalty.competencia)
    .filter(Boolean)

  return [...new Set(competencias)].sort(
    (a, b) => String(b).localeCompare(String(a)),
  )
})

const royaltiesFiltrados = computed(() => {
  const termo = normalizarTexto(busca.value)

  return royalties.value.filter((royalty) => {
    const status = obterStatus(royalty)

    const correspondeStatus =
      filtroStatus.value === 'todos' ||
      filtroStatus.value === status

    const correspondeCompetencia =
      filtroCompetencia.value === 'todas' ||
      String(royalty.competencia) ===
        filtroCompetencia.value

    const camposBusca = [
      obterNomeAutor(royalty),
      obterDocumentoAutor(royalty),
      obterTituloObra(royalty),
      obterIsbnObra(royalty),
      royalty.competencia,
      royalty.status_pagamento,
    ]

    const correspondeBusca =
      !termo ||
      camposBusca.some((campo) => {
        return normalizarTexto(campo).includes(termo)
      })

    return (
      correspondeStatus &&
      correspondeCompetencia &&
      correspondeBusca
    )
  })
})

const filtrosAtivos = computed(() => {
  return (
    busca.value.trim() !== '' ||
    filtroStatus.value !== 'todos' ||
    filtroCompetencia.value !== 'todas'
  )
})

const memoriaCalculo = computed(() => {
  return royaltySelecionado.value?.memoria_calculo
})

const memoriaCalculoVazia = computed(() => {
  const memoria = memoriaCalculo.value

  if (
    memoria === null ||
    memoria === undefined ||
    memoria === ''
  ) {
    return true
  }

  if (
    Array.isArray(memoria) &&
    memoria.length === 0
  ) {
    return true
  }

  if (
    typeof memoria === 'object' &&
    !Array.isArray(memoria) &&
    Object.keys(memoria).length === 0
  ) {
    return true
  }

  return false
})

const memoriaEhObjeto = computed(() => {
  return (
    memoriaCalculo.value &&
    typeof memoriaCalculo.value === 'object' &&
    !Array.isArray(memoriaCalculo.value)
  )
})

const memoriaCalculoFormatada = computed(() => {
  if (!memoriaEhObjeto.value) {
    return []
  }

  return Object.entries(memoriaCalculo.value).map(
    ([chave, valor]) => {
      return {
        chave,
        rotulo: formatarRotulo(chave),
        valor: formatarValorMemoria(chave, valor),
      }
    },
  )
})

const memoriaCalculoTexto = computed(() => {
  const memoria = memoriaCalculo.value

  if (typeof memoria === 'string') {
    try {
      const convertido = JSON.parse(memoria)

      return JSON.stringify(
        convertido,
        null,
        2,
      )
    } catch {
      return memoria
    }
  }

  return JSON.stringify(
    memoria,
    null,
    2,
  )
})

async function carregarDados() {
  carregando.value = true
  erroCarregamento.value = ''
  limparMensagens()

  try {
    const resposta = await api.get('/royalties')

    royalties.value = normalizarLista(resposta)
  } catch (erro) {
    erroCarregamento.value =
      obterMensagemErro(
        erro,
        'Erro ao carregar os royalties.',
      )
  } finally {
    carregando.value = false
  }
}

function normalizarLista(resposta) {
  const dados =
    resposta?.data ??
    resposta

  if (Array.isArray(dados)) {
    return dados
  }

  if (Array.isArray(dados?.data)) {
    return dados.data
  }

  if (Array.isArray(dados?.royalties)) {
    return dados.royalties
  }

  if (Array.isArray(dados?.resultado)) {
    return dados.resultado
  }

  return []
}

function obterIdRoyalty(royalty) {
  return (
    royalty?.id ??
    royalty?.id_royalties ??
    royalty?.id_royalty
  )
}

function obterNomeAutor(royalty) {
  return (
    royalty?.autor?.nome ??
    royalty?.autor?.nome_completo ??
    royalty?.nome_autor ??
    royalty?.autor_nome ??
    'Autor não informado'
  )
}

function obterDocumentoAutor(royalty) {
  return (
    royalty?.autor?.cpf_cnpj ??
    royalty?.autor?.cpf ??
    royalty?.autor?.documento ??
    royalty?.cpf_autor ??
    ''
  )
}

function obterTituloObra(royalty) {
  return (
    royalty?.obra?.titulo ??
    royalty?.obra?.nome ??
    royalty?.titulo_obra ??
    royalty?.obra_titulo ??
    'Obra não informada'
  )
}

function obterIsbnObra(royalty) {
  return (
    royalty?.obra?.isbn ??
    royalty?.isbn ??
    royalty?.obra_isbn ??
    ''
  )
}

function obterStatus(royalty) {
  const status = normalizarTexto(
    royalty?.status_pagamento ??
    royalty?.status ??
    royalty?.situacao ??
    'pendente',
  )

  if (
    [
      'quitado',
      'quitada',
      'paga',
      'pago',
      'finalizado',
      'finalizada',
    ].includes(status)
  ) {
    return 'pago'
  }

  if (
    [
      'em processamento',
      'em_processamento',
      'calculando',
    ].includes(status)
  ) {
    return 'processando'
  }

  if (
    [
      'cancelada',
      'cancelado',
    ].includes(status)
  ) {
    return 'cancelado'
  }

  return status
}

function textoStatus(royalty) {
  const status = obterStatus(royalty)

  const textos = {
    pendente: 'Pendente',
    pago: 'Pago',
    processando: 'Processando',
    cancelado: 'Cancelado',
  }

  return textos[status] ?? status
}

function classeStatus(royalty) {
  const status = obterStatus(royalty)

  if (status === 'pago') {
    return 'status-success'
  }

  if (status === 'processando') {
    return 'status-warning'
  }

  if (status === 'cancelado') {
    return 'status-danger'
  }

  return 'status-neutral'
}

function iconeStatus(royalty) {
  const status = obterStatus(royalty)

  if (status === 'pago') {
    return 'fa-solid fa-circle-check'
  }

  if (status === 'processando') {
    return 'fa-solid fa-spinner fa-spin'
  }

  if (status === 'cancelado') {
    return 'fa-solid fa-circle-xmark'
  }

  return 'fa-solid fa-clock'
}

function abrirDetalhes(royalty) {
  royaltySelecionado.value = royalty
  mostrarDetalhes.value = true
}

function fecharDetalhes() {
  mostrarDetalhes.value = false
  royaltySelecionado.value = null
}

function abrirMemoriaCalculo(royalty) {
  royaltySelecionado.value = royalty
  mostrarMemoria.value = true
}

function fecharMemoriaCalculo() {
  mostrarMemoria.value = false
  royaltySelecionado.value = null
}

function limparFiltros() {
  busca.value = ''
  filtroStatus.value = 'todos'
  filtroCompetencia.value = 'todas'
}

function normalizarTexto(valor) {
  return String(valor ?? '')
    .trim()
    .toLocaleLowerCase('pt-BR')
    .normalize('NFD')
    .replace(/[\u0300-\u036f]/g, '')
}

function formatarCompetencia(competencia) {
  if (!competencia) {
    return '—'
  }

  const texto = String(competencia)
  const correspondencia =
    texto.match(/^(\d{4})-(\d{1,2})/)

  if (!correspondencia) {
    return texto
  }

  const ano = correspondencia[1]
  const mes = String(
    correspondencia[2],
  ).padStart(2, '0')

  return `${mes}/${ano}`
}

function formatarNumero(valor) {
  return Number(valor ?? 0).toLocaleString(
    'pt-BR',
  )
}

function formatarMoeda(valor) {
  return Number(valor ?? 0).toLocaleString(
    'pt-BR',
    {
      style: 'currency',
      currency: 'BRL',
    },
  )
}

function formatarPercentual(valor) {
  return `${Number(valor ?? 0).toLocaleString(
    'pt-BR',
    {
      minimumFractionDigits: 0,
      maximumFractionDigits: 2,
    },
  )}%`
}

function formatarRotulo(chave) {
  return String(chave)
    .replace(/_/g, ' ')
    .replace(/\b\w/g, (letra) => {
      return letra.toUpperCase()
    })
}

function formatarValorMemoria(
  chave,
  valor,
) {
  const chaveNormalizada =
    normalizarTexto(chave)

  if (
    chaveNormalizada.includes('valor') ||
    chaveNormalizada.includes('total') ||
    chaveNormalizada.includes('imposto')
  ) {
    return formatarMoeda(valor)
  }

  if (
    chaveNormalizada.includes('percentual') ||
    chaveNormalizada.includes('aliquota')
  ) {
    return formatarPercentual(valor)
  }

  if (typeof valor === 'object') {
    return JSON.stringify(valor)
  }

  return String(valor ?? '—')
}

function limparMensagens() {
  mensagemSucesso.value = ''
  mensagemErro.value = ''
}

function obterMensagemErro(
  erro,
  mensagemPadrao,
) {
  const errosValidacao =
    erro.response?.data?.errors

  if (
    errosValidacao &&
    typeof errosValidacao === 'object'
  ) {
    const mensagem = Object.values(
      errosValidacao,
    )
      .flat()
      .join(' ')

    if (mensagem) {
      return mensagem
    }
  }

  return (
    erro.response?.data?.mensagem ??
    erro.response?.data?.message ??
    erro.message ??
    mensagemPadrao
  )
}

onMounted(() => {
  carregarDados()
})
</script>

<style scoped>
.page-content-wrapper {
  width: 100%;
  min-width: 0;
  box-sizing: border-box;
}

.page-header {
  width: 100%;
  margin-bottom: 22px;
  display: flex;
  align-items: flex-start;
  justify-content: space-between;
  gap: 24px;
}

.page-header-actions {
  display: flex;
  gap: 10px;
  flex-shrink: 0;
}

.summary-grid {
  margin-bottom: 24px;
  display: grid;
  grid-template-columns: repeat(4, minmax(0, 1fr));
  gap: 16px;
}

.summary-card {
  padding: 18px;
  display: flex;
  align-items: center;
  gap: 13px;
}

.summary-icon {
  width: 42px;
  min-width: 42px;
  height: 42px;
  border-radius: 9px;
  display: flex;
  align-items: center;
  justify-content: center;
  background: #eff6ff;
  color: #2563eb;
}

.summary-icon-money {
  background: #f0fdf4;
  color: #16a34a;
}

.summary-icon-tax {
  background: #fff7ed;
  color: #ea580c;
}

.summary-icon-success {
  background: #ecfdf5;
  color: #059669;
}

.summary-card span,
.summary-card strong {
  display: block;
}

.summary-card span {
  color: #64748b;
  font-size: 11px;
}

.summary-card strong {
  margin-top: 4px;
  color: #0f172a;
  font-size: 18px;
}

.royalties-card {
  overflow: hidden;
}

.card-header {
  padding: 18px 20px;
  border-bottom: 1px solid #e2e8f0;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 18px;
}

.card-header h2 {
  margin: 0;
  color: #0f172a;
  font-size: 15px;
}

.card-header h2 i {
  margin-right: 7px;
  color: #2563eb;
}

.card-header p {
  margin: 4px 0 0;
  color: #64748b;
  font-size: 11px;
}

.result-count {
  padding: 6px 10px;
  border-radius: 999px;
  background: #f1f5f9;
  color: #475569;
  font-size: 11px;
  font-weight: 600;
}

.filters {
  padding: 14px 18px;
  border-bottom: 1px solid #e2e8f0;
  display: flex;
  align-items: center;
  gap: 12px;
}

.filters .search-bar {
  width: min(100%, 420px);
}

.filter-select {
  min-height: 38px;
  padding: 7px 11px;
  border: 1px solid #cbd5e1;
  border-radius: 7px;
  background: #fff;
  color: #334155;
  font-size: 12px;
  outline: none;
}

.table-wrapper {
  width: 100%;
  overflow-x: auto;
}

.table-wrapper table {
  min-width: 1450px;
}

.entity-cell {
  display: flex;
  align-items: center;
  gap: 10px;
}

.entity-icon {
  width: 34px;
  min-width: 34px;
  height: 34px;
  border-radius: 7px;
  display: flex;
  align-items: center;
  justify-content: center;
  background: #eff6ff;
  color: #2563eb;
}

.entity-cell strong,
.entity-cell span,
.work-cell strong,
.work-cell span {
  display: block;
}

.entity-cell strong,
.work-cell strong {
  color: #0f172a;
  font-size: 12px;
}

.entity-cell span,
.work-cell span {
  margin-top: 2px;
  color: #64748b;
  font-size: 10px;
}

.text-money {
  font-weight: 600;
  white-space: nowrap;
}

.text-tax {
  color: #c2410c;
}

.text-final {
  color: #15803d;
}

.status-badge {
  display: inline-flex;
  align-items: center;
  gap: 5px;
  padding: 5px 8px;
  border-radius: 999px;
  font-size: 10px;
  font-weight: 600;
  white-space: nowrap;
}

.status-success {
  background: #dcfce7;
  color: #166534;
}

.status-warning {
  background: #fef3c7;
  color: #92400e;
}

.status-danger {
  background: #fee2e2;
  color: #991b1b;
}

.status-neutral {
  background: #e2e8f0;
  color: #475569;
}

.actions-group {
  display: flex;
  gap: 6px;
}

.table-state {
  padding: 48px 20px;
  color: #64748b;
  text-align: center;
}

.table-state-error {
  color: #dc2626;
}

.state-content {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 11px;
}

.alert {
  display: flex;
  align-items: flex-start;
  gap: 0.8rem;
  margin-bottom: 1rem;
  padding: 1rem;
  border-radius: 10px;
}

.alert div {
  display: flex;
  flex: 1;
  flex-direction: column;
  gap: 0.2rem;
}

.alert span {
  font-size: 0.88rem;
}

.alert-error {
  border: 1px solid #fecaca;
  background: #fef2f2;
  color: #991b1b;
}

.alert-success {
  border: 1px solid #bbf7d0;
  background: #f0fdf4;
  color: #166534;
}

.alert-close {
  border: 0;
  background: transparent;
  color: inherit;
  cursor: pointer;
}

/* Modal */

.modal-overlay {
  position: fixed;
  inset: 0;
  z-index: 9999;
  padding: 20px;
  display: flex;
  align-items: center;
  justify-content: center;
  background: rgba(15, 23, 42, 0.62);
  backdrop-filter: blur(4px);
}

.modal-box {
  width: 100%;
  max-width: 620px;
  max-height: calc(100vh - 40px);
  overflow: hidden;
  border-radius: 12px;
  background: #fff;
  box-shadow: 0 24px 50px rgba(15, 23, 42, 0.2);
}

.modal-box-large {
  max-width: 760px;
}

.modal-header {
  padding: 20px 24px;
  border-bottom: 1px solid #e2e8f0;
  display: flex;
  justify-content: space-between;
  gap: 18px;
}

.modal-header h2 {
  margin: 0;
  color: #0f172a;
  font-size: 17px;
}

.modal-header p {
  margin: 4px 0 0;
  color: #64748b;
  font-size: 11px;
}

.close-btn {
  width: 32px;
  height: 32px;
  border: 0;
  border-radius: 7px;
  background: transparent;
  color: #94a3b8;
  cursor: pointer;
}

.modal-body {
  max-height: 65vh;
  padding: 24px;
  overflow-y: auto;
}

.details-grid {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 14px;
}

.detail-item {
  padding: 13px;
  border: 1px solid #e2e8f0;
  border-radius: 7px;
  background: #f8fafc;
}

.detail-item span,
.detail-item strong {
  display: block;
}

.detail-item span {
  color: #64748b;
  font-size: 10px;
  text-transform: uppercase;
}

.detail-item strong {
  margin-top: 4px;
  color: #0f172a;
  font-size: 13px;
}

.detail-full {
  grid-column: 1 / -1;
}

.detail-highlight {
  border-color: #bbf7d0;
  background: #f0fdf4;
}

.detail-highlight strong {
  color: #166534;
  font-size: 17px;
}

.modal-footer {
  padding: 15px 24px;
  border-top: 1px solid #e2e8f0;
  display: flex;
  justify-content: flex-end;
  background: #f8fafc;
}

.empty-memory {
  min-height: 220px;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  gap: 12px;
  color: #64748b;
}

.empty-memory i {
  font-size: 30px;
  color: #94a3b8;
}

.memory-grid {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 12px;
}

.memory-item {
  padding: 13px;
  border: 1px solid #e2e8f0;
  border-radius: 8px;
  background: #f8fafc;
}

.memory-item span,
.memory-item strong {
  display: block;
}

.memory-item span {
  color: #64748b;
  font-size: 10px;
  text-transform: uppercase;
}

.memory-item strong {
  margin-top: 5px;
  color: #0f172a;
  font-size: 13px;
}

.memory-code {
  margin: 0;
  padding: 16px;
  overflow-x: auto;
  border: 1px solid #e2e8f0;
  border-radius: 8px;
  background: #0f172a;
  color: #e2e8f0;
  font-family: monospace;
  font-size: 12px;
  line-height: 1.6;
  white-space: pre-wrap;
}

@media (max-width: 1050px) {
  .summary-grid {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }

  .filters {
    align-items: stretch;
    flex-wrap: wrap;
  }

  .filters .search-bar {
    width: 100%;
  }
}

@media (max-width: 700px) {
  .page-header,
  .card-header {
    align-items: stretch;
    flex-direction: column;
  }

  .page-header-actions,
  .page-header-actions .btn {
    width: 100%;
  }

  .summary-grid,
  .details-grid,
  .memory-grid {
    grid-template-columns: 1fr;
  }

  .detail-full {
    grid-column: auto;
  }

  .filter-select,
  .filters .btn {
    width: 100%;
  }
}

/* === RoyaltiesView - Responsividade === */
.table-wrapper table { min-width: 1200px !important; }

@media (max-width: 992px) {
  .summary-grid { grid-template-columns: repeat(2, 1fr) !important; }
}

@media (max-width: 768px) {
  .filters { flex-direction: column !important; }
  .filters .search-bar { width: 100% !important; }
  .filter-select { width: 100% !important; }
  .filters .btn { width: 100% !important; }
  .details-grid { grid-template-columns: 1fr !important; }
}

@media (max-width: 480px) {
  .summary-grid { grid-template-columns: 1fr !important; }
  .table-wrapper table { min-width: 800px !important; }
  .modal-box { max-width: 100% !important; margin: 8px !important; }
  .memory-grid { grid-template-columns: 1fr !important; }
}

</style>