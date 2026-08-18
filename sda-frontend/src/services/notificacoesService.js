import api from '../api'

export default {
  listar(params = {}) {
    return api
      .get('/notificacoes', {
        params,
      })
      .then((resposta) => resposta.data)
  },

  buscar(id) {
    return api
      .get(`/notificacoes/${id}`)
      .then((resposta) => resposta.data)
  },

  criar(payload) {
    return api
      .post('/notificacoes', payload)
      .then((resposta) => resposta.data)
  },

  atualizar(id, payload) {
    return api
      .put(
        `/notificacoes/${id}`,
        payload,
      )
      .then((resposta) => resposta.data)
  },

  marcarTodasComoLidas() {
    return api
      .patch(
        '/notificacoes/marcar-todas-como-lidas',
      )
      .then((resposta) => resposta.data)
  },

  excluir(id) {
    return api
      .delete(`/notificacoes/${id}`)
      .then((resposta) => resposta.data)
  },
}