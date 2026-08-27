<template>
  <div class="page-content-wrapper">
    <!-- Cabeçalho -->
    <div class="page-header">
      <div>
        <h1 class="page-title">Importar Vendas</h1>

        <p class="page-subtitle">
          Importação dos relatórios MXM e Sinke ·
          Ciclo: {{ cicloAtual }}
        </p>
      </div>

      <div class="page-header-actions">
        <button
          class="btn btn-outline"
          type="button"
          :disabled="loading"
          @click="carregarDados"
        >
          <i
            :class="
              loading
                ? 'fa-solid fa-spinner fa-spin'
                : 'fa-solid fa-rotate'
            "
          ></i>

          Atualizar
        </button>
      </div>
    </div>

    <!-- Mensagens -->
    <div
      v-if="mensagemSucesso"
      class="alert-success"
    >
      <i class="fa-solid fa-circle-check"></i>
      {{ mensagemSucesso }}
    </div>

    <div
      v-if="mensagemErro"
      class="alert-error"
    >
      <i class="fa-solid fa-circle-exclamation"></i>
      {{ mensagemErro }}
    </div>

    <!-- Fontes de dados -->
    <div class="sources-grid">
      <!-- MXM -->
      <section class="card source-card">
        <div class="source-header">
          <div class="source-identification">
            <div class="source-icon source-icon-mxm">
              <i class="fa-solid fa-database"></i>
            </div>

            <div>
              <div class="source-name">
                Sistema MXM
              </div>

              <div class="source-description">
                Integração automática ou arquivo XLSX
              </div>
            </div>
          </div>

          <span
            class="badge"
            :class="classeStatusIntegracao(statusIntegration)"
          >
            <i :class="iconeStatusIntegracao(statusIntegration)"></i>
            {{ textoStatusIntegracao(statusIntegration) }}
          </span>
        </div>

        <!-- Integração futura -->
        <div class="integration-box">
          <div class="integration-description">
            <div class="integration-title">
              <i class="fa-solid fa-plug"></i>
              Integração automática
            </div>
          </div>

          <button
            class="btn btn-primary"
            type="button"
            :disabled="sincronizandoMxm || !integracaoMxmDisponivel"
            @click="sincronizarMxm"
          >
            <i :class="sincronizandoMxm ? 'fa-solid fa-spinner fa-spin' : 'fa-solid fa-cloud-arrow-down'"></i>
            {{ sincronizandoMxm ? 'Sincronizando...' : 'Sincronizar MXM' }}
          </button>
        </div>

        <div class="integration-pending">
          <span>
            <i class="fa-solid fa-circle-info"></i>
            Exporte o relatório no MXM em formato CSV, mantendo a coluna Subtotal.
          </span>
        </div>

        <div class="divider">
          <span>ou envie manualmente</span>
        </div>

        <!-- Upload MXM -->
        <div
          class="upload-zone"
          :class="{
            dragging: arrastandoMxm,
            disabled: enviandoMxm,
          }"
          role="button"
          tabindex="0"
          @click="selecionarArquivoMxm"
          @keydown.enter="selecionarArquivoMxm"
          @keydown.space.prevent="selecionarArquivoMxm"
          @dragenter.prevent="arrastandoMxm = true"
          @dragover.prevent="arrastandoMxm = true"
          @dragleave.prevent="arrastandoMxm = false"
          @drop.prevent="receberArquivoMxm"
        >
          <i
            :class="
              enviandoMxm
                ? 'fa-solid fa-spinner fa-spin upload-main-icon'
                : 'fa-solid fa-file-excel upload-main-icon upload-icon-excel'
            "
          ></i>

          <div class="upload-title">
            {{
              enviandoMxm
                ? 'Enviando arquivo...'
                : 'Clique ou arraste o arquivo MXM'
            }}
          </div>

          <div class="upload-description">
            Formato aceito: XLSX · Máximo: 20 MB
          </div>

          <div class="upload-columns">
            Colunas esperadas: ISBN, Qtd, Valor e TipoOp
          </div>
        </div>

        <input
          ref="inputMxm"
          type="file"
          accept=".xlsx,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet"
          hidden
          @change="arquivoMxmSelecionado"
        />

        <div
          v-if="arquivoMxm"
          class="selected-file"
        >
          <i class="fa-solid fa-file-excel"></i>

          <div class="selected-file-info">
            <strong>{{ arquivoMxm.name }}</strong>
            <span>{{ formatarTamanho(arquivoMxm.size) }}</span>
          </div>

          <button
            class="remove-file"
            type="button"
            title="Remover arquivo"
            :disabled="enviandoMxm"
            @click.stop="limparArquivoMxm"
          >
            <i class="fa-solid fa-xmark"></i>
          </button>
        </div>

        <button
          v-if="arquivoMxm"
          class="btn btn-primary source-submit"
          type="button"
          :disabled="enviandoMxm"
          @click="enviarArquivoMxm"
        >
          <i
            :class="
              enviandoMxm
                ? 'fa-solid fa-spinner fa-spin'
                : 'fa-solid fa-cloud-arrow-up'
            "
          ></i>

          {{
            enviandoMxm
              ? 'Enviando...'
              : 'Enviar relatório MXM'
          }}
        </button>
      </section>

      <!-- Sinke -->
      <section class="card source-card">
        <div class="source-header">
          <div class="source-identification">
            <div class="source-icon source-icon-sinke">
              <i class="fa-solid fa-server"></i>
            </div>

            <div>
              <div class="source-name">
                Sistema Sinke
              </div>

              <div class="source-description">
                Importação de relatório CSV
              </div>
            </div>
          </div>

          <span class="badge badge-success">
            <i class="fa-solid fa-check"></i>
            Disponível
          </span>
        </div>

        <div class="integration-box">
          <div class="integration-description">
            <div class="integration-title">
              <i class="fa-solid fa-plug"></i>
              Integração automática
            </div>
          </div>

          <button
            class="btn btn-primary"
            type="button"
            :disabled="sincronizandoSinke || !integracaoSinkeDisponivel"
            @click="sincronizarSinke"
          >
            <i :class="sincronizandoSinke ? 'fa-solid fa-spinner fa-spin' : 'fa-solid fa-cloud-arrow-down'"></i>
            {{ sincronizandoSinke ? 'Sincronizando...' : 'Sincronizar Sinke' }}
          </button>
        </div>

        <div class="integration-pending">
          <span>
            <i class="fa-solid fa-circle-info"></i>
            Exporte o relatório no Sinke em formato CSV,
            mantendo a coluna <strong>Subtotal</strong>.
          </span>
        </div>

        <div class="divider">
          <span>ou envie manualmente</span>
        </div>

        <div
          class="upload-zone upload-zone-sinke"
          :class="{
            dragging: arrastandoSinke,
            disabled: enviandoSinke,
          }"
          role="button"
          tabindex="0"
          @click="selecionarArquivoSinke"
          @keydown.enter="selecionarArquivoSinke"
          @keydown.space.prevent="selecionarArquivoSinke"
          @dragenter.prevent="arrastandoSinke = true"
          @dragover.prevent="arrastandoSinke = true"
          @dragleave.prevent="arrastandoSinke = false"
          @drop.prevent="receberArquivoSinke"
        >
          <i
            :class="
              enviandoSinke
                ? 'fa-solid fa-spinner fa-spin upload-main-icon'
                : 'fa-solid fa-file-csv upload-main-icon upload-icon-csv'
            "
          ></i>

          <div class="upload-title">
            {{
              enviandoSinke
                ? 'Enviando arquivo...'
                : 'Clique ou arraste o arquivo Sinke'
            }}
          </div>

          <div class="upload-description">
            Formato aceito: CSV · Máximo: 20 MB
          </div>

          <div class="upload-columns">
            Coluna obrigatória: Subtotal
          </div>
        </div>

        <input
          ref="inputSinke"
          type="file"
          accept=".csv,text/csv"
          hidden
          @change="arquivoSinkeSelecionado"
        />

        <div
          v-if="arquivoSinke"
          class="selected-file selected-file-sinke"
        >
          <i class="fa-solid fa-file-csv"></i>

          <div class="selected-file-info">
            <strong>{{ arquivoSinke.name }}</strong>
            <span>{{ formatarTamanho(arquivoSinke.size) }}</span>
          </div>

          <button
            class="remove-file"
            type="button"
            title="Remover arquivo"
            :disabled="enviandoSinke"
            @click.stop="limparArquivoSinke"
          >
            <i class="fa-solid fa-xmark"></i>
          </button>
        </div>

        <button
          v-if="arquivoSinke"
          class="btn btn-primary source-submit"
          type="button"
          :disabled="enviandoSinke"
          @click="enviarArquivoSinke"
        >
          <i
            :class="
              enviandoSinke
                ? 'fa-solid fa-spinner fa-spin'
                : 'fa-solid fa-cloud-arrow-up'
            "
          ></i>

          {{
            enviandoSinke
              ? 'Enviando...'
              : 'Enviar relatório Sinke'
          }}
        </button>
      </section>
    </div>

    <!-- Resumo -->
    <div class="summary-grid">
      <div class="card summary-card">
        <div class="summary-icon">
          <i class="fa-solid fa-file-import"></i>
        </div>

        <div>
          <span>Total de importações</span>
          <strong>{{ resumo.total }}</strong>
        </div>
      </div>

      <div class="card summary-card">
        <div class="summary-icon summary-icon-success">
          <i class="fa-solid fa-circle-check"></i>
        </div>

        <div>
          <span>Concluídas</span>
          <strong>{{ resumo.concluidas }}</strong>
        </div>
      </div>

      <div class="card summary-card">
        <div class="summary-icon summary-icon-warning">
          <i class="fa-solid fa-clock"></i>
        </div>

        <div>
          <span>Em processamento</span>
          <strong>{{ resumo.processando }}</strong>
        </div>
      </div>

      <div class="card summary-card">
        <div class="summary-icon summary-icon-error">
          <i class="fa-solid fa-triangle-exclamation"></i>
        </div>

        <div>
          <span>Com erro</span>
          <strong>{{ resumo.erros }}</strong>
        </div>
      </div>
    </div>

    <!-- Histórico -->
    <div class="card">
      <div class="history-header">
        <div>
          <h3>
            <i class="fa-solid fa-list-check"></i>
            Importações realizadas
          </h3>

          <p>
            Histórico dos relatórios enviados e processados
          </p>
        </div>

        <div class="calculation-status">
          <span
            class="badge"
            :class="
              cicloProntoParaCalculo
                ? 'badge-success'
                : 'badge-warning'
            "
          >
            <i
              :class="
                cicloProntoParaCalculo
                  ? 'fa-solid fa-check-double'
                  : 'fa-solid fa-clock'
              "
            ></i>

            {{
              cicloProntoParaCalculo
                ? 'Ciclo pronto para calcular'
                : 'Aguardando importações'
            }}
          </span>

          <button
            class="btn btn-primary"
            type="button"
            :disabled="
              !cicloProntoParaCalculo ||
              calculandoRoyalties
            "
            @click="calcularRoyalties"
          >
            <i
              :class="
                calculandoRoyalties
                  ? 'fa-solid fa-spinner fa-spin'
                  : 'fa-solid fa-calculator'
              "
            ></i>

            {{
              calculandoRoyalties
                ? 'Calculando...'
                : 'Calcular royalties'
            }}
          </button>
        </div>
      </div>

      <!-- Filtros -->
      <div class="history-filters " >
        <input v-model="filtroData" type="date" class="filter-select"/>

        <div class="search-bar">
          <i class="fa-solid fa-magnifying-glass"></i>

          <input
            v-model="busca"
            type="search"
            placeholder="Buscar por arquivo ou protocolo..."
          />
        </div>

        <div class="filter-chips">
          <button
            class="filter-chip"
            :class="{ active: filtroOrigem === 'todas' }"
            type="button"
            @click="filtroOrigem = 'todas'"
          >
            Todas
          </button>

          <button
            class="filter-chip"
            :class="{ active: filtroOrigem === 'mxm' }"
            type="button"
            @click="filtroOrigem = 'mxm'"
          >
            MXM
          </button>

          <button
            class="filter-chip"
            :class="{ active: filtroOrigem === 'sinke' }"
            type="button"
            @click="filtroOrigem = 'sinke'"
          >
            Sinke
          </button>
        </div>

        <select
          v-model="filtroStatus"
          class="filter-select"
        >
          <option value="todos">
            Todos os status
          </option>

          <option value="concluido">
            Concluído
          </option>

          <option value="processando">
            Processando
          </option>

          <option value="pendente">
            Pendente
          </option>

          <option value="erro">
            Erro
          </option>
        </select>
      </div>

      <div class="table-wrapper">
        <table>
          <thead>
            <tr>
              <th>Arquivo</th>
              <th>Origem</th>
              <th>Competência</th>
              <th>Registros</th>
              <th>Valor importado</th>
              <th>Data do envio</th>
              <th>Status</th>
              <th>Ações</th>
            </tr>
          </thead>

          <tbody>
            <tr v-if="loading">
              <td
                colspan="8"
                class="table-state"
              >
                <i class="fa-solid fa-spinner fa-spin"></i>
                Carregando importações...
              </td>
            </tr>

            <tr v-else-if="error">
              <td
                colspan="8"
                class="table-state text-danger"
              >
                <div class="state-content">
                  <i class="fa-solid fa-circle-exclamation"></i>

                  <span>{{ error }}</span>

                  <button
                    class="btn btn-outline btn-sm"
                    type="button"
                    @click="carregarDados"
                  >
                    Tentar novamente
                  </button>
                </div>
              </td>
            </tr>

            <tr v-else-if="importacoesFiltradas.length === 0">
              <td
                colspan="8"
                class="table-state"
              >
                <div class="state-content">
                  <i class="fa-solid fa-file-import"></i>

                  <span>
                    Nenhuma importação encontrada.
                  </span>
                </div>
              </td>
            </tr>

            <tr
              v-for="importacao in importacoesFiltradas"
              v-else
              :key="obterIdImportacao(importacao)"
            >
              <td>
                <div class="file-cell">
                  <div
                    class="file-origin-icon"
                    :class="
                      obterOrigem(importacao) === 'mxm'
                        ? 'file-origin-mxm'
                        : 'file-origin-sinke'
                    "
                  >
                    <i
                      :class="
                        obterOrigem(importacao) === 'mxm'
                          ? 'fa-solid fa-file-excel'
                          : 'fa-solid fa-file-csv'
                      "
                    ></i>
                  </div>

                  <div class="file-information">
                    <strong>
                      {{ obterNomeArquivo(importacao) }}
                    </strong>

                    <span>
                      {{
                        importacao.protocolo ||
                        importacao.hash ||
                        `ID ${obterIdImportacao(importacao)}`
                      }}
                    </span>
                  </div>
                </div>
              </td>

              <td>
                <span
                  class="badge"
                  :class="
                    obterOrigem(importacao) === 'mxm'
                      ? 'badge-primary'
                      : 'badge-warning'
                  "
                >
                  {{ obterOrigem(importacao).toUpperCase() }}
                </span>
              </td>

              <td>
                {{ formatarCompetencia(importacao) }}
              </td>

              <td>
                {{
                  Number(
                    importacao.total_registros ??
                    importacao.registros ??
                    0,
                  ).toLocaleString('pt-BR')
                }}
              </td>

              <td class="text-money">
                {{
                  formatarMoeda(
                    importacao.valor_total ??
                    importacao.total_importado ??
                    0,
                  )
                }}
              </td>

              <td>
                {{ formatarDataHora(importacao.created_at) }}
              </td>

              <td>
                <span
                  class="badge"
                  :class="classeStatusImportacao(importacao)"
                >
                  <i :class="iconeStatusImportacao(importacao)"></i>
                  {{ textoStatusImportacao(importacao) }}
                </span>

                <div
                  v-if="importacao.mensagem_erro"
                  class="status-error-message"
                  :title="importacao.mensagem_erro"
                >
                  {{ importacao.mensagem_erro }}
                </div>
              </td>

              <td>
                <div class="actions-group">
                  <button
                    class="btn btn-outline btn-sm btn-icon"
                    type="button"
                    title="Visualizar detalhes"
                    @click="abrirDetalhes(importacao)"
                  >
                    <i class="fa-solid fa-eye"></i>
                  </button>

                  <button
                    v-if="importacaoTemErros(importacao)"
                    class="btn btn-outline btn-sm btn-icon"
                    type="button"
                    title="Baixar relatório de erros"
                    @click="baixarRelatorioErros(importacao)"
                  >
                    <i class="fa-solid fa-file-arrow-down"></i>
                  </button>

                  <button
                    v-if="podeReprocessar(importacao)"
                    class="btn btn-outline btn-sm btn-icon"
                    type="button"
                    title="Reprocessar importação"
                    :disabled="
                      reprocessandoId ===
                      obterIdImportacao(importacao)
                    "
                    @click="reprocessarImportacao(importacao)"
                  >
                    <i
                      :class="
                        reprocessandoId ===
                        obterIdImportacao(importacao)
                          ? 'fa-solid fa-spinner fa-spin'
                          : 'fa-solid fa-rotate'
                      "
                    ></i>
                  </button>

                  <button
                    class="btn btn-outline btn-sm btn-icon action-delete"
                    type="button"
                    title="Excluir importação"
                    @click="excluirImportacao(importacao)"
                  >
                    <i class="fa-solid fa-trash"></i>
                  </button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Detalhes -->
    <div
      v-if="mostrarDetalhes"
      class="modal-overlay"
      @mousedown.self="fecharDetalhes"
    >
      <div class="modal-box">
        <div class="modal-header">
          <div>
            <h2>Detalhes da Importação</h2>

            <p>
              {{ obterNomeArquivo(importacaoSelecionada) }}
            </p>
          </div>

          <button
            class="close-btn"
            type="button"
            @click="fecharDetalhes"
          >
            <i class="fa-solid fa-xmark"></i>
          </button>
        </div>

        <div class="modal-body">
          <div class="details-grid">
            <div class="detail-item">
              <span>Origem</span>
              <strong>
                {{
                  obterOrigem(
                    importacaoSelecionada,
                  ).toUpperCase()
                }}
              </strong>
            </div>

            <div class="detail-item">
              <span>Status</span>
              <strong>
                {{ textoStatusImportacao(importacaoSelecionada) }}
              </strong>
            </div>

            <div class="detail-item">
              <span>Competência</span>
              <strong>
                {{ formatarCompetencia(importacaoSelecionada) }}
              </strong>
            </div>

            <div class="detail-item">
              <span>Registros recebidos</span>
              <strong>
                {{
                  importacaoSelecionada?.total_registros ??
                  importacaoSelecionada?.registros ??
                  0
                }}
              </strong>
            </div>

            <div class="detail-item">
              <span>Registros válidos</span>
              <strong>
                {{
                  importacaoSelecionada?.registros_validos ??
                  0
                }}
              </strong>
            </div>

            <div class="detail-item">
              <span>Registros rejeitados</span>
              <strong>
                {{
                  importacaoSelecionada?.registros_rejeitados ??
                  0
                }}
              </strong>
            </div>

            <div class="detail-item detail-full">
              <span>Valor total importado</span>
              <strong>
                {{
                  formatarMoeda(
                    importacaoSelecionada?.valor_total ??
                    importacaoSelecionada?.total_importado ??
                    0,
                  )
                }}
              </strong>
            </div>

            <div
              v-if="importacaoSelecionada?.mensagem_erro"
              class="detail-error detail-full"
            >
              <span>Erro identificado</span>

              <p>
                {{ importacaoSelecionada.mensagem_erro }}
              </p>
            </div>
          </div>
        </div>

        <div class="modal-footer">
          <button
            class="btn btn-outline"
            type="button"
            @click="fecharDetalhes"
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

import importacoesService from '@/services/importacoesService.js'

const TAMANHO_MAXIMO = 20 * 1024 * 1024

const importacoes = ref([])
const statusIntegracoes = ref({})

const loading = ref(false)
const error = ref(null)

const enviandoMxm = ref(false)
const enviandoSinke = ref(false)
const sincronizandoMxm = ref(false)
const sincronizandoSinke = ref(false)
const calculandoRoyalties = ref(false)

const reprocessandoId = ref(null)

const arquivoMxm = ref(null)
const arquivoSinke = ref(null)

const inputMxm = ref(null)
const inputSinke = ref(null)

const arrastandoMxm = ref(false)
const arrastandoSinke = ref(false)

const busca = ref('')
const filtroData = ref('')
const filtroOrigem = ref('todas')
const filtroStatus = ref('todos')

const mensagemSucesso = ref('')
const mensagemErro = ref('')

const mostrarDetalhes = ref(false)
const importacaoSelecionada = ref(null)

const dataAtual = new Date()

const trimestre = Math.ceil(
  (dataAtual.getMonth() + 1) / 3,
)

const cicloAtual =
  `${trimestre}º Trimestre ${dataAtual.getFullYear()}`

const obterIdImportacao = (importacao) => {
  return (
    importacao?.id ??
    importacao?.id_importacoes ??
    importacao?.id_importacao
  )
}

const normalizarLista = (resposta) => {
  if (Array.isArray(resposta)) {
    return resposta
  }

  if (Array.isArray(resposta?.data)) {
    return resposta.data
  }

  if (Array.isArray(resposta?.importacoes)) {
    return resposta.importacoes
  }

  if (Array.isArray(resposta?.data?.data)) {
    return resposta.data.data
  }

  return []
}

const statusIntegration = computed(() => {
  return (
    statusIntegracoes.value?.mxm?.status ??
    statusIntegracoes.value?.sinke_status ??
    'aguardando_configuracao'
  )
})

const integracaoMxmDisponivel = computed(() => {
  return (
    statusIntegration.value === 'conectado' ||
    statusIntegration.value === 'disponivel' ||
    statusIntegration.value === 'ativo'
  )
})

const integracaoSinkeDisponivel = computed(() => {
  return (
    statusIntegration.value === 'conectado' ||
    statusIntegration.value === 'disponivel' ||
    statusIntegration.value === 'ativo'
  )
})

const resumo = computed(() => {
  const resultado = {
    total: importacoes.value.length,
    concluidas: 0,
    processando: 0,
    erros: 0,
  }

  importacoes.value.forEach((importacao) => {
    const status = obterStatusImportacao(importacao)

    if (status === 'concluido') {
      resultado.concluidas += 1
    } else if (
      status === 'processando' ||
      status === 'pendente'
    ) {
      resultado.processando += 1
    } else if (status === 'erro') {
      resultado.erros += 1
    }
  })

  return resultado
})

const cicloProntoParaCalculo = computed(() => {
  const importacoesConcluidas =
    importacoes.value.filter((importacao) => {
      return obterStatusImportacao(importacao) === 'concluido'
    })

  const possuiMxm = importacoesConcluidas.some((importacao) => {
    return obterOrigem(importacao) === 'mxm'
  })

  const possuiSinke = importacoesConcluidas.some((importacao) => {
    return obterOrigem(importacao) === 'sinke'
  })

  return possuiMxm && possuiSinke
})

const importacoesFiltradas = computed(() => {
  const termo = busca.value
    .trim()
    .toLocaleLowerCase('pt-BR')

  return importacoes.value.filter((importacao) => {
    const origem = obterOrigem(importacao)
    const status = obterStatusImportacao(importacao)

    const correspondeOrigem =
      filtroOrigem.value === 'todas' ||
      filtroOrigem.value === origem

    const correspondeStatus =
      filtroStatus.value === 'todos' ||
      filtroStatus.value === status

    const correspondeBusca =
      !termo ||
      obterNomeArquivo(importacao)
        .toLocaleLowerCase('pt-BR')
        .includes(termo) ||
      String(importacao.protocolo ?? '')
        .toLocaleLowerCase('pt-BR')
        .includes(termo) ||
      String(importacao.hash ?? '')
        .toLocaleLowerCase('pt-BR')
        .includes(termo)

        const correspondeData =
      !filtroData.value ||
      String(importacao.created_at ?? '')
        .startsWith(filtroData.value)

    return (
      correspondeOrigem &&
      correspondeStatus &&
      correspondeBusca  &&
      correspondeData
    )
  })
})

const obterOrigem = (importacao) => {
  const origem = String(
    importacao?.origem ??
    importacao?.sistema ??
    importacao?.tipo ??
    '',
  )
    .trim()
    .toLocaleLowerCase('pt-BR')

  if (origem.includes('mxm')) {
    return 'mxm'
  }

  if (origem.includes('sinke')) {
    return 'sinke'
  }

  return origem || 'desconhecida'
}

const obterNomeArquivo = (importacao) => {
  return (
    importacao?.nome_arquivo ??
    importacao?.arquivo ??
    importacao?.nome ??
    'Arquivo não informado'
  )
}

const obterStatusImportacao = (importacao) => {
  const status = String(
    importacao?.status ??
    importacao?.situacao ??
    'pendente',
  )
    .trim()
    .toLocaleLowerCase('pt-BR')

  if (
    ['concluído', 'concluida', 'concluída', 'sucesso'].includes(status)
  ) {
    return 'concluido'
  }

  if (
    ['falha', 'falhou', 'rejeitado', 'rejeitada'].includes(status)
  ) {
    return 'erro'
  }

  return status                                                                                    
}

const textoStatusImportacao = (importacao) => {
  const textos = {
    pendente: 'Pendente',
    processando: 'Processando',
    concluido: 'Concluído',
    erro: 'Erro',
    cancelado: 'Cancelado',
  }

  const status = obterStatusImportacao(importacao)

  return textos[status] || status
}

const classeStatusImportacao = (importacao) => {
  const status = obterStatusImportacao(importacao)

  if (status === 'concluido') {
    return 'badge-success'
  }

  if (status === 'erro') {
    return 'badge-danger'
  }

  if (
    status === 'processando' ||
    status === 'pendente'
  ) {
    return 'badge-warning'
  }

  return 'badge-secondary'
}

const iconeStatusImportacao = (importacao) => {
  const status = obterStatusImportacao(importacao)

  if (status === 'concluido') {
    return 'fa-solid fa-check'
  }

  if (status === 'erro') {
    return 'fa-solid fa-triangle-exclamation'
  }

  if (status === 'processando') {
    return 'fa-solid fa-spinner fa-spin'
  }

  return 'fa-solid fa-clock'
}

const textoStatusIntegracao = (status) => {
  const textos = {
    conectado: 'Conectado',
    disponivel: 'Disponível',
    ativo: 'Ativo',
    desconectado: 'Desconectado',
    erro: 'Erro',
    aguardando_configuracao: 'Aguardando integração',
  }

  return textos[status] || status
}

const classeStatusIntegracao = (status) => {
  if (
    ['conectado', 'disponivel', 'ativo'].includes(status)
  ) {
    return 'badge-success'
  }

  if (status === 'erro') {
    return 'badge-danger'
  }

  return 'badge-warning'
}

const iconeStatusIntegracao = (status) => {
  if (
    ['conectado', 'disponivel', 'ativo'].includes(status)
  ) {
    return 'fa-solid fa-check'
  }

  if (status === 'erro') {
    return 'fa-solid fa-triangle-exclamation'
  }

  return 'fa-solid fa-clock'
}

const validarArquivo = (arquivo, extensoesPermitidas) => {
  if (!arquivo) {
    return false
  }

  const extensao = arquivo.name
    .split('.')
    .pop()
    ?.toLocaleLowerCase('pt-BR')

  if (!extensoesPermitidas.includes(extensao)) {
    exibirErro(
      `Formato inválido. Utilize ${extensoesPermitidas
        .map((item) => `.${item}`)
        .join(' ou ')}.`,
    )

    return false
  }

  if (arquivo.size > TAMANHO_MAXIMO) {
    exibirErro(
      'O arquivo excede o limite máximo de 20 MB.',
    )

    return false
  }

  return true
}

const selecionarArquivoMxm = () => {
  if (!enviandoMxm.value) {
    inputMxm.value?.click()
  }
}

const selecionarArquivoSinke = () => {
  if (!enviandoSinke.value) {
    inputSinke.value?.click()
  }
}

const arquivoMxmSelecionado = (evento) => {
  const arquivo = evento.target.files?.[0]

  if (validarArquivo(arquivo, ['xlsx'])) {
    arquivoMxm.value = arquivo
  }

  evento.target.value = ''
}

const arquivoSinkeSelecionado = (evento) => {
  const arquivo = evento.target.files?.[0]

  if (validarArquivo(arquivo, ['csv'])) {
    arquivoSinke.value = arquivo
  }

  evento.target.value = ''
}

const receberArquivoMxm = (evento) => {
  arrastandoMxm.value = false

  const arquivo = evento.dataTransfer.files?.[0]

  if (validarArquivo(arquivo, ['xlsx'])) {
    arquivoMxm.value = arquivo
  }
}

const receberArquivoSinke = (evento) => {
  arrastandoSinke.value = false

  const arquivo = evento.dataTransfer.files?.[0]

  if (validarArquivo(arquivo, ['csv'])) {
    arquivoSinke.value = arquivo
  }
}

const limparArquivoMxm = () => {
  arquivoMxm.value = null
}

const limparArquivoSinke = () => {
  arquivoSinke.value = null
}

const montarFormData = (arquivo, origem) => {
  const formData = new FormData()

  formData.append('arquivo', arquivo)
  formData.append('origem', origem)
  formData.append(
    'competencia',
    obterCompetenciaAtual(),
  )

  return formData
}

const enviarArquivoMxm = async () => {
  if (!arquivoMxm.value) {
    return
  }

  enviandoMxm.value = true
  limparMensagens()

  try {
    const formData = montarFormData(
      arquivoMxm.value,
      'mxm',
    )

    await importacoesService.importarArquivo(formData)

    limparArquivoMxm()
    exibirSucesso(
      'Relatório MXM recebido e enviado para processamento.',
    )

    await carregarDados()
  } catch (err) {
    tratarErro(
      err,
      'Não foi possível importar o relatório MXM.',
    )
  } finally {
    enviandoMxm.value = false
  }
}

const enviarArquivoSinke = async () => {
  if (!arquivoSinke.value) {
    return
  }

  enviandoSinke.value = true
  limparMensagens()

  try {
    const formData = montarFormData(
      arquivoSinke.value,
      'sinke',
    )

    await importacoesService.importarArquivo(formData)

    limparArquivoSinke()
    exibirSucesso(
      'Relatório Sinke recebido e enviado para processamento.',
    )

    await carregarDados()
  } catch (err) {
    tratarErro(
      err,
      'Não foi possível importar o relatório Sinke.',
    )
  } finally {
    enviandoSinke.value = false
  }
}

const sincronizarMxm = async () => {
  if (!integracaoMxmDisponivel.value) {
    exibirErro(
      'A integração automática com o MXM ainda não foi configurada.',
    )

    return
  }

  sincronizandoMxm.value = true
  limparMensagens()

  try {
    await importacoesService.sincronizarMxm({
      competencia: obterCompetenciaAtual(),
    })

    exibirSucesso(
      'Sincronização com o MXM iniciada com sucesso.',
    )

    await carregarDados()
  } catch (err) {
    tratarErro(
      err,
      'Não foi possível sincronizar com o MXM.',
    )
  } finally {
    sincronizandoMxm.value = false
  }
}

const reprocessarImportacao = async (importacao) => {
  const id = obterIdImportacao(importacao)

  if (!id) {
    return
  }

  reprocessandoId.value = id

  try {
    await importacoesService.reprocessar(id)

    exibirSucesso(
      'Importação enviada para reprocessamento.',
    )

    await carregarDados()
  } catch (err) {
    tratarErro(
      err,
      'Não foi possível reprocessar a importação.',
    )
  } finally {
    reprocessandoId.value = null
  }
}

const excluirImportacao = async (importacao) => {
  const id = obterIdImportacao(importacao)

  if (!id) {
    return
  }

  const confirmou = window.confirm(
    `Deseja realmente excluir a importação "${obterNomeArquivo(importacao)}"?`,
  )

  if (!confirmou) {
    return
  }

  try {
    await importacoesService.excluir(id)

    exibirSucesso(
      'Importação excluída com sucesso.',
    )

    await carregarDados()
  } catch (err) {
    tratarErro(
      err,
      'Não foi possível excluir a importação.',
    )
  }
}

const baixarRelatorioErros = async (importacao) => {
  const id = obterIdImportacao(importacao)

  if (!id) {
    exibirErro(
      'Não foi possível identificar a importação selecionada.',
    )

    return
  }

  try {
    const { blob, nomeArquivo } =
      await importacoesService.baixarErros(id)

    const url = window.URL.createObjectURL(blob)
    const link = document.createElement('a')

    link.href = url
    link.download =
      nomeArquivo || `importacao-${id}-erros.csv`

    document.body.appendChild(link)
    link.click()
    link.remove()

    window.URL.revokeObjectURL(url)
  } catch (err) {
    tratarErro(
      err,
      'Não foi possível baixar o relatório de erros.',
    )
  }
}

const calcularRoyalties = async () => {
  if (!cicloProntoParaCalculo.value) {
    return
  }

  const confirmou = window.confirm(
    `Deseja iniciar o cálculo de royalties do ${cicloAtual}?`,
  )

  if (!confirmou) {
    return
  }

  calculandoRoyalties.value = true

  try {
    await importacoesService.calcularRoyalties({
      competencia: obterCompetenciaAtual(),
    })

    exibirSucesso(
      'Cálculo de royalties iniciado com sucesso.',
    )
  } catch (err) {
    tratarErro(
      err,
      'Não foi possível iniciar o cálculo de royalties.',
    )
  } finally {
    calculandoRoyalties.value = false
  }
}

const carregarDados = async () => {
  loading.value = true
  error.value = null

  try {
    const [
      respostaImportacoes,
      respostaStatus,
    ] = await Promise.all([
      importacoesService.listar(),
      importacoesService.statusIntegracoes()
        .catch(() => ({
          mxm: {
            status: 'aguardando_configuracao',
          },
        })),
    ])

    importacoes.value =
      normalizarLista(respostaImportacoes)

    statusIntegracoes.value =
      respostaStatus?.data ??
      respostaStatus ??
      {}
  } catch (err) {
    error.value =
      err.response?.data?.mensagem ||
      err.response?.data?.message ||
      err.message ||
      'Erro ao carregar as importações.'
  } finally {
    loading.value = false
  }
}

const abrirDetalhes = (importacao) => {
  importacaoSelecionada.value = importacao
  mostrarDetalhes.value = true
}

const fecharDetalhes = () => {
  mostrarDetalhes.value = false
  importacaoSelecionada.value = null
}

const podeReprocessar = (importacao) => {
  return ['erro', 'cancelado'].includes(
    obterStatusImportacao(importacao),
  )
}

const importacaoTemErros = (importacao) => {
  return (
    Number(importacao?.registros_rejeitados ?? 0) > 0 ||
    obterStatusImportacao(importacao) === 'erro'
  )
}

const obterCompetenciaAtual = () => {
  const ano = dataAtual.getFullYear()
  const mes = String(dataAtual.getMonth() + 1).padStart(2, '0')

  return `${ano}-${mes}`
}

const formatarCompetencia = (importacao) => {
  const competencia =
    importacao?.competencia ??
    importacao?.periodo

  if (!competencia) {
    return '—'
  }

  const texto = String(competencia)
  const correspondencia = texto.match(/^(\d{4})-(\d{2})/)

  if (!correspondencia) {
    return texto
  }

  const [, ano, mes] = correspondencia

  return `${mes}/${ano}`
}

const formatarTamanho = (bytes) => {
  if (!bytes) {
    return '0 KB'
  }

  const unidades = ['Bytes', 'KB', 'MB', 'GB']
  const indice = Math.floor(
    Math.log(bytes) / Math.log(1024),
  )

  return `${(
    bytes / Math.pow(1024, indice)
  ).toFixed(indice === 0 ? 0 : 1)} ${unidades[indice]}`
}

const formatarMoeda = (valor) => {
  return Number(valor ?? 0).toLocaleString('pt-BR', {
    style: 'currency',
    currency: 'BRL',
  })
}

const formatarDataHora = (data) => {
  if (!data) {
    return '—'
  }

  const objetoData = new Date(data)

  if (Number.isNaN(objetoData.getTime())) {
    return String(data)
  }

  return objetoData.toLocaleString('pt-BR')
}

const limparMensagens = () => {
  mensagemSucesso.value = ''
  mensagemErro.value = ''
}

const exibirSucesso = (mensagem) => {
  limparMensagens()
  mensagemSucesso.value = mensagem

  window.setTimeout(() => {
    mensagemSucesso.value = ''
  }, 5000)
}

const exibirErro = (mensagem) => {
  limparMensagens()
  mensagemErro.value = mensagem
}

const tratarErro = (err, mensagemPadrao) => {
  console.error(err)

  exibirErro(
    err.response?.data?.mensagem ||
    err.response?.data?.message ||
    err.message ||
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

.page-header-actions {
  display: flex;
  gap: 10px;
  flex-shrink: 0;
}

.alert-info,
.alert-success,
.alert-error {
  width: 100%;
  padding: 14px 16px;
  box-sizing: border-box;
  border-radius: 8px;
  display: flex;
  align-items: flex-start;
  gap: 11px;
  font-size: 13px;
  line-height: 1.55;
}

.alert-info {
  border: 1px solid #bae6fd;
  background: #f0f9ff;
  color: #0369a1;
}

.alert-success {
  margin-bottom: 16px;
  border: 1px solid #bbf7d0;
  background: #f0fdf4;
  color: #166534;
}

.alert-error {
  margin-bottom: 16px;
  border: 1px solid #fecaca;
  background: #fef2f2;
  color: #b91c1c;
}

.sources-grid {
  margin-bottom: 24px;
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 24px;
}

.source-card {
  padding: 24px;
}

.source-header {
  margin-bottom: 20px;
  display: flex;
  align-items: flex-start;
  justify-content: space-between;
  gap: 14px;
}

.source-identification {
  display: flex;
  align-items: center;
  gap: 12px;
}

.source-icon {
  width: 38px;
  min-width: 38px;
  height: 38px;
  border-radius: 8px;
  display: flex;
  align-items: center;
  justify-content: center;
}

.source-icon-mxm {
  background: #e0f2fe;
  color: #0284c7;
}

.source-icon-sinke {
  background: #ffedd5;
  color: #ea580c;
}

.source-name {
  color: #0f172a;
  font-size: 14px;
  font-weight: 700;
}

.source-description {
  margin-top: 2px;
  color: #64748b;
  font-size: 12px;
}

.integration-box {
  margin-bottom: 12px;
  padding: 14px;
  border: 1px solid #dbeafe;
  border-radius: 8px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 16px;
  background: #f8fbff;
}

.integration-description {
  min-width: 0;
}

.integration-title {
  color: #1e3a8a;
  font-size: 12px;
  font-weight: 700;
}

.integration-description p {
  margin: 5px 0 0;
  color: #64748b;
  font-size: 11px;
  line-height: 1.45;
}

.integration-pending {
  margin-bottom: 16px;
  padding: 10px 12px;
  border-radius: 7px;
  display: flex;
  align-items: center;
  gap: 8px;
  background: #fffbeb;
  color: #92400e;
  font-size: 11px;
}

.divider {
  margin: 20px 0;
  display: flex;
  align-items: center;
  gap: 10px;
  color: #94a3b8;
  font-size: 11px;
  text-transform: uppercase;
}

.divider::before,
.divider::after {
  height: 1px;
  flex: 1;
  background: #e2e8f0;
  content: '';
}

.sinke-instructions {
  margin-bottom: 20px;
  padding: 13px;
  border: 1px solid #fed7aa;
  border-radius: 8px;
  display: flex;
  align-items: flex-start;
  gap: 9px;
  background: #fff7ed;
  color: #9a3412;
  font-size: 11px;
  line-height: 1.5;
}

.upload-zone {
  min-height: 190px;
  padding: 28px 18px;
  box-sizing: border-box;
  border: 2px dashed #cbd5e1;
  border-radius: 9px;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  background: #f8fafc;
  text-align: center;
  cursor: pointer;
  transition:
    border-color 0.18s ease,
    background-color 0.18s ease,
    transform 0.18s ease;
}

.upload-zone:hover,
.upload-zone.dragging {
  border-color: #3b82f6;
  background: #eff6ff;
  transform: translateY(-1px);
}

.upload-zone-sinke:hover,
.upload-zone-sinke.dragging {
  border-color: #f97316;
  background: #fff7ed;
}

.upload-zone.disabled {
  cursor: wait;
  opacity: 0.7;
}

.upload-main-icon {
  margin-bottom: 15px;
  font-size: 38px;
}

.upload-icon-excel {
  color: #16a34a;
}

.upload-icon-csv {
  color: #ea580c;
}

.upload-title {
  color: #0f172a;
  font-size: 13px;
  font-weight: 600;
}

.upload-description {
  margin-top: 5px;
  color: #64748b;
  font-size: 11px;
}

.upload-columns {
  margin-top: 9px;
  color: #94a3b8;
  font-size: 10px;
}

.selected-file {
  margin-top: 12px;
  padding: 11px 12px;
  border: 1px solid #bbf7d0;
  border-radius: 7px;
  display: flex;
  align-items: center;
  gap: 10px;
  background: #f0fdf4;
  color: #166534;
}

.selected-file-sinke {
  border-color: #fed7aa;
  background: #fff7ed;
  color: #9a3412;
}

.selected-file > i {
  font-size: 19px;
}

.selected-file-info {
  min-width: 0;
  flex: 1;
}

.selected-file-info strong,
.selected-file-info span {
  display: block;
}

.selected-file-info strong {
  overflow: hidden;
  font-size: 12px;
  text-overflow: ellipsis;
  white-space: nowrap;
}

.selected-file-info span {
  margin-top: 2px;
  font-size: 10px;
  opacity: 0.8;
}

.remove-file {
  width: 28px;
  height: 28px;
  border: 0;
  border-radius: 6px;
  background: transparent;
  color: currentColor;
  cursor: pointer;
}

.source-submit {
  width: 100%;
  margin-top: 12px;
}

.summary-grid {
  margin-bottom: 24px;
  display: grid;
  grid-template-columns: repeat(4, minmax(0, 1fr));
  gap: 16px;
}

.summary-card {
  padding: 17px;
  display: flex;
  align-items: center;
  gap: 12px;
}

.summary-icon {
  width: 38px;
  min-width: 38px;
  height: 38px;
  border-radius: 8px;
  display: flex;
  align-items: center;
  justify-content: center;
  background: #eff6ff;
  color: #2563eb;
}

.summary-icon-success {
  background: #f0fdf4;
  color: #16a34a;
}

.summary-icon-warning {
  background: #fffbeb;
  color: #d97706;
}

.summary-icon-error {
  background: #fef2f2;
  color: #dc2626;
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
  margin-top: 3px;
  color: #0f172a;
  font-size: 20px;
}

.history-header {
  padding: 18px 20px;
  border-bottom: 1px solid #e2e8f0;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 18px;
}

.history-header h3 {
  margin: 0;
  color: #0f172a;
  font-size: 15px;
}

.history-header h3 i {
  margin-right: 6px;
  color: #2563eb;
}

.history-header p {
  margin: 4px 0 0;
  color: #64748b;
  font-size: 11px;
}

.calculation-status {
  display: flex;
  align-items: center;
  gap: 10px;
}

.history-filters {
  padding: 14px 18px;
  border-bottom: 1px solid #e2e8f0;
  display: flex;
  align-items: center;
  gap: 14px;
}

.history-filters .search-bar {
  width: min(100%, 380px);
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
  min-width: 1150px;
}

.file-cell {
  display: flex;
  align-items: center;
  gap: 10px;
}

.file-origin-icon {
  width: 34px;
  min-width: 34px;
  height: 34px;
  border-radius: 7px;
  display: flex;
  align-items: center;
  justify-content: center;
}

.file-origin-mxm {
  background: #f0fdf4;
  color: #16a34a;
}

.file-origin-sinke {
  background: #fff7ed;
  color: #ea580c;
}

.file-information {
  min-width: 0;
}

.file-information strong,
.file-information span {
  display: block;
}

.file-information strong {
  max-width: 250px;
  overflow: hidden;
  color: #0f172a;
  font-size: 12px;
  text-overflow: ellipsis;
  white-space: nowrap;
}

.file-information span {
  margin-top: 2px;
  color: #64748b;
  font-size: 10px;
}

.status-error-message {
  max-width: 180px;
  margin-top: 4px;
  overflow: hidden;
  color: #dc2626;
  font-size: 9px;
  text-overflow: ellipsis;
  white-space: nowrap;
}

.actions-group {
  display: flex;
  gap: 6px;
}

.action-delete {
  color: #dc2626;
}

.table-state {
  padding: 46px 20px;
  color: #64748b;
  text-align: center;
}

.state-content {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 11px;
}

.text-danger {
  color: #dc2626;
}

.badge-danger {
  background: #fee2e2;
  color: #b91c1c;
}

.badge-secondary {
  background: #f1f5f9;
  color: #475569;
}

/* Modal */

.modal-overlay {
  position: fixed;
  inset: 0;
  padding: 20px;
  display: flex;
  align-items: center;
  justify-content: center;
  background: rgba(15, 23, 42, 0.62);
  backdrop-filter: blur(4px);
  z-index: 9999;
}

.modal-box {
  width: 100%;
  max-width: 560px;
  max-height: calc(100vh - 40px);
  overflow: hidden;
  border-radius: 12px;
  background: #fff;
  box-shadow: 0 24px 50px rgba(15, 23, 42, 0.2);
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

.detail-error {
  padding: 13px;
  border: 1px solid #fecaca;
  border-radius: 7px;
  background: #fef2f2;
  color: #991b1b;
}

.detail-error span {
  font-size: 11px;
  font-weight: 700;
}

.detail-error p {
  margin: 5px 0 0;
  font-size: 11px;
  line-height: 1.5;
}

.modal-footer {
  padding: 15px 24px;
  border-top: 1px solid #e2e8f0;
  display: flex;
  justify-content: flex-end;
  background: #f8fafc;
}

@media (max-width: 1000px) {
  .sources-grid {
    grid-template-columns: 1fr;
  }

  .summary-grid {
    grid-template-columns: repeat(2, 1fr);
  }
}

@media (max-width: 768px) {
  .page-header,
  .history-header,
  .history-filters,
  .calculation-status {
    align-items: stretch;
    flex-direction: column;
  }

  .page-header-actions,
  .page-header-actions .btn,
  .calculation-status .btn {
    width: 100%;
  }

  .integration-box {
    align-items: stretch;
    flex-direction: column;
  }

  .summary-grid {
    grid-template-columns: 1fr;
  }

  .details-grid {
    grid-template-columns: 1fr;
  }

  .detail-full {
    grid-column: auto;
  }
}
</style>