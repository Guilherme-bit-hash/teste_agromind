<template>
    <div class="page-content-wrapper">
        <div class="page-header">
            <div>
                <h1 class="page-title">Meus Contratos</h1>
                <p class="page-subtitle">Documentação legal e termos de vigência assinados</p>
            </div>
        </div>

        <div class="dashboard-card">
            <div class="dashboard-card-body" style="padding:0">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Identificação da Obra</th>
                            <th>Data de Assinatura</th>
                            <th>Validade</th>
                            <th>Status Legal</th>
                            <th>Ação</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-if="loading">
                            <td colspan="5">Carregando contratos...</td>
                        </tr>
                        <tr v-else-if="error">
                            <td colspan="5" class="text-danger">{{ error }}</td>
                        </tr>
                        <tr v-else-if="contratos.length === 0">
                            <td colspan="5" style="text-align:center;padding:2rem;color:#64748b">Nenhum contrato
                                encontrado.</td>
                        </tr>
                        <tr v-else v-for="c in contratos" :key="(c.id || c.id_contratos)">
                            <td>
                                <div style="display:flex; align-items: center; gap: 12px;">
                                    <i class="fa-solid fa-file-signature" style="color: #3b82f6; font-size: 18px;"></i>
                                    <strong>{{ c.obra_titulo || c.obra_nome || c.obra_id || '—' }}</strong>
                                </div>
                            </td>
                            <td>{{ c.data_assinatura || c.data_inicio || c.created_at || '—' }}</td>
                            <td>{{ c.data_fim || 'Indeterminado' }}</td>
                            <td><span class="badge badge-success">{{ c.vigente ? 'Vigente' : '—' }}</span></td>
                            <td><button class="btn btn-ghost"><i class="fa-solid fa-eye"></i> Visualizar</button></td>
                        </tr>
                    </tbody>
                </table>
                <Pagination :total="totalContratos" v-model:currentPage="paginaAtual"
                    v-model:perPage="itensPorPagina" />
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted, watch } from 'vue'
import contratosService from '@/services/contratosService.js'
import Pagination from '@/components/Pagination.vue'

const contratos = ref([])
const loading = ref(false)
const error = ref(null)

const paginaAtual = ref(1)
const itensPorPagina = ref(10)
const totalContratos = ref(0)

async function loadContratos() {
    loading.value = true
    error.value = null
    try {
        const response = await contratosService.listar({
            page: paginaAtual.value,
            per_page: itensPorPagina.value
        })
        contratos.value = response.data || response || []
        totalContratos.value = response.total || response.data?.length || 0
    } catch (err) {
        const mensagem = err.response?.data?.mensagem || err.message || 'Erro ao carregar contratos'
        error.value = mensagem
        window.$toast.error(mensagem)
    } finally {
        loading.value = false
    }
}

watch([paginaAtual, itensPorPagina], () => loadContratos())

onMounted(loadContratos)
</script>

<style scoped>
.page-content-wrapper {
    padding: 24px;
    background-color: #f1f5f9;
    min-height: calc(100vh - 64px);
    font-family: 'Inter', sans-serif;
}

.page-header {
    margin-bottom: 24px;
}

.page-title {
    font-size: 24px;
    font-weight: 700;
    color: #0f172a;
    margin: 0;
}

.page-subtitle {
    color: #64748b;
    font-size: 14px;
    margin-top: 4px;
    margin-left: 2px;
}

.dashboard-card {
    background-color: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
    overflow: hidden;
}

.data-table {
    width: 100%;
    border-collapse: collapse;
}

.data-table th {
    background-color: #f8fafc;
    color: #64748b;
    font-size: 12px;
    padding: 16px 24px;
    text-align: left;
    border-bottom: 1px solid #e2e8f0;
}

.data-table td {
    padding: 16px 24px;
    font-size: 14px;
    color: #334155;
    border-bottom: 1px solid #f1f5f9;
}

.badge {
    padding: 6px 10px;
    border-radius: 6px;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
}

.badge-success {
    background-color: #dcfce7;
    color: #166534;
}

.btn {
    cursor: pointer;
    padding: 6px 12px;
    border-radius: 4px;
    font-weight: 600;
    font-size: 13px;
}

.btn-ghost {
    background: transparent;
    color: #64748b;
    border: 1px solid #e2e8f0;
    transition: 0.2s;
}

.btn-ghost:hover {
    background: #f8fafc;
    color: #0f172a;
}
</style>