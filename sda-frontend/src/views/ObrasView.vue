<template>
  <div class="page-content-wrapper">
    <div class="page-header">
      <div>
        <h1 class="page-title">Obras</h1>

        <p class="page-subtitle">
          Cadastro de obras com responsável financeiro único
        </p>
      </div>

      <div class="page-header-actions">
        <button class="btn btn-primary" type="button" @click="abrirModalNovaObra">
          <i class="fa-solid fa-plus"></i>
          <span>Nova Obra</span>
        </button>
      </div>
    </div>

    <!-- Autor selecionado na tela de autores -->
    <div v-if="autorSelecionadoId" class="selected-author-banner">
      <div class="selected-author-content">
        <div class="selected-author-icon">
          <i class="fa-solid fa-user"></i>
        </div>

        <div>
          <strong>
            Obras de
            {{ autorSelecionadoNome || nomeAutorSelecionado }}
          </strong>

          <span>
            A lista está filtrada pelo autor selecionado.
          </span>
        </div>
      </div>

      <button class="btn btn-outline btn-sm" type="button" @click="limparFiltroAutor">
        <i class="fa-solid fa-xmark"></i>
        Mostrar todas
      </button>
    </div>

    <!-- Pesquisa e filtros -->
    <div class="card mb-2">
      <div class="card-header-custom">
        <div class="search-bar">
          <i class="fa-solid fa-magnifying-glass"></i>

          <input v-model="busca" type="search" placeholder="Buscar por título, ISBN, editora ou autor..." />
        </div>

        <div class="filter-chips">
          <button class="filter-chip" :class="{ active: filtroStatus === 'todas' }" type="button"
            @click="filtroStatus = 'todas'">
            Todas
          </button>

          <button class="filter-chip" :class="{ active: filtroStatus === 'ativas' }" type="button"
            @click="filtroStatus = 'ativas'">
            Ativas
          </button>

          <button class="filter-chip" :class="{ active: filtroStatus === 'inativas' }" type="button"
            @click="filtroStatus = 'inativas'">
            Inativas
          </button>
        </div>
      </div>
    </div>

    <div v-if="mensagemSucesso" class="alert-success">
      <i class="fa-solid fa-circle-check"></i>
      <span>{{ mensagemSucesso }}</span>

      <button type="button" class="alert-close" aria-label="Fechar mensagem" @click="mensagemSucesso = ''">
        <i class="fa-solid fa-xmark"></i>
      </button>
    </div>



    <!-- Tabela -->
    <div class="card">
      <div class="table-wrapper">
        <table>
          <thead>
            <tr>
              <th>Título</th>
              <th>ISBN</th>
              <th>Ano</th>
              <th>Responsável Financeiro</th>
              <th>Categoria</th>
              <th>Status</th>
              <th>Ações</th>
            </tr>
          </thead>

          <tbody>
            <tr v-if="loading">
              <td colspan="7" class="table-state">
                <i class="fa-solid fa-spinner fa-spin"></i>
                Carregando obras...
              </td>
            </tr>

            <tr v-else-if="error">
              <td colspan="7" class="table-state text-danger">
                <div class="state-content">
                  <i class="fa-solid fa-circle-exclamation"></i>

                  <span>{{ error }}</span>

                  <button class="btn btn-outline btn-sm" type="button" @click="carregarObras">
                    Tentar novamente
                  </button>
                </div>
              </td>
            </tr>

            <tr v-else-if="obrasFiltradas.length === 0">
              <td colspan="7" class="table-state">
                <div class="state-content">
                  <i class="fa-solid fa-book-open"></i>

                  <span>
                    Nenhuma obra encontrada.
                  </span>
                </div>
              </td>
            </tr>

            <template v-else>
              <tr v-for="obra in obrasFiltradas" :key="obterIdObra(obra)">
                <td>
                  <div class="work-identification">
                    <div class="work-icon">
                      <i class="fa-solid fa-book"></i>
                    </div>

                    <div class="work-info">
                      <div class="work-title">
                        {{ obra.titulo || 'Obra sem título' }}
                      </div>

                      <div class="work-publisher">
                        {{
                          obra.editora ||
                          'Senac'
                        }}
                      </div>
                    </div>
                  </div>
                </td>

                <td class="isbn-cell">
                  {{ formatarIsbn(obra.isbn) }}
                </td>

                <td class="table-secondary-text">
                  {{ obra.ano_publicacao || '—' }}
                </td>

                <td>
                  <div class="author-cell">
                    <div class="user-avatar sm">
                      {{
                        obterInicial(
                          obterNomeAutor(obra),
                        )
                      }}
                    </div>

                    <div>
                      <div class="author-name">
                        {{ obterNomeAutor(obra) }}
                      </div>

                      <div class="author-document">
                        {{ obterDocumentoAutor(obra) }}
                      </div>
                    </div>
                  </div>
                </td>

                <td>
                  <span v-if="obterNomeCategoria(obra) !== '—'" class="badge badge-primary">
                    {{ obterNomeCategoria(obra) }}
                  </span>

                  <span v-else>
                    —
                  </span>
                </td>

                <td>
                  <span class="badge" :class="obraEstaAtiva(obra)
                    ? 'badge-success'
                    : 'badge-danger'
                    ">
                    {{
                      obraEstaAtiva(obra)
                        ? 'Ativa'
                        : 'Inativa'
                    }}
                  </span>
                </td>

                <td>
                  <div class="actions-group">
                    <button class="btn btn-outline btn-sm btn-icon" type="button" title="Editar obra"
                      @click="abrirModalEdicao(obra)">
                      <i class="fa-solid fa-pen"></i>
                    </button>

                    <button class="btn btn-outline btn-sm btn-icon action-delete" type="button" title="Excluir obra"
                      @click="solicitarExclusao(obra)">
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

    <!-- Modal -->
    <div v-if="mostrarModalObra" class="modal-overlay">
      <div class="modal-box modal-lg">
        <div class="modal-header">
          <div>
            <h2>
              {{
                obraEmEdicaoId
                  ? 'Editar Obra'
                  : 'Nova Obra'
              }}
            </h2>

            <p>
              {{
                obraEmEdicaoId
                  ? 'Atualize os dados cadastrais da obra.'
                  : 'Preencha os dados para cadastrar uma nova obra.'
              }}
            </p>
          </div>

          <button class="close-btn" type="button" :disabled="salvando" aria-label="Fechar modal"
            @click="fecharModalObra">
            <i class="fa-solid fa-xmark"></i>
          </button>
        </div>

        <form @submit.prevent="salvarObra">
          <div class="modal-body">
            <div v-if="mensagemErro" class="alert-error modal-alert-error" role="alert">
              <span>{{ mensagemErro }}</span>

              <button type="button" class="alert-close" aria-label="Fechar mensagem" @click="mensagemErro = ''">
                ×
              </button>
            </div>
            <div class="form-section-title">
              <i class="fa-solid fa-book"></i>
              Dados da Obra
            </div>

            <div class="form-group form-full">
              <label for="obra-titulo">
                Título da obra
                <span class="required">*</span>
              </label>

              <input id="obra-titulo" v-model="formulario.titulo" type="text" class="form-input"
                placeholder="Título da obra" :disabled="salvando" required />
            </div>

            <div class="grid-2-form">
              <div class="form-group">
                <label for="obra-isbn">
                  ISBN
                </label>

                <input id="obra-isbn" v-model="formulario.isbn" type="text" inputmode="numeric" class="form-input"
                  placeholder="978-85-000000-0-0" maxlength="17" :disabled="salvando" @input="mascaraIsbn" />
              </div>

              <div class="form-group">
                <label for="obra-editora">
                  Editora
                </label>

                <input id="obra-editora" v-model="formulario.editora" type="text" class="form-input" disabled />
              </div>
            </div>

            <div class="grid-2-form">
              <div class="form-group">
                <label for="obra-ano">
                  Ano de publicação
                </label>

                <input id="obra-ano" v-model="formulario.ano" type="number" class="form-input" placeholder="2026"
                  min="1000" :max="anoMaximo" :disabled="salvando" />
              </div>

              <div class="form-group">
                <label for="obra-status">
                  Status
                </label>

                <select id="obra-status" v-model="formulario.ativo" class="form-input" :disabled="salvando">
                  <option :value="true">
                    Ativa
                  </option>

                  <option :value="false">
                    Inativa
                  </option>
                </select>
              </div>
            </div>

            <div class="form-group form-full">
              <label for="obra-preco">
                Preço de Capa (R$)
              </label>

              <input id="obra-preco" v-model="formulario.preco_capa" type="text" inputmode="decimal" class="form-input"
                placeholder="0,00" :disabled="salvando" @input="mascaraPreco" />
            </div>

            <div class="form-group form-full">
              <label for="obra-tipo">
                Tipo da Obra
              </label>

              <select id="obra-tipo" v-model="formulario.tipo_obra" class="form-input" :disabled="salvando">
                <option value="">
                  Selecione o tipo...
                </option>

                <option value="Livro Físico">
                  Livro Físico
                </option>

                <option value="E-book">
                  E-book
                </option>

                <option value="Audiobook">
                  Audiobook
                </option>

                <option value="Coletânea">
                  Coletânea
                </option>
              </select>
            </div>

            <div class="form-group form-full">
              <label for="obra-categoria">
                Categoria
              </label>

              <select id="obra-categoria" v-model="formulario.categoria_id" class="form-input" :disabled="salvando ||
                carregandoAuxiliares
                ">
                <option value="">
                  Selecione uma categoria...
                </option>

                <option v-for="categoria in categorias" :key="obterIdCategoria(categoria)"
                  :value="obterIdCategoria(categoria)">
                  {{
                    categoria.nome ||
                    `Categoria ${obterIdCategoria(categoria)}`
                  }}
                </option>
              </select>
            </div>

            <div class="form-section-title section-spacing">
              <i class="fa-solid fa-user"></i>
              Responsável Financeiro
            </div>

            <div class="alert-info">
              <i class="fa-solid fa-circle-info"></i>

              <div>
                Todo pagamento de royalties desta obra será
                destinado à conta bancária do autor responsável.
              </div>
            </div>

            <div class="form-group form-full author-select-group">
              <label for="obra-autor">
                Autor responsável
                <span class="required">*</span>
              </label>

              <select id="obra-autor" v-model="formulario.autor_id" class="form-input" :disabled="salvando ||
                carregandoAuxiliares
                " required>
                <option value="">
                  Selecione o autor responsável...
                </option>

                <option v-for="autor in autoresDisponiveis" :key="obterIdAutor(autor)" :value="obterIdAutor(autor)">
                  {{ autor.nome }}
                  {{
                    autor.cpf_cnpj
                      ? `- ${formatarDocumento(autor.cpf_cnpj)}`
                      : ''
                  }}
                </option>
              </select>

              <span v-if="
                autoresDisponiveis.length === 0 &&
                !carregandoAuxiliares
              " class="field-hint field-hint-error">
                Nenhum autor ativo disponível. Cadastre ou
                reative um autor antes de cadastrar uma obra.
              </span>
            </div>
          </div>

          <div class="modal-footer">
            <button class="btn btn-outline" type="button" :disabled="salvando" @click="fecharModalObra">
              Cancelar
            </button>

            <button class="btn btn-primary" type="submit" :disabled="salvando ||
              carregandoAuxiliares ||
              autoresDisponiveis.length === 0
              ">
              <i :class="salvando
                ? 'fa-solid fa-spinner fa-spin'
                : 'fa-solid fa-floppy-disk'
                "></i>

              <span>
                {{
                  salvando
                    ? 'Salvando...'
                    : obraEmEdicaoId
                      ? 'Salvar Alterações'
                      : 'Salvar Obra'
                }}
              </span>
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- Confirmação de exclusão -->
    <div v-if="mostrarConfirmacaoExclusao" class="modal-overlay" @mousedown.self="fecharConfirmacaoExclusao">
      <div class="modal-box confirmation-modal">
        <div class="modal-header">
          <div>
            <h2>Excluir obra</h2>

            <p>
              Esta ação não poderá ser desfeita.
            </p>
          </div>

          <button class="close-btn" type="button" :disabled="excluindo" aria-label="Fechar confirmação"
            @click="fecharConfirmacaoExclusao">
            <i class="fa-solid fa-xmark"></i>
          </button>
        </div>

        <div class="modal-body confirmation-body">
          <div class="confirmation-icon">
            <i class="fa-solid fa-triangle-exclamation"></i>
          </div>

          <div>
            <strong>
              Deseja realmente excluir
              “{{ obraParaExcluir?.titulo || 'esta obra' }}”?
            </strong>

            <p>
              A exclusão poderá ser impedida caso existam vendas,
              contratos, apurações ou royalties vinculados.
            </p>
          </div>
        </div>

        <div class="modal-footer">
          <button class="btn btn-outline" type="button" :disabled="excluindo" @click="fecharConfirmacaoExclusao">
            Cancelar
          </button>

          <button class="btn btn-danger" type="button" :disabled="excluindo" @click="confirmarExclusao">
            <i :class="excluindo
              ? 'fa-solid fa-spinner fa-spin'
              : 'fa-solid fa-trash'
              "></i>

            <span>
              {{
                excluindo
                  ? 'Excluindo...'
                  : 'Excluir obra'
              }}
            </span>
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
  watch,
} from 'vue'

import {
  useRoute,
  useRouter,
} from 'vue-router'

import obrasService from '@/services/obrasService.js'
import autoresService from '@/services/autoresService.js'
import categoriasService from '@/services/categoriasService.js'

import {
  normalizarBooleano,
} from '@/utils/statusUtils.js'

const route = useRoute()
const router = useRouter()

const obras = ref([])
const autores = ref([])
const categorias = ref([])

const loading = ref(false)
const salvando = ref(false)
const excluindo = ref(false)
const carregandoAuxiliares = ref(false)

const error = ref(null)
const mensagemSucesso = ref('')
const mensagemErro = ref('')

const mostrarConfirmacaoExclusao = ref(false)
const obraParaExcluir = ref(null)

const busca = ref('')
const filtroStatus = ref('todas')

const mostrarModalObra = ref(false)
const obraEmEdicaoId = ref(null)

const autorSelecionadoId = ref(
  route.query.autor
    ? String(route.query.autor)
    : '',
)

const autorSelecionadoNome = ref(
  route.query.autorNome
    ? String(route.query.autorNome)
    : '',
)

const anoMaximo = new Date().getFullYear() + 5

const formulario = reactive({
  titulo: '',
  isbn: '',
  tipo_obra: '',
  editora: 'Senac',
  ano: '',
  preco_capa: '',
  ativo: true,
  autor_id: '',
  categoria_id: '',
})

const obterIdObra = (obra) => {
  return obra?.id ?? obra?.id_obras
}

const obterIdAutor = (autor) => {
  return autor?.id ?? autor?.id_autores
}

const obterIdCategoria = (categoria) => {
  return categoria?.id ?? categoria?.id_categorias
}

const obraEstaAtiva = (obra) => {
  return normalizarBooleano(
    obra?.ativo,
    true,
  )
}

const autorEstaAtivo = (autor) => {
  return normalizarBooleano(
    autor?.ativo,
    true,
  )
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

const autoresMap = computed(() => {
  return Object.fromEntries(
    autores.value.map((autor) => [
      String(obterIdAutor(autor)),
      autor,
    ]),
  )
})

const categoriasMap = computed(() => {
  return Object.fromEntries(
    categorias.value.map((categoria) => [
      String(obterIdCategoria(categoria)),
      categoria,
    ]),
  )
})

const autoresAtivos = computed(() => {
  return autores.value.filter((autor) => {
    return autorEstaAtivo(autor)
  })
})

/*
 * Na edição, mantém disponível o autor atual da obra,
 * mesmo que ele tenha sido inativado depois do cadastro.
 */
const autoresDisponiveis = computed(() => {
  const lista = [...autoresAtivos.value]

  if (!obraEmEdicaoId.value || !formulario.autor_id) {
    return lista
  }

  const autorAtual = autores.value.find((autor) => {
    return (
      String(obterIdAutor(autor)) ===
      String(formulario.autor_id)
    )
  })

  if (
    autorAtual &&
    !lista.some((autor) => {
      return (
        String(obterIdAutor(autor)) ===
        String(obterIdAutor(autorAtual))
      )
    })
  ) {
    lista.push(autorAtual)
  }

  return lista
})

const nomeAutorSelecionado = computed(() => {
  if (!autorSelecionadoId.value) {
    return ''
  }

  return (
    autoresMap.value[
      String(autorSelecionadoId.value)
    ]?.nome ||
    'Autor selecionado'
  )
})

const obrasFiltradas = computed(() => {
  const termo = busca.value
    .trim()
    .toLocaleLowerCase('pt-BR')

  return obras.value.filter((obra) => {
    const ativa = obraEstaAtiva(obra)

    const correspondeStatus =
      filtroStatus.value === 'todas' ||
      (
        filtroStatus.value === 'ativas' &&
        ativa
      ) ||
      (
        filtroStatus.value === 'inativas' &&
        !ativa
      )

    const autorId =
      obra?.autores?.[0]?.id_autores ??
      obra?.autores?.[0]?.id ??
      obra?.autor?.id_autores ??
      obra?.autor?.id ??
      obra?.autores_id_autores ??
      obra?.autor_id ??
      obra?.id_autor

    const correspondeAutor =
      !autorSelecionadoId.value ||
      String(autorId) ===
      String(autorSelecionadoId.value)

    const nomeAutor =
      obterNomeAutor(obra)

    const nomeCategoria =
      obterNomeCategoria(obra)

    const correspondeBusca =
      !termo ||
      String(obra.titulo ?? '')
        .toLocaleLowerCase('pt-BR')
        .includes(termo) ||
      String(obra.isbn ?? '')
        .toLocaleLowerCase('pt-BR')
        .includes(termo) ||
      String(obra.editora ?? '')
        .toLocaleLowerCase('pt-BR')
        .includes(termo) ||
      String(obra.ano_publicacao ?? '')
        .toLocaleLowerCase('pt-BR')
        .includes(termo) ||
      String(nomeAutor ?? '')
        .toLocaleLowerCase('pt-BR')
        .includes(termo) ||
      String(nomeCategoria ?? '')
        .toLocaleLowerCase('pt-BR')
        .includes(termo)

    return (
      correspondeStatus &&
      correspondeAutor &&
      correspondeBusca
    )
  })
})

const obterNomeAutor = (obra) => {
  const autorRelacionado =
    obra?.autores?.[0] ??
    obra?.autor

  if (autorRelacionado?.nome) {
    return autorRelacionado.nome
  }

  const autorId =
    autorRelacionado?.id_autores ??
    autorRelacionado?.id ??
    obra?.autores_id_autores ??
    obra?.autor_id ??
    obra?.id_autor

  if (!autorId) {
    return 'Autor não informado'
  }

  return (
    autoresMap.value[String(autorId)]?.nome ||
    'Autor não informado'
  )
}

const obterDocumentoAutor = (obra) => {
  const autorRelacionado =
    obra?.autores?.[0] ??
    obra?.autor

  if (autorRelacionado?.cpf_cnpj) {
    return formatarDocumento(
      autorRelacionado.cpf_cnpj,
    )
  }

  const autorId =
    autorRelacionado?.id_autores ??
    autorRelacionado?.id ??
    obra?.autores_id_autores ??
    obra?.autor_id ??
    obra?.id_autor

  const documento =
    autoresMap.value[String(autorId)]?.cpf_cnpj

  return documento
    ? formatarDocumento(documento)
    : 'Documento não informado'
}

const obterNomeCategoria = (obra) => {
  if (obra?.categoria?.nome) {
    return obra.categoria.nome
  }

  const categoriaId =
    obra?.categorias_id_categorias ??
    obra?.categoria_id ??
    obra?.id_categoria

  return (
    categoriasMap.value[
      String(categoriaId)
    ]?.nome ||
    '—'
  )
}

const obterInicial = (texto) => {
  return (
    String(texto ?? '')
      .trim()
      .charAt(0)
      .toUpperCase() ||
    'A'
  )
}

const formatarDocumento = (documento) => {
  if (!documento) {
    return '—'
  }

  const numeros =
    String(documento).replace(/\D/g, '')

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

const formatarIsbn = (isbn) => {
  if (!isbn) {
    return '—'
  }

  const numeros = String(isbn)
    .replace(/\D/g, '')
    .slice(0, 13)

  if (numeros.length !== 13) {
    return String(isbn)
  }

  return numeros.replace(
    /(\d{3})(\d{2})(\d{6})(\d)(\d)/,
    '$1-$2-$3-$4-$5',
  )
}

const limparMensagens = () => {
  mensagemSucesso.value = ''
  mensagemErro.value = ''
}

const exibirMensagemSucesso = (mensagem) => {
  limparMensagens()
  mensagemSucesso.value = mensagem

  window.setTimeout(() => {
    mensagemSucesso.value = ''
  }, 3500)
}

const exibirMensagemErro = (mensagem) => {
  limparMensagens()
  mensagemErro.value = mensagem
}

const obterMensagemErro = (
  err,
  mensagemPadrao,
) => {
  const errosValidacao =
    err?.response?.data?.errors

  if (
    errosValidacao &&
    typeof errosValidacao === 'object'
  ) {
    const primeiraMensagem =
      Object.values(errosValidacao)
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

const limparFormulario = () => {
  obraEmEdicaoId.value = null

  Object.assign(formulario, {
    titulo: '',
    isbn: '',
    tipo_obra: '',
    editora: 'Senac',
    ano: '',
    preco_capa: '',
    ativo: true,
    autor_id:
      autorSelecionadoId.value || '',
    categoria_id: '',
  })
}

const abrirModalNovaObra = () => {
  limparMensagens()
  limparFormulario()
  mostrarModalObra.value = true
}

const abrirModalEdicao = (obra) => {
  limparMensagens()

  obraEmEdicaoId.value =
    obterIdObra(obra)

  const autorId =
    obra.autores?.[0]?.id_autores ??
    obra.autores?.[0]?.id ??
    ''

  const categoriaId =
    obra.categorias_id_categorias ??
    obra.categoria_id ??
    obra.id_categoria ??
    obra.categoria?.id_categorias ??
    obra.categoria?.id ??
    ''

  Object.assign(formulario, {
    titulo: obra.titulo ?? '',
    isbn: obra.isbn ?? '',
    tipo_obra: obra.tipo_obra ?? '',
    editora: obra.editora ?? 'Senac',
    ano: obra.ano_publicacao ?? '',
    preco_capa: formatarPrecoParaInput(
      obra.preco_capa,
    ),
    ativo: obraEstaAtiva(obra),
    autor_id: autorId,
    categoria_id: categoriaId,
  })

  mostrarModalObra.value = true
}

const fecharModalObra = () => {
  if (salvando.value) {
    return
  }

  mostrarModalObra.value = false
  limparFormulario()
  limparMensagens()
}

const carregarAuxiliares = async () => {
  carregandoAuxiliares.value = true

  try {
    const [
      respostaAutores,
      respostaCategorias,
    ] = await Promise.all([
      autoresService.listar(),
      categoriasService.listar(),
    ])

    autores.value = normalizarLista(
      respostaAutores,
      'autores',
    )

    categorias.value = normalizarLista(
      respostaCategorias,
      'categorias',
    )
  } catch (err) {
    console.error(
      'Erro ao carregar autores ou categorias:',
      err,
    )

    autores.value = []
    categorias.value = []
  } finally {
    carregandoAuxiliares.value = false
  }
}

const carregarObras = async () => {
  loading.value = true
  error.value = null
  limparMensagens()

  try {
    await carregarAuxiliares()

    const resposta =
      await obrasService.listar()

    obras.value = normalizarLista(
      resposta,
      'obras',
    )
  } catch (err) {
    console.error(
      'Erro ao carregar obras:',
      err,
    )

    error.value =
      err.response?.data?.mensagem ||
      err.response?.data?.message ||
      err.message ||
      'Erro ao carregar obras.'
    window.$toast.error(error.value)
  } finally {
    loading.value = false
  }
}

const validarFormulario = () => {
  if (!formulario.titulo.trim()) {
    exibirMensagemErro(
      'Informe o título da obra.',
    )

    return false
  }

  if (!formulario.autor_id) {
    exibirMensagemErro(
      'Selecione o autor responsável pela obra.',
    )

    return false
  }

  const precoConvertido = converterPrecoParaNumero(
    formulario.preco_capa,
  )

  if (
    formulario.preco_capa === '' ||
    Number.isNaN(precoConvertido) ||
    precoConvertido < 0
  ) {
    exibirMensagemErro(
      'Informe um preço de capa válido.',
    )

    return false
  }

  if (formulario.ano) {
    const ano = Number(formulario.ano)

    if (
      !Number.isInteger(ano) ||
      ano < 1000 ||
      ano > anoMaximo
    ) {
      exibirMensagemErro(
        `Informe um ano válido entre 1000 e ${anoMaximo}.`,
      )

      return false
    }
  }

  return true
}

const salvarObra = async () => {
  limparMensagens()

  if (!validarFormulario()) {
    return
  }

  salvando.value = true

  const payload = {
    titulo: formulario.titulo.trim(),

    isbn:
      formulario.isbn.trim() ||
      null,

    tipo_obra:
      formulario.tipo_obra ||
      '',

    editora: 'Senac',

    ano_publicacao:
      formulario.ano
        ? Number(formulario.ano)
        : null,

    preco_capa: converterPrecoParaNumero(
      formulario.preco_capa,
    ),

    // O backend usa um status com 4 valores possíveis
    // (rascunho/publicado/esgotado/descontinuado). A tela mantém o
    // toggle simples Ativa/Inativa e mapeia para dois desses valores.
    status: normalizarBooleano(
      formulario.ativo,
      true,
    )
      ? 'publicado'
      : 'rascunho',

    categorias_id_categorias:
      formulario.categoria_id
        ? Number(formulario.categoria_id)
        : null,

    // O backend aceita múltiplos autores com percentual de
    // participação (somando 100%). Esta tela permite escolher só um
    // autor, que recebe 100% de participação automaticamente.
    autores: formulario.autor_id
      ? [
        {
          id_autores: Number(formulario.autor_id),
          percentual_participacao: 100,
        },
      ]
      : [],
  }

  try {
    if (obraEmEdicaoId.value) {
      await obrasService.atualizar(
        obraEmEdicaoId.value,
        payload,
      )

      exibirMensagemSucesso(
        'Obra atualizada com sucesso.',
      )
    } else {
      await obrasService.criar(
        payload,
      )

      exibirMensagemSucesso(
        'Obra cadastrada com sucesso.',
      )
    }

    mostrarModalObra.value = false
    limparFormulario()

    await carregarObras()
  } catch (err) {
    console.error(
      'Erro ao salvar obra:',
      err,
    )

    exibirMensagemErro(
      obterMensagemErro(
        err,
        'Erro ao salvar obra.',
      ),
    )
  } finally {
    salvando.value = false
  }
}

const solicitarExclusao = (obra) => {
  const id = obterIdObra(obra)

  if (!id) {
    exibirMensagemErro(
      'Não foi possível identificar a obra.',
    )

    return
  }

  obraParaExcluir.value = obra
  mostrarConfirmacaoExclusao.value = true
}

const fecharConfirmacaoExclusao = () => {
  if (excluindo.value) {
    return
  }

  mostrarConfirmacaoExclusao.value = false
  obraParaExcluir.value = null
}

const confirmarExclusao = async () => {
  const obra = obraParaExcluir.value
  const id = obterIdObra(obra)

  if (!id) {
    fecharConfirmacaoExclusao()

    exibirMensagemErro(
      'Não foi possível identificar a obra.',
    )

    return
  }

  excluindo.value = true
  limparMensagens()

  try {
    await obrasService.excluir(id)

    obras.value = obras.value.filter((item) => {
      return (
        String(obterIdObra(item)) !==
        String(id)
      )
    })

    mostrarConfirmacaoExclusao.value = false
    obraParaExcluir.value = null

    exibirMensagemSucesso(
      'Obra excluída com sucesso.',
    )
  } catch (err) {
    console.error(
      'Erro ao excluir obra:',
      err,
    )

    exibirMensagemErro(
      obterMensagemErro(
        err,
        'Não foi possível excluir a obra.',
      ),
    )
  } finally {
    excluindo.value = false
  }
}

const limparFiltroAutor = () => {
  autorSelecionadoId.value = ''
  autorSelecionadoNome.value = ''

  router.replace({
    path: route.path,

    query: {
      ...route.query,
      autor: undefined,
      autorNome: undefined,
    },
  })
}

watch(
  () => route.query.autor,

  (novoAutor) => {
    autorSelecionadoId.value =
      novoAutor
        ? String(novoAutor)
        : ''
  },
)

watch(
  () => route.query.autorNome,

  (novoNome) => {
    autorSelecionadoNome.value =
      novoNome
        ? String(novoNome)
        : ''
  },
)

onMounted(() => {
  carregarObras()
})

const mascaraIsbn = (event) => {
  const numeros = String(
    event.target.value ?? '',
  )
    .replace(/\D/g, '')
    .slice(0, 13)

  formulario.isbn = numeros
    .replace(/^(\d{3})(\d)/, '$1-$2')
    .replace(/^(\d{3})-(\d{2})(\d)/, '$1-$2-$3')
    .replace(
      /^(\d{3})-(\d{2})-(\d{6})(\d)/,
      '$1-$2-$3-$4',
    )
    .replace(
      /^(\d{3})-(\d{2})-(\d{6})-(\d)(\d)/,
      '$1-$2-$3-$4-$5',
    )
}

const mascaraPreco = (event) => {
  const numeros = String(
    event.target.value ?? '',
  ).replace(/\D/g, '')

  if (!numeros) {
    formulario.preco_capa = ''
    return
  }

  formulario.preco_capa = (
    Number(numeros) / 100
  ).toLocaleString('pt-BR', {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2,
  })
}

const converterPrecoParaNumero = (valor) => {
  if (
    valor === null ||
    valor === undefined ||
    valor === ''
  ) {
    return 0
  }

  const texto = String(valor).trim()

  if (texto.includes(',')) {
    return Number(
      texto
        .replace(/\./g, '')
        .replace(',', '.'),
    )
  }

  return Number(texto)
}

const formatarPrecoParaInput = (valor) => {
  if (
    valor === null ||
    valor === undefined ||
    valor === ''
  ) {
    return ''
  }

  return Number(valor).toLocaleString('pt-BR', {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2,
  })
}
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
  min-width: 0;
  max-width: 100%;
  box-sizing: border-box;
  display: flex;
  align-items: flex-start;
  justify-content: space-between;
  gap: 24px;
  margin-bottom: 22px;
}

.page-header>div:first-child {
  min-width: 0;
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

/*
 * O restante do estilo da pesquisa vem do main.css.
 * Aqui definimos apenas sua largura nesta tela.
 */
.search-bar {
  width: min(100%, 420px);
}

.selected-author-banner {
  width: 100%;
  margin-bottom: 16px;
  padding: 14px 16px;
  box-sizing: border-box;
  border: 1px solid #bfdbfe;
  border-radius: 9px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 16px;
  background: #eff6ff;
}

.selected-author-content {
  min-width: 0;
  display: flex;
  align-items: center;
  gap: 12px;
}

.selected-author-content strong {
  display: block;
  color: #1e3a8a;
  font-size: 13px;
}

.selected-author-content span {
  display: block;
  margin-top: 3px;
  color: #475569;
  font-size: 12px;
}

.selected-author-icon {
  width: 36px;
  min-width: 36px;
  height: 36px;
  border-radius: 8px;
  display: flex;
  align-items: center;
  justify-content: center;
  background: #dbeafe;
  color: #2563eb;
}

.alert-success {
  width: 100%;
  margin-bottom: 16px;
  padding: 13px 16px;
  box-sizing: border-box;
  display: flex;
  align-items: center;
  gap: 10px;
  background: #f0fdf4;
  border: 1px solid #bbf7d0;
  border-radius: 8px;
  color: #166534;
  font-size: 13px;
  font-weight: 500;
}

.alert-success span,
.alert-error span {
  flex: 1;
}

.alert-error {
  width: 100%;
  margin-bottom: 16px;
  padding: 13px 16px;
  box-sizing: border-box;
  display: flex;
  align-items: center;
  gap: 10px;
  background: #fef2f2;
  border: 1px solid #fecaca;
  border-radius: 8px;
  color: #991b1b;
  font-size: 13px;
  font-weight: 500;
}

.alert-close {
  width: 28px;
  min-width: 28px;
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

.table-wrapper {
  width: 100%;
  overflow-x: auto;
}

.table-wrapper table {
  min-width: 980px;
}

.work-identification {
  display: flex;
  align-items: center;
  gap: 10px;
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

.work-title {
  max-width: 260px;
  color: #0f172a;
  font-size: 13px;
  font-weight: 600;
  line-height: 1.4;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}

.work-publisher {
  max-width: 260px;
  margin-top: 2px;
  color: #64748b;
  font-size: 12px;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}

.isbn-cell {
  color: #475569;
  font-family: monospace;
  font-size: 12px;
}

.table-secondary-text {
  color: #475569;
  font-size: 13px;
}

.author-cell {
  display: flex;
  align-items: center;
  gap: 9px;
}

.author-name {
  max-width: 200px;
  color: #0f172a;
  font-size: 13px;
  font-weight: 500;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}

.author-document {
  margin-top: 2px;
  color: #64748b;
  font-size: 11px;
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
  justify-content: center;
  gap: 12px;
}

.state-content>i {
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

/* Modal */

.modal-overlay {
  position: fixed;
  inset: 0;
  width: 100vw;
  height: 100vh;
  padding: 20px;
  box-sizing: border-box;
  background-color: rgba(15, 23, 42, 0.62);
  backdrop-filter: blur(4px);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 9999;
}

.modal-box {
  width: 100%;
  max-width: 450px;
  max-height: calc(100vh - 40px);
  background-color: #ffffff;
  border: 1px solid rgba(226, 232, 240, 0.8);
  border-radius: 12px;
  box-shadow:
    0 24px 48px rgba(15, 23, 42, 0.18),
    0 8px 20px rgba(15, 23, 42, 0.1);
  overflow: hidden;
  animation: modal-slide-up 0.25s ease-out;
}

.modal-lg {
  max-width: 680px;
}

@keyframes modal-slide-up {
  from {
    opacity: 0;
    transform: translateY(18px) scale(0.99);
  }

  to {
    opacity: 1;
    transform: translateY(0) scale(1);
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
  line-height: 1.5;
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

.alert-info {
  margin-bottom: 16px;
  padding: 14px;
  border: 1px solid #bfdbfe;
  border-radius: 8px;
  display: flex;
  align-items: flex-start;
  gap: 11px;
  background: #eff6ff;
  color: #1e3a8a;
  font-size: 12px;
  line-height: 1.5;
}

.alert-info i {
  margin-top: 2px;
  flex-shrink: 0;
  color: #3b82f6;
  font-size: 15px;
}

.author-select-group {
  margin-bottom: 0;
}

.field-hint {
  font-size: 11px;
  line-height: 1.4;
}

.field-hint-error {
  color: #dc2626;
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

.confirmation-modal {
  max-width: 520px;
}

.confirmation-body {
  display: flex;
  align-items: flex-start;
  gap: 15px;
}

.confirmation-icon {
  width: 42px;
  min-width: 42px;
  height: 42px;
  border-radius: 9px;
  display: flex;
  align-items: center;
  justify-content: center;
  background: #fee2e2;
  color: #dc2626;
  font-size: 18px;
}

.confirmation-body strong {
  display: block;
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

.btn-danger {
  border: 1px solid #dc2626;
  background: #dc2626;
  color: #ffffff;
}

.btn-danger:hover:not(:disabled) {
  border-color: #b91c1c;
  background: #b91c1c;
}

@media (max-width: 768px) {
  .page-header {
    flex-direction: column;
    align-items: stretch;
  }

  .page-header-actions {
    width: 100%;
  }

  .page-header-actions .btn {
    width: 100%;
  }

  .selected-author-banner {
    align-items: stretch;
    flex-direction: column;
  }

  .selected-author-banner .btn {
    width: 100%;
  }

  .card-header-custom {
    align-items: stretch;
    flex-direction: column;
  }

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


/* === ObrasView - Responsividade === */
.table-wrapper table {
  min-width: 780px !important;
}

@media (max-width: 768px) {
  .card-header-custom {
    flex-direction: column !important;
    align-items: stretch !important;
  }

  .card-header-custom .search-bar {
    width: 100% !important;
  }

  .selected-author-banner {
    flex-direction: column !important;
    align-items: stretch !important;
  }

  .selected-author-banner .btn {
    width: 100% !important;
  }

  .modal-box {
    max-width: 100% !important;
    margin: 12px !important;
  }

  .grid-2-form {
    grid-template-columns: 1fr !important;
    gap: 0 !important;
  }
}

@media (max-width: 480px) {
  .page-content-wrapper {
    padding: 12px !important;
  }

  .work-title {
    max-width: 120px !important;
  }

  .author-name {
    max-width: 100px !important;
  }

  .actions-group .btn {
    padding: 4px 8px !important;
    font-size: 11px !important;
  }
}
</style>