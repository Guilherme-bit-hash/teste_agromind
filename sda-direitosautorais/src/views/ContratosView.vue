<template>
  <div class="page-content-wrapper">
    <!-- Cabeçalho -->
    <div class="page-header">
      <div>
        <h1 class="page-title">Contratos</h1>

        <p class="page-subtitle">
          Cadastro de contratos com envio ao SEI para assinatura
        </p>
      </div>

      <div class="page-header-actions">
        <button
          class="btn btn-primary"
          type="button"
          @click="abrirModalNovoContrato"
        >
          <i class="fa-solid fa-plus"></i>
          <span>Novo Contrato</span>
        </button>
      </div>
    </div>

    <!-- Informação -->
    <div class="alert-info mb-3">
      <i class="fa-solid fa-circle-info"></i>

      <div>
        <strong>Regra padrão:</strong>
        10% sobre o valor da venda. Caso exista percentual
        diferente no contrato, prevalece o percentual contratual.
        Após a criação, o contrato pode ser enviado ao SEI.
      </div>
    </div>

    <!-- Pesquisa e filtros -->
    <div class="card mb-2">
      <div class="card-header-custom">
        <div class="search-bar">
          <i class="fa-solid fa-magnifying-glass"></i>

          <input
            v-model="busca"
            type="search"
            placeholder="Buscar por código, obra, ISBN ou autor..."
          />
        </div>

        <div class="filter-chips">
          <button
            class="filter-chip"
            :class="{ active: filtroStatus === 'todos' }"
            type="button"
            @click="filtroStatus = 'todos'"
          >
            Todos
          </button>

          <button
            class="filter-chip"
            :class="{ active: filtroStatus === 'vigentes' }"
            type="button"
            @click="filtroStatus = 'vigentes'"
          >
            Vigentes
          </button>

          <button
            class="filter-chip"
            :class="{ active: filtroStatus === 'inativos' }"
            type="button"
            @click="filtroStatus = 'inativos'"
          >
            Inativos
          </button>
        </div>
      </div>
    </div>

    <!-- Sucesso -->
    <div
      v-if="mensagemSucesso"
      class="alert-success"
    >
      <i class="fa-solid fa-circle-check"></i>
      <span>{{ mensagemSucesso }}</span>
    </div>

    <!-- Erro -->
    <div
      v-if="mensagemErro"
      class="alert-error"
      role="alert"
    >
      <i class="fa-solid fa-circle-exclamation"></i>
      <span>{{ mensagemErro }}</span>

      <button
        class="alert-close"
        type="button"
        aria-label="Fechar mensagem de erro"
        @click="mensagemErro = ''"
      >
        <i class="fa-solid fa-xmark"></i>
      </button>
    </div>

    <!-- Tabela -->
    <div class="card">
      <div class="table-wrapper">
        <table>
          <thead>
            <tr>
              <th>Cód.</th>
              <th>Obra</th>
              <th>Autor responsável</th>
              <th>Ano</th>
              <th>Percentual</th>
              <th>Vigência</th>
              <th>Status</th>
              <th>SEI</th>
              <th>Ações</th>
            </tr>
          </thead>

          <tbody>
            <tr v-if="loading">
              <td
                colspan="9"
                class="table-state"
              >
                <i class="fa-solid fa-spinner fa-spin"></i>
                Carregando contratos...
              </td>
            </tr>

            <tr v-else-if="error">
              <td
                colspan="9"
                class="table-state text-danger"
              >
                <div class="state-content">
                  <i class="fa-solid fa-circle-exclamation"></i>

                  <span>{{ error }}</span>

                  <button
                    class="btn btn-outline btn-sm"
                    type="button"
                    @click="carregarContratos"
                  >
                    Tentar novamente
                  </button>
                </div>
              </td>
            </tr>

            <tr v-else-if="contratosFiltrados.length === 0">
              <td
                colspan="9"
                class="table-state"
              >
                <div class="state-content">
                  <i class="fa-solid fa-file-contract"></i>

                  <span>
                    Nenhum contrato encontrado.
                  </span>

                  <button
                    class="btn btn-primary btn-sm"
                    type="button"
                    @click="abrirModalNovoContrato"
                  >
                    <i class="fa-solid fa-plus"></i>
                    Cadastrar contrato
                  </button>
                </div>
              </td>
            </tr>

            <template v-else>
              <tr
                v-for="contrato in contratosFiltrados"
                :key="obterIdContrato(contrato)"
              >
                <td class="contract-code">
                  {{ obterCodigoContrato(contrato) }}
                </td>

                <td>
                  <div class="work-cell">
                    <div class="work-icon">
                      <i class="fa-solid fa-book"></i>
                    </div>

                    <div class="work-info">
                      <div class="work-title">
                        {{ obterTituloObra(contrato) }}
                      </div>

                      <div class="work-isbn">
                        {{ obterIsbnObra(contrato) }}
                      </div>
                    </div>
                  </div>
                </td>

                <td>
                  <div class="author-cell">
                    <div class="user-avatar sm">
                      {{ obterInicial(obterNomeAutor(contrato)) }}
                    </div>

                    <div>
                      <div class="author-name">
                        {{ obterNomeAutor(contrato) }}
                      </div>

                      <div class="author-document">
                        {{ obterDocumentoAutor(contrato) }}
                      </div>
                    </div>
                  </div>
                </td>

                <td class="table-secondary-text">
                  {{ obterAnoContrato(contrato) }}
                </td>

                <td>
                  <span class="badge badge-success">
                    {{ formatarPercentual(obterPercentual(contrato)) }}
                  </span>
                </td>

                <td class="date-cell">
                  <span>
                    {{ formatarData(obterDataInicio(contrato)) }}
                  </span>

                  <i class="fa-solid fa-arrow-right"></i>

                  <span>
                    {{
                      obterDataFim(contrato)
                        ? formatarData(obterDataFim(contrato))
                        : 'Indeterminado'
                    }}
                  </span>
                </td>

                <td>
                  <span
                    class="badge"
                    :class="
                      contratoEstaVigente(contrato)
                        ? 'badge-success'
                        : 'badge-danger'
                    "
                  >
                    {{
                      contratoEstaVigente(contrato)
                        ? 'Vigente'
                        : 'Inativo'
                    }}
                  </span>
                </td>

                <td>
                  <span
                    class="badge"
                    :class="classeStatusSei(contrato)"
                  >
                    {{ textoStatusSei(contrato) }}
                  </span>
                </td>

                <td>
                  <div class="actions-group">
                    <button
                      class="btn btn-outline btn-sm btn-icon"
                      type="button"
                      title="Editar contrato"
                      @click="abrirModalEdicao(contrato)"
                    >
                      <i class="fa-solid fa-pen"></i>
                    </button>

                    <button
                      class="btn btn-outline btn-sm btn-icon"
                      type="button"
                      title="Visualizar PDF"
                      :disabled="acaoEmAndamentoId === obterIdContrato(contrato)"
                      @click="visualizarPdf(contrato)"
                    >
                      <i class="fa-solid fa-file-pdf"></i>
                    </button>

                    <button
                      class="btn btn-outline btn-sm btn-icon"
                      type="button"
                      title="Enviar contrato ao SEI"
                      :disabled="
                        enviandoSeiId === obterIdContrato(contrato) ||
                        contratoJaEnviadoAoSei(contrato)
                      "
                      @click="enviarParaSei(contrato)"
                    >
                      <i
                        :class="
                          enviandoSeiId === obterIdContrato(contrato)
                            ? 'fa-solid fa-spinner fa-spin'
                            : 'fa-solid fa-paper-plane'
                        "
                      ></i>
                    </button>

                    <button
                      class="btn btn-outline btn-sm btn-icon"
                      type="button"
                      title="Criar aditivo"
                      @click="abrirModalAditivo(contrato)"
                    >
                      <i class="fa-solid fa-file-circle-plus"></i>
                    </button>

                    <button
                      class="btn btn-outline btn-sm btn-icon action-delete"
                      type="button"
                      title="Excluir contrato"
                      :disabled="processandoConfirmacao"
                      @click="excluirContrato(contrato)"
                    >
                      <i class="fa-solid fa-trash"></i>
                    </button>
                  </div>
                </td>
              </tr>
            </template>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Modal de contrato -->
    <div
      v-if="mostrarModalContrato"
      class="modal-overlay"
      @mousedown.self="fecharModalContrato"
    >
      <div class="modal-box modal-lg">
        <div class="modal-header">
          <div>
            <h2>
              {{
                contratoEmEdicaoId
                  ? 'Editar Contrato de Royalties'
                  : 'Novo Contrato de Royalties'
              }}
            </h2>

            <p>
              {{
                contratoEmEdicaoId
                  ? 'Atualize os dados do contrato selecionado.'
                  : 'Cadastre um contrato vinculado a uma obra.'
              }}
            </p>
          </div>

          <button
            class="close-btn"
            type="button"
            :disabled="salvando"
            @click="fecharModalContrato"
          >
            <i class="fa-solid fa-xmark"></i>
          </button>
        </div>

        <form @submit.prevent="salvarContrato">
          <div class="modal-body">
            <div class="form-section-title">
              <i class="fa-solid fa-book"></i>
              Vinculação de Obra
            </div>

            <div class="form-group form-full">
              <label for="contrato-obra">
                Obra
                <span class="required">*</span>
              </label>

              <select
                id="contrato-obra"
                v-model="formulario.obra_id"
                class="form-input"
                :disabled="salvando || carregandoObras"
                required
              >
                <option value="">
                  Selecione a obra...
                </option>

                <option
                  v-for="obra in obrasDisponiveis"
                  :key="obterIdObra(obra)"
                  :value="obterIdObra(obra)"
                >
                  {{ obra.titulo }}
                  {{ obra.isbn ? `- ISBN ${obra.isbn}` : '' }}
                </option>
              </select>

              <span
                v-if="obrasDisponiveis.length === 0 && !carregandoObras"
                class="field-hint field-hint-error"
              >
                Nenhuma obra ativa disponível.
              </span>
            </div>

            <div
              v-if="obraSelecionada"
              class="selected-work"
            >
              <div>
                <strong>{{ obraSelecionada.titulo }}</strong>

                <span>
                  Autor responsável:
                  {{ obterNomeAutorDaObra(obraSelecionada) }}
                </span>
              </div>
            </div>

            <div class="form-section-title section-spacing">
              <i class="fa-solid fa-file-signature"></i>
              Parâmetros legais e financeiros
            </div>

            <div class="grid-2-form">
              <div class="form-group">
                <label for="contrato-codigo">
                  Código do contrato
                </label>

                <input
                  id="contrato-codigo"
                  v-model="formulario.codigo"
                  type="text"
                  class="form-input"
                  placeholder="Gerado automaticamente"
                  :disabled="salvando"
                />
              </div>

              <div class="form-group">
                <label for="contrato-percentual">
                  Percentual de royalties
                  <span class="required">*</span>
                </label>

                <div class="input-suffix">
                  <input
                    id="contrato-percentual"
                    v-model="formulario.percentual_royalty"
                    type="number"
                    class="form-input"
                    placeholder="10"
                    min="0"
                    max="100"
                    step="0.01"
                    :disabled="salvando"
                    required
                  />

                  <span>%</span>
                </div>
              </div>
            </div>

            <div class="grid-2-form">
              <div class="form-group">
                <label for="contrato-status">
                  Status
                </label>

                <select
                  id="contrato-status"
                  v-model="formulario.vigente"
                  class="form-input"
                  :disabled="salvando"
                >
                  <option :value="true">
                    Vigente
                  </option>

                  <option :value="false">
                    Inativo
                  </option>
                </select>
              </div>

              <div class="form-group">
                <label for="contrato-ano">
                  Ano
                </label>

                <input
                  id="contrato-ano"
                  v-model="formulario.ano"
                  type="number"
                  class="form-input"
                  :min="1900"
                  :max="anoMaximo"
                  :disabled="salvando"
                />
              </div>
            </div>

            <div class="grid-2-form">
              <div class="form-group">
                <label for="contrato-inicio">
                  Data de início
                  <span class="required">*</span>
                </label>

                <input
                  id="contrato-inicio"
                  v-model="formulario.data_inicio"
                  type="date"
                  class="form-input"
                  :disabled="salvando"
                  required
                />
              </div>

              <div class="form-group">
                <label for="contrato-fim">
                  Término da vigência
                </label>

                <input
                  id="contrato-fim"
                  v-model="formulario.data_fim"
                  type="date"
                  class="form-input"
                  :min="formulario.data_inicio || undefined"
                  :disabled="salvando"
                />

                <span class="field-hint">
                  Deixe em branco para prazo indeterminado.
                </span>
              </div>
            </div>

            <div class="form-section-title section-spacing">
              <i class="fa-solid fa-building-flag"></i>
              Integração SEI
            </div>

            <label class="check-box">
              <input
                v-model="formulario.preparar_sei"
                type="checkbox"
                :disabled="salvando"
              />

              <span>
                Gerar rascunho no SEI após salvar e preparar o
                contrato para envio de assinatura.
              </span>
            </label>
          </div>

          <div class="modal-footer">
            <button
              class="btn btn-outline"
              type="button"
              :disabled="salvando"
              @click="fecharModalContrato"
            >
              Cancelar
            </button>

            <button
              class="btn btn-primary"
              type="submit"
              :disabled="
                salvando ||
                carregandoObras ||
                obrasDisponiveis.length === 0
              "
            >
              <i
                :class="
                  salvando
                    ? 'fa-solid fa-spinner fa-spin'
                    : 'fa-solid fa-floppy-disk'
                "
              ></i>

              <span>
                {{
                  salvando
                    ? 'Salvando...'
                    : contratoEmEdicaoId
                      ? 'Salvar Alterações'
                      : 'Salvar Contrato'
                }}
              </span>
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- Modal de aditivo -->
    <div
      v-if="mostrarModalAditivo"
      class="modal-overlay"
      @mousedown.self="fecharModalAditivo"
    >
      <div class="modal-box">
        <div class="modal-header">
          <div>
            <h2>Novo Aditivo Contratual</h2>

            <p>
              Contrato {{ obterCodigoContrato(contratoBaseAditivo) }}
            </p>
          </div>

          <button
            class="close-btn"
            type="button"
            :disabled="salvandoAditivo"
            @click="fecharModalAditivo"
          >
            <i class="fa-solid fa-xmark"></i>
          </button>
        </div>

        <form @submit.prevent="salvarAditivo">
          <div class="modal-body">
            <div class="form-group">
              <label for="aditivo-descricao">
                Descrição do aditivo
                <span class="required">*</span>
              </label>

              <textarea
                id="aditivo-descricao"
                v-model="formularioAditivo.descricao"
                class="form-input textarea-input"
                placeholder="Descreva as alterações contratuais..."
                :disabled="salvandoAditivo"
                required
              ></textarea>
            </div>

            <div class="grid-2-form">
              <div class="form-group">
                <label for="aditivo-percentual">
                  Novo percentual
                </label>

                <input
                  id="aditivo-percentual"
                  v-model="formularioAditivo.percentual_royalty"
                  type="number"
                  class="form-input"
                  min="0"
                  max="100"
                  step="0.01"
                  :disabled="salvandoAditivo"
                />
              </div>

              <div class="form-group">
                <label for="aditivo-data">
                  Data do aditivo
                </label>

                <input
                  id="aditivo-data"
                  v-model="formularioAditivo.data"
                  type="date"
                  class="form-input"
                  :disabled="salvandoAditivo"
                />
              </div>
            </div>
          </div>

          <div class="modal-footer">
            <button
              class="btn btn-outline"
              type="button"
              :disabled="salvandoAditivo"
              @click="fecharModalAditivo"
            >
              Cancelar
            </button>

            <button
              class="btn btn-primary"
              type="submit"
              :disabled="salvandoAditivo"
            >
              <i
                :class="
                  salvandoAditivo
                    ? 'fa-solid fa-spinner fa-spin'
                    : 'fa-solid fa-file-circle-plus'
                "
              ></i>

              {{
                salvandoAditivo
                  ? 'Salvando...'
                  : 'Criar Aditivo'
              }}
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- Modal de confirmação -->
    <div
      v-if="mostrarModalConfirmacao"
      class="modal-overlay"
      @mousedown.self="fecharModalConfirmacao"
    >
      <div class="modal-box modal-confirmation">
        <div class="modal-header">
          <div>
            <h2>{{ confirmacao.titulo }}</h2>
            <p>{{ confirmacao.subtitulo }}</p>
          </div>

          <button
            class="close-btn"
            type="button"
            :disabled="processandoConfirmacao"
            @click="fecharModalConfirmacao"
          >
            <i class="fa-solid fa-xmark"></i>
          </button>
        </div>

        <div class="modal-body confirmation-body">
          <div
            class="confirmation-icon"
            :class="confirmacao.tipo === 'danger' ? 'danger' : 'warning'"
          >
            <i :class="confirmacao.icone"></i>
          </div>

          <div>
            <strong>{{ confirmacao.mensagem }}</strong>
            <p v-if="confirmacao.detalhe">{{ confirmacao.detalhe }}</p>
          </div>
        </div>

        <div class="modal-footer">
          <button
            class="btn btn-outline"
            type="button"
            :disabled="processandoConfirmacao"
            @click="fecharModalConfirmacao"
          >
            Cancelar
          </button>

          <button
            class="btn"
            :class="confirmacao.tipo === 'danger' ? 'btn-danger' : 'btn-primary'"
            type="button"
            :disabled="processandoConfirmacao"
            @click="executarConfirmacao"
          >
            <i
              :class="
                processandoConfirmacao
                  ? 'fa-solid fa-spinner fa-spin'
                  : confirmacao.icone
              "
            ></i>
            {{ processandoConfirmacao ? 'Processando...' : confirmacao.textoBotao }}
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
  reactive,
  ref,
} from 'vue'

import contratosService from '@/services/contratosService.js'
import obrasService from '@/services/obrasService.js'
import { normalizarBooleano } from '@/utils/statusUtils.js'

const contratos = ref([])
const obras = ref([])

const loading = ref(false)
const salvando = ref(false)
const carregandoObras = ref(false)
const salvandoAditivo = ref(false)

const error = ref(null)
const mensagemSucesso = ref('')
const mensagemErro = ref('')

const busca = ref('')
const filtroStatus = ref('todos')

const mostrarModalContrato = ref(false)
const mostrarModalAditivo = ref(false)
const mostrarModalConfirmacao = ref(false)
const processandoConfirmacao = ref(false)

const contratoEmEdicaoId = ref(null)
const contratoBaseAditivo = ref(null)

const enviandoSeiId = ref(null)
const acaoEmAndamentoId = ref(null)

const confirmacao = reactive({
  titulo: '',
  subtitulo: '',
  mensagem: '',
  detalhe: '',
  textoBotao: 'Confirmar',
  tipo: 'warning',
  icone: 'fa-solid fa-circle-exclamation',
  acao: null,
})

const anoAtual = new Date().getFullYear()
const anoMaximo = anoAtual + 10

const formulario = reactive({
  codigo: '',
  obra_id: '',
  percentual_royalty: 10,
  ano: anoAtual,
  data_inicio: '',
  data_fim: '',
  vigente: true,
  preparar_sei: false,
})

const formularioAditivo = reactive({
  descricao: '',
  percentual_royalty: '',
  data: new Date().toISOString().slice(0, 10),
})

const obterIdContrato = (contrato) => {
  return contrato?.id ?? contrato?.id_contratos
}

const obterIdObra = (obra) => {
  return obra?.id ?? obra?.id_obras
}

const normalizarLista = (resposta, chave) => {
  if (Array.isArray(resposta)) {
    return resposta
  }

  if (Array.isArray(resposta?.data)) {
    return resposta.data
  }

  if (Array.isArray(resposta?.[chave])) {
    return resposta[chave]
  }

  if (Array.isArray(resposta?.data?.data)) {
    return resposta.data.data
  }

  return []
}

const obrasMap = computed(() => {
  return Object.fromEntries(
    obras.value.map((obra) => [
      String(obterIdObra(obra)),
      obra,
    ]),
  )
})

const obraSelecionada = computed(() => {
  if (!formulario.obra_id) {
    return null
  }

  return obrasMap.value[String(formulario.obra_id)] || null
})

const obrasAtivas = computed(() => {
  return obras.value.filter((obra) => {
    return normalizarBooleano(obra?.ativo, true)
  })
})

const obrasDisponiveis = computed(() => {
  const lista = [...obrasAtivas.value]

  if (!contratoEmEdicaoId.value || !formulario.obra_id) {
    return lista
  }

  const obraAtual = obras.value.find((obra) => {
    return String(obterIdObra(obra)) === String(formulario.obra_id)
  })

  if (
    obraAtual &&
    !lista.some((obra) => {
      return String(obterIdObra(obra)) === String(obterIdObra(obraAtual))
    })
  ) {
    lista.push(obraAtual)
  }

  return lista
})

const contratoEstaVigente = (contrato) => {
  const status =
    contrato?.vigente ??
    contrato?.ativo ??
    contrato?.status

  return normalizarBooleano(status, true)
}

const obterObraContrato = (contrato) => {
  if (contrato?.obra) {
    return contrato.obra
  }

  const obraId =
    contrato?.obra_id ??
    contrato?.id_obra

  return obrasMap.value[String(obraId)] || null
}

const obterTituloObra = (contrato) => {
  return obterObraContrato(contrato)?.titulo || 'Obra não informada'
}

const obterIsbnObra = (contrato) => {
  return obterObraContrato(contrato)?.isbn || 'ISBN não informado'
}

const obterNomeAutorDaObra = (obra) => {
  return (
    obra?.autor?.nome ||
    obra?.autor_nome ||
    obra?.responsavel_financeiro ||
    'Autor não informado'
  )
}

const obterNomeAutor = (contrato) => {
  if (contrato?.responsavel_financeiro) {
    return contrato.responsavel_financeiro
  }

  return obterNomeAutorDaObra(obterObraContrato(contrato))
}

const obterDocumentoAutor = (contrato) => {
  const obra = obterObraContrato(contrato)

  const documento =
    obra?.autor?.cpf_cnpj ??
    obra?.autor_cpf_cnpj

  return documento
    ? formatarDocumento(documento)
    : 'Documento não informado'
}

const obterCodigoContrato = (contrato) => {
  if (!contrato) {
    return '—'
  }

  return (
    contrato.codigo ||
    contrato.numero ||
    `CT-${String(obterIdContrato(contrato) || '').padStart(4, '0')}`
  )
}

const obterPercentual = (contrato) => {
  return (
    contrato?.percentual_royalty ??
    contrato?.percentual ??
    10
  )
}

const obterDataInicio = (contrato) => {
  return (
    contrato?.data_inicio ??
    contrato?.data_assinatura ??
    contrato?.inicio_vigencia
  )
}

const obterDataFim = (contrato) => {
  return (
    contrato?.data_fim ??
    contrato?.fim_vigencia ??
    null
  )
}

const obterAnoContrato = (contrato) => {
  return (
    contrato?.ano ||
    obterDataInicio(contrato)?.slice?.(0, 4) ||
    '—'
  )
}

const obterStatusSei = (contrato) => {
  return String(
    contrato?.sei_status ??
    contrato?.status_sei ??
    'não enviado',
  )
    .trim()
    .toLocaleLowerCase('pt-BR')
}

const textoStatusSei = (contrato) => {
  const status = obterStatusSei(contrato)

  const textos = {
    'nao enviado': 'Não enviado',
    'não enviado': 'Não enviado',
    pendente: 'Pendente',
    rascunho: 'Rascunho',
    enviado: 'Enviado',
    assinado: 'Assinado',
    concluido: 'Concluído',
    concluído: 'Concluído',
    erro: 'Erro',
  }

  return textos[status] || contrato?.sei_status || 'Não enviado'
}

const classeStatusSei = (contrato) => {
  const status = obterStatusSei(contrato)

  if (
    ['assinado', 'concluido', 'concluído'].includes(status)
  ) {
    return 'badge-success'
  }

  if (['erro', 'falhou'].includes(status)) {
    return 'badge-danger'
  }

  if (['enviado', 'pendente', 'rascunho'].includes(status)) {
    return 'badge-warning'
  }

  return 'badge-secondary'
}

const contratoJaEnviadoAoSei = (contrato) => {
  const status = obterStatusSei(contrato)

  return [
    'enviado',
    'assinado',
    'concluido',
    'concluído',
  ].includes(status)
}

const contratosFiltrados = computed(() => {
  const termo = busca.value
    .trim()
    .toLocaleLowerCase('pt-BR')

  return contratos.value.filter((contrato) => {
    const vigente = contratoEstaVigente(contrato)

    const correspondeStatus =
      filtroStatus.value === 'todos' ||
      (filtroStatus.value === 'vigentes' && vigente) ||
      (filtroStatus.value === 'inativos' && !vigente)

    const correspondeBusca =
      !termo ||
      obterCodigoContrato(contrato)
        .toLocaleLowerCase('pt-BR')
        .includes(termo) ||
      obterTituloObra(contrato)
        .toLocaleLowerCase('pt-BR')
        .includes(termo) ||
      obterIsbnObra(contrato)
        .toLocaleLowerCase('pt-BR')
        .includes(termo) ||
      obterNomeAutor(contrato)
        .toLocaleLowerCase('pt-BR')
        .includes(termo)

    return correspondeStatus && correspondeBusca
  })
})

const obterInicial = (texto) => {
  return (
    String(texto ?? '')
      .trim()
      .charAt(0)
      .toUpperCase() || 'A'
  )
}

const formatarDocumento = (documento) => {
  const numeros = String(documento ?? '').replace(/\D/g, '')

  if (numeros.length === 11) {
    return numeros.replace(
      /(\d{3})(\d{3})(\d{3})(\d{2})/,
      '$1.$2.$3-$4',
    )
  }

  if (numeros.length === 14) {
    return numeros.replace(
      /(\d{2})(\d{3})(\d{3})(\d{4})(\d{2})/,
      '$1.$2.$3/$4-$5',
    )
  }

  return documento || '—'
}

const formatarPercentual = (valor) => {
  const numero = Number(valor ?? 0)

  return `${numero.toLocaleString('pt-BR', {
    minimumFractionDigits: 0,
    maximumFractionDigits: 2,
  })}%`
}

const formatarData = (data) => {
  if (!data) {
    return '—'
  }

  const valor = String(data).slice(0, 10)
  const [ano, mes, dia] = valor.split('-')

  if (!ano || !mes || !dia) {
    return data
  }

  return `${dia}/${mes}/${ano}`
}

const limparMensagens = () => {
  mensagemSucesso.value = ''
  mensagemErro.value = ''
}

const exibirMensagemSucesso = (mensagem) => {
  mensagemErro.value = ''
  mensagemSucesso.value = mensagem

  window.setTimeout(() => {
    if (mensagemSucesso.value === mensagem) {
      mensagemSucesso.value = ''
    }
  }, 3500)
}

const exibirMensagemErro = (mensagem) => {
  mensagemSucesso.value = ''
  mensagemErro.value = mensagem || 'Ocorreu um erro inesperado.'
}

const obterMensagemErro = (err, mensagemPadrao) => {
  const errosValidacao = err?.response?.data?.errors

  if (errosValidacao && typeof errosValidacao === 'object') {
    const primeiraMensagem = Object.values(errosValidacao)
      .flat()
      .find(Boolean)

    if (primeiraMensagem) {
      return primeiraMensagem
    }
  }

  return (
    err?.response?.data?.mensagem ||
    err?.response?.data?.message ||
    err?.message ||
    mensagemPadrao
  )
}

const abrirModalConfirmacao = ({
  titulo,
  subtitulo = 'Confirme a operação para continuar.',
  mensagem,
  detalhe = '',
  textoBotao = 'Confirmar',
  tipo = 'warning',
  icone = 'fa-solid fa-circle-exclamation',
  acao,
}) => {
  Object.assign(confirmacao, {
    titulo,
    subtitulo,
    mensagem,
    detalhe,
    textoBotao,
    tipo,
    icone,
    acao,
  })

  mostrarModalConfirmacao.value = true
}

const fecharModalConfirmacao = () => {
  if (processandoConfirmacao.value) {
    return
  }

  mostrarModalConfirmacao.value = false
  confirmacao.acao = null
}

const executarConfirmacao = async () => {
  if (typeof confirmacao.acao !== 'function') {
    fecharModalConfirmacao()
    return
  }

  processandoConfirmacao.value = true

  try {
    await confirmacao.acao()
    mostrarModalConfirmacao.value = false
    confirmacao.acao = null
  } finally {
    processandoConfirmacao.value = false
  }
}

const limparFormulario = () => {
  contratoEmEdicaoId.value = null

  Object.assign(formulario, {
    codigo: '',
    obra_id: '',
    percentual_royalty: 10,
    ano: anoAtual,
    data_inicio: '',
    data_fim: '',
    vigente: true,
    preparar_sei: false,
  })
}

const abrirModalNovoContrato = () => {
  limparMensagens()
  limparFormulario()
  mostrarModalContrato.value = true
}

const abrirModalEdicao = (contrato) => {
  limparMensagens()
  contratoEmEdicaoId.value = obterIdContrato(contrato)

  const obraId =
    contrato.obra_id ??
    contrato.id_obra ??
    contrato.obra?.id ??
    contrato.obra?.id_obras ??
    ''

  Object.assign(formulario, {
    codigo: contrato.codigo ?? contrato.numero ?? '',
    obra_id: obraId,
    percentual_royalty: obterPercentual(contrato),
    ano: obterAnoContrato(contrato) === '—'
      ? anoAtual
      : obterAnoContrato(contrato),
    data_inicio: String(obterDataInicio(contrato) ?? '').slice(0, 10),
    data_fim: String(obterDataFim(contrato) ?? '').slice(0, 10),
    vigente: contratoEstaVigente(contrato),
    preparar_sei: false,
  })

  mostrarModalContrato.value = true
}

const fecharModalContrato = () => {
  if (salvando.value) {
    return
  }

  mostrarModalContrato.value = false
  limparFormulario()
}

const carregarObras = async () => {
  carregandoObras.value = true

  try {
    const resposta = await obrasService.listar()
    obras.value = normalizarLista(resposta, 'obras')
  } catch (err) {
    console.error('Erro ao carregar obras:', err)
    obras.value = []
  } finally {
    carregandoObras.value = false
  }
}

const carregarContratos = async () => {
  loading.value = true
  error.value = null

  try {
    await carregarObras()

    const resposta = await contratosService.listar()

    contratos.value = normalizarLista(
      resposta,
      'contratos',
    )
  } catch (err) {
    console.error('Erro ao carregar contratos:', err)

    error.value =
      err.response?.data?.mensagem ||
      err.response?.data?.message ||
      err.message ||
      'Erro ao carregar contratos.'
  } finally {
    loading.value = false
  }
}

const validarFormulario = () => {
  if (!formulario.obra_id) {
    exibirMensagemErro('Selecione uma obra.')
    return false
  }

  const percentual = Number(formulario.percentual_royalty)

  if (
    Number.isNaN(percentual) ||
    percentual < 0 ||
    percentual > 100
  ) {
    exibirMensagemErro('Informe um percentual entre 0 e 100.')

    return false
  }

  if (!formulario.data_inicio) {
    exibirMensagemErro('Informe a data inicial da vigência.')
    return false
  }

  if (
    formulario.data_fim &&
    formulario.data_fim < formulario.data_inicio
  ) {
    exibirMensagemErro(
      'A data final não pode ser anterior à data inicial.',
    )

    return false
  }

  return true
}

const salvarContrato = async () => {
  if (!validarFormulario()) {
    return
  }

  salvando.value = true

  const payload = {
    codigo: formulario.codigo.trim() || null,
    obra_id: formulario.obra_id,
    percentual_royalty: Number(
      formulario.percentual_royalty,
    ),
    percentual: Number(
      formulario.percentual_royalty,
    ),
    ano: formulario.ano
      ? Number(formulario.ano)
      : null,
    data_inicio: formulario.data_inicio,
    data_fim: formulario.data_fim || null,
    vigente: normalizarBooleano(
      formulario.vigente,
      true,
    ),
    preparar_sei: Boolean(formulario.preparar_sei),
  }

  try {
    let contratoSalvo

    if (contratoEmEdicaoId.value) {
      contratoSalvo = await contratosService.atualizar(
        contratoEmEdicaoId.value,
        payload,
      )

      exibirMensagemSucesso(
        'Contrato atualizado com sucesso.',
      )
    } else {
      contratoSalvo = await contratosService.criar(payload)

      exibirMensagemSucesso(
        'Contrato cadastrado com sucesso.',
      )
    }

    const contratoCriado =
      contratoSalvo?.data ??
      contratoSalvo?.contrato ??
      contratoSalvo

    if (
      formulario.preparar_sei &&
      obterIdContrato(contratoCriado)
    ) {
      await contratosService.enviarSei(
        obterIdContrato(contratoCriado),
      )
    }

    mostrarModalContrato.value = false
    limparFormulario()

    await carregarContratos()
  } catch (err) {
    console.error('Erro ao salvar contrato:', err)
    exibirMensagemErro(
      obterMensagemErro(err, 'Erro ao salvar contrato.'),
    )
  } finally {
    salvando.value = false
  }
}

const excluirContrato = (contrato) => {
  const id = obterIdContrato(contrato)

  if (!id) {
    exibirMensagemErro('Não foi possível identificar o contrato.')
    return
  }

  abrirModalConfirmacao({
    titulo: 'Excluir contrato',
    subtitulo: 'Esta ação não poderá ser desfeita.',
    mensagem: `Deseja excluir o contrato "${obterCodigoContrato(contrato)}"?`,
    detalhe: 'O contrato será removido do sistema caso não existam vínculos que impeçam a exclusão.',
    textoBotao: 'Excluir contrato',
    tipo: 'danger',
    icone: 'fa-solid fa-trash',
    acao: async () => {
      try {
        await contratosService.excluir(id)

        contratos.value = contratos.value.filter((item) => {
          return String(obterIdContrato(item)) !== String(id)
        })

        exibirMensagemSucesso('Contrato excluído com sucesso.')
      } catch (err) {
        console.error('Erro ao excluir contrato:', err)
        exibirMensagemErro(
          obterMensagemErro(
            err,
            'Não foi possível excluir o contrato.',
          ),
        )
      }
    },
  })
}

const visualizarPdf = async (contrato) => {
  const id = obterIdContrato(contrato)

  if (!id) {
    return
  }

  acaoEmAndamentoId.value = id

  try {
    const resposta = await contratosService.obterPdf(id)

    const url =
      resposta?.url ??
      resposta?.data?.url ??
      resposta?.pdf_url ??
      resposta?.data?.pdf_url

    if (!url) {
      throw new Error(
        'A API não retornou a URL do documento.',
      )
    }

    window.open(url, '_blank', 'noopener,noreferrer')
  } catch (err) {
    console.error('Erro ao abrir PDF:', err)

    exibirMensagemErro(
      obterMensagemErro(err, 'Não foi possível abrir o PDF.'),
    )
  } finally {
    acaoEmAndamentoId.value = null
  }
}

const enviarParaSei = (contrato) => {
  const id = obterIdContrato(contrato)

  if (!id) {
    exibirMensagemErro('Não foi possível identificar o contrato.')
    return
  }

  abrirModalConfirmacao({
    titulo: 'Enviar contrato ao SEI',
    subtitulo: 'Confirme o envio para assinatura.',
    mensagem: `Deseja enviar o contrato "${obterCodigoContrato(contrato)}" ao SEI?`,
    detalhe: 'Após o envio, o status do contrato será atualizado conforme o retorno da integração.',
    textoBotao: 'Enviar ao SEI',
    tipo: 'warning',
    icone: 'fa-solid fa-paper-plane',
    acao: async () => {
      enviandoSeiId.value = id

      try {
        const resposta = await contratosService.enviarSei(id)
        const atualizado =
          resposta?.data?.contrato ??
          resposta?.contrato ??
          resposta?.data ??
          null

        if (atualizado && obterIdContrato(atualizado)) {
          const indice = contratos.value.findIndex((item) => {
            return String(obterIdContrato(item)) === String(id)
          })

          if (indice >= 0) {
            contratos.value.splice(indice, 1, {
              ...contratos.value[indice],
              ...atualizado,
            })
          }
        } else {
          await carregarContratos()
        }

        exibirMensagemSucesso(
          'Contrato enviado ao SEI com sucesso.',
        )
      } catch (err) {
        console.error('Erro ao enviar ao SEI:', err)
        exibirMensagemErro(
          obterMensagemErro(
            err,
            'Não foi possível enviar o contrato ao SEI.',
          ),
        )
      } finally {
        enviandoSeiId.value = null
      }
    },
  })
}

const abrirModalAditivo = (contrato) => {
  limparMensagens()
  contratoBaseAditivo.value = contrato

  Object.assign(formularioAditivo, {
    descricao: '',
    percentual_royalty: obterPercentual(contrato),
    data: new Date().toISOString().slice(0, 10),
  })

  mostrarModalAditivo.value = true
}

const fecharModalAditivo = () => {
  if (salvandoAditivo.value) {
    return
  }

  mostrarModalAditivo.value = false
  contratoBaseAditivo.value = null
}

const salvarAditivo = async () => {
  if (!formularioAditivo.descricao.trim()) {
    exibirMensagemErro('Informe a descrição do aditivo.')
    return
  }

  const contratoId = obterIdContrato(
    contratoBaseAditivo.value,
  )

  if (!contratoId) {
    exibirMensagemErro('Não foi possível identificar o contrato.')

    return
  }

  salvandoAditivo.value = true

  try {
    await contratosService.criarAditivo(
      contratoId,
      {
        descricao: formularioAditivo.descricao.trim(),
        percentual_royalty:
          formularioAditivo.percentual_royalty === ''
            ? null
            : Number(
                formularioAditivo.percentual_royalty,
              ),
        data: formularioAditivo.data || null,
      },
    )

    fecharModalAditivo()
    await carregarContratos()

    exibirMensagemSucesso(
      'Aditivo criado com sucesso.',
    )
  } catch (err) {
    console.error('Erro ao criar aditivo:', err)

    exibirMensagemErro(
      obterMensagemErro(err, 'Não foi possível criar o aditivo.'),
    )
  } finally {
    salvandoAditivo.value = false
  }
}

onMounted(() => {
  carregarContratos()
})
</script>

<style scoped>
.page-content-wrapper {
  width: 100%;
  max-width: 100%;
  min-width: 0;
  box-sizing: border-box;
  overflow-x: hidden;
}

.page-header {
  width: 100%;
  max-width: 100%;
  box-sizing: border-box;
  display: flex;
  align-items: flex-start;
  justify-content: space-between;
  gap: 24px;
  margin-bottom: 22px;
}

.page-header-actions {
  flex-shrink: 0;
}

.alert-info {
  padding: 14px 16px;
  border: 1px solid #bfdbfe;
  border-radius: 8px;
  display: flex;
  align-items: flex-start;
  gap: 11px;
  background: #eff6ff;
  color: #1e3a8a;
  font-size: 12px;
  line-height: 1.55;
}

.alert-info > i {
  margin-top: 2px;
  color: #3b82f6;
}

.alert-success {
  margin-bottom: 16px;
  padding: 13px 16px;
  border: 1px solid #bbf7d0;
  border-radius: 8px;
  display: flex;
  align-items: center;
  gap: 10px;
  background: #f0fdf4;
  color: #166534;
  font-size: 13px;
  font-weight: 500;
}

.table-wrapper {
  width: 100%;
  overflow-x: auto;
}

.table-wrapper table {
  min-width: 1350px;
}

.contract-code {
  color: #334155;
  font-family: monospace;
  font-size: 12px;
  white-space: nowrap;
}

.work-cell,
.author-cell {
  display: flex;
  align-items: center;
  gap: 9px;
}

.work-icon {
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

.work-info {
  min-width: 0;
}

.work-title,
.author-name {
  max-width: 220px;
  overflow: hidden;
  color: #0f172a;
  font-size: 13px;
  font-weight: 600;
  text-overflow: ellipsis;
  white-space: nowrap;
}

.work-isbn,
.author-document {
  margin-top: 2px;
  color: #64748b;
  font-size: 11px;
}

.table-secondary-text {
  color: #475569;
  font-size: 13px;
}

.date-cell {
  display: flex;
  align-items: center;
  gap: 7px;
  color: #475569;
  font-size: 12px;
  white-space: nowrap;
}

.date-cell i {
  color: #94a3b8;
  font-size: 10px;
}

.actions-group {
  display: flex;
  align-items: center;
  gap: 6px;
}

.action-delete {
  color: #dc2626;
}

.action-delete:hover {
  border-color: #fecaca;
  background: #fef2f2;
  color: #b91c1c;
}

.table-state {
  padding: 48px 20px;
  color: #64748b;
  text-align: center;
}

.state-content {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 12px;
}

.state-content > i {
  color: #94a3b8;
  font-size: 24px;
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

.badge-warning {
  background: #fef3c7;
  color: #92400e;
}

.alert-error {
  margin-bottom: 16px;
  padding: 13px 16px;
  border: 1px solid #fecaca;
  border-radius: 8px;
  display: flex;
  align-items: center;
  gap: 10px;
  background: #fef2f2;
  color: #b91c1c;
  font-size: 13px;
  font-weight: 500;
}

.alert-error span {
  flex: 1;
}

.alert-close {
  width: 28px;
  height: 28px;
  padding: 0;
  border: 0;
  border-radius: 6px;
  background: transparent;
  color: inherit;
  cursor: pointer;
}

.alert-close:hover {
  background: rgba(185, 28, 28, 0.08);
}

.btn-danger {
  border-color: #dc2626;
  background: #dc2626;
  color: #fff;
}

.btn-danger:hover:not(:disabled) {
  border-color: #b91c1c;
  background: #b91c1c;
}

.modal-confirmation {
  max-width: 480px;
}

.confirmation-body {
  display: flex;
  align-items: flex-start;
  gap: 16px;
}

.confirmation-body strong {
  color: #0f172a;
  font-size: 14px;
  line-height: 1.5;
}

.confirmation-body p {
  margin: 7px 0 0;
  color: #64748b;
  font-size: 12px;
  line-height: 1.55;
}

.confirmation-icon {
  width: 44px;
  min-width: 44px;
  height: 44px;
  border-radius: 10px;
  display: flex;
  align-items: center;
  justify-content: center;
  background: #fef3c7;
  color: #b45309;
  font-size: 18px;
}

.confirmation-icon.danger {
  background: #fee2e2;
  color: #dc2626;
}

/* Modal */

.modal-overlay {
  position: fixed;
  inset: 0;
  width: 100vw;
  height: 100vh;
  padding: 20px;
  box-sizing: border-box;
  display: flex;
  align-items: center;
  justify-content: center;
  background: rgba(15, 23, 42, 0.62);
  backdrop-filter: blur(4px);
  z-index: 9999;
}

.modal-box {
  width: 100%;
  max-width: 520px;
  max-height: calc(100vh - 40px);
  overflow: hidden;
  border: 1px solid #e2e8f0;
  border-radius: 12px;
  background: #fff;
  box-shadow: 0 24px 48px rgba(15, 23, 42, 0.18);
}

.modal-lg {
  max-width: 700px;
}

.modal-header {
  padding: 20px 24px;
  border-bottom: 1px solid #e2e8f0;
  display: flex;
  align-items: flex-start;
  justify-content: space-between;
  gap: 18px;
}

.modal-header h2 {
  margin: 0;
  color: #0f172a;
  font-size: 18px;
}

.modal-header p {
  margin: 5px 0 0;
  color: #64748b;
  font-size: 12px;
}

.close-btn {
  width: 34px;
  height: 34px;
  padding: 0;
  border: 0;
  border-radius: 7px;
  background: transparent;
  color: #94a3b8;
  cursor: pointer;
}

.close-btn:hover:not(:disabled) {
  background: #f1f5f9;
  color: #334155;
}

.modal-body {
  max-height: calc(100vh - 210px);
  padding: 24px;
  overflow-y: auto;
}

.form-section-title {
  margin-bottom: 16px;
  padding-bottom: 9px;
  border-bottom: 1px solid #e2e8f0;
  display: flex;
  align-items: center;
  gap: 8px;
  color: #0f172a;
  font-size: 12px;
  font-weight: 700;
  text-transform: uppercase;
}

.form-section-title i {
  color: #3b82f6;
}

.section-spacing {
  margin-top: 22px;
}

.form-group {
  margin-bottom: 16px;
  display: flex;
  flex-direction: column;
  gap: 7px;
}

.form-group label {
  color: #334155;
  font-size: 12px;
  font-weight: 600;
}

.form-full {
  width: 100%;
}

.form-input {
  width: 100%;
  min-height: 42px;
  padding: 9px 12px;
  box-sizing: border-box;
  border: 1px solid #cbd5e1;
  border-radius: 7px;
  outline: none;
  background: #fff;
  color: #0f172a;
  font-family: inherit;
  font-size: 13px;
}

.form-input:focus {
  border-color: #2563eb;
  box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
}

.grid-2-form {
  display: grid;
  grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
  gap: 16px;
}

.required {
  color: #dc2626;
}

.field-hint {
  color: #64748b;
  font-size: 11px;
}

.field-hint-error {
  color: #dc2626;
}

.input-suffix {
  position: relative;
}

.input-suffix .form-input {
  padding-right: 36px;
}

.input-suffix > span {
  position: absolute;
  top: 50%;
  right: 13px;
  color: #64748b;
  font-size: 13px;
  transform: translateY(-50%);
}

.selected-work {
  margin-bottom: 18px;
  padding: 12px 14px;
  border: 1px solid #dbeafe;
  border-radius: 8px;
  background: #eff6ff;
}

.selected-work strong,
.selected-work span {
  display: block;
}

.selected-work strong {
  color: #1e3a8a;
  font-size: 13px;
}

.selected-work span {
  margin-top: 3px;
  color: #475569;
  font-size: 11px;
}

.check-box {
  padding: 14px;
  border: 1px solid #dbeafe;
  border-radius: 8px;
  display: flex;
  align-items: flex-start;
  gap: 10px;
  background: #eff6ff;
  color: #334155;
  font-size: 12px;
  line-height: 1.5;
  cursor: pointer;
}

.check-box input {
  margin-top: 2px;
  accent-color: #2563eb;
}

.textarea-input {
  min-height: 120px;
  resize: vertical;
}

.modal-footer {
  padding: 16px 24px;
  border-top: 1px solid #e2e8f0;
  display: flex;
  justify-content: flex-end;
  gap: 10px;
  background: #f8fafc;
}

@media (max-width: 768px) {
  .page-header {
    flex-direction: column;
    align-items: stretch;
  }

  .page-header-actions,
  .page-header-actions .btn {
    width: 100%;
  }

  .grid-2-form {
    grid-template-columns: 1fr;
    gap: 0;
  }

  .modal-overlay {
    padding: 12px;
  }
}
</style>