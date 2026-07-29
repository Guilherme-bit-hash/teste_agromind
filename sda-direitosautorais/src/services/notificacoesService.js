import api from '../api'

export default {
  listar(params) { return api.get('/notificacoes', { params }).then(r => r.data) },
  buscar(id) { return api.get(`/notificacoes/${id}`).then(r => r.data) },
  criar(payload) { return api.post('/notificacoes', payload).then(r => r.data) },
  atualizar(id, payload) { return api.put(`/notificacoes/${id}`, payload).then(r => r.data) },
  excluir(id) { return api.delete(`/notificacoes/${id}`).then(r => r.data) },
}
