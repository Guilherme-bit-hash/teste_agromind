<script setup>
import {
  computed,
  onMounted,
  ref,
} from 'vue'

import notificacoesService from '@/services/notificacoesService'

const notificacoes = ref([])
const carregando = ref(false)
const atualizandoId = ref(null)
const filtro = ref('todas')
const mensagemErro = ref('')
const mensagemSucesso = ref('')

const notificacoesFiltradas = computed(() => {
  if (filtro.value === 'nao-lidas') {
    return notificacoes.value.filter(
      (notificacao) => !notificacao.lida,
    )
  }

  if (filtro.value === 'lidas') {
    return notificacoes.value.filter(
      (notificacao) => notificacao.lida,
    )
  }

  return notificacoes.value
})

const totalNotificacoes = computed(() => {
  return notificacoes.value.length
})

const totalNaoLidas = computed(() => {
  return notificacoes.value.filter(
    (notificacao) => !notificacao.lida,
  ).length
})

const totalLidas = computed(() => {
  return notificacoes.value.filter(
    (notificacao) => notificacao.lida,
  ).length
})

async function carregarNotificacoes() {
  carregando.value = true
  mensagemErro.value = ''

  try {
    const resposta =
      await notificacoesService.listar()

    notificacoes.value = Array.isArray(resposta)
      ? resposta
      : resposta?.data || []
  } catch (erro) {
    console.error(
      'Erro ao carregar notificações:',
      erro,
    )

    mensagemErro.value =
      erro.response?.data?.mensagem ||
      erro.response?.data?.message ||
      'Não foi possível carregar as notificações.'
  } finally {
    carregando.value = false
  }
}

async function alternarEstado(notificacao) {
  const id = notificacao.id_notificacoes

  atualizandoId.value = id
  mensagemErro.value = ''
  mensagemSucesso.value = ''

  try {
    const notificacaoAtualizada =
      await notificacoesService.atualizar(
        id,
        {
          lida: !notificacao.lida,
        },
      )

    notificacao.lida =
      Boolean(notificacaoAtualizada.lida)

    dispararAtualizacaoDoCabecalho()
  } catch (erro) {
    console.error(
      'Erro ao atualizar notificação:',
      erro,
    )

    mensagemErro.value =
      erro.response?.data?.mensagem ||
      erro.response?.data?.message ||
      'Não foi possível atualizar a notificação.'
  } finally {
    atualizandoId.value = null
  }
}

async function marcarTodasComoLidas() {
  if (totalNaoLidas.value === 0) {
    return
  }

  mensagemErro.value = ''
  mensagemSucesso.value = ''

  try {
    await notificacoesService
      .marcarTodasComoLidas()

    notificacoes.value =
      notificacoes.value.map(
        (notificacao) => ({
          ...notificacao,
          lida: true,
        }),
      )

    mensagemSucesso.value =
      'Todas as notificações foram marcadas como lidas.'

    dispararAtualizacaoDoCabecalho()
  } catch (erro) {
    console.error(
      'Erro ao marcar notificações:',
      erro,
    )

    mensagemErro.value =
      erro.response?.data?.mensagem ||
      erro.response?.data?.message ||
      'Não foi possível marcar todas como lidas.'
  }
}

async function excluirNotificacao(notificacao) {
  const confirmou = window.confirm(
    `Deseja excluir a notificação "${notificacao.titulo}"?`,
  )

  if (!confirmou) {
    return
  }

  const id = notificacao.id_notificacoes

  atualizandoId.value = id
  mensagemErro.value = ''
  mensagemSucesso.value = ''

  try {
    await notificacoesService.excluir(id)

    notificacoes.value =
      notificacoes.value.filter(
        (item) =>
          item.id_notificacoes !== id,
      )

    mensagemSucesso.value =
      'Notificação excluída com sucesso.'

    dispararAtualizacaoDoCabecalho()
  } catch (erro) {
    console.error(
      'Erro ao excluir notificação:',
      erro,
    )

    mensagemErro.value =
      erro.response?.data?.mensagem ||
      erro.response?.data?.message ||
      'Não foi possível excluir a notificação.'
  } finally {
    atualizandoId.value = null
  }
}

function dispararAtualizacaoDoCabecalho() {
  window.dispatchEvent(
    new CustomEvent(
      'notificacoes-atualizadas',
    ),
  )
}

function formatarData(data) {
  if (!data) {
    return ''
  }

  const valor = new Date(data)

  if (Number.isNaN(valor.getTime())) {
    return ''
  }

  return new Intl.DateTimeFormat(
    'pt-BR',
    {
      dateStyle: 'short',
      timeStyle: 'short',
    },
  ).format(valor)
}

function iconeDaNotificacao(notificacao) {
  const texto = [
    notificacao.titulo,
    notificacao.mensagem,
  ]
    .join(' ')
    .toLowerCase()

  if (
    texto.includes('pagamento') ||
    texto.includes('royalt') ||
    texto.includes('valor')
  ) {
    return 'fa-solid fa-coins'
  }

  if (
    texto.includes('contrato') ||
    texto.includes('assinatura')
  ) {
    return 'fa-solid fa-file-signature'
  }

  if (
    texto.includes('obra') ||
    texto.includes('livro')
  ) {
    return 'fa-solid fa-book'
  }

  if (
    texto.includes('erro') ||
    texto.includes('falha')
  ) {
    return 'fa-solid fa-triangle-exclamation'
  }

  return 'fa-solid fa-bell'
}

onMounted(() => {
  carregarNotificacoes()
})
</script>

<template>
  <div class="page-content-wrapper p-4">
    <div class="page-header">
      <div>
        <h1 class="page-title">
          Notificações
        </h1>

        <p class="page-subtitle">
          Acompanhe atualizações, alertas e atividades importantes do sistema
        </p>
      </div>

      <button
        type="button"
        class="btn btn-outline"
        :disabled="
          carregando ||
          totalNaoLidas === 0
        "
        @click="marcarTodasComoLidas"
      >
        <i class="fa-solid fa-check-double"></i>
        Marcar todas como lidas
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
        aria-label="Fechar mensagem"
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
        aria-label="Fechar mensagem"
        @click="mensagemSucesso = ''"
      >
        ×
      </button>
    </div>

    <div class="notification-summary">
      <button
        type="button"
        class="summary-card"
        :class="{ active: filtro === 'todas' }"
        @click="filtro = 'todas'"
      >
        <span class="summary-icon">
          <i class="fa-solid fa-inbox"></i>
        </span>

        <span class="summary-content">
          <strong>{{ totalNotificacoes }}</strong>
          <small>Todas</small>
        </span>
      </button>

      <button
        type="button"
        class="summary-card"
        :class="{
          active: filtro === 'nao-lidas',
        }"
        @click="filtro = 'nao-lidas'"
      >
        <span class="summary-icon unread">
          <i class="fa-solid fa-bell"></i>
        </span>

        <span class="summary-content">
          <strong>{{ totalNaoLidas }}</strong>
          <small>Não lidas</small>
        </span>
      </button>

      <button
        type="button"
        class="summary-card"
        :class="{ active: filtro === 'lidas' }"
        @click="filtro = 'lidas'"
      >
        <span class="summary-icon read">
          <i class="fa-solid fa-check"></i>
        </span>

        <span class="summary-content">
          <strong>{{ totalLidas }}</strong>
          <small>Lidas</small>
        </span>
      </button>
    </div>

    <div class="card notification-card">
      <div
        v-if="carregando"
        class="empty-state"
      >
        <i class="fa-solid fa-spinner fa-spin"></i>
        <strong>Carregando notificações...</strong>
      </div>

      <div
        v-else-if="notificacoesFiltradas.length === 0"
        class="empty-state"
      >
        <div class="empty-icon">
          <i class="fa-regular fa-bell-slash"></i>
        </div>

        <strong>Nenhuma notificação encontrada</strong>

        <span v-if="filtro === 'nao-lidas'">
          Você não possui notificações pendentes.
        </span>

        <span v-else-if="filtro === 'lidas'">
          Nenhuma notificação foi marcada como lida.
        </span>

        <span v-else>
          Novas notificações aparecerão aqui.
        </span>
      </div>

      <div
        v-else
        class="notification-list"
      >
        <article
          v-for="notificacao in notificacoesFiltradas"
          :key="notificacao.id_notificacoes"
          class="notification-item"
          :class="{
            unread: !notificacao.lida,
          }"
        >
          <div class="notification-status">
            <span
              v-if="!notificacao.lida"
              class="unread-dot"
              title="Não lida"
            ></span>
          </div>

          <div class="notification-icon">
            <i
              :class="
                iconeDaNotificacao(
                  notificacao,
                )
              "
            ></i>
          </div>

          <div class="notification-content">
            <div class="notification-title-row">
              <h3>
                {{ notificacao.titulo }}
              </h3>

              <span>
                {{ formatarData(notificacao.created_at) }}
              </span>
            </div>

            <p>
              {{ notificacao.mensagem }}
            </p>

            <div class="notification-actions">
              <button
                type="button"
                class="action-button"
                :disabled="
                  atualizandoId ===
                  notificacao.id_notificacoes
                "
                @click="
                  alternarEstado(notificacao)
                "
              >
                <i
                  :class="
                    notificacao.lida
                      ? 'fa-regular fa-envelope'
                      : 'fa-regular fa-envelope-open'
                  "
                ></i>

                {{
                  notificacao.lida
                    ? 'Marcar como não lida'
                    : 'Marcar como lida'
                }}
              </button>

              <button
                type="button"
                class="action-button danger"
                :disabled="
                  atualizandoId ===
                  notificacao.id_notificacoes
                "
                @click="
                  excluirNotificacao(
                    notificacao,
                  )
                "
              >
                <i class="fa-regular fa-trash-can"></i>
                Excluir
              </button>
            </div>
          </div>
        </article>
      </div>
    </div>
  </div>
</template>

<style scoped>
.notification-summary {
  display: grid;
  grid-template-columns:
    repeat(3, minmax(0, 1fr));
  gap: 14px;
  margin-bottom: 18px;
}

.summary-card {
  display: flex;
  align-items: center;
  gap: 13px;

  width: 100%;
  padding: 16px;

  color: var(--text);
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: var(--radius);
  cursor: pointer;
  text-align: left;

  transition:
    border-color 0.2s ease,
    box-shadow 0.2s ease,
    transform 0.15s ease;
}

.summary-card:hover {
  transform: translateY(-1px);
  border-color: var(--primary);
}

.summary-card.active {
  border-color: var(--primary);
  box-shadow:
    0 0 0 3px var(--primary-light);
}

.summary-icon {
  display: flex;
  align-items: center;
  justify-content: center;

  width: 42px;
  height: 42px;

  color: var(--primary);
  background: var(--primary-light);
  border-radius: 11px;
}

.summary-icon.unread {
  color: #dc2626;
  background: #fef2f2;
}

.summary-icon.read {
  color: #15803d;
  background: #f0fdf4;
}

.summary-content {
  display: flex;
  flex-direction: column;
}

.summary-content strong {
  color: var(--text);
  font-size: 20px;
}

.summary-content small {
  color: var(--text-muted);
  font-size: 12px;
}

.notification-card {
  overflow: hidden;
}

.notification-list {
  display: flex;
  flex-direction: column;
}

.notification-item {
  position: relative;

  display: grid;
  grid-template-columns: 12px 44px 1fr;
  gap: 14px;

  padding: 18px 20px;

  background: var(--surface);
  border-bottom: 1px solid var(--border);

  transition:
    background-color 0.2s ease;
}

.notification-item:last-child {
  border-bottom: 0;
}

.notification-item:hover {
  background: var(--bg);
}

.notification-item.unread {
  background: #f8fbff;
}

.notification-status {
  display: flex;
  justify-content: center;
  padding-top: 8px;
}

.unread-dot {
  width: 8px;
  height: 8px;

  background: var(--primary);
  border-radius: 50%;
  box-shadow:
    0 0 0 4px var(--primary-light);
}

.notification-icon {
  display: flex;
  align-items: center;
  justify-content: center;

  width: 44px;
  height: 44px;

  color: var(--primary);
  background: var(--primary-light);
  border-radius: 12px;

  font-size: 17px;
}

.notification-content {
  min-width: 0;
}

.notification-title-row {
  display: flex;
  align-items: flex-start;
  justify-content: space-between;
  gap: 16px;
}

.notification-title-row h3 {
  margin: 0;

  color: var(--text);
  font-size: 15px;
  font-weight: 700;
}

.notification-title-row span {
  flex-shrink: 0;

  color: var(--text-muted);
  font-size: 11px;
  white-space: nowrap;
}

.notification-content p {
  margin: 6px 0 12px;

  color: var(--text-muted);
  font-size: 13px;
  line-height: 1.6;
}

.notification-actions {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
}

.action-button {
  display: inline-flex;
  align-items: center;
  gap: 6px;

  padding: 6px 9px;

  color: var(--primary);
  background: transparent;
  border: 0;
  border-radius: 7px;

  font-size: 12px;
  font-weight: 600;
  cursor: pointer;
}

.action-button:hover {
  background: var(--primary-light);
}

.action-button.danger {
  color: var(--danger);
}

.action-button.danger:hover {
  background: #fef2f2;
}

.action-button:disabled {
  opacity: 0.5;
  cursor: wait;
}

.empty-state {
  display: flex;
  align-items: center;
  flex-direction: column;
  justify-content: center;
  gap: 8px;

  min-height: 340px;
  padding: 40px;

  color: var(--text-muted);
  text-align: center;
}

.empty-state > i {
  font-size: 24px;
}

.empty-state strong {
  color: var(--text);
  font-size: 15px;
}

.empty-state span {
  max-width: 420px;
  font-size: 13px;
}

.empty-icon {
  display: flex;
  align-items: center;
  justify-content: center;

  width: 58px;
  height: 58px;
  margin-bottom: 4px;

  color: var(--primary);
  background: var(--primary-light);
  border-radius: 50%;

  font-size: 22px;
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
  color: currentColor;
  background: transparent;
  border: 0;
  font-size: 20px;
  cursor: pointer;
}

@media (max-width: 768px) {
  .notification-summary {
    grid-template-columns: 1fr;
  }

  .notification-item {
    grid-template-columns: 10px 40px 1fr;
    gap: 10px;
    padding: 16px 12px;
  }

  .notification-title-row {
    flex-direction: column;
    gap: 4px;
  }

  .notification-title-row span {
    white-space: normal;
  }
}

/* === NotificacoesView - Responsividade === */
.notification-summary {
  display: grid !important;
  gap: 12px !important;
  grid-template-columns: repeat(3, 1fr) !important;
}

@media (max-width: 768px) {
  .notification-summary { grid-template-columns: 1fr !important; }
  .notification-item { grid-template-columns: 10px 40px 1fr !important; gap: 10px !important; padding: 16px 12px !important; }
  .notification-title-row { flex-direction: column !important; gap: 4px !important; }
}

</style>