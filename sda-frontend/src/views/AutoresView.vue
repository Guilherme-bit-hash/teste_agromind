<template>
  <div class="page-content-wrapper p-4">
    <div class="page-header">
      <div>
        <h1 class="page-title">Autores</h1>
        <p class="page-subtitle">Cadastro e gestão de autores e dados bancários</p>
      </div>
      <button class="btn btn-primary" @click="abrirModal()">
        <i class="fa-solid fa-plus"></i> Novo Autor
      </button>
    </div>

    <div class="card mb-2">
      <div class="card-header-custom">
        <div class="search-bar">
          <i class="fa-solid fa-search"></i>
          <input type="text" v-model="busca" placeholder="Buscar por nome ou CPF...">
        </div>
        <div class="filter-chips">
          <span class="filter-chip" :class="{ active: filtro === 'todos' }" @click="filtro = 'todos'">Todos</span>
          <span class="filter-chip" :class="{ active: filtro === 'ativos' }" @click="filtro = 'ativos'">Ativos</span>
          <span class="filter-chip" :class="{ active: filtro === 'inativos' }"
            @click="filtro = 'inativos'">Inativos</span>
        </div>
      </div>
    </div>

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
            <tr v-if="carregando">
              <td colspan="9" style="text-align:center;padding:2rem">Carregando...</td>
            </tr>
            <tr v-else-if="autoresFiltrados.length === 0">
              <td colspan="9" class="table-state">
                <div class="state-content">
                  <i class="fa-solid fa-user-pen"></i>
                  <span>{{ busca || filtro !== 'todos' ? 'Nenhum autor corresponde aos filtros.' : 'Nenhum autor encontrado.' }}</span>
                </div>
              </td>
            </tr>
            <tr v-for="autor in autoresPaginados" :key="autor.id_autores">
              <td>
                <div style="display:flex;align-items:center;gap:.65rem">
                  <div class="user-avatar sm">{{ autor.nome?.charAt(0) }}</div>
                  <div>
                    <div style="font-weight:500">{{ autor.nome }}</div>
                    <div style="font-size:.75rem;color:var(--text-muted)">{{ autor.email }}</div>
                  </div>
                </div>
              </td>
              <td style="font-size:.83rem">{{ autor.cpf_cnpj }}</td>
              <td style="font-size:.83rem">{{ autor.banco }}</td>
              <td style="font-size:.83rem">{{ autor.agencia }} / {{ autor.conta }}</td>
              <td><span class="obras-count">{{ autor.obras_count ?? 0 }}</span></td>
              <td class="text-money">R$ {{ autor.saldo_retido ?? '0,00' }}</td>
              <td><span class="badge badge-success">Dado</span></td>
              <td>
                <span class="badge" :class="autor.ativo ? 'badge-success' : 'badge-danger'">
                  {{ autor.ativo ? 'ativo' : 'inativo' }}
                </span>
              </td>
              <td>
                <div style="display:flex;gap:.3rem">
                  <button class="btn btn-outline btn-sm btn-icon" title="Editar" @click="abrirModal(autor)">
                    <i class="fa-solid fa-pen"></i>
                  </button>
                  <button class="btn btn-outline btn-sm btn-icon" title="Ver obras"
                    @click="$router.push({ name: 'obras', query: { autor: autor.id_autores } })">
                    <i class="fa-solid fa-book"></i>
                  </button>
                  <button class="btn btn-outline btn-sm btn-icon" title="Excluir" style="color:var(--danger)"
                    @click="excluir(autor)">
                    <i class="fa-solid fa-trash"></i>
                  </button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
        <Pagination :total="totalAutores" v-model:currentPage="paginaAtual" v-model:perPage="itensPorPagina" />
      </div>
    </div>

    <div v-if="modalAberto" class="modal-backdrop">
      <div class="modal-box">
        <div class="modal-header">
          <h3>{{ editando ? 'Editar Autor' : 'Novo Autor' }}</h3>
          <button type="button" class="modal-close-btn" @click="fecharModal">
            <i class="fa-solid fa-xmark"></i>
          </button>
        </div>
        <div class="modal-body">
          <div v-if="erroModal" class="modal-error" role="alert">
            <span>{{ erroModal }}</span>
            <button type="button" class="modal-error-close" aria-label="Fechar mensagem"
              @click="erroModal = ''">×</button>
          </div>

          <div class="form-section-title">Dados Pessoais</div>
          <div class="form-grid">
            <div class="form-group form-full">
              <label>Nome completo *</label>
              <input v-model="form.nome" type="text" placeholder="Nome do autor">
            </div>
            <div class="form-group">
              <label>Tipo de Pessoa *</label>
              <select v-model="form.tipo_pessoa">
                <option value="">Selecione...</option>
                <option value="F">Pessoa Física</option>
                <option value="J">Pessoa Jurídica</option>
              </select>
            </div>
            <div class="form-group">
              <label>CPF/CNPJ *</label>
              <input v-model="form.cpf_cnpj" type="text" placeholder="000.000.000-00" @input="mascaraCpfCnpj"
                maxlength="18">
            </div>
            <div class="form-group">
              <label>E-mail *</label>
              <input v-model="form.email" type="email" placeholder="email@exemplo.com">
            </div>
            <div class="form-group">
              <label>Telefone</label>
              <input v-model="form.telefone" type="text" placeholder="(00) 00000-0000" @input="mascaraTelefone"
                maxlength="15">
            </div>
            <div v-if="editando" class="form-group">
              <label>Status</label>
              <select v-model="form.ativo">
                <option :value="true">Ativo</option>
                <option :value="false">Inativo</option>
              </select>
            </div>
          </div>

          <div class="form-section-title">
            <i class="fa-solid fa-building-columns"></i>
            Dados Bancários
            <span class="readonly-badge">(somente leitura)</span>
          </div>

          <div class="form-grid">
            <div class="form-group">
              <label>Banco</label>
              <input v-model="form.banco" type="text" disabled class="form-input readonly"
                placeholder="Banco não informado">
            </div>
            <div class="form-group">
              <label>Agência</label>
              <input v-model="form.agencia" type="text" disabled class="form-input readonly"
                placeholder="Agência não informada">
            </div>
            <div class="form-group">
              <label>Conta</label>
              <input v-model="form.conta" type="text" disabled class="form-input readonly"
                placeholder="Conta não informada">
            </div>
            <div class="form-group">
              <label>Tipo de Conta</label>
              <input v-model="form.tipo_conta" type="text" disabled class="form-input readonly"
                placeholder="Tipo não informado">
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline" @click="fecharModal">Cancelar</button>
          <button type="button" class="btn btn-primary" @click="salvar" :disabled="salvando">
            {{ salvando ? 'Salvando...' : 'Salvar' }}
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onBeforeUnmount, watch } from 'vue'
import { useRouter } from 'vue-router'
import api from '../api'
import Pagination from '@/components/Pagination.vue'

const router = useRouter()

const autores = ref([])
const carregando = ref(false)
const salvando = ref(false)
const busca = ref('')
const filtro = ref('todos')
const modalAberto = ref(false)
const erroModal = ref('')
const editando = ref(null)

const paginaAtual = ref(1)
const itensPorPagina = ref(10)
const totalAutores = ref(0)
const servidorPaginado = ref(false)

const formVazio = () => ({
  nome: '',
  cpf_cnpj: '',
  email: '',
  telefone: '',
  tipo_pessoa: '',
  banco: '',
  agencia: '',
  conta: '',
  tipo_conta: '',
  cidade: '',
  estado: '',
  ativo: true
})

const form = ref(formVazio())

const autoresFiltrados = computed(() => {
  // Com paginação server-side, o backend já aplica busca e status.
  if (servidorPaginado.value) return autores.value

  const termo = busca.value.trim().toLocaleLowerCase('pt-BR').normalize('NFD').replace(/[\u0300-\u036f]/g, '')

  return autores.value.filter((autor) => {
    // Filtro por busca (nome, CPF/CNPJ, e-mail)
    if (termo) {
      const alvo = [
        autor.nome,
        autor.cpf_cnpj,
        autor.email,
      ].filter(Boolean).join(' ').toLocaleLowerCase('pt-BR').normalize('NFD').replace(/[\u0300-\u036f]/g, '')

      if (!alvo.includes(termo)) return false
    }

    // Filtro por status (ativos / inativos)
    const ativo = autor.ativo === undefined || autor.ativo === null
      ? true
      : Boolean(autor.ativo)

    if (filtro.value === 'ativos' && !ativo) return false
    if (filtro.value === 'inativos' && ativo) return false

    return true
  })
})

const autoresPaginados = computed(() => {
  if (servidorPaginado.value) return autoresFiltrados.value

  const inicio = (paginaAtual.value - 1) * itensPorPagina.value
  return autoresFiltrados.value.slice(inicio, inicio + itensPorPagina.value)
})

let controleRequisicao = null

async function carregar() {
  // Cancela a requisição anterior (evita race condition na busca)
  controleRequisicao?.abort()
  controleRequisicao = new AbortController()

  carregando.value = true

  try {
    const { data } = await api.get('/autores', {
      signal: controleRequisicao.signal,
      params: {
        paginar: true,
        por_pagina: itensPorPagina.value,
        page: paginaAtual.value,
        busca: busca.value || undefined,
        status: filtro.value !== 'todos' ? filtro.value : undefined,
      },
    })

    // Resposta paginada do Laravel: { data: [...], total, current_page, ... }
    servidorPaginado.value = Array.isArray(data?.data) && data?.total !== undefined
    autores.value = servidorPaginado.value
      ? data.data
      : Array.isArray(data)
        ? data
        : data.data ?? []

    totalAutores.value = servidorPaginado.value
      ? Number(data.total) || autores.value.length
      : autoresFiltrados.value.length
  } catch (erro) {
    if (erro.code === 'ERR_CANCELED' || erro.name === 'CanceledError') return
    console.error('Erro ao carregar autores:', erro)
    window.$toast.error(
      erro.response?.data?.message ||
      erro.response?.data?.mensagem ||
      'Erro ao carregar autores.'
    )
  } finally {
    carregando.value = false
  }
}

function abrirModal(autor = null) {
  erroModal.value = ''
  editando.value = autor

  form.value = autor
    ? {
      ...formVazio(),
      ...autor,
      agencia: formatarAgencia(autor.agencia),
      conta: formatarConta(autor.conta),
    }
    : formVazio()

  modalAberto.value = true
}

function fecharModal() {
  modalAberto.value = false
  editando.value = null
  erroModal.value = ''
}

async function salvar() {
  erroModal.value = ''

  if (!form.value.nome || !form.value.tipo_pessoa || !form.value.cpf_cnpj || !form.value.email) {
    erroModal.value = 'Preencha todos os campos obrigatórios.'
    return
  }

  salvando.value = true

  try {
    if (editando.value) {
      await api.put(`/autores/${editando.value.id_autores}`, form.value)
      window.$toast.success('Autor atualizado com sucesso!')
    } else {
      await api.post('/autores', form.value)
      window.$toast.success('Autor cadastrado com sucesso!')
    }

    await carregar()
    fecharModal()
  } catch (erro) {
    console.error('Erro ao salvar autor:', erro)

    if (erro.response?.data?.errors && typeof erro.response.data.errors === 'object') {
      const mensagens = Object.values(erro.response.data.errors).flat().filter(Boolean)
      erroModal.value = mensagens.join(' ') || 'Verifique os dados informados.'
    } else {
      erroModal.value = erro.response?.data?.message || erro.response?.data?.mensagem || 'Erro ao salvar autor.'
    }
  } finally {
    salvando.value = false
  }
}

async function excluir(autor) {
  if (!confirm(`Deseja excluir o autor "${autor.nome}"? Esta ação não pode ser desfeita.`)) {
    return
  }

  try {
    await api.delete(`/autores/${autor.id_autores}`)
    await carregar()
    window.$toast.success('Autor excluído com sucesso!')
  } catch (erro) {
    console.error('Erro ao excluir autor:', erro)
    window.$toast.error(
      erro.response?.data?.message ||
      erro.response?.data?.mensagem ||
      'Erro ao excluir autor.'
    )
  }
}

function mascaraCpfCnpj(e) {
  let v = e.target.value.replace(/\D/g, '')
  if (v.length <= 11) {
    v = v.replace(/(\d{3})(\d)/, '$1.$2')
      .replace(/(\d{3})(\d)/, '$1.$2')
      .replace(/(\d{3})(\d{1,2})$/, '$1-$2')
  } else {
    v = v.replace(/^(\d{2})(\d)/, '$1.$2')
      .replace(/^(\d{2})\.(\d{3})(\d)/, '$1.$2.$3')
      .replace(/\.(\d{3})(\d)/, '.$1/$2')
      .replace(/(\d{4})(\d)/, '$1-$2')
  }
  form.value.cpf_cnpj = v
}

function mascaraTelefone(e) {
  let v = e.target.value.replace(/\D/g, '')
  v = v.replace(/^(\d{2})(\d)/, '($1) $2')
  v = v.replace(/(\d{5})(\d{1,4})$/, '$1-$2')
  form.value.telefone = v
}

function formatarAgencia(valor) {
  const numeros = String(valor ?? '').replace(/\D/g, '').slice(0, 5)
  return numeros.replace(/(\d{4})(\d)/, '$1-$2')
}

function formatarConta(valor) {
  const numeros = String(valor ?? '').replace(/\D/g, '').slice(0, 12)
  return numeros.replace(/(\d+)(\d)$/, '$1-$2')
}

let debounceTimer = null

// Debounce: evita uma requisição por tecla digitada na busca
watch([busca, filtro], () => {
  clearTimeout(debounceTimer)
  debounceTimer = setTimeout(() => {
    paginaAtual.value = 1
    carregar()
  }, 400)
})

watch([paginaAtual, itensPorPagina], () => {
  if (servidorPaginado.value) carregar()
})

watch(autoresFiltrados, (lista) => {
  if (!servidorPaginado.value) totalAutores.value = lista.length
})

onBeforeUnmount(() => {
  controleRequisicao?.abort()
})

onMounted(carregar)
</script>

<style scoped>
.modal-error {
  display: flex;
  align-items: flex-start;
  justify-content: space-between;
  gap: 16px;
  width: 100%;
  margin-bottom: 20px;
  padding: 13px 15px;
  border: 1px solid #fecaca;
  border-radius: 8px;
  color: #991b1b;
  background: #fef2f2;
  font-size: 14px;
  line-height: 1.5;
}

.modal-error span {
  flex: 1;
}

.modal-error-close {
  flex-shrink: 0;
  padding: 0;
  border: 0;
  color: #991b1b;
  background: transparent;
  font-size: 20px;
  line-height: 1;
  cursor: pointer;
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

.table-wrapper table {
  min-width: 900px !important;
}

@media (max-width: 768px) {
  .card-header-custom {
    flex-direction: column !important;
    align-items: stretch !important;
  }

  .card-header-custom .search-bar {
    width: 100% !important;
  }

  .form-grid {
    grid-template-columns: 1fr !important;
  }

  .modal-box {
    max-width: 100% !important;
    margin: 12px !important;
  }
}

@media (max-width: 480px) {
  .page-content-wrapper {
    padding: 12px !important;
  }

  .table-wrapper table {
    min-width: 550px !important;
  }

  .actions-group .btn {
    padding: 4px 6px !important;
    font-size: 10px !important;
  }

  .modal-footer .btn {
    flex: 1 !important;
    min-width: 100px !important;
  }
}

.readonly-badge {
  font-size: 10px;
  font-weight: 400;
  color: #64748b;
  background: #f1f5f9;
  padding: 2px 8px;
  border-radius: 4px;
  margin-left: 8px;
}

.form-input.readonly {
  background-color: #f8fafc;
  color: #475569;
  cursor: not-allowed;
  opacity: 0.8;
}

.form-input.readonly::placeholder {
  color: #94a3b8;
}
</style>