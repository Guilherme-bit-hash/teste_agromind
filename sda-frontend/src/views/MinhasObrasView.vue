<template>
    <div class="page-content-wrapper">
        <div class="page-header">
            <div>
                <h1 class="page-title">Minhas Obras</h1>
                <p class="page-subtitle">Catálogo de livros publicados e percentuais de direitos</p>
            </div>
        </div>

        <div v-if="loading" style="text-align:center;padding:2rem">
            Carregando obras...
        </div>

        <div v-else-if="error" style="color:red;padding:1rem">
            {{ error }}
        </div>


        <div v-else-if="obras.length === 0" style="text-align:center;padding:2rem;color:#64748b">
            Nenhuma obra encontrada para o seu perfil.
        </div>

        <div v-else class="grid-3">
            <div class="dashboard-card" v-for="obra in obras" :key="(obra.id || obra.id_obras)">
                <div class="dashboard-card-body" style="display: flex; gap: 16px;">
                    <div class="book-cover">
                        <i class="fa-solid fa-book"></i>
                    </div>
                    <div class="book-info">
                        <span class="badge badge-primary mb-1">
                            {{ obra.formato || 'E-Book' }}
                        </span>
                        <h3 style="margin: 4px 0; font-size: 15px; color: #0f172a;">
                            {{ obra.titulo || '—' }}
                        </h3>
                        <p style="margin: 0; font-size: 12px; color: #64748b;">
                            ISBN: {{ obra.isbn || '—' }}
                        </p>
                        <div class="royalty-tag">
                            {{ obra.percentual || obra.percentual_royalty || '—' }} Royalties
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import obrasService from '@/services/obrasService.js'
import { useAuthStore } from '@/stores/auth'

const auth = useAuthStore()
const obras = ref([])
const loading = ref(false)
const error = ref(null)

async function loadObras() {
    loading.value = true
    error.value = null
    try {

        const autorId = auth.user?.autor_id ?? null

        if (autorId) {

            obras.value = await obrasService.listar({ autor_id: autorId })
        } else {
            obras.value = await obrasService.listar()
        }
    } catch (err) {
        const mensagem = err.response?.data?.mensagem || err.message || 'Erro ao carregar obras'
        error.value = mensagem
        window.$toast.error(mensagem)
    } finally {
        loading.value = false
    }
}

onMounted(loadObras)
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

.grid-3 {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
}

.dashboard-card {
    background-color: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
}

.dashboard-card-body {
    padding: 20px;
}

.book-cover {
    width: 60px;
    height: 80px;
    background-color: #eff6ff;
    border-radius: 4px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #3b82f6;
    font-size: 24px;
}

.mb-1 {
    margin-bottom: 8px;
    display: inline-block;
}

.badge {
    padding: 4px 8px;
    border-radius: 6px;
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
}

.badge-primary {
    background-color: #eff6ff;
    color: #2563eb;
}

.royalty-tag {
    margin-top: 12px;
    font-size: 12px;
    font-weight: 600;
    color: #166534;
    background: #f0fdf4;
    padding: 4px 8px;
    border-radius: 4px;
    display: inline-block;
}
</style>