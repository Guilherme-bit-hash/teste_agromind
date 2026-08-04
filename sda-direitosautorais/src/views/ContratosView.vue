<template>
  <div class="page-content-wrapper p-4">
    <div class="page-header">
      <div>
        <h1 class="page-title">Contratos</h1>
        <p class="page-subtitle">Cadastro de contratos com envio ao SEI para assinatura</p>
      </div>
      <button class="btn btn-primary" @click="abrirModal()">
        <i class="fa-solid fa-plus"></i> Novo Contrato
      </button>
    </div>

    <div class="alert alert-info mb-3">
      <i class="fa-solid fa-circle-info"></i>
      <div><strong>Regra Padrão:</strong> 10% sobre o valor de venda. Caso haja um valor diferente em contrato, prevalece o valor contratual. Após criação, o contrato pode ser enviado ao SEI para assinatura do autor.</div>
    </div>

    <div class="card">
      <div class="table-wrapper">
        <table>
          <thead>
            <tr>
              <th>Cód.</th><th>Obra</th><th>Autor (Resp. Financeiro)</th><th>Ano</th>
              <th>Percentual</th><th>Vigência</th><th>Status</th><th>SEI</th><th>Ações</th>
            </tr>
          </thead>
          <tbody>
            <tr v-if="carregando">
              <td colspan="9" style="text-align:center;padding:2rem">Carregando...</td>
            </tr>
            <tr v-else-if="contratos.length === 0">
              <td colspan="9" style="text-align:center;padding:2rem;color:var(--text-muted)">Nenhum contrato encontrado.</td>
            </tr>
            <tr v-for="c in contratos" :key="c.id_contratos">
              <td style="font-family:monospace;font-size:.8rem">{{ c.numero_contrato }}</td>
              <td style="font-weight:500">{{ c.obra?.titulo ?? '—' }}</td>
              <td style="font-size:.83rem">{{ nomesAutoresDaObra(c.obra) }}</td>
              <td>{{ c.data_inicio ? new Date(c.data_inicio).getFullYear() : '—' }}</td>
              <td><span class="badge badge-success">{{ c.percentual_royalty }}%</span></td>
              <td style="font-size:.8rem">
                {{ formatarData(c.data_inicio) }}
                <span class="text-muted">→</span>
                {{ formatarData(c.data_fim) }}
              </td>
              <td>
                <span class="badge" :class="c.status ? 'badge-success' : 'badge-danger'">
                  {{ c.status ? 'vigente' : 'encerrado' }}
                </span>
              </td>
              <td><span class="badge badge-warning"><i class="fa-solid fa-clock"></i> enviado</span></td>
              <td>
                <div style="display:flex;gap:.3rem">
                  <button class="btn btn-outline btn-sm btn-icon" title="Visualizar PDF"><i class="fa-solid fa-file-pdf"></i></button>
                  <button class="btn btn-outline btn-sm btn-icon" title="Enviar para SEI"><i class="fa-solid fa-paper-plane"></i></button>
                  <button class="btn btn-outline btn-sm btn-icon" title="Criar Aditivo"><i class="fa-solid fa-file-circle-plus"></i></button>
                  <button class="btn btn-outline btn-sm btn-icon" title="Editar" @click="abrirModal(c)">
                    <i class="fa-solid fa-pen"></i>
                  </button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Modal -->
    <div v-if="modalAberto" class="modal-backdrop" @click.self="fecharModal">
      <div class="modal-box">
        <div class="modal-header">
          <h3>{{ editando ? 'Editar Contrato' : 'Novo Contrato' }}</h3>
          <button class="modal-close-btn" @click="fecharModal">
            <i class="fa-solid fa-xmark"></i>
          </button>
        </div>
        <div class="modal-body">
          <div class="form-grid">

            <div class="form-group form-full">
              <label>Número do Contrato</label>
              <input :value="form.numero_contrato" type="text" disabled
                style="background:var(--bg);color:var(--text-muted);font-family:monospace">
              <small style="color:var(--text-muted);font-size:.75rem">Gerado automaticamente pelo sistema</small>
            </div>

            <div class="form-group form-full">
              <label>Obra *</label>
              <div class="obra-search-wrapper">
                <input
                  v-model="buscaObra"
                  type="text"
                  placeholder="Digite para filtrar obra por título ou ISBN..."
                  @input="mostrarDropdownObra = true"
                  @focus="mostrarDropdownObra = true"
                  @blur="setTimeout(() => mostrarDropdownObra = false, 200)"
                  autocomplete="off"
                >
                <div v-if="mostrarDropdownObra && obrasFiltradas.length > 0" class="obra-dropdown">
                  <div
                    v-for="o in obrasFiltradas"
                    :key="obterIdObra(o)"
                    class="obra-dropdown-item"
                    @mousedown.prevent="selecionarObra(o)"
                  >
                    <strong>{{ o.titulo }}</strong>
                    <span class="obra-isbn">{{ o.isbn }}</span>
                  </div>
                </div>
              </div>
              <small v-if="obraSelecionada" class="obra-selecionada-label">
                <i class="fa-solid fa-check"></i> {{ obraSelecionada.titulo }} selecionada —
                autor(es): {{ nomesAutoresDaObra(obraSelecionada) }}
              </small>
            </div>

            <div class="form-group">
              <label>Tipo de Contrato *</label>
              <select v-model="form.tipo_contrato">
                <option value="">Selecione...</option>
                <option value="royalty">Royalty</option>
                <option value="cessao">Cessão de Direitos</option>
                <option value="coedicao">Coedição</option>
              </select>
            </div>

            <div class="form-group">
              <label>Percentual de Royalty (%) *</label>
              <input v-model="form.percentual_royalty" type="number" min="0" max="100" step="0.1" placeholder="10">
            </div>

            <div class="form-group">
              <label>Adiantamento (R$)</label>
              <input v-model="adiantamentoExibicao" type="text" placeholder="0,00" @input="mascaraMoeda">
            </div>

            <div class="form-group">
              <label>Status</label>
              <select v-model="form.status">
                <option :value="1">Vigente</option>
                <option :value="0">Encerrado</option>
              </select>
            </div>

            <div class="form-group">
              <label>Data de Início *</label>
              <input v-model="form.data_inicio" type="date">
            </div>

            <div class="form-group">
              <label>Data de Fim *</label>
              <input v-model="form.data_fim" type="date">
            </div>

          </div>
        </div>
        <div class="modal-footer">
          <button class="btn btn-outline" @click="fecharModal">Cancelar</button>
          <button class="btn btn-primary" @click="salvar" :disabled="salvando">
            {{ salvando ? 'Salvando...' : 'Salvar' }}
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import contratosService from '@/services/contratosService.js'
import obrasService from '@/services/obrasService.js'

const contratos = ref([])
const obras = ref([])
const carregando = ref(false)
const salvando = ref(false)
const modalAberto = ref(false)
const editando = ref(null)
const buscaObra = ref('')
const mostrarDropdownObra = ref(false)
const obraSelecionada = ref(null)
const adiantamentoExibicao = ref('0,00')

const form = ref({
  numero_contrato: '',
  tipo_contrato: '',
  percentual_royalty: 10,
  adiantamento: 0,
  data_inicio: '',
  data_fim: '',
  status: 1,
  obras_id_obras: '',
})

const obterIdObra = (obra) => {
  return obra?.id ?? obra?.id_obras
}

const nomesAutoresDaObra = (obra) => {
  const autores = obra?.autores ?? []

  if (autores.length === 0) {
    return 'nenhum autor vinculado'
  }

  return autores.map((a) => a.nome).join(', ')
}

const obrasFiltradas = computed(() => {
  if (!buscaObra.value) return obras.value
  const termo = buscaObra.value.toLowerCase()
  return obras.value.filter(o =>
    o.titulo?.toLowerCase().includes(termo) ||
    o.isbn?.toLowerCase().includes(termo)
  )
})

async function carregar() {
  carregando.value = true
  try {
    contratos.value = await contratosService.listar()
  } catch {
    contratos.value = []
  } finally {
    carregando.value = false
  }
}

async function carregarObras() {
  try {
    obras.value = await obrasService.listar()
  } catch {
    obras.value = []
  }
}

function gerarNumero() {
  const ano = new Date().getFullYear()
  const seq = String(contratos.value.length + 1).padStart(3, '0')
  return `C${seq}/${ano}`
}

function abrirModal(contrato = null) {
  editando.value = contrato
  buscaObra.value = ''
  obraSelecionada.value = null
  mostrarDropdownObra.value = false

  if (contrato) {
    const adiantamentoNumero = Number(contrato.adiantamento) || 0

    form.value = {
      numero_contrato: contrato.numero_contrato,
      tipo_contrato: contrato.tipo_contrato,
      percentual_royalty: contrato.percentual_royalty,
      adiantamento: adiantamentoNumero,
      data_inicio: contrato.data_inicio,
      data_fim: contrato.data_fim,
      status: contrato.status ? 1 : 0,
      obras_id_obras:
        contrato.obras_id_obras ??
        contrato.obra?.id_obras ??
        '',
    }

    adiantamentoExibicao.value =
      adiantamentoNumero.toFixed(2).replace('.', ',')

    const obraVinculada =
      contrato.obra ??
      obras.value.find(
        (o) => obterIdObra(o) === form.value.obras_id_obras
      )

    if (obraVinculada) {
      obraSelecionada.value = obraVinculada
      buscaObra.value = obraVinculada.titulo
    }
  } else {
    form.value = {
      numero_contrato: gerarNumero(),
      tipo_contrato: '',
      percentual_royalty: 10,
      adiantamento: 0,
      data_inicio: '',
      data_fim: '',
      status: 1,
      obras_id_obras: '',
    }

    adiantamentoExibicao.value = '0,00'
  }

  modalAberto.value = true
}

function fecharModal() {
  modalAberto.value = false
  mostrarDropdownObra.value = false
  editando.value = null
}

function selecionarObra(obra) {
  obraSelecionada.value = obra
  form.value.obras_id_obras = obterIdObra(obra)
  buscaObra.value = obra.titulo
  mostrarDropdownObra.value = false
}

function formatarData(data) {
  if (!data) return '—'
  return new Date(data + 'T00:00:00').toLocaleDateString('pt-BR')
}

function mascaraMoeda(e) {
  let v = e.target.value.replace(/\D/g, '')
  const numero = parseInt(v || 0) / 100
  adiantamentoExibicao.value = numero.toFixed(2).replace('.', ',')
  form.value.adiantamento = numero
}

async function salvar() {
  if (
    !form.value.obras_id_obras ||
    !form.value.tipo_contrato ||
    !form.value.data_inicio ||
    !form.value.data_fim
  ) {
    return alert('Preencha todos os campos obrigatórios.')
  }

  salvando.value = true

  const payload = {
    numero_contrato: form.value.numero_contrato,
    tipo_contrato: form.value.tipo_contrato,
    percentual_royalty: Number(form.value.percentual_royalty),
    adiantamento: Number(form.value.adiantamento) || 0,
    data_inicio: form.value.data_inicio,
    data_fim: form.value.data_fim,
    status: Number(form.value.status),
    obras_id_obras: Number(form.value.obras_id_obras),
  }

  try {
    if (editando.value) {
      await contratosService.atualizar(
        editando.value.id_contratos,
        payload
      )
    } else {
      await contratosService.criar(payload)
    }

    await carregar()
    fecharModal()
  } catch {
    alert('Erro ao salvar contrato.')
  } finally {
    salvando.value = false
  }
}

onMounted(async () => {
  await carregarObras()
  await carregar()
})
</script>

<style scoped>
.obra-search-wrapper {
  position: relative;
}

.obra-dropdown {
  position: absolute;
  top: 100%;
  left: 0;
  right: 0;
  z-index: 50;
  background: var(--surface);
  border: 1.5px solid var(--border);
  border-radius: var(--radius-sm);
  box-shadow: var(--shadow);
  max-height: 200px;
  overflow-y: auto;
}

.obra-dropdown-item {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: .6rem .85rem;
  cursor: pointer;
  font-size: .88rem;
  transition: background var(--transition);
}

.obra-dropdown-item:hover {
  background: var(--primary-light);
}

.obra-isbn {
  color: var(--text-muted);
  font-size: .78rem;
}

.obra-selecionada-label {
  color: var(--success);
  font-size: .78rem;
  margin-top: .25rem;
  display: block;
}
</style>