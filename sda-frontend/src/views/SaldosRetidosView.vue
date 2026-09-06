<template>
    <div class="page-content-wrapper">
        <div class="page-header">
            <div>
                <h1 class="page-title">Saldos Retidos</h1>
                <p class="page-subtitle">Obras com royalties abaixo do mínimo de R$ 50,00</p>
            </div>
        </div>

        <div class="alert alert-warning mb-4" style="background: #fef9c3; border: 1px solid #fde047; color: #854d0e;">
            <i class="fa-solid fa-triangle-exclamation"></i>
            <div><strong>Regra de Retenção por Obra:</strong> Se o valor total de royalties de uma obra no trimestre
                (somado a saldos anteriores) for inferior a R$ 50,00, o pagamento fica retido e acumula para o próximo
                ciclo. Um autor pode ter obras aptas e obras retidas simultaneamente.</div>
        </div>

        <div style="display: flex; gap: 1.5rem; margin-bottom: 2rem;">
            <div class="card" style="flex: 1; display: flex; align-items: center; gap: 1rem; padding: 1.5rem;">
                <div
                    style="width: 48px; height: 48px; background: #fef08a; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: #ca8a04; font-size: 1.5rem;">
                    <i class="fa-solid fa-piggy-bank"></i>
                </div>
                <div>
                    <div style="font-size: 1.5rem; font-weight: bold;">{{ loading ? '...' : formatarMoeda(totalRetido)
                        }}</div>
                    <div style="color: var(--text-muted); font-size: .85rem;">Total Retido</div>
                </div>
            </div>
            <div class="card" style="flex: 1; display: flex; align-items: center; gap: 1rem; padding: 1.5rem;">
                <div
                    style="width: 48px; height: 48px; background: #ffedd5; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: #ea580c; font-size: 1.5rem;">
                    <i class="fa-solid fa-book"></i>
                </div>
                <div>
                    <div style="font-size: 1.5rem; font-weight: bold;">{{ loading ? '...' : obrasComSaldo }}</div>
                    <div style="color: var(--text-muted); font-size: .85rem;">Obras com Saldo</div>
                </div>
            </div>
            <div class="card" style="flex: 1; display: flex; align-items: center; gap: 1rem; padding: 1.5rem;">
                <div
                    style="width: 48px; height: 48px; background: #e0f2fe; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: #0284c7; font-size: 1.5rem;">
                    <i class="fa-solid fa-coins"></i>
                </div>
                <div>
                    <div style="font-size: 1.5rem; font-weight: bold;">R$ 50,00</div>
                    <div style="color: var(--text-muted); font-size: .85rem;">Mínimo por Obra</div>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header-custom">
                <h3 style="font-size: 1.1rem; font-weight: 600;"><i class="fa-solid fa-list"></i> Saldos por Obra</h3>
            </div>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Obra</th>
                            <th>Autor</th>
                            <th>Saldo Retido</th>
                            <th>Última Atualização</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-if="loading">
                            <td colspan="4" style="text-align:center;padding:2rem">Carregando...</td>
                        </tr>
                        <tr v-else-if="saldos.length === 0">
                            <td colspan="4" style="text-align:center;padding:2rem;color:#64748b">Nenhum saldo retido
                                encontrado.</td>
                        </tr>
                        <tr v-for="saldo in saldosPaginados" :key="saldo.id_saldos_retidos">
                            <td><strong>{{ saldo.obra?.titulo || saldo.obra_titulo || '—' }}</strong></td>
                            <td>{{ saldo.autor?.nome || saldo.autor_nome || '—' }}</td>
                            <td class="text-money">{{ formatarMoeda(saldo.saldo_retido || saldo.valor || 0) }}</td>
                            <td>{{ formatarData(saldo.updated_at || saldo.created_at) }}</td>
                        </tr>
                    </tbody>
                </table>
                <Pagination :total="totalSaldos" v-model:currentPage="paginaAtual" v-model:perPage="itensPorPagina" />
            </div>
        </div>

        <div class="card" style="padding: 1.5rem;">
            <h3 style="font-size: 1rem; font-weight: 600; color: #1e40af; margin-bottom: 1rem;"><i
                    class="fa-solid fa-circle-info"></i> Como Funciona</h3>
            <div style="display: flex; gap: 2rem;">
                <div style="flex: 1;">
                    <strong>1. Apuração por Obra</strong>
                    <p style="font-size: .85rem; color: var(--text-muted);">Se o royalty de uma obra for < R$ 50, o
                            valor fica retido. Outras obras do mesmo autor podem ser pagas normalmente.</p>
                </div>
                <div style="flex: 1;">
                    <strong>2. Acumulação</strong>
                    <p style="font-size: .85rem; color: var(--text-muted);">No próximo trimestre, o saldo retido da obra
                        é somado aos novos ganhos daquela mesma obra.</p>
                </div>
                <div style="flex: 1;">
                    <strong>3. Liberação</strong>
                    <p style="font-size: .85rem; color: var(--text-muted);">Quando o total acumulado da obra atingir R$
                        50, o pagamento é liberado para o responsável financeiro.</p>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import saldosService from '@/services/saldosRetidosService.js'
import Pagination from '@/components/Pagination.vue'

const saldos = ref([])
const loading = ref(false)
const error = ref(null)

const paginaAtual = ref(1)
const itensPorPagina = ref(10)
const totalSaldos = ref(0)
const servidorPaginado = ref(false)

const saldosPaginados = computed(() => {
    if (servidorPaginado.value) return saldos.value

    const inicio = (paginaAtual.value - 1) * itensPorPagina.value
    return saldos.value.slice(inicio, inicio + itensPorPagina.value)
})

const totalRetido = ref(0)
const obrasComSaldo = ref(0)

const formatarMoeda = (valor) => {
    return Number(valor || 0).toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' })
}

const formatarData = (data) => {
    if (!data) return '—'
    const d = new Date(data)
    return d.toLocaleDateString('pt-BR')
}

async function loadSaldos() {
    loading.value = true
    error.value = null
    try {
        const response = await saldosService.listar({
            paginar: true,
            por_pagina: itensPorPagina.value,
            page: paginaAtual.value,
        })
        const dados = response?.data ?? response ?? []
        servidorPaginado.value = Array.isArray(response?.data) && response?.total !== undefined

        saldos.value = dados
        totalSaldos.value = servidorPaginado.value
            ? Number(response.total) || saldos.value.length
            : saldos.value.length

        if (servidorPaginado.value && response.resumo) {
            totalRetido.value = Number(response.resumo.saldo_total_retido || response.resumo.total_retido) || 0
            obrasComSaldo.value = Number(response.resumo.retencoes_ativas || response.resumo.obras_com_saldo) || 0
        } else {
            const sum = saldos.value.reduce((s, it) => s + (Number(it.saldo_retido ?? it.valor ?? it.saldo ?? 0) || 0), 0)
            totalRetido.value = sum
            obrasComSaldo.value = saldos.value.length
        }
    } catch (err) {
        const mensagem = err.response?.data?.mensagem || err.message || 'Erro ao carregar saldos retidos'
        error.value = mensagem
        window.$toast.error(mensagem)
    } finally {
        loading.value = false
    }
}

onMounted(loadSaldos) // Saldos carregados uma única vez; a paginação é reativa no cliente.
</script>