<template>
  <div class="page-content-wrapper">
    <!-- Cabeçalho -->
    <div class="page-header">
      <div>
        <h1 class="page-title">Autores</h1>

        <p class="page-subtitle">
          Cadastro e gestão de autores e dados bancários
        </p>
      </div>

      <div class="page-header-actions">
        <button
          class="btn btn-primary"
          type="button"
          @click="abrirModalNovoAutor"
        >
          <i class="fa-solid fa-plus"></i>
          <span>Novo Autor</span>
        </button>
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
            placeholder="Buscar por nome, CPF ou e-mail..."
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
            :class="{ active: filtroStatus === 'ativos' }"
            type="button"
            @click="filtroStatus = 'ativos'"
          >
            Ativos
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

    <!-- Mensagens -->
    <div v-if="mensagemSucesso" class="alert alert-success">
      <i class="fa-solid fa-circle-check"></i>
      <div>
        <strong>Operação concluída</strong>
        <span>{{ mensagemSucesso }}</span>
      </div>
      <button
        type="button"
        class="alert-close"
        aria-label="Fechar mensagem"
        @click="mensagemSucesso = ''"
      >
        <i class="fa-solid fa-xmark"></i>
      </button>
    </div>

    <div v-if="mensagemErro" class="alert alert-error">
      <i class="fa-solid fa-circle-exclamation"></i>
      <div>
        <strong>Não foi possível concluir a operação</strong>
        <span>{{ mensagemErro }}</span>
      </div>
      <button
        type="button"
        class="alert-close"
        aria-label="Fechar mensagem"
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
              <th>Nome</th>
              <th>CPF/CNPJ</th>
              <th>Banco</th>
              <th>Agência/Conta</th>
              <th>Obras</th>
              <th>Saldo Retido</th>
              <th>Consentimento</th>
              <th>Status</th>
              <th>Ações</th>
            </tr>
          </thead>

          <tbody>
            <!-- Carregamento -->
            <tr v-if="loading">
              <td
                colspan="9"
                class="table-state"
              >
                <i class="fa-solid fa-spinner fa-spin"></i>
                Carregando autores...
              </td>
            </tr>

            <!-- Erro -->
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
                    @click="carregarAutores"
                  >
                    Tentar novamente
                  </button>
                </div>
              </td>
            </tr>

            <!-- Lista vazia -->
            <tr v-else-if="autoresFiltrados.length === 0">
              <td
                colspan="9"
                class="table-state"
              >
                <div class="state-content">
                  <i class="fa-solid fa-users"></i>

                  <span>
                    Nenhum autor encontrado.
                  </span>
                </div>
              </td>
            </tr>

            <!-- Autores -->
            <template v-else>
              <tr
                v-for="autor in autoresFiltrados"
                :key="obterIdAutor(autor)"
              >
                <td>
                  <div class="author-cell">
                    <div class="user-avatar sm">
                      {{ obterInicial(autor.nome) }}
                    </div>

                    <div class="author-identification">
                      <div class="author-name">
                        {{ autor.nome || 'Autor sem nome' }}
                      </div>

                      <div class="author-email">
                        {{ autor.email || 'E-mail não informado' }}
                      </div>
                    </div>
                  </div>
                </td>

                <td class="table-secondary-text">
                  {{ formatarDocumento(autor.cpf_cnpj) }}
                </td>

                <td class="table-secondary-text">
                  {{ autor.banco || '—' }}
                </td>

                <td class="table-secondary-text">
                  <template v-if="autor.agencia || autor.conta">
                    {{ autor.agencia || '—' }}
                    /
                    {{ autor.conta || '—' }}
                  </template>

                  <template v-else>
                    —
                  </template>
                </td>

                <td>
                  <span class="badge badge-primary">
                    {{
                      autor.obras_count ??
                      autor.obras?.length ??
                      0
                    }}
                  </span>
                </td>

                <td class="text-money">
                  {{
                    formatarMoeda(
                      autor.saldo_retido ??
                      autor.saldos_retidos_sum_valor ??
                      0,
                    )
                  }}
                </td>

                <td>
                  <span
                    class="badge"
                    :class="
                      possuiConsentimento(autor)
                        ? 'badge-success'
                        : 'badge-warning'
                    "
                  >
                    {{
                      possuiConsentimento(autor)
                        ? 'Concedido'
                        : 'Não concedido'
                    }}
                  </span>
                </td>

                <td>
                  <span
                    class="badge"
                    :class="
                      autorEstaAtivo(autor)
                        ? 'badge-success'
                        : 'badge-danger'
                    "
                  >
                    {{
                      autorEstaAtivo(autor)
                        ? 'Ativo'
                        : 'Inativo'
                    }}
                  </span>
                </td>

                <td>
                  <div class="actions-group">
                    <button
                      class="btn btn-outline btn-sm btn-icon"
                      type="button"
                      title="Editar autor"
                      @click="abrirModalEdicao(autor)"
                    >
                      <i class="fa-solid fa-pen"></i>
                    </button>

                    <button
                      class="btn btn-outline btn-sm btn-icon"
                      type="button"
                      title="Ver obras do autor"
                      @click="verObrasDoAutor(autor)"
                    >
                      <i class="fa-solid fa-book"></i>
                    </button>

                    <button
                      class="btn btn-outline btn-sm btn-icon action-delete"
                      type="button"
                      title="Excluir autor"
                      @click="solicitarExclusao(autor)"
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

    <!-- Confirmação de exclusão -->
    <div
      v-if="mostrarModalExclusao"
      class="modal-overlay"
      @mousedown.self="fecharModalExclusao"
    >
      <div class="modal-box modal-confirmation">
        <div class="modal-header">
          <div>
            <h2>Excluir Autor</h2>
            <p>Esta ação não poderá ser desfeita.</p>
          </div>

          <button
            class="close-btn"
            type="button"
            :disabled="excluindo"
            aria-label="Fechar confirmação"
            @click="fecharModalExclusao"
          >
            <i class="fa-solid fa-xmark"></i>
          </button>
        </div>

        <div class="modal-body">
          <div class="confirmation-content">
            <div class="confirmation-icon">
              <i class="fa-solid fa-triangle-exclamation"></i>
            </div>

            <div>
              <strong>
                Deseja realmente excluir
                “{{ autorParaExcluir?.nome || 'este autor' }}”?
              </strong>

              <p>
                A exclusão poderá ser impedida caso existam obras,
                royalties ou outros registros vinculados ao autor.
              </p>
            </div>
          </div>
        </div>

        <div class="modal-footer">
          <button
            class="btn btn-outline"
            type="button"
            :disabled="excluindo"
            @click="fecharModalExclusao"
          >
            Cancelar
          </button>

          <button
            class="btn btn-danger"
            type="button"
            :disabled="excluindo"
            @click="confirmarExclusao"
          >
            <i
              :class="
                excluindo
                  ? 'fa-solid fa-spinner fa-spin'
                  : 'fa-solid fa-trash'
              "
            ></i>
            {{ excluindo ? 'Excluindo...' : 'Excluir Autor' }}
          </button>
        </div>
      </div>
    </div>

    <!-- Modal -->
    <div
      v-if="mostrarModalAutor"
      class="modal-overlay"
      @mousedown.self="fecharModalAutor"
    >
      <div class="modal-box modal-lg">
        <div class="modal-header">
          <div>
            <h2>
              {{ autorEmEdicaoId ? 'Editar Autor' : 'Novo Autor' }}
            </h2>

            <p>
              {{
                autorEmEdicaoId
                  ? 'Atualize os dados cadastrais do autor.'
                  : 'Preencha os dados para cadastrar um novo autor.'
              }}
            </p>
          </div>

          <button
            class="close-btn"
            type="button"
            :disabled="salvando"
            aria-label="Fechar modal"
            @click="fecharModalAutor"
          >
            <i class="fa-solid fa-xmark"></i>
          </button>
        </div>

        <form @submit.prevent="salvarAutor">
          <div class="modal-body">
            <!-- Dados pessoais -->
            <div class="form-section-title">
              <i class="fa-solid fa-user"></i>
              Dados Pessoais
            </div>

            <div class="form-group form-full">
              <label for="autor-nome">
                Nome completo
                <span class="required">*</span>
              </label>

              <input
                id="autor-nome"
                v-model="formulario.nome"
                type="text"
                class="form-input"
                placeholder="Nome do autor"
                autocomplete="name"
                :disabled="salvando"
                required
              />
            </div>

            <div class="grid-2-form">
              <div class="form-group">
                <label for="autor-documento">
                  CPF/CNPJ
                  <span class="required">*</span>
                </label>

                <input
                  id="autor-documento"
                  v-model="formulario.cpf_cnpj"
                  type="text"
                  class="form-input"
                  placeholder="000.000.000-00"
                  :disabled="salvando"
                  maxlength="18"
                  required
                />
              </div>

              <div class="form-group">
                <label for="autor-status">
                  Status
                </label>

                <select
                  id="autor-status"
                  v-model="formulario.ativo"
                  class="form-input"
                  :disabled="salvando"
                >
                  <option :value="true">
                    Ativo
                  </option>

                  <option :value="false">
                    Inativo
                  </option>
                </select>
              </div>
            </div>

            <div class="grid-2-form">
              <div class="form-group">
                <label for="autor-email">
                  E-mail
                </label>

                <input
                  id="autor-email"
                  v-model="formulario.email"
                  type="email"
                  class="form-input"
                  placeholder="email@exemplo.com"
                  autocomplete="email"
                  :disabled="salvando"
                />
              </div>

              <div class="form-group">
                <label for="autor-telefone">
                  Telefone
                </label>

                <input
                  id="autor-telefone"
                  v-model="formulario.telefone"
                  type="text"
                  class="form-input"
                  placeholder="(11) 90000-0000"
                  autocomplete="tel"
                  :disabled="salvando"
                />
              </div>
            </div>

            <div class="grid-2-form">
              <div class="form-group">
                <label for="autor-tipo-pessoa">
                  Tipo de pessoa
                </label>

                <select
                  id="autor-tipo-pessoa"
                  v-model="formulario.tipo_pessoa"
                  class="form-input"
                  :disabled="salvando"
                >
                  <option value="fisica">
                    Pessoa Física
                  </option>

                  <option value="juridica">
                    Pessoa Jurídica
                  </option>
                </select>
              </div>

              <div class="form-group">
                <label for="autor-pix">
                  Chave Pix
                </label>

                <input
                  id="autor-pix"
                  v-model="formulario.pix"
                  type="text"
                  class="form-input"
                  placeholder="CPF, e-mail, telefone ou chave aleatória"
                  :disabled="salvando"
                />
              </div>
            </div>

            <!-- Dados bancários -->
            <div class="form-section-title section-spacing">
              <i class="fa-solid fa-building-columns"></i>
              Dados Bancários
            </div>

            <div class="form-group form-full">
              <label for="autor-banco">
                Banco
              </label>

              <input
                id="autor-banco"
                v-model="formulario.banco"
                type="text"
                class="form-input"
                placeholder="Nome do banco"
                :disabled="salvando"
              />
            </div>

            <div class="grid-2-form">
              <div class="form-group">
                <label for="autor-agencia">
                  Agência
                </label>

                <input
                  id="autor-agencia"
                  v-model="formulario.agencia"
                  type="text"
                  class="form-input"
                  placeholder="0000"
                  :disabled="salvando"
                />
              </div>

              <div class="form-group">
                <label for="autor-conta">
                  Conta
                </label>

                <input
                  id="autor-conta"
                  v-model="formulario.conta"
                  type="text"
                  class="form-input"
                  placeholder="00000-0"
                  :disabled="salvando"
                />
              </div>
            </div>

            <!-- LGPD -->
            <div class="form-section-title section-spacing">
              <i class="fa-solid fa-shield-halved"></i>
              Conformidade LGPD
            </div>

            <label class="consent-box">
              <input
                v-model="formulario.consentimento"
                type="checkbox"
                :disabled="salvando"
              />

              <span>
                O autor forneceu consentimento para utilização dos
                dados pessoais para fins cadastrais e de pagamento.
              </span>
            </label>
          </div>

          <div class="modal-footer">
            <button
              class="btn btn-outline"
              type="button"
              :disabled="salvando"
              @click="fecharModalAutor"
            >
              Cancelar
            </button>

            <button
              class="btn btn-primary"
              type="submit"
              :disabled="salvando"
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
                    : autorEmEdicaoId
                      ? 'Salvar Alterações'
                      : 'Salvar Autor'
                }}
              </span>
            </button>
          </div>
        </form>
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

import autoresService from '@/services/autoresService.js'
import { normalizarBooleano } from '@/utils/statusUtils.js'

const router = useRouter()

const autores = ref([])
const loading = ref(false)
const salvando = ref(false)
const error = ref(null)
const mensagemSucesso = ref('')
const mensagemErro = ref('')

const mostrarModalAutor = ref(false)
const mostrarModalExclusao = ref(false)

const autorEmEdicaoId = ref(null)
const autorParaExcluir = ref(null)

const excluindo = ref(false)

const busca = ref('')
const filtroStatus = ref('todos')

const formulario = reactive({
  nome: '',
  cpf_cnpj: '',
  email: '',
  telefone: '',
  tipo_pessoa: 'fisica',
  banco: '',
  agencia: '',
  conta: '',
  pix: '',
  ativo: true,
  consentimento: true,
})

const obterIdAutor = (autor) => {
  return autor?.id ?? autor?.id_autores
}

const autorEstaAtivo = (autor) => {
  return normalizarBooleano(autor?.ativo, true)
}

const possuiConsentimento = (autor) => {
  return normalizarBooleano(
    autor?.consentimento,
    false,
  )
}

const normalizarListaAutores = (resposta) => {
  if (Array.isArray(resposta)) {
    return resposta
  }

  if (Array.isArray(resposta?.data)) {
    return resposta.data
  }

  if (Array.isArray(resposta?.autores)) {
    return resposta.autores
  }

  if (Array.isArray(resposta?.data?.data)) {
    return resposta.data.data
  }

  return []
}

const normalizarRegistroAutor = (resposta) => {
  const dados = resposta?.data ?? resposta

  return dados?.autor ?? dados?.data ?? dados
}

const obterMensagemErro = (err, mensagemPadrao) => {
  const errosValidacao = err?.response?.data?.errors

  if (errosValidacao && typeof errosValidacao === 'object') {
    const mensagem = Object
      .values(errosValidacao)
      .flat()
      .find(Boolean)

    if (mensagem) {
      return String(mensagem)
    }
  }

  return (
    err?.response?.data?.mensagem ??
    err?.response?.data?.message ??
    err?.message ??
    mensagemPadrao
  )
}

const limparMensagens = () => {
  mensagemSucesso.value = ''
  mensagemErro.value = ''
}

const autoresFiltrados = computed(() => {
  const termo = busca.value
    .trim()
    .toLocaleLowerCase('pt-BR')

  return autores.value.filter((autor) => {
    const ativo = autorEstaAtivo(autor)

    const correspondeStatus =
      filtroStatus.value === 'todos' ||
      (filtroStatus.value === 'ativos' && ativo) ||
      (filtroStatus.value === 'inativos' && !ativo)

    const correspondeBusca =
      !termo ||
      String(autor.nome ?? '')
        .toLocaleLowerCase('pt-BR')
        .includes(termo) ||
      String(autor.cpf_cnpj ?? '')
        .toLocaleLowerCase('pt-BR')
        .includes(termo) ||
      String(autor.email ?? '')
        .toLocaleLowerCase('pt-BR')
        .includes(termo)

    return correspondeStatus && correspondeBusca
  })
})

const obterInicial = (nome) => {
  return (
    String(nome ?? '')
      .trim()
      .charAt(0)
      .toUpperCase() || 'A'
  )
}

const formatarDocumento = (documento) => {
  if (!documento) {
    return '—'
  }

  const numeros = String(documento).replace(/\D/g, '')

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

  return String(documento)
}

const formatarMoeda = (valor) => {
  return Number(valor ?? 0).toLocaleString('pt-BR', {
    style: 'currency',
    currency: 'BRL',
  })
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
  mensagemErro.value = mensagem
}

const limparFormulario = () => {
  autorEmEdicaoId.value = null

  Object.assign(formulario, {
    nome: '',
    cpf_cnpj: '',
    email: '',
    telefone: '',
    tipo_pessoa: 'fisica',
    banco: '',
    agencia: '',
    conta: '',
    pix: '',
    ativo: true,
    consentimento: true,
  })
}

const abrirModalNovoAutor = () => {
  limparMensagens()
  limparFormulario()
  mostrarModalAutor.value = true
}

const abrirModalEdicao = (autor) => {
  limparMensagens()
  autorEmEdicaoId.value = obterIdAutor(autor)

  Object.assign(formulario, {
    nome: autor.nome ?? '',
    cpf_cnpj: autor.cpf_cnpj ?? '',
    email: autor.email ?? '',
    telefone: autor.telefone ?? '',
    tipo_pessoa: autor.tipo_pessoa ?? 'fisica',
    banco: autor.banco ?? '',
    agencia: autor.agencia ?? '',
    conta: autor.conta ?? '',
    pix: autor.pix ?? '',
    ativo: autorEstaAtivo(autor),
    consentimento: possuiConsentimento(autor),
  })

  mostrarModalAutor.value = true
}

const fecharModalAutor = () => {
  if (salvando.value) {
    return
  }

  mostrarModalAutor.value = false
  limparFormulario()
}

const carregarAutores = async () => {
  loading.value = true
  error.value = null

  try {
    const resposta = await autoresService.listar()

    autores.value = normalizarListaAutores(resposta)
  } catch (err) {
    console.error('Erro ao carregar autores:', err)

    error.value = obterMensagemErro(
      err,
      'Erro ao carregar autores.',
    )
  } finally {
    loading.value = false
  }
}

const validarFormulario = () => {
  limparMensagens()

  if (!formulario.nome.trim()) {
    exibirMensagemErro('Informe o nome do autor.')
    return false
  }

  const documento = formulario.cpf_cnpj.replace(/\D/g, '')

  if (![11, 14].includes(documento.length)) {
    exibirMensagemErro(
      'Informe um CPF com 11 dígitos ou um CNPJ com 14 dígitos.',
    )
    return false
  }

  if (
    formulario.email &&
    !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(
      formulario.email.trim(),
    )
  ) {
    exibirMensagemErro('Informe um e-mail válido.')
    return false
  }

  return true
}

const salvarAutor = async () => {
  if (!validarFormulario()) {
    return
  }

  salvando.value = true
  limparMensagens()

  const payload = {
    nome: formulario.nome.trim(),
    cpf_cnpj: formulario.cpf_cnpj.replace(/\D/g, ''),
    email: formulario.email.trim() || null,
    telefone: formulario.telefone.trim() || null,
    tipo_pessoa: formulario.tipo_pessoa,
    banco: formulario.banco.trim() || null,
    agencia: formulario.agencia.trim() || null,
    conta: formulario.conta.trim() || null,
    pix: formulario.pix.trim() || null,
    ativo: normalizarBooleano(formulario.ativo, true),
    consentimento: normalizarBooleano(
      formulario.consentimento,
      false,
    ),
  }

  try {
    if (autorEmEdicaoId.value) {
      const id = autorEmEdicaoId.value
      const resposta = await autoresService.atualizar(id, payload)
      const retorno = normalizarRegistroAutor(resposta)

      const indice = autores.value.findIndex(
        (autor) => String(obterIdAutor(autor)) === String(id),
      )

      if (indice >= 0) {
        autores.value.splice(indice, 1, {
          ...autores.value[indice],
          ...payload,
          ...(retorno && typeof retorno === 'object' ? retorno : {}),
        })
      }

      exibirMensagemSucesso('Autor atualizado com sucesso.')
    } else {
      const resposta = await autoresService.criar(payload)
      const autorCriado = normalizarRegistroAutor(resposta)

      if (
        autorCriado &&
        typeof autorCriado === 'object' &&
        obterIdAutor(autorCriado)
      ) {
        autores.value.unshift(autorCriado)
      } else {
        await carregarAutores()
      }

      exibirMensagemSucesso('Autor cadastrado com sucesso.')
    }

    mostrarModalAutor.value = false
    limparFormulario()
  } catch (err) {
    console.error('Erro ao salvar autor:', err)

    exibirMensagemErro(
      obterMensagemErro(err, 'Erro ao salvar autor.'),
    )
  } finally {
    salvando.value = false
  }
}

const solicitarExclusao = (autor) => {
  limparMensagens()

  if (!obterIdAutor(autor)) {
    exibirMensagemErro(
      'Não foi possível identificar o autor.',
    )
    return
  }

  autorParaExcluir.value = autor
  mostrarModalExclusao.value = true
}

const fecharModalExclusao = () => {
  if (excluindo.value) {
    return
  }

  mostrarModalExclusao.value = false
  autorParaExcluir.value = null
}

const confirmarExclusao = async () => {
  const autor = autorParaExcluir.value
  const id = obterIdAutor(autor)

  if (!id) {
    fecharModalExclusao()
    exibirMensagemErro(
      'Não foi possível identificar o autor.',
    )
    return
  }

  excluindo.value = true
  limparMensagens()

  try {
    await autoresService.excluir(id)

    autores.value = autores.value.filter(
      (item) => String(obterIdAutor(item)) !== String(id),
    )

    mostrarModalExclusao.value = false
    autorParaExcluir.value = null

    exibirMensagemSucesso('Autor excluído com sucesso.')
  } catch (err) {
    console.error('Erro ao excluir autor:', err)

    mostrarModalExclusao.value = false
    autorParaExcluir.value = null

    exibirMensagemErro(
      obterMensagemErro(
        err,
        'Não foi possível excluir o autor.',
      ),
    )
  } finally {
    excluindo.value = false
  }
}

const verObrasDoAutor = (autor) => {
  const id = obterIdAutor(autor)

  if (!id) {
    exibirMensagemErro(
      'Não foi possível identificar o autor.',
    )

    return
  }

  router.push({
    path: '/obras',
    query: {
      autor: id,
      autorNome: autor.nome,
    },
  })
}

onMounted(() => {
  carregarAutores()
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
  margin-bottom: 22px;
  display: flex;
  align-items: flex-start;
  justify-content: space-between;
  gap: 24px;
}

.page-header-actions {
  display: flex;
  align-items: center;
  justify-content: flex-end;
  flex-shrink: 0;
  gap: 10px;
}

.card-header-custom {
  min-height: 64px;
  padding: 14px 18px;
  box-sizing: border-box;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 18px;
}

.search-bar {
  width: min(100%, 420px);
}

.table-wrapper {
  width: 100%;
  overflow-x: auto;
}

.table-wrapper table {
  min-width: 1240px;
}

.text-money {
  color: #166534;
  font-weight: 600;
  white-space: nowrap;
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

.author-cell {
  display: flex;
  align-items: center;
  gap: 10px;
}

.author-identification {
  min-width: 0;
}

.author-name {
  color: #0f172a;
  font-size: 13px;
  font-weight: 600;
}

.author-email {
  max-width: 220px;
  margin-top: 2px;
  overflow: hidden;
  color: #64748b;
  font-size: 12px;
  text-overflow: ellipsis;
  white-space: nowrap;
}

.table-secondary-text {
  color: #475569;
  font-size: 13px;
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
  justify-content: center;
  gap: 12px;
}

.state-content > i {
  color: #94a3b8;
  font-size: 24px;
}

.text-danger {
  color: #dc2626;
}

.alert {
  width: 100%;
  margin-bottom: 16px;
  padding: 13px 16px;
  box-sizing: border-box;
  border-radius: 9px;
  display: flex;
  align-items: flex-start;
  gap: 11px;
}

.alert > div {
  min-width: 0;
  flex: 1;
  display: flex;
  flex-direction: column;
  gap: 3px;
}

.alert strong {
  font-size: 13px;
}

.alert span {
  font-size: 12px;
  line-height: 1.45;
}

.alert-success {
  border: 1px solid #bbf7d0;
  background: #f0fdf4;
  color: #166534;
}

.alert-error {
  border: 1px solid #fecaca;
  background: #fef2f2;
  color: #991b1b;
}

.alert-close {
  width: 28px;
  height: 28px;
  padding: 0;
  border: 0;
  border-radius: 6px;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  background: transparent;
  color: inherit;
  cursor: pointer;
}

.alert-close:hover {
  background: rgba(15, 23, 42, 0.06);
}

.btn-danger {
  border-color: #dc2626;
  background: #dc2626;
  color: #ffffff;
}

.btn-danger:hover:not(:disabled) {
  border-color: #b91c1c;
  background: #b91c1c;
}

.badge-danger {
  background: #fee2e2;
  color: #b91c1c;
}

.badge-warning {
  background: #fef3c7;
  color: #92400e;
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
  background-color: rgba(15, 23, 42, 0.62);
  backdrop-filter: blur(4px);
  z-index: 9999;
}

.modal-box {
  width: 100%;
  max-width: 450px;
  max-height: calc(100vh - 40px);
  overflow: hidden;
  border: 1px solid rgba(226, 232, 240, 0.8);
  border-radius: 12px;
  background-color: #ffffff;
  box-shadow:
    0 24px 48px rgba(15, 23, 42, 0.18),
    0 8px 20px rgba(15, 23, 42, 0.1);
  animation: modal-slide-up 0.25s ease-out;
}

.modal-lg {
  max-width: 680px;
}

@keyframes modal-slide-up {
  from {
    opacity: 0;
    transform: translateY(18px);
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
  align-items: flex-start;
  justify-content: space-between;
  gap: 18px;
}

.modal-header h2 {
  margin: 0;
  color: #0f172a;
  font-size: 18px;
  font-weight: 700;
}

.modal-header p {
  margin: 5px 0 0;
  color: #64748b;
  font-size: 12px;
}

.close-btn {
  width: 34px;
  min-width: 34px;
  height: 34px;
  padding: 0;
  border: 0;
  border-radius: 7px;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  background: transparent;
  color: #94a3b8;
  font-size: 18px;
  cursor: pointer;
}

.close-btn:hover:not(:disabled) {
  background: #f1f5f9;
  color: #334155;
}

.close-btn:disabled {
  cursor: not-allowed;
  opacity: 0.5;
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
  letter-spacing: 0.04em;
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

.form-full {
  width: 100%;
}

.form-group label {
  color: #334155;
  font-size: 12px;
  font-weight: 600;
}

.required {
  color: #dc2626;
}

.form-input {
  width: 100%;
  min-height: 42px;
  padding: 9px 12px;
  box-sizing: border-box;
  border: 1px solid #cbd5e1;
  border-radius: 7px;
  outline: none;
  background: #ffffff;
  color: #0f172a;
  font-family: inherit;
  font-size: 13px;
}

.form-input:focus {
  border-color: #2563eb;
  box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
}

.form-input:disabled {
  cursor: not-allowed;
  background: #f8fafc;
  opacity: 0.7;
}

.grid-2-form {
  display: grid;
  grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
  gap: 16px;
}

.consent-box {
  padding: 14px;
  border: 1px solid #dbeafe;
  border-radius: 8px;
  display: flex;
  align-items: flex-start;
  gap: 10px;
  background: #eff6ff;
  color: #334155;
  font-size: 12px;
  font-weight: 400;
  line-height: 1.5;
  cursor: pointer;
}

.consent-box input {
  width: 16px;
  height: 16px;
  margin-top: 1px;
  flex-shrink: 0;
  accent-color: #2563eb;
}

.modal-footer {
  padding: 16px 24px;
  border-top: 1px solid #e2e8f0;
  display: flex;
  align-items: center;
  justify-content: flex-end;
  gap: 10px;
  background-color: #f8fafc;
}

.modal-confirmation {
  max-width: 520px;
}

.confirmation-content {
  display: flex;
  align-items: flex-start;
  gap: 14px;
}

.confirmation-icon {
  width: 42px;
  min-width: 42px;
  height: 42px;
  border-radius: 9px;
  display: flex;
  align-items: center;
  justify-content: center;
  background: #fef2f2;
  color: #dc2626;
  font-size: 18px;
}

.confirmation-content strong {
  display: block;
  color: #0f172a;
  font-size: 14px;
  line-height: 1.45;
}

.confirmation-content p {
  margin: 7px 0 0;
  color: #64748b;
  font-size: 12px;
  line-height: 1.55;
}

@media (max-width: 768px) {
  .page-header,
  .card-header-custom {
    align-items: stretch;
    flex-direction: column;
  }

  .page-header-actions,
  .page-header-actions .btn,
  .search-bar {
    width: 100%;
  }

  .filter-chips {
    overflow-x: auto;
  }

  .grid-2-form {
    grid-template-columns: 1fr;
    gap: 0;
  }

  .modal-overlay {
    padding: 12px;
  }

  .modal-box {
    max-height: calc(100vh - 24px);
  }

  .modal-body {
    max-height: calc(100vh - 200px);
    padding: 20px;
  }
}

@media (max-width: 480px) {
  .modal-header,
  .modal-body,
  .modal-footer {
    padding-left: 16px;
    padding-right: 16px;
  }

  .modal-footer {
    flex-direction: column-reverse;
  }

  .modal-footer .btn {
    width: 100%;
  }
}
</style>