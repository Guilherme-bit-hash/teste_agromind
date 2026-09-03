<template>
  <div>
    <!-- Conteúdo mantido, porém desfocado e bloqueado (tela fora do protótipo) -->
    <div class="page-content-wrapper p-4 conteudo-desfocado">
    <div class="page-header">
      <div>
        <h1 class="page-title">Vendas</h1>
        <p class="page-subtitle">Consulta e gestão das vendas registradas</p>
      </div>
      <button type="button" class="btn btn-primary" @click="abrirModal()">
        <i class="fa-solid fa-plus"></i> Nova Venda
      </button>
    </div>

    <div class="card filters-card">
      <div class="filters-grid">
        <div class="form-group">
          <label for="filtro-obra">Obra</label>
          <select id="filtro-obra" v-model="filtros.obra" class="form-control">
            <option value="">Todas as obras</option>
            <option v-for="obra in obras" :key="obra.id_obras" :value="obra.id_obras">
              {{ obra.titulo }}
            </option>
          </select>
        </div>
        <div class="form-group">
          <label for="filtro-origem">Origem</label>
          <select id="filtro-origem" v-model="filtros.origem" class="form-control">
            <option value="">Todas as origens</option>
            <option value="manual">Manual</option>
            <option value="mxm">MXM</option>
            <option value="importada">Importada</option>
          </select>
        </div>
        <div class="form-group filter-search">
          <label for="filtro-busca">Buscar</label>
          <div class="search-input">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input
              id="filtro-busca"
              v-model.trim="filtros.busca"
              type="text"
              class="form-control"
              placeholder="Título da obra"
            />
          </div>
        </div>
        <div class="form-group">
          <button
            type="button"
            class="btn btn-outline"
            :disabled="!possuiFiltros"
            @click="limparFiltros"
          >
            <i class="fa-solid fa-filter-circle-xmark"></i> Limpar filtros
          </button>
        </div>
      </div>
    </div>

    <div v-if="erro" class="alert alert-danger mb-4">
      <i class="fa-solid fa-circle-exclamation"></i>
      <div>
        <strong>Não foi possível carregar as vendas.</strong>
        <div>{{ erro }}</div>
        <button type="button" class="btn btn-sm btn-outline" @click="carregar">Tentar novamente</button>
      </div>
    </div>

    <div class="card">
      <div v-if="carregando" class="state-container">
        <i class="fa-solid fa-spinner fa-spin state-icon"></i>
        <strong>Carregando vendas...</strong>
        <span>Buscando os registros de vendas.</span>
      </div>

      <div v-else-if="vendasPaginadas.length === 0" class="state-container">
        <i class="fa-solid fa-cart-shopping state-icon"></i>
        <strong>{{ possuiFiltros ? 'Nenhuma venda encontrada' : 'Nenhuma venda registrada' }}</strong>
        <span>{{ possuiFiltros ? 'Altere ou remova os filtros utilizados.' : 'Cadastre a primeira venda ou importe via planilha.' }}</span>
      </div>

      <template v-else>
        <div class="table-wrapper">
          <table class="vendas-table">
            <thead>
              <tr>
                <th>Data</th>
                <th>Obra</th>
                <th class="col-num">Qtd.</th>
                <th class="col-num">Valor Bruto</th>
                <th class="col-num">Descontos</th>
                <th class="col-num">Valor Líquido</th>
                <th>Origem</th>
                <th class="col-acoes">Ações</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="venda in vendasPaginadas" :key="venda.id_vendas">
                <td class="venda-data">{{ formatarData(venda.data_venda) }}</td>
                <td>
                  <div class="obra-cell">
                    <span class="obra-icone"><i class="fa-solid fa-book"></i></span>
                    <span class="obra-titulo">{{ venda.obra?.titulo || '—' }}</span>
                  </div>
                </td>
                <td class="col-num">{{ venda.quantidade }}</td>
                <td class="col-num venda-valor">{{ formatarMoeda(venda.valor_bruto) }}</td>
                <td class="col-num venda-desconto">{{ formatarMoeda(venda.descontos) }}</td>
                <td class="col-num venda-valor">{{ formatarMoeda(venda.valor_liquido) }}</td>
                <td>
                  <span class="badge" :class="classeOrigem(venda)">
                    {{ rotuloOrigem(venda) }}
                  </span>
                </td>
                <td class="col-acoes">
                  <button
                    type="button"
                    class="btn btn-outline btn-sm btn-icon"
                    title="Editar"
                    @click="abrirModal(venda)"
                  >
                    <i class="fa-solid fa-pen-to-square"></i>
                  </button>
                  <button
                    type="button"
                    class="btn btn-danger btn-sm btn-icon"
                    title="Excluir"
                    @click="excluirVenda(venda)"
                  >
                    <i class="fa-solid fa-trash-can"></i>
                  </button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <Pagination
          :total="vendasFiltradas.length"
          v-model:currentPage="paginaAtual"
          v-model:perPage="itensPorPagina"
        />
      </template>
    </div>
  </div>

<!-- Modal de cadastro/edição -->
<div v-if="modalAberto" class="modal-backdrop" @click.self="fecharModal">
  <div class="modal-box">
    <div class="modal-header">
      <h3>{{ editando ? 'Editar Venda' : 'Nova Venda' }}</h3>
      <button type="button" class="modal-close-btn" @click="fecharModal">
        <i class="fa-solid fa-xmark"></i>
      </button>
    </div>

    <div class="modal-body">
      <div v-if="erroModal" class="modal-error" role="alert">
        <i class="fa-solid fa-circle-exclamation"></i>
        <span>{{ erroModal }}</span>
        <button type="button" class="modal-error-close" aria-label="Fechar mensagem"
          @click="erroModal = ''">×</button>
      </div>

      <div class="form-grid">
        <div class="form-group form-group-full">
          <label for="venda-obra">Obra *</label>
          <select id="venda-obra" v-model.number="form.obras_id_obras" class="form-control" required>
            <option value="" disabled>Selecione a obra</option>
            <option v-for="obra in obras" :key="obra.id_obras" :value="obra.id_obras">
              {{ obra.titulo }}
            </option>
          </select>
        </div>

        <div class="form-group">
          <label for="venda-data">Data da venda *</label>
          <input id="venda-data" v-model="form.data_venda" type="date" class="form-control" required />
        </div>

        <div class="form-group">
          <label for="venda-quantidade">Quantidade *</label>
          <input
            id="venda-quantidade"
            v-model.number="form.quantidade"
            type="number"
            min="1"
            class="form-control"
            required
            @input="sincronizarTotal"
          />
        </div>

        <div class="form-group">
          <label for="venda-bruto">Valor bruto (R$) *</label>
          <input
            id="venda-bruto"
            v-model.number="form.valor_bruto"
            type="number"
            step="0.01"
            min="0"
            class="form-control"
            required
            @input="calcularLiquido"
          />
        </div>

        <div class="form-group">
          <label for="venda-descontos">Descontos (R$) *</label>
          <input
            id="venda-descontos"
            v-model.number="form.descontos"
            type="number"
            step="0.01"
            min="0"
            class="form-control"
            required
            @input="calcularLiquido"
          />
        </div>

        <div class="form-group">
          <label for="venda-liquido">Valor líquido (R$) *</label>
          <input
            id="venda-liquido"
            :value="valorLiquidoFormatado"
            type="text"
            class="form-control"
            readonly
          />
        </div>

        <div class="form-group">
          <label for="venda-total">Total de exemplares registrados *</label>
          <input
            id="venda-total"
            v-model.number="form.total_registrados"
            type="number"
            min="0"
            class="form-control"
            required
          />
        </div>
      </div>
    </div>

    <div class="modal-footer">
      <button type="button" class="btn btn-outline" @click="fecharModal">Cancelar</button>
      <button type="button" class="btn btn-primary" :disabled="salvando" @click="salvar">
        <i v-if="salvando" class="fa-solid fa-spinner fa-spin"></i>
        {{ salvando ? 'Salvando...' : editando ? 'Salvar alterações' : 'Cadastrar venda' }}
      </button>
    </div>
  </div>
</div>

<!-- Overlay "Em construção" -->
<div class="construcao-overlay">
  <div class="construcao-card">
    <span class="construcao-icone"><i class="fa-solid fa-hammer"></i></span>
    <h2>Em construção</h2>
    <p>Esta tela não se encontra no protótipo e está em desenvolvimento.</p>
  </div>
</div>
</div>
</template>

<script setup>
import { computed, onMounted, reactive, ref, watch } from 'vue'
import Pagination from '@/components/Pagination.vue'
import vendasService from '../services/vendasService'
import obrasService from '../services/obrasService'

const carregando = ref(true)
const erro = ref('')
const vendas = ref([])
const obras = ref([])

const paginaAtual = ref(1)
const itensPorPagina = ref(10)

const filtros = reactive({
  obra: '',
  origem: '',
  busca: '',
})

const modalAberto = ref(false)
const editando = ref(false)
const salvando = ref(false)
const erroModal = ref('')
const vendaEditandoId = ref(null)

const formVazio = () => ({
  obras_id_obras: '',
  data_venda: new Date().toISOString().slice(0, 10),
  quantidade: 1,
  valor_bruto: 0,
  descontos: 0,
  valor_liquido: 0,
  total_registrados: 1,
})

const form = reactive(formVazio())

const possuiFiltros = computed(
  () => filtros.obra !== '' || filtros.origem !== '' || filtros.busca !== '',
)

const rotuloOrigem = (venda) => {
  if (venda.importacao) return 'Importada'
  if (venda.origem) return String(venda.origem).toUpperCase()
  return 'Manual'
}

const classeOrigem = (venda) => {
  if (venda.importacao || String(venda.origem ?? '').toLowerCase() === 'mxm') {
    return 'badge-primary'
  }
  return 'badge-neutral'
}

const vendasFiltradas = computed(() =>
  vendas.value.filter((venda) => {
    if (filtros.obra !== '' && venda.obras_id_obras !== filtros.obra) return false

    if (filtros.origem === 'manual' && (venda.origem || venda.importacao)) return false
    if (filtros.origem === 'importada' && !venda.importacao) return false
    if (
      filtros.origem === 'mxm' &&
      String(venda.origem ?? '').toLowerCase() !== 'mxm'
    ) {
      return false
    }

    if (filtros.busca) {
      const busca = filtros.busca.toLowerCase()
      const titulo = String(venda.obra?.titulo ?? '').toLowerCase()
      if (!titulo.includes(busca)) return false
    }

    return true
  }),
)

const vendasPaginadas = computed(() => {
  const inicio = (paginaAtual.value - 1) * itensPorPagina.value
  return vendasFiltradas.value.slice(inicio, inicio + itensPorPagina.value)
})

// Volta à primeira página ao alterar filtros
watch(
  () => [filtros.obra, filtros.origem, filtros.busca],
  () => {
    paginaAtual.value = 1
  },
)

const formatarData = (data) => {
  if (!data) return '—'

  const objetoData = new Date(String(data).replace(' ', 'T'))
  if (Number.isNaN(objetoData.getTime())) return data

  return objetoData.toLocaleDateString('pt-BR', {
    day: '2-digit',
    month: '2-digit',
    year: 'numeric',
  })
}

const formatarMoeda = (valor) =>
  Number(valor ?? 0).toLocaleString('pt-BR', {
    style: 'currency',
    currency: 'BRL',
  })

const valorLiquidoFormatado = computed(() =>
  formatarMoeda(form.valor_liquido),
)

const calcularLiquido = () => {
  const bruto = Number(form.valor_bruto) || 0
  const descontos = Number(form.descontos) || 0
  form.valor_liquido = Number((bruto - descontos).toFixed(2))
}

const sincronizarTotal = () => {
  if (!editando.value) {
    form.total_registrados = Number(form.quantidade) || 0
  }
}

const limparFiltros = () => {
  filtros.obra = ''
  filtros.origem = ''
  filtros.busca = ''
}

const carregar = async () => {
  carregando.value = true
  erro.value = ''
  paginaAtual.value = 1

  try {
    const [listaVendas, listaObras] = await Promise.all([
      vendasService.listar(),
      obras.value.length ? Promise.resolve(obras.value) : obrasService.listar(),
    ])

    vendas.value = listaVendas ?? []
    obras.value = listaObras ?? []
  } catch (e) {
    console.error('Erro ao carregar vendas:', e)
    erro.value = e.response?.data?.message || 'Erro ao buscar as vendas.'
  } finally {
    carregando.value = false
  }
}

const abrirModal = (venda = null) => {
  erroModal.value = ''
  editando.value = Boolean(venda)
  vendaEditandoId.value = venda?.id_vendas ?? null

  Object.assign(form, formVazio())

  if (venda) {
    form.obras_id_obras = venda.obras_id_obras
    form.data_venda = String(venda.data_venda).slice(0, 10)
    form.quantidade = venda.quantidade
    form.valor_bruto = Number(venda.valor_bruto)
    form.descontos = Number(venda.descontos)
    form.valor_liquido = Number(venda.valor_liquido)
    form.total_registrados = venda.total_registrados
  }

  modalAberto.value = true
}

const fecharModal = () => {
  modalAberto.value = false
  salvando.value = false
  erroModal.value = ''
}

const validarFormulario = () => {
  if (!form.obras_id_obras) return 'Selecione a obra.'
  if (!form.data_venda) return 'Informe a data da venda.'
  if (!form.quantidade || form.quantidade < 1) return 'A quantidade deve ser maior que zero.'
  if (form.valor_bruto === null || form.valor_bruto === '' || Number(form.valor_bruto) < 0) {
    return 'Informe um valor bruto válido.'
  }
  if (Number(form.descontos) < 0) return 'Os descontos não podem ser negativos.'
  if (Number(form.valor_liquido) < 0) return 'O valor líquido não pode ser negativo (descontos maiores que o bruto).'
  if (form.total_registrados === null || form.total_registrados === '' || Number(form.total_registrados) < 0) {
    return 'Informe o total de exemplares registrados.'
  }
  return ''
}

const salvar = async () => {
  erroModal.value = validarFormulario()
  if (erroModal.value) return

  salvando.value = true

  const payload = {
    data_venda: form.data_venda,
    quantidade: Number(form.quantidade),
    valor_bruto: Number(form.valor_bruto),
    descontos: Number(form.descontos),
    valor_liquido: Number(form.valor_liquido),
    total_registrados: Number(form.total_registrados),
    obras_id_obras: Number(form.obras_id_obras),
  }

  try {
    if (editando.value) {
      await vendasService.atualizar(vendaEditandoId.value, payload)
    } else {
      await vendasService.criar(payload)
    }

    fecharModal()
    await carregar()
  } catch (e) {
    console.error('Erro ao salvar venda:', e)
    erroModal.value = e.response?.data?.message || 'Erro ao salvar a venda.'
  } finally {
    salvando.value = false
  }
}

const excluirVenda = async (venda) => {
  const confirmado = window.confirm(
    `Deseja realmente excluir a venda de ${formatarData(venda.data_venda)} (obra: ${venda.obra?.titulo || '—'})?`,
  )
  if (!confirmado) return

  try {
    await vendasService.excluir(venda.id_vendas)
    await carregar()
  } catch (e) {
    console.error('Erro ao excluir venda:', e)
    erro.value = e.response?.data?.message || 'Erro ao excluir a venda.'
  }
}

onMounted(carregar)
</script>

<style scoped>
/* ─── Tela em construção (fora do protótipo) ──────────────── */
.conteudo-desfocado {
  filter: blur(6px);
  pointer-events: none;
  user-select: none;
}

.construcao-overlay {
  position: fixed;
  inset: 0;
  z-index: 1200;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 20px;
  background: rgba(248, 250, 252, .45);
}

.construcao-card {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 10px;
  max-width: 380px;
  padding: 40px 36px;
  text-align: center;
  background: var(--surface, #fff);
  border: 1px solid var(--border, #e2e8f0);
  border-radius: var(--radius-lg, 16px);
  box-shadow: var(--shadow-lg, 0 20px 25px -5px rgb(0 0 0 / 10%));
}

.construcao-icone {
  display: flex;
  align-items: center;
  justify-content: center;
  width: 56px;
  height: 56px;
  margin-bottom: 4px;
  border-radius: 50%;
  background: var(--primary-light, #e0e9ff);
  color: var(--primary, #2563eb);
  font-size: 22px;
}

.construcao-card h2 {
  margin: 0;
  font-size: 1.25rem;
  font-weight: 700;
  color: var(--text-primary, #0f172a);
}

.construcao-card p {
  margin: 0;
  color: var(--text-secondary, #64748b);
  font-size: .9rem;
  line-height: 1.5;
}

/* ─── Filtros (padrão das demais telas) ───────────────────── */
.filters-card {
  margin-bottom: 1.25rem;
  padding: 1.25rem;
}

.filters-grid {
  display: grid;
  grid-template-columns: minmax(200px, 1fr) minmax(150px, 190px) minmax(240px, 1fr) auto;
  gap: 1rem;
  align-items: end;
}

.form-group { display: flex; flex-direction: column; gap: 0.4rem; }
.form-group label { color: var(--text-secondary, #475569); font-size: 0.8rem; font-weight: 600; }
.form-control {
  width: 100%;
  min-height: 40px;
  padding: 0.6rem 0.75rem;
  border: 1px solid var(--border-color, #dbe2ea);
  border-radius: 8px;
  background: var(--surface, #fff);
  color: var(--text-primary, #0f172a);
  font: inherit;
  outline: none;
  transition: border-color 0.2s ease, box-shadow 0.2s ease;
}
.form-control:focus {
  border-color: var(--primary, #2563eb);
  box-shadow: 0 0 0 3px rgb(37 99 235 / 12%);
}
.form-control[readonly] { background: var(--bg, #f8fafc); color: var(--text-secondary, #475569); }
.search-input { position: relative; }
.search-input i {
  position: absolute;
  top: 50%;
  left: 0.8rem;
  color: #94a3b8;
  transform: translateY(-50%);
  pointer-events: none;
}
.search-input .form-control { padding-left: 2.4rem; }

/* ─── Estados ─────────────────────────────────────────────── */
.state-container {
  display: flex;
  min-height: 280px;
  padding: 2rem;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  gap: 0.65rem;
  color: var(--text-secondary, #64748b);
  text-align: center;
}
.state-container strong { color: var(--text-primary, #0f172a); font-size: 1rem; }
.state-icon { margin-bottom: 0.4rem; color: var(--primary, #2563eb); font-size: 2rem; }

/* ─── Tabela ──────────────────────────────────────────────── */
.vendas-table {
  width: 100%;
  border-collapse: collapse;
}

.vendas-table th {
  padding: 12px 16px;
  text-align: left;
  font-size: 11px;
  font-weight: 700;
  letter-spacing: .06em;
  text-transform: uppercase;
  color: var(--text-muted, #94a3b8);
  background: var(--bg, #f8fafc);
  border-bottom: 1px solid var(--border, #e2e8f0);
  white-space: nowrap;
}

.vendas-table td {
  padding: 12px 16px;
  border-bottom: 1px solid var(--border, #e2e8f0);
  vertical-align: middle;
}

.vendas-table tbody tr:last-child td {
  border-bottom: none;
}

.vendas-table tbody tr:hover {
  background: var(--bg, #f8fafc);
}

.col-num {
  text-align: right;
  white-space: nowrap;
}

.col-acoes {
  text-align: center;
  white-space: nowrap;
}

.venda-data {
  font-size: .85rem;
  white-space: nowrap;
}

.obra-cell {
  display: flex;
  align-items: center;
  gap: 10px;
  min-width: 180px;
}

.obra-icone {
  display: flex;
  align-items: center;
  justify-content: center;
  width: 30px;
  height: 30px;
  flex-shrink: 0;
  border-radius: 8px;
  background: var(--primary-light, #e0e9ff);
  color: var(--primary, #2563eb);
  font-size: 12px;
}

.obra-titulo {
  font-weight: 600;
  font-size: .9rem;
  color: var(--text-primary, #0f172a);
  line-height: 1.3;
}

.venda-valor { font-weight: 600; }

.venda-desconto { color: var(--danger, #dc2626); }

.btn-icon { margin-right: 6px; }
.btn-icon:last-child { margin-right: 0; }

/* ─── Modal ───────────────────────────────────────────────── */
.modal-error {
  display: flex;
  align-items: center;
  gap: 8px;
  padding: 10px 14px;
  margin-bottom: 1rem;
  border-radius: 8px;
  background: #fee2e2;
  color: #991b1b;
  font-size: .85rem;
}

.modal-error i { flex-shrink: 0; }

.modal-error span { flex: 1; }

.modal-error-close {
  background: none;
  border: none;
  color: inherit;
  font-size: 1.1rem;
  cursor: pointer;
  line-height: 1;
}

.form-grid {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 1rem;
}

.form-group-full { grid-column: 1 / -1; }

/* ─── Responsivo ──────────────────────────────────────────── */
@media (max-width: 1100px) {
  .filters-grid { grid-template-columns: repeat(2, minmax(0, 1fr)) !important; }
  .filter-search { grid-column: 1 / -1 !important; }
}

@media (max-width: 768px) {
  .vendas-table { min-width: 820px; }
  .form-grid { grid-template-columns: 1fr; }
}

@media (max-width: 640px) {
  .filters-grid { grid-template-columns: 1fr !important; }
  .filter-search { grid-column: auto !important; }
}
</style>

