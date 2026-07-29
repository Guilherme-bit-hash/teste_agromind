<template>
  <div class="page-content-wrapper p-4">
    <header class="page-header">
      <div>
        <h1 class="page-title">
          Apuração Trimestral
        </h1>

        <p class="page-subtitle">
          Fluxo de verificação, cálculo e conclusão dos royalties
        </p>
      </div>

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

    <section class="card apuracao-card">
      <!-- Etapas -->
      <div class="steps-container">
        <div class="steps-line"></div>

        <div
          v-for="step in etapas"
          :key="step.id"
          class="step-item"
          :class="{
            active: etapaAtual === step.id,
            completed: etapaAtual > step.id,
          }"
        >
          <div class="step-icon">
            <i
              v-if="etapaAtual > step.id"
              class="fa-solid fa-check"
            ></i>

            <i
              v-else
              class="fa-solid"
              :class="step.icon"
            ></i>
          </div>

          <span>{{ step.label }}</span>
        </div>
      </div>

      <!-- Loading inicial -->
      <div
        v-if="carregando"
        class="loading-state"
      >
        <i class="fa-solid fa-spinner fa-spin"></i>

        <p>
          Carregando informações da apuração...
        </p>
      </div>

      <div
        v-else
        class="apuracao-content"
      >
        <!-- Etapa 1 -->
        <template v-if="etapaAtual === 1">
          <div class="content-icon">
            <i class="fa-solid fa-clock-rotate-left"></i>
          </div>

          <h2>
            Verificação Pré-Apuração
          </h2>

          <p class="cycle-description">
            Ciclo:
            <strong>{{ cicloLabel }}</strong>
          </p>

          <div class="period-navigation">
            <button
              type="button"
              class="period-button"
              title="Trimestre anterior"
              :disabled="verificandoImportacoes"
              @click="trimestreAnterior"
            >
              <i class="fa-solid fa-chevron-left"></i>
            </button>

            <div class="period-label">
              <span>{{ ordinalTrimestre }} Trimestre</span>
              <strong>{{ anoSelecionado }}</strong>
            </div>

            <button
              type="button"
              class="period-button"
              title="Próximo trimestre"
              :disabled="
                verificandoImportacoes ||
                periodoEhFuturo
              "
              @click="proximoTrimestre"
            >
              <i class="fa-solid fa-chevron-right"></i>
            </button>
          </div>

          <div class="progress-section">
            <div class="progress-header">
              <span>
                Importações concluídas
              </span>

              <strong>
                {{ totalImportacoesConcluidas }}/{{
                  totalImportacoesEsperadas
                }}
              </strong>
            </div>

            <div class="progress-track">
              <div
                class="progress-fill"
                :style="{
                  width: `${percentualImportacoes}%`,
                }"
              ></div>
            </div>

            <small>
              {{ percentualImportacoes }}% do trimestre importado
            </small>
          </div>

          <div class="months-list">
            <article
              v-for="mes in mesesDoCiclo"
              :key="mes.numero"
              class="month-card"
            >
              <div class="month-info">
                <span class="month-name">
                  {{ mes.label }}
                </span>

                <span
                  class="month-status"
                  :class="
                    mesCompleto(mes.numero)
                      ? 'complete'
                      : 'pending'
                  "
                >
                  <i
                    class="fa-solid"
                    :class="
                      mesCompleto(mes.numero)
                        ? 'fa-circle-check'
                        : 'fa-clock'
                    "
                  ></i>

                  {{
                    mesCompleto(mes.numero)
                      ? 'Completo'
                      : 'Pendente'
                  }}
                </span>
              </div>

              <div class="source-list">
                <span
                  v-for="fonte in fontes"
                  :key="fonte.valor"
                  class="source-badge"
                  :class="
                    importacaoConcluida(
                      mes.numero,
                      fonte.valor,
                    )
                      ? 'success'
                      : 'waiting'
                  "
                >
                  <i
                    class="fa-solid"
                    :class="
                      importacaoConcluida(
                        mes.numero,
                        fonte.valor,
                      )
                        ? 'fa-check'
                        : 'fa-hourglass-half'
                    "
                  ></i>

                  {{ fonte.label }}
                </span>
              </div>
            </article>
          </div>

          <div
            v-if="!todasImportacoesConcluidas"
            class="pending-notice"
          >
            <i class="fa-solid fa-triangle-exclamation"></i>

            <div>
              <strong>
                Existem importações pendentes
              </strong>

              <span>
                Finalize as importações MXM e Sinke de todos os
                meses do trimestre antes de iniciar o cálculo.
              </span>
            </div>
          </div>

          <div
            v-else
            class="pending-notice success-notice"
          >
            <i class="fa-solid fa-circle-check"></i>

            <div>
              <strong>
                Importações verificadas
              </strong>

              <span>
                Todos os arquivos necessários para
                {{ cicloLabel }} foram identificados.
              </span>
            </div>
          </div>

          <div class="actions">
            <button
              type="button"
              class="btn btn-outline"
              @click="irParaImportacoes"
            >
              <i class="fa-solid fa-file-import"></i>
              Ir para Importações
            </button>

            <button
              type="button"
              class="btn btn-primary"
              :disabled="
                verificandoImportacoes ||
                !todasImportacoesConcluidas
              "
              @click="verificarEProsseguir"
            >
              <i
                v-if="verificandoImportacoes"
                class="fa-solid fa-spinner fa-spin"
              ></i>

              <span>
                {{
                  verificandoImportacoes
                    ? 'Verificando...'
                    : 'Confirmar e Prosseguir'
                }}
              </span>

              <i
                v-if="!verificandoImportacoes"
                class="fa-solid fa-arrow-right"
              ></i>
            </button>
          </div>
        </template>

        <!-- Etapa 2 -->
        <template v-else-if="etapaAtual === 2">
          <div class="content-icon">
            <i class="fa-solid fa-calculator"></i>
          </div>

          <h2>
            Cálculo de Royalties
          </h2>

          <p class="cycle-description">
            As importações de
            <strong>{{ cicloLabel }}</strong>
            foram verificadas.
          </p>

          <div class="summary-grid">
            <article class="summary-card">
              <span>Importações</span>

              <strong>
                {{ totalImportacoesConcluidas }}
              </strong>

              <small>
                arquivos validados
              </small>
            </article>

            <article class="summary-card">
              <span>Apurações existentes</span>

              <strong>
                {{ totalApuracoes }}
              </strong>

              <small>
                registros do período
              </small>
            </article>

            <article class="summary-card">
              <span>Período</span>

              <strong>
                {{ trimestreSelecionado }}º
              </strong>

              <small>
                trimestre de {{ anoSelecionado }}
              </small>
            </article>
          </div>

          <div
            v-if="apuracaoDoPeriodo"
            class="apuracao-existente"
          >
            <div>
              <span>Apuração encontrada</span>

              <strong>
                {{
                  obterIdentificadorApuracao(
                    apuracaoDoPeriodo,
                  )
                }}
              </strong>
            </div>

            <span
              class="status-badge"
              :class="
                classeStatusApuracao(
                  apuracaoDoPeriodo,
                )
              "
            >
              {{
                textoStatusApuracao(
                  apuracaoDoPeriodo,
                )
              }}
            </span>
          </div>

          <div class="pending-notice neutral">
            <i class="fa-solid fa-circle-info"></i>

            <div>
              <strong>
                Cálculo consolidado
              </strong>

              <span>
                O sistema utilizará as vendas importadas, obras,
                autores, contratos e percentuais cadastrados para
                gerar os royalties do período.
              </span>
            </div>
          </div>

          <div class="actions">
            <button
              type="button"
              class="btn btn-outline"
              :disabled="calculandoRoyalties"
              @click="etapaAtual = 1"
            >
              <i class="fa-solid fa-arrow-left"></i>
              Voltar
            </button>

            <button
              type="button"
              class="btn btn-primary"
              :disabled="calculandoRoyalties"
              @click="calcularRoyalties"
            >
              <i
                class="fa-solid"
                :class="
                  calculandoRoyalties
                    ? 'fa-spinner fa-spin'
                    : 'fa-calculator'
                "
              ></i>

              {{
                calculandoRoyalties
                  ? 'Calculando...'
                  : 'Calcular Royalties'
              }}
            </button>
          </div>
        </template>

        <!-- Etapa 3 -->
        <template v-else-if="etapaAtual === 3">
          <div class="content-icon success">
            <i class="fa-solid fa-file-lines"></i>
          </div>

          <h2>
            Geração de Documentos
          </h2>

          <p class="cycle-description">
            Os royalties de
            <strong>{{ cicloLabel }}</strong>
            foram calculados.
          </p>

          <div class="result-grid">
            <article class="result-card">
              <span>Apuração</span>

              <strong>
                {{
                  obterIdentificadorApuracao(
                    apuracaoAtual,
                  )
                }}
              </strong>
            </article>

            <article class="result-card">
              <span>Status</span>

              <strong>
                {{
                  textoStatusApuracao(
                    apuracaoAtual,
                  )
                }}
              </strong>
            </article>

            <article class="result-card">
              <span>Royalties gerados</span>

              <strong>
                {{ totalRoyaltiesApuracao }}
              </strong>
            </article>

            <article class="result-card">
              <span>Valor final</span>

              <strong>
                {{
                  formatarMoeda(
                    valorFinalApuracao,
                  )
                }}
              </strong>
            </article>
          </div>

          <div class="pending-notice neutral">
            <i class="fa-solid fa-file-pdf"></i>

            <div>
              <strong>
                Documentos da apuração
              </strong>

              <span>
                A geração automática de demonstrativos e PDFs será
                liberada quando o endpoint de documentos estiver
                disponível no backend.
              </span>
            </div>
          </div>

          <div class="actions">
            <button
              type="button"
              class="btn btn-outline"
              :disabled="gerandoDocumentos"
              @click="etapaAtual = 2"
            >
              <i class="fa-solid fa-arrow-left"></i>
              Voltar
            </button>

            <button
              type="button"
              class="btn btn-primary"
              :disabled="gerandoDocumentos"
              @click="gerarDocumentos"
            >
              <i
                class="fa-solid"
                :class="
                  gerandoDocumentos
                    ? 'fa-spinner fa-spin'
                    : 'fa-file-arrow-down'
                "
              ></i>

              {{
                gerandoDocumentos
                  ? 'Preparando...'
                  : 'Prosseguir'
              }}
            </button>
          </div>
        </template>

        <!-- Etapa 4 -->
        <template v-else>
          <div class="content-icon success">
            <i class="fa-solid fa-building-columns"></i>
          </div>

          <h2>
            Envio para o Financeiro
          </h2>

          <p class="cycle-description">
            A apuração de
            <strong>{{ cicloLabel }}</strong>
            está pronta para seguir ao setor financeiro.
          </p>

          <div class="pending-notice success-notice">
            <i class="fa-solid fa-circle-check"></i>

            <div>
              <strong>
                Apuração concluída
              </strong>

              <span>
                Os royalties foram calculados e o período está
                disponível para acompanhamento e pagamento.
              </span>
            </div>
          </div>

          <div class="actions">
            <button
              type="button"
              class="btn btn-outline"
              :disabled="enviandoFinanceiro"
              @click="etapaAtual = 3"
            >
              <i class="fa-solid fa-arrow-left"></i>
              Voltar
            </button>

            <button
              type="button"
              class="btn btn-primary"
              :disabled="enviandoFinanceiro"
              @click="enviarFinanceiro"
            >
              <i
                class="fa-solid"
                :class="
                  enviandoFinanceiro
                    ? 'fa-spinner fa-spin'
                    : 'fa-paper-plane'
                "
              ></i>

              {{
                enviandoFinanceiro
                  ? 'Redirecionando...'
                  : 'Visualizar Royalties'
              }}
            </button>
          </div>
        </template>
      </div>
    </section>
  </div>
</template>

<script setup>
import {
  computed,
  onMounted,
  ref,
} from 'vue'

import { useRouter } from 'vue-router'
import api from '@/api.js'

const router = useRouter()

const carregando = ref(false)
const verificandoImportacoes = ref(false)
const calculandoRoyalties = ref(false)
const gerandoDocumentos = ref(false)
const enviandoFinanceiro = ref(false)

const mensagemSucesso = ref('')
const mensagemErro = ref('')

const importacoes = ref([])
const apuracoes = ref([])
const verificacaoBackend = ref(null)
const apuracaoAtual = ref(null)

const etapaAtual = ref(1)

const dataAtual = new Date()

const anoSelecionado = ref(
  dataAtual.getFullYear(),
)

const trimestreSelecionado = ref(
  Math.floor(dataAtual.getMonth() / 3) + 1,
)

const fontes = [
  {
    valor: 'mxm',
    label: 'MXM',
  },
  {
    valor: 'sinke',
    label: 'Sinke',
  },
]

const etapas = [
  {
    id: 1,
    label: 'Verificar Importações',
    icon: 'fa-file-arrow-up',
  },
  {
    id: 2,
    label: 'Calcular Royalties',
    icon: 'fa-calculator',
  },
  {
    id: 3,
    label: 'Gerar Documentos',
    icon: 'fa-file-lines',
  },
  {
    id: 4,
    label: 'Enviar Financeiro',
    icon: 'fa-building-columns',
  },
]

const nomesMeses = [
  'Jan',
  'Fev',
  'Mar',
  'Abr',
  'Mai',
  'Jun',
  'Jul',
  'Ago',
  'Set',
  'Out',
  'Nov',
  'Dez',
]

const ordinalTrimestre = computed(() => {
  return `${trimestreSelecionado.value}º`
})

const cicloLabel = computed(() => {
  return `${ordinalTrimestre.value} Trimestre ${anoSelecionado.value}`
})

const mesesDoCiclo = computed(() => {
  const primeiroMes =
    (trimestreSelecionado.value - 1) * 3 + 1

  return Array.from(
    {
      length: 3,
    },
    (_, indice) => {
      const numero = primeiroMes + indice

      return {
        numero,
        label: `${nomesMeses[numero - 1]}/${anoSelecionado.value}`,
      }
    },
  )
})

const totalImportacoesEsperadas = computed(() => {
  return mesesDoCiclo.value.length * fontes.length
})

const importacoesDoPeriodo = computed(() => {
  return importacoes.value.filter((importacao) => {
    const competencia =
      extrairCompetencia(importacao)

    if (!competencia) {
      return false
    }

    return (
      competencia.ano === anoSelecionado.value &&
      mesesDoCiclo.value.some(
        (mes) => mes.numero === competencia.mes,
      )
    )
  })
})

const totalImportacoesConcluidas = computed(() => {
  let total = 0

  mesesDoCiclo.value.forEach((mes) => {
    fontes.forEach((fonte) => {
      if (
        importacaoConcluida(
          mes.numero,
          fonte.valor,
        )
      ) {
        total += 1
      }
    })
  })

  return total
})

const percentualImportacoes = computed(() => {
  if (!totalImportacoesEsperadas.value) {
    return 0
  }

  return Math.round(
    (
      totalImportacoesConcluidas.value /
      totalImportacoesEsperadas.value
    ) * 100,
  )
})

const todasImportacoesConcluidas = computed(() => {
  const respostaBackend =
    verificacaoBackend.value

  const valorBackend =
    respostaBackend?.todas_concluidas ??
    respostaBackend?.completo ??
    respostaBackend?.pronto ??
    respostaBackend?.pode_calcular

  if (typeof valorBackend === 'boolean') {
    return valorBackend
  }

  return (
    totalImportacoesConcluidas.value ===
    totalImportacoesEsperadas.value
  )
})

const apuracoesDoPeriodo = computed(() => {
  return apuracoes.value.filter((apuracao) => {
    const periodo =
      extrairPeriodoApuracao(apuracao)

    return (
      periodo.ano === anoSelecionado.value &&
      periodo.trimestre ===
        trimestreSelecionado.value
    )
  })
})

const totalApuracoes = computed(() => {
  return apuracoesDoPeriodo.value.length
})

const apuracaoDoPeriodo = computed(() => {
  if (!apuracoesDoPeriodo.value.length) {
    return null
  }

  return [...apuracoesDoPeriodo.value].sort(
    (a, b) => {
      const dataA = new Date(
        a.updated_at ??
        a.created_at ??
        0,
      ).getTime()

      const dataB = new Date(
        b.updated_at ??
        b.created_at ??
        0,
      ).getTime()

      return dataB - dataA
    },
  )[0]
})

const totalRoyaltiesApuracao = computed(() => {
  const apuracao =
    apuracaoAtual.value ??
    apuracaoDoPeriodo.value

  if (!apuracao) {
    return 0
  }

  if (Array.isArray(apuracao.royalties)) {
    return apuracao.royalties.length
  }

  return Number(
    apuracao.total_royalties ??
    apuracao.quantidade_royalties ??
    apuracao.royalties_count ??
    0,
  )
})

const valorFinalApuracao = computed(() => {
  const apuracao =
    apuracaoAtual.value ??
    apuracaoDoPeriodo.value

  return Number(
    apuracao?.valor_final ??
    apuracao?.valor_total ??
    apuracao?.total_royalties ??
    apuracao?.valor_liquido ??
    0,
  )
})

const periodoEhFuturo = computed(() => {
  const anoAtual =
    dataAtual.getFullYear()

  const trimestreAtual =
    Math.floor(dataAtual.getMonth() / 3) + 1

  return (
    anoSelecionado.value > anoAtual ||
    (
      anoSelecionado.value === anoAtual &&
      trimestreSelecionado.value >=
        trimestreAtual
    )
  )
})

function normalizarTexto(valor) {
  return String(valor ?? '')
    .trim()
    .toLocaleLowerCase('pt-BR')
    .normalize('NFD')
    .replace(/[\u0300-\u036f]/g, '')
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

  if (Array.isArray(dados?.importacoes)) {
    return dados.importacoes
  }

  if (Array.isArray(dados?.apuracoes)) {
    return dados.apuracoes
  }

  if (Array.isArray(dados?.resultado)) {
    return dados.resultado
  }

  return []
}

function extrairDadosResposta(resposta) {
  return (
    resposta?.data?.data ??
    resposta?.data ??
    resposta ??
    {}
  )
}

function obterIdApuracao(apuracao) {
  return (
    apuracao?.id ??
    apuracao?.id_apuracoes ??
    apuracao?.id_apuracao ??
    null
  )
}

function obterIdentificadorApuracao(apuracao) {
  if (!apuracao) {
    return '—'
  }

  return (
    apuracao.protocolo ??
    apuracao.codigo ??
    `#${obterIdApuracao(apuracao) ?? '—'}`
  )
}

function extrairCompetencia(importacao) {
  const competencia =
    importacao?.competencia ??
    importacao?.data_referencia ??
    importacao?.data_importacao ??
    importacao?.created_at

  if (
    typeof competencia === 'string'
  ) {
    const correspondencia =
      competencia.match(/^(\d{4})-(\d{1,2})/)

    if (correspondencia) {
      return {
        ano: Number(correspondencia[1]),
        mes: Number(correspondencia[2]),
      }
    }

    const data = new Date(competencia)

    if (!Number.isNaN(data.getTime())) {
      return {
        ano: data.getFullYear(),
        mes: data.getMonth() + 1,
      }
    }
  }

  const ano = Number(
    importacao?.ano ??
    importacao?.ano_referencia ??
    importacao?.competencia_ano,
  )

  const mes = Number(
    importacao?.mes ??
    importacao?.mes_referencia ??
    importacao?.competencia_mes,
  )

  if (ano && mes) {
    return {
      ano,
      mes,
    }
  }

  return null
}

function extrairPeriodoApuracao(apuracao) {
  const ano = Number(
    apuracao?.ano ??
    apuracao?.ano_referencia ??
    apuracao?.competencia_ano ??
    0,
  )

  const trimestre = Number(
    apuracao?.trimestre ??
    apuracao?.trimestre_referencia ??
    apuracao?.numero_trimestre ??
    0,
  )

  if (ano && trimestre) {
    return {
      ano,
      trimestre,
    }
  }

  const inicio =
    apuracao?.data_inicio ??
    apuracao?.periodo_inicio ??
    apuracao?.inicio

  if (inicio) {
    const data = new Date(inicio)

    if (!Number.isNaN(data.getTime())) {
      return {
        ano: data.getFullYear(),
        trimestre:
          Math.floor(data.getMonth() / 3) + 1,
      }
    }
  }

  const competencia =
    apuracao?.competencia

  if (competencia) {
    const correspondencia = String(
      competencia,
    ).match(/^(\d{4})-(\d{1,2})/)

    if (correspondencia) {
      const mes =
        Number(correspondencia[2])

      return {
        ano: Number(correspondencia[1]),
        trimestre:
          Math.floor((mes - 1) / 3) + 1,
      }
    }
  }

  return {
    ano: 0,
    trimestre: 0,
  }
}

function obterOrigemImportacao(importacao) {
  const origem = normalizarTexto(
    importacao?.origem ??
    importacao?.sistema ??
    importacao?.fonte ??
    importacao?.tipo,
  )

  if (origem.includes('mxm')) {
    return 'mxm'
  }

  if (origem.includes('sinke')) {
    return 'sinke'
  }

  return origem
}

function obterStatusImportacao(importacao) {
  const status = normalizarTexto(
    importacao?.status ??
    importacao?.situacao ??
    importacao?.estado ??
    'pendente',
  )

  if (
    [
      'concluida',
      'processado',
      'processada',
      'sucesso',
      'finalizado',
      'finalizada',
    ].includes(status)
  ) {
    return 'concluido'
  }

  if (
    [
      'falha',
      'falhou',
      'rejeitado',
      'rejeitada',
    ].includes(status)
  ) {
    return 'erro'
  }

  return status
}

function importacaoConcluida(
  mes,
  origem,
) {
  return importacoesDoPeriodo.value.some(
    (importacao) => {
      const competencia =
        extrairCompetencia(importacao)

      return (
        competencia?.ano ===
          anoSelecionado.value &&
        competencia?.mes === mes &&
        obterOrigemImportacao(importacao) ===
          origem &&
        obterStatusImportacao(importacao) ===
          'concluido'
      )
    },
  )
}

function mesCompleto(mes) {
  return fontes.every((fonte) => {
    return importacaoConcluida(
      mes,
      fonte.valor,
    )
  })
}

function obterStatusApuracao(apuracao) {
  const status = normalizarTexto(
    apuracao?.status ??
    apuracao?.situacao ??
    apuracao?.estado ??
    'pendente',
  )

  if (
    [
      'concluida',
      'finalizado',
      'finalizada',
      'calculado',
      'calculada',
    ].includes(status)
  ) {
    return 'concluido'
  }

  if (
    [
      'cancelada',
      'cancelado',
    ].includes(status)
  ) {
    return 'cancelado'
  }

  if (
    [
      'falha',
      'falhou',
    ].includes(status)
  ) {
    return 'erro'
  }

  return status
}

function textoStatusApuracao(apuracao) {
  const status =
    obterStatusApuracao(apuracao)

  const textos = {
    pendente: 'Pendente',
    processando: 'Processando',
    calculando: 'Calculando',
    concluido: 'Concluída',
    cancelado: 'Cancelada',
    erro: 'Erro',
  }

  return textos[status] ?? status
}

function classeStatusApuracao(apuracao) {
  const status =
    obterStatusApuracao(apuracao)

  if (status === 'concluido') {
    return 'status-success'
  }

  if (
    status === 'processando' ||
    status === 'calculando'
  ) {
    return 'status-warning'
  }

  if (
    status === 'erro' ||
    status === 'cancelado'
  ) {
    return 'status-danger'
  }

  return 'status-neutral'
}

function montarPayloadPeriodo() {
  const primeiroMes =
    mesesDoCiclo.value[0].numero

  const ultimoMes =
    mesesDoCiclo.value[
      mesesDoCiclo.value.length - 1
    ].numero

  return {
    ano: anoSelecionado.value,
    trimestre:
      trimestreSelecionado.value,
    competencia_inicio:
      `${anoSelecionado.value}-${String(
        primeiroMes,
      ).padStart(2, '0')}`,
    competencia_fim:
      `${anoSelecionado.value}-${String(
        ultimoMes,
      ).padStart(2, '0')}`,
  }
}

async function carregarDados() {
  carregando.value = true
  limparMensagens()

  try {
    const [
      respostaImportacoes,
      respostaApuracoes,
    ] = await Promise.all([
      api.get('/importacoes'),
      api.get('/apuracoes'),
    ])

    importacoes.value =
      normalizarLista(respostaImportacoes)

    apuracoes.value =
      normalizarLista(respostaApuracoes)

    apuracaoAtual.value =
      apuracaoDoPeriodo.value

    await consultarVerificacaoBackend()
    definirEtapaInicial()
  } catch (erro) {
    tratarErro(
      erro,
      'Erro ao carregar os dados da apuração.',
    )
  } finally {
    carregando.value = false
  }
}

async function consultarVerificacaoBackend() {
  try {
    const resposta = await api.post(
      '/apuracoes/verificar-importacoes',
      montarPayloadPeriodo(),
    )

    verificacaoBackend.value =
      extrairDadosResposta(resposta)
  } catch {
    verificacaoBackend.value = null
  }
}

function definirEtapaInicial() {
  const apuracao =
    apuracaoDoPeriodo.value

  if (!apuracao) {
    etapaAtual.value = 1
    return
  }

  const status =
    obterStatusApuracao(apuracao)

  if (status === 'concluido') {
    apuracaoAtual.value = apuracao
    etapaAtual.value = 3
    return
  }

  if (
    status === 'processando' ||
    status === 'calculando'
  ) {
    apuracaoAtual.value = apuracao
    etapaAtual.value = 2
    return
  }

  etapaAtual.value =
    todasImportacoesConcluidas.value
      ? 2
      : 1
}

async function verificarEProsseguir() {
  verificandoImportacoes.value = true
  limparMensagens()

  try {
    const resposta = await api.post(
      '/apuracoes/verificar-importacoes',
      montarPayloadPeriodo(),
    )

    const dados =
      extrairDadosResposta(resposta)

    verificacaoBackend.value = dados

    const aprovado =
      dados?.todas_concluidas ??
      dados?.completo ??
      dados?.pronto ??
      dados?.pode_calcular ??
      todasImportacoesConcluidas.value

    if (!aprovado) {
      throw new Error(
        dados?.mensagem ??
        'Ainda existem importações pendentes no trimestre.',
      )
    }

    exibirSucesso(
      'Todas as importações do trimestre foram verificadas.',
    )

    etapaAtual.value = 2
  } catch (erro) {
    tratarErro(
      erro,
      'Não foi possível validar as importações.',
    )
  } finally {
    verificandoImportacoes.value = false
  }
}

async function calcularRoyalties() {
  const confirmou = window.confirm(
    `Deseja iniciar o cálculo de royalties de ${cicloLabel.value}?`,
  )

  if (!confirmou) {
    return
  }

  calculandoRoyalties.value = true
  limparMensagens()

  try {
    const resposta = await api.post(
      '/apuracoes/calcular',
      montarPayloadPeriodo(),
    )

    const dados =
      extrairDadosResposta(resposta)

    apuracaoAtual.value =
      dados?.apuracao ??
      dados?.data ??
      dados

    exibirSucesso(
      dados?.mensagem ??
      `Royalties de ${cicloLabel.value} calculados com sucesso.`,
    )

    await atualizarListas()

    apuracaoAtual.value =
      apuracaoDoPeriodo.value ??
      apuracaoAtual.value

    etapaAtual.value = 3
  } catch (erro) {
    tratarErro(
      erro,
      'Não foi possível calcular os royalties.',
    )
  } finally {
    calculandoRoyalties.value = false
  }
}

async function atualizarListas() {
  const [
    respostaImportacoes,
    respostaApuracoes,
  ] = await Promise.all([
    api.get('/importacoes'),
    api.get('/apuracoes'),
  ])

  importacoes.value =
    normalizarLista(respostaImportacoes)

  apuracoes.value =
    normalizarLista(respostaApuracoes)
}

async function gerarDocumentos() {
  gerandoDocumentos.value = true
  limparMensagens()

  try {
    await new Promise((resolve) => {
      window.setTimeout(resolve, 300)
    })

    exibirSucesso(
      'Apuração preparada para encaminhamento ao financeiro.',
    )

    etapaAtual.value = 4
  } finally {
    gerandoDocumentos.value = false
  }
}

async function enviarFinanceiro() {
  enviandoFinanceiro.value = true

  try {
    await router.push('/royalties')
  } catch {
    await router.push('/historico')
  } finally {
    enviandoFinanceiro.value = false
  }
}

async function trimestreAnterior() {
  if (trimestreSelecionado.value === 1) {
    trimestreSelecionado.value = 4
    anoSelecionado.value -= 1
  } else {
    trimestreSelecionado.value -= 1
  }

  await atualizarPeriodo()
}

async function proximoTrimestre() {
  if (periodoEhFuturo.value) {
    return
  }

  if (trimestreSelecionado.value === 4) {
    trimestreSelecionado.value = 1
    anoSelecionado.value += 1
  } else {
    trimestreSelecionado.value += 1
  }

  await atualizarPeriodo()
}

async function atualizarPeriodo() {
  verificacaoBackend.value = null
  apuracaoAtual.value = null
  etapaAtual.value = 1
  limparMensagens()

  await consultarVerificacaoBackend()

  apuracaoAtual.value =
    apuracaoDoPeriodo.value

  definirEtapaInicial()
}

function irParaImportacoes() {
  router.push('/importacoes')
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

function limparMensagens() {
  mensagemSucesso.value = ''
  mensagemErro.value = ''
}

function exibirSucesso(mensagem) {
  limparMensagens()
  mensagemSucesso.value = mensagem

  window.setTimeout(() => {
    mensagemSucesso.value = ''
  }, 5000)
}

function exibirErro(mensagem) {
  limparMensagens()
  mensagemErro.value = mensagem
}

function tratarErro(
  erro,
  mensagemPadrao,
) {
  console.error(erro)

  const errosValidacao =
    erro.response?.data?.errors

  let mensagemValidacao = ''

  if (
    errosValidacao &&
    typeof errosValidacao === 'object'
  ) {
    mensagemValidacao = Object.values(
      errosValidacao,
    )
      .flat()
      .join(' ')
  }

  exibirErro(
    mensagemValidacao ||
    erro.response?.data?.mensagem ||
    erro.response?.data?.message ||
    erro.message ||
    mensagemPadrao,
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

.apuracao-card {
  padding: 3rem 2rem;
}

.steps-container {
  position: relative;
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  margin-bottom: 4rem;
}

.steps-line {
  position: absolute;
  top: 20px;
  right: 10%;
  left: 10%;
  z-index: 1;
  height: 2px;
  background: var(--border);
}

.step-item {
  z-index: 2;
  display: flex;
  min-width: 150px;
  flex-direction: column;
  align-items: center;
  padding: 0 10px;
  background: var(--bg);
  color: var(--text-muted);
  text-align: center;
}

.step-icon {
  display: flex;
  width: 42px;
  height: 42px;
  align-items: center;
  justify-content: center;
  margin-bottom: 0.6rem;
  border: 2px solid transparent;
  border-radius: 50%;
  background: #f1f5f9;
  transition: 0.2s ease;
}

.step-item span {
  font-size: 0.88rem;
  font-weight: 500;
}

.step-item.active {
  color: var(--primary);
}

.step-item.active .step-icon {
  border-color: var(--primary);
  background: #eff6ff;
}

.step-item.completed {
  color: #15803d;
}

.step-item.completed .step-icon {
  border-color: #22c55e;
  background: #dcfce7;
}

.apuracao-content {
  max-width: 720px;
  margin: 0 auto;
  text-align: center;
}

.apuracao-content h2 {
  margin-bottom: 0.5rem;
  color: #0f172a;
  font-size: 1.35rem;
  font-weight: 600;
}

.content-icon {
  display: flex;
  width: 68px;
  height: 68px;
  align-items: center;
  justify-content: center;
  margin: 0 auto 1.5rem;
  border-radius: 14px;
  background: #eff6ff;
  color: var(--primary);
  font-size: 1.8rem;
}

.content-icon.success {
  background: #dcfce7;
  color: #15803d;
}

.cycle-description {
  margin-bottom: 2rem;
  color: var(--text-secondary);
}

.period-navigation {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 18px;
  margin-bottom: 2rem;
}

.period-button {
  width: 38px;
  height: 38px;
  border: 1px solid #cbd5e1;
  border-radius: 8px;
  background: #fff;
  color: #334155;
  cursor: pointer;
  transition: 0.2s ease;
}

.period-button:hover:not(:disabled) {
  border-color: var(--primary);
  color: var(--primary);
}

.period-button:disabled {
  cursor: not-allowed;
  opacity: 0.4;
}

.period-label {
  display: flex;
  min-width: 170px;
  flex-direction: column;
}

.period-label span {
  color: #64748b;
  font-size: 0.8rem;
}

.period-label strong {
  color: #0f172a;
  font-size: 1rem;
}

.progress-section {
  margin-bottom: 2rem;
  text-align: left;
}

.progress-header {
  display: flex;
  justify-content: space-between;
  margin-bottom: 0.6rem;
  font-size: 0.95rem;
  font-weight: 500;
}

.progress-track {
  overflow: hidden;
  width: 100%;
  height: 10px;
  border-radius: 999px;
  background: #e2e8f0;
}

.progress-fill {
  height: 100%;
  border-radius: inherit;
  background: var(--primary);
  transition: width 0.35s ease;
}

.progress-section small {
  display: block;
  margin-top: 0.5rem;
  color: var(--text-muted);
}

.months-list {
  display: flex;
  flex-direction: column;
  gap: 0.8rem;
  margin-bottom: 2rem;
}

.month-card {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 1rem;
  padding: 1.1rem 1.2rem;
  border: 1px solid var(--border);
  border-radius: 10px;
  background: #f8fafc;
  text-align: left;
}

.month-info {
  display: flex;
  min-width: 210px;
  align-items: center;
  gap: 1rem;
}

.month-name {
  min-width: 85px;
  font-size: 1rem;
  font-weight: 600;
}

.month-status {
  display: inline-flex;
  align-items: center;
  gap: 0.35rem;
  font-size: 0.78rem;
}

.month-status.complete {
  color: #15803d;
}

.month-status.pending {
  color: #a16207;
}

.source-list {
  display: flex;
  flex-wrap: wrap;
  justify-content: flex-end;
  gap: 0.55rem;
}

.source-badge {
  display: inline-flex;
  align-items: center;
  gap: 0.35rem;
  padding: 0.35rem 0.65rem;
  border-radius: 999px;
  font-size: 0.78rem;
  font-weight: 600;
}

.source-badge.success {
  background: #dcfce7;
  color: #166534;
}

.source-badge.waiting {
  background: #fef3c7;
  color: #92400e;
}

.pending-notice {
  display: flex;
  align-items: flex-start;
  gap: 0.8rem;
  margin-bottom: 2rem;
  padding: 1rem;
  border: 1px solid #fde68a;
  border-radius: 10px;
  background: #fffbeb;
  color: #92400e;
  text-align: left;
}

.pending-notice.neutral {
  border-color: #bfdbfe;
  background: #eff6ff;
  color: #1e40af;
}

.pending-notice.success-notice {
  border-color: #bbf7d0;
  background: #f0fdf4;
  color: #166534;
}

.pending-notice div {
  display: flex;
  flex-direction: column;
  gap: 0.2rem;
}

.pending-notice span {
  font-size: 0.88rem;
  line-height: 1.4;
}

.summary-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 1rem;
  margin-bottom: 2rem;
}

.summary-card {
  display: flex;
  flex-direction: column;
  padding: 1.2rem;
  border: 1px solid var(--border);
  border-radius: 10px;
  background: #f8fafc;
}

.summary-card span {
  color: var(--text-secondary);
  font-size: 0.82rem;
}

.summary-card strong {
  margin: 0.4rem 0;
  font-size: 1.6rem;
}

.summary-card small {
  color: var(--text-muted);
}

.apuracao-existente {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 16px;
  margin-bottom: 2rem;
  padding: 1rem;
  border: 1px solid #e2e8f0;
  border-radius: 10px;
  background: #f8fafc;
  text-align: left;
}

.apuracao-existente div {
  display: flex;
  flex-direction: column;
  gap: 3px;
}

.apuracao-existente div span {
  color: #64748b;
  font-size: 0.75rem;
}

.apuracao-existente div strong {
  color: #0f172a;
  font-size: 0.95rem;
}

.status-badge {
  padding: 0.35rem 0.65rem;
  border-radius: 999px;
  font-size: 0.75rem;
  font-weight: 600;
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

.result-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 1rem;
  margin-bottom: 2rem;
}

.result-card {
  padding: 1.1rem;
  border: 1px solid #e2e8f0;
  border-radius: 10px;
  background: #f8fafc;
  text-align: left;
}

.result-card span,
.result-card strong {
  display: block;
}

.result-card span {
  color: #64748b;
  font-size: 0.75rem;
}

.result-card strong {
  margin-top: 5px;
  color: #0f172a;
  font-size: 1rem;
}

.actions {
  display: flex;
  justify-content: center;
  gap: 1rem;
}

.btn:disabled {
  cursor: not-allowed;
  opacity: 0.55;
}

.loading-state {
  display: flex;
  min-height: 340px;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  color: var(--text-secondary);
}

.loading-state i {
  margin-bottom: 1rem;
  color: var(--primary);
  font-size: 2rem;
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

@media (max-width: 900px) {
  .apuracao-card {
    padding: 2rem 1rem;
  }

  .steps-container {
    overflow-x: auto;
    justify-content: flex-start;
    gap: 1rem;
    padding-bottom: 1rem;
  }

  .steps-line {
    display: none;
  }

  .step-item {
    min-width: 145px;
    border-radius: 10px;
  }

  .month-card {
    align-items: flex-start;
    flex-direction: column;
  }

  .month-info {
    width: 100%;
  }

  .source-list {
    justify-content: flex-start;
  }

  .summary-grid,
  .result-grid {
    grid-template-columns: 1fr;
  }
}

@media (max-width: 560px) {
  .page-header {
    align-items: stretch;
    flex-direction: column;
    gap: 1rem;
  }

  .page-header .btn {
    width: 100%;
  }

  .actions {
    flex-direction: column-reverse;
  }

  .actions .btn {
    width: 100%;
  }

  .month-info {
    min-width: 0;
    align-items: flex-start;
    flex-direction: column;
    gap: 0.3rem;
  }

  .apuracao-existente {
    align-items: flex-start;
    flex-direction: column;
  }
}
</style>