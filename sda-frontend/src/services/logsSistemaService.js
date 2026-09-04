import api from '../api'

export default {
  listar(params, config = {}) { return api.get('/logs-sistema', { params, ...config }).then(r => r.data) },
  buscar(id) { return api.get(`/logs-sistema/${id}`).then(r => r.data) },
  criar(payload) { return api.post('/logs-sistema', payload).then(r => r.data) },
  atualizar(id, payload) { return api.put(`/logs-sistema/${id}`, payload).then(r => r.data) },
  excluir(id) { return api.delete(`/logs-sistema/${id}`).then(r => r.data) },
}
