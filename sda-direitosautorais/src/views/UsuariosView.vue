<script setup>
import {
  computed,
  onMounted,
  ref,
} from 'vue'

import api from '../api'
import { useAuthStore } from '../stores/auth'

const auth = useAuthStore()

const usuarios = ref([])
const carregando = ref(false)
const salvando = ref(false)
const excluindoId = ref(null)

const busca = ref('')
const filtroPerfil = ref('todos')

const modalAberto = ref(false)
const editando = ref(null)
const erroModal = ref('')

const mensagemErro = ref('')
const mensagemSucesso = ref('')

const formularioVazio = () => ({
  name: '',
  email: '',
  role: '',
  password: '',
  password_confirmation: '',
})

const form = ref(formularioVazio())

const usuariosFiltrados = computed(() => {
  const termo = busca.value
    .trim()
    .toLowerCase()

  return usuarios.value.filter((usuario) => {
    const correspondeBusca =
      !termo ||
      usuario.name
        ?.toLowerCase()
        .includes(termo) ||
      usuario.email
        ?.toLowerCase()
        .includes(termo)

    const correspondePerfil =
      filtroPerfil.value === 'todos' ||
      usuario.role === filtroPerfil.value

    return (
      correspondeBusca &&
      correspondePerfil
    )
  })
})

const totalAdministradores = computed(() => {
  return usuarios.value.filter(
    (usuario) =>
      usuario.role === 'admin',
  ).length
})

const totalAnalistas = computed(() => {
  return usuarios.value.filter(
    (usuario) =>
      usuario.role === 'analista',
  ).length
})

const totalAutores = computed(() => {
  return usuarios.value.filter(
    (usuario) =>
      usuario.role === 'autor',
  ).length
})

async function carregarUsuarios() {
  carregando.value = true
  mensagemErro.value = ''

  try {
    const { data } = await api.get(
      '/usuarios',
    )

    usuarios.value = Array.isArray(data)
      ? data
      : data?.data || []
  } catch (erro) {
    console.error(
      'Erro ao carregar usuários:',
      erro,
    )

    mensagemErro.value =
      erro.response?.data?.mensagem ||
      erro.response?.data?.message ||
      'Não foi possível carregar os usuários.'
  } finally {
    carregando.value = false
  }
}

function abrirModal(usuario = null) {
  erroModal.value = ''
  editando.value = usuario

  if (usuario) {
    form.value = {
      name: usuario.name || '',
      email: usuario.email || '',
      role: usuario.role || '',
      password: '',
      password_confirmation: '',
    }
  } else {
    form.value = formularioVazio()
  }

  modalAberto.value = true
}

function fecharModal() {
  if (salvando.value) {
    return
  }

  modalAberto.value = false
  editando.value = null
  erroModal.value = ''
  form.value = formularioVazio()
}

async function salvarUsuario() {
  erroModal.value = ''
  mensagemSucesso.value = ''

  if (
    !form.value.name.trim() ||
    !form.value.email.trim() ||
    !form.value.role
  ) {
    erroModal.value =
      'Preencha todos os campos obrigatórios.'

    return
  }

  if (
    !editando.value &&
    !form.value.password
  ) {
    erroModal.value =
      'Informe uma senha para o novo usuário.'

    return
  }

  if (
    form.value.password &&
    form.value.password.length < 8
  ) {
    erroModal.value =
      'A senha deve ter pelo menos 8 caracteres.'

    return
  }

  if (
    form.value.password !==
    form.value.password_confirmation
  ) {
    erroModal.value =
      'A confirmação da senha não confere.'

    return
  }

  salvando.value = true

  const payload = {
    name: form.value.name.trim(),
    email: form.value.email
      .trim()
      .toLowerCase(),
    role: form.value.role,
    password: form.value.password,
    password_confirmation:
      form.value.password_confirmation,
  }

  if (
    editando.value &&
    !payload.password
  ) {
    delete payload.password
    delete payload.password_confirmation
  }

  try {
    if (editando.value) {
      await api.put(
        `/usuarios/${editando.value.id}`,
        payload,
      )

      mensagemSucesso.value =
        'Usuário atualizado com sucesso.'
    } else {
      await api.post(
        '/usuarios',
        payload,
      )

      mensagemSucesso.value =
        'Usuário cadastrado com sucesso.'
    }

    await carregarUsuarios()
    fecharModal()
  } catch (erro) {
    console.error(
      'Erro ao salvar usuário:',
      erro,
    )

    const errosValidacao =
      erro.response?.data?.errors

    if (
      errosValidacao &&
      typeof errosValidacao === 'object'
    ) {
      erroModal.value =
        Object.values(errosValidacao)
          .flat()
          .filter(Boolean)
          .join(' ')

      return
    }

    erroModal.value =
      erro.response?.data?.mensagem ||
      erro.response?.data?.message ||
      'Não foi possível salvar o usuário.'
  } finally {
    salvando.value = false
  }
}

async function excluirUsuario(usuario) {
  if (
    Number(usuario.id) ===
    Number(auth.user?.id)
  ) {
    mensagemErro.value =
      'Você não pode excluir o próprio usuário.'

    return
  }

  const confirmou = window.confirm(
    `Deseja excluir o usuário "${usuario.name}"?`,
  )

  if (!confirmou) {
    return
  }

  excluindoId.value = usuario.id
  mensagemErro.value = ''
  mensagemSucesso.value = ''

  try {
    const { data } = await api.delete(
      `/usuarios/${usuario.id}`,
    )

    usuarios.value =
      usuarios.value.filter(
        (item) =>
          item.id !== usuario.id,
      )

    mensagemSucesso.value =
      data?.mensagem ||
      'Usuário excluído com sucesso.'
  } catch (erro) {
    console.error(
      'Erro ao excluir usuário:',
      erro,
    )

    mensagemErro.value =
      erro.response?.data?.mensagem ||
      erro.response?.data?.message ||
      'Não foi possível excluir o usuário.'
  } finally {
    excluindoId.value = null
  }
}

function nomePerfil(role) {
  const perfis = {
    admin: 'Administrador',
    analista: 'Analista',
    autor: 'Autor',
  }

  return perfis[role] || 'Usuário'
}

function classePerfil(role) {
  return {
    'badge-danger': role === 'admin',
    'badge-warning': role === 'analista',
    'badge-success': role === 'autor',
  }
}

function formatarData(data) {
  if (!data) {
    return '—'
  }

  const valor = new Date(data)

  if (Number.isNaN(valor.getTime())) {
    return '—'
  }

  return new Intl.DateTimeFormat(
    'pt-BR',
    {
      dateStyle: 'short',
      timeStyle: 'short',
    },
  ).format(valor)
}

onMounted(carregarUsuarios)
</script>

<template>
  <div class="page-content-wrapper p-4">
    <div class="page-header">
      <div>
        <h1 class="page-title">
          Usuários
        </h1>

        <p class="page-subtitle">
          Gerencie usuários e permissões de acesso ao sistema
        </p>
      </div>

      <button
        type="button"
        class="btn btn-primary"
        @click="abrirModal()"
      >
        <i class="fa-solid fa-user-plus"></i>
        Novo Usuário
      </button>
    </div>

    <div
      v-if="mensagemErro"
      class="alert alert-danger mb-3"
      role="alert"
    >
      <i class="fa-solid fa-circle-exclamation"></i>
      <span>{{ mensagemErro }}</span>

      <button
        type="button"
        class="alert-close"
        @click="mensagemErro = ''"
      >
        ×
      </button>
    </div>

    <div
      v-if="mensagemSucesso"
      class="alert alert-success mb-3"
      role="status"
    >
      <i class="fa-solid fa-circle-check"></i>
      <span>{{ mensagemSucesso }}</span>

      <button
        type="button"
        class="alert-close"
        @click="mensagemSucesso = ''"
      >
        ×
      </button>
    </div>

    <div class="user-summary">
      <button
        type="button"
        class="summary-card"
        :class="{
          active:
            filtroPerfil === 'todos',
        }"
        @click="filtroPerfil = 'todos'"
      >
        <i class="fa-solid fa-users"></i>

        <span>
          <strong>{{ usuarios.length }}</strong>
          <small>Todos</small>
        </span>
      </button>

      <button
        type="button"
        class="summary-card"
        :class="{
          active:
            filtroPerfil === 'admin',
        }"
        @click="filtroPerfil = 'admin'"
      >
        <i class="fa-solid fa-user-shield"></i>

        <span>
          <strong>
            {{ totalAdministradores }}
          </strong>
          <small>Administradores</small>
        </span>
      </button>

      <button
        type="button"
        class="summary-card"
        :class="{
          active:
            filtroPerfil === 'analista',
        }"
        @click="filtroPerfil = 'analista'"
      >
        <i class="fa-solid fa-user-gear"></i>

        <span>
          <strong>
            {{ totalAnalistas }}
          </strong>
          <small>Analistas</small>
        </span>
      </button>

      <button
        type="button"
        class="summary-card"
        :class="{
          active:
            filtroPerfil === 'autor',
        }"
        @click="filtroPerfil = 'autor'"
      >
        <i class="fa-solid fa-user-pen"></i>

        <span>
          <strong>{{ totalAutores }}</strong>
          <small>Autores</small>
        </span>
      </button>
    </div>

    <div class="card mb-3">
      <div class="card-header-custom">
        <div class="search-bar">
          <i class="fa-solid fa-search"></i>

          <input
            v-model="busca"
            type="text"
            placeholder="Buscar por nome ou e-mail..."
          >
        </div>

        <select
          v-model="filtroPerfil"
          class="role-filter"
        >
          <option value="todos">
            Todos os perfis
          </option>

          <option value="admin">
            Administradores
          </option>

          <option value="analista">
            Analistas
          </option>

          <option value="autor">
            Autores
          </option>
        </select>
      </div>
    </div>

    <div class="card">
      <div class="table-wrapper">
        <table>
          <thead>
            <tr>
              <th>Usuário</th>
              <th>Perfil</th>
              <th>Cadastro</th>
              <th>Última atualização</th>
              <th>Ações</th>
            </tr>
          </thead>

          <tbody>
            <tr v-if="carregando">
              <td
                colspan="5"
                class="table-empty"
              >
                <i class="fa-solid fa-spinner fa-spin"></i>
                Carregando usuários...
              </td>
            </tr>

            <tr
              v-else-if="
                usuariosFiltrados.length === 0
              "
            >
              <td
                colspan="5"
                class="table-empty"
              >
                Nenhum usuário encontrado.
              </td>
            </tr>

            <tr
              v-for="usuario in usuariosFiltrados"
              v-else
              :key="usuario.id"
            >
              <td>
                <div class="user-cell">
                  <div class="user-avatar">
                    {{
                      usuario.name
                        ?.charAt(0)
                        .toUpperCase()
                    }}
                  </div>

                  <div>
                    <strong>
                      {{ usuario.name }}
                    </strong>

                    <span>
                      {{ usuario.email }}
                    </span>
                  </div>
                </div>
              </td>

              <td>
                <span
                  class="badge"
                  :class="
                    classePerfil(usuario.role)
                  "
                >
                  {{ nomePerfil(usuario.role) }}
                </span>
              </td>

              <td>
                {{ formatarData(usuario.created_at) }}
              </td>

              <td>
                {{ formatarData(usuario.updated_at) }}
              </td>

              <td>
                <div class="table-actions">
                  <button
                    type="button"
                    class="btn btn-outline btn-sm btn-icon"
                    title="Editar usuário"
                    @click="abrirModal(usuario)"
                  >
                    <i class="fa-solid fa-pen"></i>
                  </button>

                  <button
                    type="button"
                    class="btn btn-outline btn-sm btn-icon delete-button"
                    title="Excluir usuário"
                    :disabled="
                      excluindoId === usuario.id ||
                      Number(usuario.id) ===
                        Number(auth.user?.id)
                    "
                    @click="excluirUsuario(usuario)"
                  >
                    <i
                      :class="
                        excluindoId === usuario.id
                          ? 'fa-solid fa-spinner fa-spin'
                          : 'fa-solid fa-trash'
                      "
                    ></i>
                  </button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <div
      v-if="modalAberto"
      class="modal-backdrop"
    >
      <div class="modal-box user-modal">
        <div class="modal-header">
          <h3>
            {{
              editando
                ? 'Editar Usuário'
                : 'Novo Usuário'
            }}
          </h3>

          <button
            type="button"
            class="modal-close-btn"
            @click="fecharModal"
          >
            <i class="fa-solid fa-xmark"></i>
          </button>
        </div>

        <form @submit.prevent="salvarUsuario">
          <div class="modal-body">
            <div
              v-if="erroModal"
              class="modal-error"
              role="alert"
            >
              <span>{{ erroModal }}</span>

              <button
                type="button"
                @click="erroModal = ''"
              >
                ×
              </button>
            </div>

            <div class="form-grid">
              <div class="form-group form-full">
                <label>Nome completo *</label>

                <input
                  v-model="form.name"
                  type="text"
                  placeholder="Nome do usuário"
                  maxlength="255"
                  autocomplete="name"
                >
              </div>

              <div class="form-group form-full">
                <label>E-mail *</label>

                <input
                  v-model="form.email"
                  type="email"
                  placeholder="usuario@exemplo.com"
                  maxlength="255"
                  autocomplete="email"
                >
              </div>

              <div class="form-group form-full">
                <label>Perfil de acesso *</label>

                <select v-model="form.role">
                  <option value="">
                    Selecione...
                  </option>

                  <option value="admin">
                    Administrador
                  </option>

                  <option value="analista">
                    Analista
                  </option>

                  <option value="autor">
                    Autor
                  </option>
                </select>
              </div>

              <div class="form-group">
                <label>
                  {{
                    editando
                      ? 'Nova senha'
                      : 'Senha *'
                  }}
                </label>

                <input
                  v-model="form.password"
                  type="password"
                  placeholder="Mínimo de 8 caracteres"
                  autocomplete="new-password"
                >

                <small v-if="editando">
                  Deixe vazio para manter a senha atual.
                </small>
              </div>

              <div class="form-group">
                <label>
                  {{
                    editando
                      ? 'Confirmar nova senha'
                      : 'Confirmar senha *'
                  }}
                </label>

                <input
                  v-model="
                    form.password_confirmation
                  "
                  type="password"
                  placeholder="Digite a senha novamente"
                  autocomplete="new-password"
                >
              </div>
            </div>
          </div>

          <div class="modal-footer">
            <button
              type="button"
              class="btn btn-outline"
              :disabled="salvando"
              @click="fecharModal"
            >
              Cancelar
            </button>

            <button
              type="submit"
              class="btn btn-primary"
              :disabled="salvando"
            >
              <i
                v-if="salvando"
                class="fa-solid fa-spinner fa-spin"
              ></i>

              {{
                salvando
                  ? 'Salvando...'
                  : 'Salvar'
              }}
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<style scoped>
.user-summary {
  display: grid;
  grid-template-columns:
    repeat(4, minmax(0, 1fr));
  gap: 14px;
  margin-bottom: 18px;
}

.summary-card {
  display: flex;
  align-items: center;
  gap: 13px;

  padding: 16px;

  color: var(--text);
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: var(--radius);

  cursor: pointer;
  text-align: left;
}

.summary-card:hover,
.summary-card.active {
  border-color: var(--primary);
}

.summary-card.active {
  box-shadow:
    0 0 0 3px var(--primary-light);
}

.summary-card > i {
  display: flex;
  align-items: center;
  justify-content: center;

  width: 42px;
  height: 42px;

  color: var(--primary);
  background: var(--primary-light);
  border-radius: 11px;
}

.summary-card span {
  display: flex;
  flex-direction: column;
}

.summary-card strong {
  font-size: 20px;
}

.summary-card small {
  color: var(--text-muted);
  font-size: 12px;
}

.role-filter {
  width: 210px;
}

.user-cell {
  display: flex;
  align-items: center;
  gap: 11px;
}

.user-avatar {
  display: flex;
  flex: 0 0 38px;
  align-items: center;
  justify-content: center;

  width: 38px;
  height: 38px;

  color: #ffffff;
  background: var(--primary);
  border-radius: 50%;

  font-size: 13px;
  font-weight: 800;
}

.user-cell > div:last-child {
  display: flex;
  flex-direction: column;
  min-width: 0;
}

.user-cell strong,
.user-cell span {
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}

.user-cell strong {
  color: var(--text);
  font-size: 13px;
}

.user-cell span {
  margin-top: 3px;
  color: var(--text-muted);
  font-size: 12px;
}

.table-actions {
  display: flex;
  gap: 6px;
}

.delete-button {
  color: var(--danger);
}

.table-empty {
  padding: 36px !important;
  color: var(--text-muted);
  text-align: center;
}

.user-modal {
  max-width: 620px;
}

.modal-error {
  display: flex;
  align-items: flex-start;
  justify-content: space-between;
  gap: 16px;

  margin-bottom: 18px;
  padding: 13px 15px;

  color: #991b1b;
  background: #fef2f2;
  border: 1px solid #fecaca;
  border-radius: 8px;

  font-size: 14px;
  line-height: 1.5;
}

.modal-error span {
  flex: 1;
}

.modal-error button {
  padding: 0;
  color: inherit;
  background: transparent;
  border: 0;

  font-size: 20px;
  cursor: pointer;
}

.form-group small {
  display: block;
  margin-top: 5px;
  color: var(--text-muted);
  font-size: 11px;
}

.alert {
  display: flex;
  align-items: center;
  gap: 10px;
}

.alert span {
  flex: 1;
}

.alert-close {
  padding: 0;
  color: inherit;
  background: transparent;
  border: 0;

  font-size: 20px;
  cursor: pointer;
}

@media (max-width: 900px) {
  .user-summary {
    grid-template-columns:
      repeat(2, minmax(0, 1fr));
  }
}

@media (max-width: 600px) {
  .user-summary {
    grid-template-columns: 1fr;
  }

  .role-filter {
    width: 100%;
  }
}
</style>