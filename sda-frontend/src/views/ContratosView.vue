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

    <div class="card">
      <div class="table-wrapper">
        <table>
          <thead>
            <tr>
              <th>Cód.</th>
              <th>Obra</th>
              <th>Autor (Resp. Financeiro)</th>
              <th>Ano</th>
              <th>Percentual</th>
              <th>Vigência</th>
              <th>Status</th>
              <th>SEI</th>
              <th>Ações</th>
            </tr>
          </thead>
          <tbody>
            <tr v-if="carregando">
              <td colspan="9" style="text-align:center;padding:2rem">Carregando...</td>
            </tr>
            <tr v-else-if="contratos.length === 0">
              <td colspan="9" class="table-state">
                <div class="state-content">
                  <i class="fa-solid fa-file-contract"></i>
                  <span>Nenhum contrato encontrado.</span>
                </div>
              </td>
            </tr>
            <tr v-for="c in contratosPaginados" :key="c.id_contratos">
              <td style="font-family:monospace;font-size:.8rem">{{ c.numero_contrato }}</td>
              <td style="font-weight:500">{{ c.obra?.titulo ?? '—' }}</td>
              <td style="font-size:.83rem">{{ nomesAutoresDaObra(c.obra) }}</td>
              <td>{{ normalizarData(c.data_inicio)?.substring(0, 4) || '—' }}</td>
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
                  <button type="button" class="btn btn-outline btn-sm btn-icon" title="Visualizar PDF" @click="visualizarPdf(c)">
                    <i class="fa-solid fa-file-pdf"></i>
                  </button>
                  <button type="button" class="btn btn-outline btn-sm btn-icon" title="Enviar para SEI" @click="informarSeiIndisponivel">
                    <i class="fa-solid fa-paper-plane"></i>
                  </button>
                  <button type="button" class="btn btn-outline btn-sm btn-icon" title="Criar Aditivo" @click="informarAditivoIndisponivel">
                    <i class="fa-solid fa-file-circle-plus"></i>
                  </button>
                  <button type="button" class="btn btn-outline btn-sm btn-icon" title="Editar" @click="abrirModal(c)">
                    <i class="fa-solid fa-pen"></i>
                  </button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
        <Pagination :total="totalContratos" v-model:currentPage="paginaAtual" v-model:perPage="itensPorPagina" />
      </div>
    </div>

    <div v-if="modalAberto" class="modal-backdrop">
      <div class="modal-box">
        <div class="modal-header">
          <h3>{{ editando ? 'Editar Contrato' : 'Novo Contrato' }}</h3>
          <button type="button" class="modal-close-btn" @click="fecharModal">
            <i class="fa-solid fa-xmark"></i>
          </button>
        </div>
        <div class="modal-body">
          <div v-if="erroModal" class="modal-error" role="alert">
            <span>{{ erroModal }}</span>
            <button type="button" class="modal-error-close" aria-label="Fechar mensagem" @click="erroModal = ''">×</button>
          </div>

          <div class="form-grid">
            <div class="form-group form-full">
              <label>Número do Contrato</label>
              <input :value="form.numero_contrato" type="text" disabled style="background:var(--bg);color:var(--text-muted);font-family:monospace">
              <small style="color:var(--text-muted);font-size:.75rem">Gerado automaticamente pelo sistema</small>
            </div>

            <div class="form-group form-full">
              <label>Obra *</label>
              <div class="obra-search-wrapper">
                <input v-model="buscaObra" type="text" placeholder="Digite para filtrar obra por título ou ISBN..."
                  @input="mostrarDropdownObra = true" @focus="mostrarDropdownObra = true"
                  @blur="setTimeout(() => mostrarDropdownObra = false, 200)" autocomplete="off">
                <div v-if="mostrarDropdownObra && obrasFiltradas.length > 0" class="obra-dropdown">
                  <div v-for="o in obrasFiltradas" :key="obterIdObra(o)" class="obra-dropdown-item" @mousedown.prevent="selecionarObra(o)">
                    <strong>{{ o.titulo }}</strong>
                    <span class="obra-isbn">{{ o.isbn }}</span>
                  </div>
                </div>
              </div>
              <small v-if="obraSelecionada" class="obra-selecionada-label">
                <i class="fa-solid fa-check"></i> {{ obraSelecionada.titulo }} selecionada — autor(es): {{ nomesAutoresDaObra(obraSelecionada) }}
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
              <input type="number" class="form-control" v-model="form.percentual_royalty" value="10" readonly>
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
              <input v-model="form.data_inicio" type="date" :max="form.data_fim || undefined">
            </div>

            <div class="form-group">
              <label>Data de Fim *</label>
              <input v-model="form.data_fim" type="date" :min="form.data_inicio || undefined">
              <small v-if="form.data_inicio && form.data_fim && form.data_fim < form.data_inicio" class="form-error">
                A data de encerramento não pode ser anterior à data de início.
              </small>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline" @click="fecharModal">Cancelar</button>
          <button class="btn btn-primary" @click="salvar" :disabled="salvando">
            {{ salvando ? 'Salvando...' : 'Salvar' }}
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, watch } from 'vue'
import contratosService from '@/services/contratosService.js'
import obrasService from '@/services/obrasService.js'
import Pagination from '@/components/Pagination.vue'

const contratos = ref([])
const obras = ref([])

const carregando = ref(false)
const salvando = ref(false)
const modalAberto = ref(false)
const erroModal = ref('')

const editando = ref(null)

const buscaObra = ref('')
const mostrarDropdownObra = ref(false)
const obraSelecionada = ref(null)

const adiantamentoExibicao = ref('0,00')

const paginaAtual = ref(1)
const itensPorPagina = ref(10)
const totalContratos = ref(0)
const servidorPaginado = ref(false)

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

const obterIdObra = (obra) => obra?.id ?? obra?.id_obras

const nomesAutoresDaObra = (obra) => {
  const autores = obra?.autores ?? []
  if (autores.length === 0) return 'nenhum autor vinculado'
  return autores.map((autor) => autor.nome).join(', ')
}

const obrasFiltradas = computed(() => {
  if (!buscaObra.value) return obras.value
  const termo = buscaObra.value.toLowerCase().trim()
  return obras.value.filter((obra) => {
    const titulo = obra.titulo?.toLowerCase() ?? ''
    const isbn = obra.isbn?.toLowerCase() ?? ''
    return titulo.includes(termo) || isbn.includes(termo)
  })
})

const contratosPaginados = computed(() => {
  if (servidorPaginado.value) return contratos.value

  const inicio = (paginaAtual.value - 1) * itensPorPagina.value
  return contratos.value.slice(inicio, inicio + itensPorPagina.value)
})

async function carregar() {
  carregando.value = true
  try {
    const response = await contratosService.listar({
      paginar: true,
      por_pagina: itensPorPagina.value,
      page: paginaAtual.value,
    })
    servidorPaginado.value = Array.isArray(response?.data) && response?.total !== undefined
    contratos.value = servidorPaginado.value
      ? response.data
      : (response.data || response || [])
    totalContratos.value = servidorPaginado.value
      ? Number(response.total) || contratos.value.length
      : contratos.value.length
  } catch (erro) {
    console.error('Erro ao carregar contratos:', erro)
    window.$toast.error('Erro ao carregar contratos')
    contratos.value = []
  } finally {
    carregando.value = false
  }
}

watch([paginaAtual, itensPorPagina], () => {
  if (servidorPaginado.value) carregar()
})

async function carregarObras() {
  try {
    obras.value = await obrasService.listar()
  } catch (erro) {
    console.error('Erro ao carregar obras:', erro)
    obras.value = []
  }
}

function gerarNumero() {
  const ano = new Date().getFullYear()
  const sequencia = String(contratos.value.length + 1).padStart(3, '0')
  return `C${sequencia}/${ano}`
}

function normalizarData(data) {
  if (!data) return ''
  const valor = String(data).substring(0, 10)
  return /^\d{4}-\d{2}-\d{2}$/.test(valor) ? valor : ''
}

function formatarData(data) {
  const dataNormalizada = normalizarData(data)
  if (!dataNormalizada) return '—'
  const [ano, mes, dia] = dataNormalizada.split('-')
  return `${dia}/${mes}/${ano}`
}

function abrirModal(contrato = null) {
  erroModal.value = ''
  editando.value = contrato
  buscaObra.value = ''
  obraSelecionada.value = null
  mostrarDropdownObra.value = false

  if (contrato) {
    const adiantamentoNumero = Number(contrato.adiantamento) || 0
    const idObra = contrato.obras_id_obras ?? contrato.obra?.id_obras ?? contrato.obra?.id ?? ''

    form.value = {
      numero_contrato: contrato.numero_contrato ?? '',
      tipo_contrato: contrato.tipo_contrato ?? '',
      percentual_royalty: Number(contrato.percentual_royalty) || 0,
      adiantamento: adiantamentoNumero,
      data_inicio: normalizarData(contrato.data_inicio),
      data_fim: normalizarData(contrato.data_fim),
      status: contrato.status ? 1 : 0,
      obras_id_obras: idObra,
    }

    adiantamentoExibicao.value = adiantamentoNumero.toFixed(2).replace('.', ',')

    const obraVinculada = contrato.obra ?? obras.value.find((obra) => String(obterIdObra(obra)) === String(idObra))
    if (obraVinculada) {
      obraSelecionada.value = obraVinculada
      buscaObra.value = obraVinculada.titulo ?? ''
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
  obraSelecionada.value = null
  buscaObra.value = ''
  editando.value = null
  erroModal.value = ''
}

function selecionarObra(obra) {
  obraSelecionada.value = obra
  form.value.obras_id_obras = obterIdObra(obra)
  buscaObra.value = obra.titulo ?? ''
  mostrarDropdownObra.value = false
}

function mascaraMoeda(evento) {
  const valorSomenteNumeros = evento.target.value.replace(/\D/g, '')
  const numero = parseInt(valorSomenteNumeros || '0', 10) / 100
  adiantamentoExibicao.value = numero.toFixed(2).replace('.', ',')
  form.value.adiantamento = numero
}

async function salvar() {
  erroModal.value = ''

  if (!form.value.obras_id_obras || !form.value.tipo_contrato || !form.value.data_inicio || !form.value.data_fim) {
    erroModal.value = 'Preencha todos os campos obrigatórios.'
    return
  }

  const dataInicio = normalizarData(form.value.data_inicio)
  const dataFim = normalizarData(form.value.data_fim)

  if (!dataInicio || !dataFim) {
    erroModal.value = 'Informe datas válidas para o contrato.'
    return
  }

  if (dataFim < dataInicio) {
    erroModal.value = 'A data de encerramento não pode ser anterior à data de início.'
    return
  }

  salvando.value = true

  const payload = {
    numero_contrato: form.value.numero_contrato,
    tipo_contrato: form.value.tipo_contrato,
    percentual_royalty: Number(form.value.percentual_royalty),
    adiantamento: Number(form.value.adiantamento) || 0,
    data_inicio: dataInicio,
    data_fim: dataFim,
    status: Number(form.value.status),
    obras_id_obras: Number(form.value.obras_id_obras),
  }

  try {
    if (editando.value) {
      await contratosService.atualizar(editando.value.id_contratos, payload)
    } else {
      await contratosService.criar(payload)
    }

    await carregar()
    fecharModal()
    window.$toast.success('Contrato salvo com sucesso!')
  } catch (erro) {
    console.error('Erro ao salvar contrato:', erro)
    const errosValidacao = erro.response?.data?.errors
    if (errosValidacao && typeof errosValidacao === 'object') {
      const mensagens = Object.values(errosValidacao).flat().filter(Boolean)
      erroModal.value = mensagens.join(' ') || 'Verifique os dados informados.'
      return
    }
    const mensagem = erro.response?.data?.mensagem || erro.response?.data?.message || 'Erro ao salvar contrato.'
    erroModal.value = mensagem
    window.$toast.error(mensagem)
  } finally {
    salvando.value = false
  }
}

async function visualizarPdf(contrato) {
  try {
    const resultado = await contratosService.obterPdf(contrato.id_contratos)
    const url = resultado?.url ?? resultado?.data?.url
    if (!url) {
      window.$toast.warning('O PDF deste contrato não está disponível.')
      return
    }
    window.open(url, '_blank', 'noopener,noreferrer')
  } catch (erro) {
    console.error('Erro ao abrir PDF:', erro)
    window.$toast.error(
      erro.response?.data?.mensagem ||
      erro.response?.data?.message ||
      'Não foi possível visualizar o PDF do contrato.'
    )
  }
}

function informarSeiIndisponivel() {
  window.$toast.info('A integração com o SEI ainda não foi configurada.', 'Em desenvolvimento')
}

function informarAditivoIndisponivel() {
  window.$toast.info('O módulo de aditivos ainda não foi implementado.', 'Em desenvolvimento')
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
  .form-grid {
    grid-template-columns: 1fr !important;
  }

  .modal-box {
    max-width: 100% !important;
    margin: 12px !important;
  }

  .table-wrapper table {
    min-width: 700px !important;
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

  .obra-dropdown-item {
    flex-wrap: wrap !important;
    gap: 4px !important;
  }
}
</style>