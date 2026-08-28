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
                    <i class="fa-solid fa-piggy-bank"></i></div>
                <div>
                    <div style="font-size: 1.5rem; font-weight: bold;">{{ loading ? '...' :
                        (totalRetido.toLocaleString('pt-BR', { style:'currency',currency:'BRL'})) }}</div>
                    <div style="color: var(--text-muted); font-size: .85rem;">Total Retido</div>
                </div>
            </div>
            <div class="card" style="flex: 1; display: flex; align-items: center; gap: 1rem; padding: 1.5rem;">
                <div
                    style="width: 48px; height: 48px; background: #ffedd5; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: #ea580c; font-size: 1.5rem;">
                    <i class="fa-solid fa-book"></i></div>
                <div>
                    <div style="font-size: 1.5rem; font-weight: bold;">{{ loading ? '...' : obrasComSaldo }}</div>
                    <div style="color: var(--text-muted); font-size: .85rem;">Obras com Saldo</div>
                </div>
            </div>
            <div class="card" style="flex: 1; display: flex; align-items: center; gap: 1rem; padding: 1.5rem;">
                <div
                    style="width: 48px; height: 48px; background: #e0f2fe; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: #0284c7; font-size: 1.5rem;">
                    <i class="fa-solid fa-coins"></i></div>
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
        </div>

        <div class="card" style="padding: 1.5rem;">
            <h3 style="font-size: 1rem; font-weight: 600; color: #1e40af; margin-bottom: 1rem;"><i
                    class="fa-solid fa-circle-info"></i> Como Funciona</h3>
            <div style="display: flex; gap: 2rem;">
                <div style="flex: 1;"><strong>1. Apuração por Obra</strong>
                    <p style="font-size: .85rem; color: var(--text-muted);">Se o royalty de uma obra for < R$ 50, o
                            valor fica retido. Outras obras do mesmo autor podem ser pagas normalmente.</p>
                </div>
                <div style="flex: 1;"><strong>2. Acumulação</strong>
                    <p style="font-size: .85rem; color: var(--text-muted);">No próximo trimestre, o saldo retido da obra
                        é somado aos novos ganhos daquela mesma obra.</p>
                </div>
                <div style="flex: 1;"><strong>3. Liberação</strong>
                    <p style="font-size: .85rem; color: var(--text-muted);">Quando o total acumulado da obra atingir R$
                        50, o pagamento é liberado para o responsável financeiro.</p>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import saldosService from '@/services/saldosRetidosService.js'

const totalRetido = ref(0)
const obrasComSaldo = ref(0)
const minimo = ref(50)
const loading = ref(false)
const error = ref(null)

async function loadSaldos() {
    loading.value = true
    error.value = null
    try {
        const data = await saldosService.listar()
        const sum = data.reduce((s, it) => s + (Number(it.valor ?? it.saldo ?? 0) || 0), 0)
        totalRetido.value = sum
        obrasComSaldo.value = data.length
    } catch (err) {
        const mensagem = err.response?.data?.mensagem || err.message || 'Erro ao carregar saldos retidos'
        error.value = mensagem
        window.$toast.error(mensagem)
    } finally {
        loading.value = false
    }
}

onMounted(loadSaldos)
</script>