import api from '../api'

export default {
  async listar() {
    const response = await api.get('/contratos')
    return response.data
  },

  async buscar(id) {
    const response = await api.get(`/contratos/${id}`)
    return response.data
  },

  async criar(dados) {
    const response = await api.post('/contratos', dados)
    return response.data
  },

  async atualizar(id, dados) {
    const response = await api.put(`/contratos/${id}`, dados)
    return response.data
  },

  async excluir(id) {
    const response = await api.delete(`/contratos/${id}`)
    return response.data
  },

  async obterPdf(id) {
    const response = await api.get(`/contratos/${id}/pdf`)
    return response.data
  },

  async enviarSei(id) {
    const response = await api.post(`/contratos/${id}/enviar-sei`)
    return response.data
  },

  async criarAditivo(id, dados) {
    const response = await api.post(
      `/contratos/${id}/aditivos`,
      dados,
    )

    return response.data
  },
}