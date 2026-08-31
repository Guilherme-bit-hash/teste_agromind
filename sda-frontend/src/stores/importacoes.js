import { defineStore } from 'pinia';
import axios from 'axios';

const apiClient = axios.create({
  baseURL: 'http://127.0.0.1:8000/api',
  headers: {
    'Accept': 'application/json',
  }
});

export const useImportacoesStore = defineStore('importacoes', {
  state: () => ({
    importacoes: [],
    importacaoAtual: null,
    loading: false,
    error: null,
  }),

  actions: {
    async uploadArquivo(arquivo, origem, competencia) {
      this.loading = true;
      this.error = null;
      
      try {
        const formData = new FormData();
        formData.append('arquivo', arquivo);
        formData.append('origem', origem);
        formData.append('competencia', competencia);

        const response = await apiClient.post('/importacoes/arquivo', formData, {
          headers: {
            'Content-Type': 'multipart/form-data'
          }
        });

        this.importacoes.unshift(response.data.data);
        return response.data;
      } catch (error) {
        this.error = error.response?.data?.message || 'Erro ao fazer upload do arquivo';
        throw error;
      } finally {
        this.loading = false;
      }
    },

    async fetchImportacoes() {
      this.loading = true;
      this.error = null;
      try {
        const response = await apiClient.get('/importacoes');
        this.importacoes = response.data;
      } catch (error) {
        this.error = error.response?.data?.message || 'Erro ao buscar importações';
      } finally {
        this.loading = false;
      }
    },

    async fetchImportacao(id) {
      this.loading = true;
      this.error = null;
      try {
        const response = await apiClient.get(`/importacoes/${id}`);
        this.importacaoAtual = response.data;
        return response.data;
      } catch (error) {
        this.error = 'Erro ao buscar detalhes da importação';
      } finally {
        this.loading = false;
      }
    },

    async reprocessar(id) {
      try {
        const response = await apiClient.post(`/importacoes/${id}/reprocessar`);
        return response.data;
      } catch (error) {
        throw error;
      }
    },

    async calcularRoyalties(id) {
      try {
        const response = await apiClient.post(`/importacoes/${id}/royalties`);
        return response.data;
      } catch (error) {
        throw error;
      }
    },

    async sincronizarMxm(id) {
      try {
        const response = await apiClient.post(`/importacoes/${id}/sincronizar-mxm`);
        return response.data;
      } catch (error) {
        throw error;
      }
    }
  }
});